<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use Throwable;

class RazorpayPaymentController extends Controller
{
    /**
     * Create a Razorpay order for the logged-in customer.
     */
    public function createOrder(Request $request, int $order): JsonResponse
    {
        if (
            !config('services.razorpay.enabled') ||
            !filled(config('services.razorpay.key')) ||
            !filled(config('services.razorpay.secret'))
        ) {
            return response()->json([
                'message' => 'Online payment is currently unavailable.',
            ], 503);
        }

        $customerOrder = Order::query()
            ->where('customer_account_id', Auth::guard('customer')->id())
            ->findOrFail($order);

        if (
            $customerOrder->payment_method !== 'online' ||
            $customerOrder->payment_status === 'paid' ||
            $customerOrder->order_status === 'cancelled'
        ) {
            return response()->json([
                'message' => 'This order is not eligible for online payment.',
            ], 422);
        }

        $payment = $customerOrder->payments()
            ->where('payment_method', 'online')
            ->where('payment_status', 'pending')
            ->latest('id')
            ->first();

        if (!$payment) {
            return response()->json([
                'message' => 'No pending online payment was found.',
            ], 404);
        }

        if ($payment->gateway_order_id) {
            return response()->json([
                'key' => config('services.razorpay.key'),
                'razorpay_order_id' => $payment->gateway_order_id,
                'amount' => (int) round((float) $payment->amount * 100),
                'currency' => 'INR',
                'order_number' => $customerOrder->order_number,
            ]);
        }

        try {
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $amountInPaise = (int) round((float) $payment->amount * 100);

            if ($amountInPaise <= 0) {
                return response()->json([
                    'message' => 'Invalid payment amount.',
                ], 422);
            }

            $razorpayOrder = $api->order->create([
                'receipt' => substr($customerOrder->order_number, 0, 40),
                'amount' => $amountInPaise,
                'currency' => 'INR',
            ]);

            $payment->update([
                'payment_gateway' => 'razorpay',
                'gateway_order_id' => $razorpayOrder['id'],
                'gateway_response' => [
                    'razorpay_order_status' => $razorpayOrder['status'] ?? null,
                ],
                'notes' => 'Razorpay order created. Awaiting customer payment.',
            ]);

            return response()->json([
                'key' => config('services.razorpay.key'),
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'order_number' => $customerOrder->order_number,
            ]);

        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Unable to start online payment. Please try again.',
            ], 502);
        }
    }

    /**
     * Verify Razorpay signature and confirm a captured payment.
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:255'],
            'razorpay_payment_id' => ['required', 'string', 'max:255'],
            'razorpay_signature' => ['required', 'string', 'max:255'],
        ]);

        $payment = Payment::query()
            ->with('order')
            ->where('gateway_order_id', $validated['razorpay_order_id'])
            ->where('payment_gateway', 'razorpay')
            ->first();

        if (
            !$payment ||
            !$payment->order ||
            $payment->order->customer_account_id !== Auth::guard('customer')->id()
        ) {
            return response()->json([
                'message' => 'Payment record not found.',
            ], 404);
        }

        if (
            $payment->payment_status === 'paid' &&
            $payment->transaction_id === $validated['razorpay_payment_id']
        ) {
            return response()->json([
                'success' => true,
                'message' => 'Payment has already been verified.',
                'redirect_url' => route('customer.orders.show', $payment->order_id),
            ]);
        }

        if (
            $payment->payment_status !== 'pending' ||
            $payment->order->payment_status === 'paid'
        ) {
            return response()->json([
                'message' => 'This payment is no longer eligible for verification.',
            ], 422);
        }

        try {
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            // Verify using the Razorpay order ID stored on our server.
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $payment->gateway_order_id,
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature' => $validated['razorpay_signature'],
            ]);

        } catch (SignatureVerificationError $exception) {
            return response()->json([
                'message' => 'Payment signature verification failed.',
            ], 422);

        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Unable to verify payment. Please try again.',
            ], 502);
        }

        try {
            // Confirm the payment status and amount directly with Razorpay.
            $gatewayPayment = $api->payment->fetch(
                $validated['razorpay_payment_id']
            );

            if (
                $gatewayPayment['order_id'] !== $payment->gateway_order_id ||
                (int) $gatewayPayment['amount'] !==
                    (int) round((float) $payment->amount * 100) ||
                $gatewayPayment['currency'] !== 'INR'
            ) {
                return response()->json([
                    'message' => 'Payment details do not match this order.',
                ], 422);
            }

            if ($gatewayPayment['status'] !== 'captured') {
                return response()->json([
                    'message' => 'Payment is not captured yet. Current status: '
                        . $gatewayPayment['status'],
                ], 422);
            }

            DB::transaction(function () use ($payment, $validated, $gatewayPayment) {
                $lockedPayment = Payment::query()
                    ->whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedOrder = Order::query()
                    ->whereKey($lockedPayment->order_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedPayment->gateway_order_id !== $validated['razorpay_order_id'] ||
                    $lockedPayment->payment_status !== 'pending' ||
                    $lockedOrder->payment_status === 'paid'
                ) {
                    throw new \RuntimeException(
                        'Payment was already processed or is no longer eligible.'
                    );
                }

                $lockedPayment->update([
                    'transaction_id' => $validated['razorpay_payment_id'],
                    'gateway_transaction_id' => $validated['razorpay_payment_id'],
                    'payment_status' => 'paid',
                    'payment_gateway' => 'razorpay',
                    'gateway_response' => [
                        'status' => $gatewayPayment['status'],
                        'amount' => $gatewayPayment['amount'],
                        'currency' => $gatewayPayment['currency'],
                        'method' => $gatewayPayment['method'] ?? null,
                    ],
                    'notes' => 'Razorpay payment successfully verified and captured.',
                    'paid_at' => now(),
                ]);

                $lockedOrder->update([
                    'payment_status' => 'paid',
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Payment successful and verified.',
                'redirect_url' => route('customer.orders.show', $payment->order_id),
            ]);

        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Payment verification could not be completed. Please contact the bakery if money was deducted.',
            ], 502);
        }
    }
}
