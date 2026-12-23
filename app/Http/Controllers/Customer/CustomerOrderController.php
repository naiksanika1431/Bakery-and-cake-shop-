<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    /**
     * Show only the logged-in customer's orders.
     */
    public function index(): View
    {
        $accountId = Auth::guard('customer')->id();

        $orders = Order::query()
            ->where('customer_account_id', $accountId)
            ->with(['items', 'payments'])
            ->orderByDesc('placed_at')
            ->orderByDesc('created_at')
            ->get();

        $sampleOrders = $orders->map(function (Order $order) {
            $status = strtolower($order->order_status ?? 'pending');

            $statusLabels = [
                'pending' => 'Order Pending',
                'confirmed' => 'Confirmed',
                'processing' => 'In Preparation',
                'ready' => 'Ready',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
            ];

            $progressValues = [
                'pending' => 10,
                'confirmed' => 25,
                'processing' => 55,
                'ready' => 85,
                'completed' => 100,
                'cancelled' => 0,
            ];

            $messages = [
                'pending' => 'Your order is waiting for confirmation.',
                'confirmed' => 'Your order has been confirmed.',
                'processing' => 'Our team is preparing your order with care.',
                'ready' => 'Your order is ready.',
                'completed' => 'Your order has been successfully completed.',
                'cancelled' => 'This order was cancelled.',
            ];

            $itemNames = $order->items
                ->pluck('product_name')
                ->filter()
                ->unique()
                ->values();

            $pendingRazorpayPayment = $order->payments
    ->where('payment_method', 'online')
    ->where('payment_status', 'pending')
    
    ->sortByDesc('id')
    ->first();

$razorpayEnabled = (bool) config('services.razorpay.enabled')
    && filled(config('services.razorpay.key'))
    && filled(config('services.razorpay.secret'));
$expectedDate = $order->expected_completion_at ?? $order->scheduled_at;

            $typeLabels = [
                'delivery' => 'Home Delivery',
                'pickup' => 'Store Pickup',
                'takeaway' => 'Takeaway',
            ];

            return [
                'id' => $order->id,
                'reference' => $order->order_number,
                'date' => optional($order->placed_at ?? $order->created_at)->format('d M Y'),
                'items' => $itemNames->isNotEmpty()
                    ? $itemNames->implode(', ')
                    : 'Order items',
                'description' => $order->items
                    ->pluck('special_instructions')
                    ->filter()
                    ->first() ?: 'Your freshly prepared bakery order.',
                'quantity' => (int) $order->items->sum('quantity'),
                'amount' => (float) $order->grand_total,
                'status' => $status,
                'status_label' => $statusLabels[$status] ?? Str::headline($status),
                'icon' => match ($status) {
                    'completed' => 'bi-check-circle',
                    'cancelled' => 'bi-x-circle',
                    'ready' => 'bi-bag-check',
                    default => 'bi-cake2',
                },
                'progress' => $progressValues[$status] ?? 10,
                'message' => $messages[$status] ?? 'Your order is being updated.',
                'delivery' => $expectedDate
                    ? $expectedDate->format('d M Y')
                    : 'To be confirmed',
                'type' => $typeLabels[strtolower($order->order_type ?? '')]
                    ?? Str::headline($order->order_type ?? 'Order'),
            ];
        });

        $totalOrders = $sampleOrders->count();

        $activeOrders = $sampleOrders
            ->whereIn('status', ['pending', 'confirmed', 'processing', 'ready'])
            ->count();

        $completedOrders = $sampleOrders
            ->where('status', 'completed')
            ->count();

        $cancelledOrders = $sampleOrders
            ->where('status', 'cancelled')
            ->count();

        $totalSpent = $sampleOrders
            ->where('status', 'completed')
            ->sum('amount');

        return view('customer.orders.index', compact(
            'sampleOrders',
            'totalOrders',
            'activeOrders',
            'completedOrders',
            'cancelledOrders',
            'totalSpent'
        ));
    }

    /**
     * Show details only when the order belongs to this customer.
     */
    public function show(int $id): View
    {
        $order = $this->ownedOrder($id);

        $items = $order->items->map(function ($item) {
            $description = $item->special_instructions
                ?: $item->customization_details
                ?: 'Freshly prepared by ZAPCODEX Bakery';

            if (is_array($description)) {
                $description = collect($description)
                    ->map(fn ($value, $key) => is_scalar($value)
                        ? Str::headline((string) $key) . ': ' . $value
                        : null)
                    ->filter()
                    ->implode(' · ');
            }

            return [
                'name' => $item->product_name ?? 'Bakery Item',
                'description' => is_string($description) ? $description : 'Freshly prepared bakery item',
                'quantity' => (int) $item->quantity,
                'price' => (float) ($item->line_total ?? ($item->unit_price * $item->quantity)),
            ];
        });

        $paid = $order->payments
            ->where('payment_status', 'paid')
            ->sum(function ($payment) {
                return max(
                    0,
                    (float) $payment->amount - (float) $payment->refund_amount
                );
            });

        $pendingRazorpayPayment = $order->payments
    ->where('payment_method', 'online')
    ->where('payment_status', 'pending')
    
    ->sortByDesc('id')
    ->first();

$razorpayEnabled = (bool) config('services.razorpay.enabled')
    && filled(config('services.razorpay.key'))
    && filled(config('services.razorpay.secret'));
$expectedDate = $order->expected_completion_at ?? $order->scheduled_at;

        $addressParts = array_filter([
            $order->delivery_address,
            $order->delivery_city,
            $order->delivery_state,
            $order->delivery_pincode,
        ]);

        $paymentStatusLabels = [
            'pending' => 'Pending',
            'partial' => 'Partially Paid',
            'paid' => 'Paid',
            'failed' => 'Failed',
            'refunded' => 'Refunded',
        ];

        $orderData = [
            'id' => $order->order_number,
            'date' => optional($order->placed_at ?? $order->created_at)->format('d F Y'),
            'status' => Str::headline($order->order_status ?? 'pending'),
            'customer' => $order->customer_name ?? 'Customer',
            'email' => $order->customer_email ?? 'Not provided',
            'phone' => $order->customer_phone ?? 'Not provided',
            'type' => Str::headline($order->order_type ?? 'Order'),
            'address' => !empty($addressParts)
                ? implode(', ', $addressParts)
                : 'No delivery address provided',
            'delivery_date' => $expectedDate
                ? $expectedDate->format('d F Y')
                : 'To be confirmed',
            'delivery_time' => $expectedDate
                ? $expectedDate->format('h:i A')
                : 'To be confirmed',
            'payment_method' => $order->payment_method
                ? Str::headline($order->payment_method)
                : 'Not specified',
            'payment_status' => $paymentStatusLabels[$order->payment_status ?? 'pending']
                ?? Str::headline($order->payment_status ?? 'pending'),
            'items' => $items->all(),
            'subtotal' => (float) $order->subtotal,
            'delivery' => (float) $order->delivery_charge,
            'discount' => (float) $order->discount,
            'total' => (float) $order->grand_total,
            'paid' => $paid,
            'balance' => max(0, (float) $order->grand_total - $paid),
        ];

        return view('customer.orders.show', [
            'order' => $orderData,
            'pendingRazorpayPayment' => $pendingRazorpayPayment,
            'razorpayEnabled' => $razorpayEnabled,
            'razorpayKey' => $razorpayEnabled ? config('services.razorpay.key') : null,
            'orderId' => $order->id,
        ]);
    }

    /**
     * Show tracking events for an order owned by this customer.
     */
    public function track(int $id): View
    {
        $order = $this->ownedOrder($id);

        $pendingRazorpayPayment = $order->payments
    ->where('payment_method', 'online')
    ->where('payment_status', 'pending')
    
    ->sortByDesc('id')
    ->first();

$razorpayEnabled = (bool) config('services.razorpay.enabled')
    && filled(config('services.razorpay.key'))
    && filled(config('services.razorpay.secret'));
$expectedDate = $order->expected_completion_at ?? $order->scheduled_at;

        $addressParts = array_filter([
            $order->delivery_address,
            $order->delivery_city,
            $order->delivery_state,
            $order->delivery_pincode,
        ]);

        $statusMessages = [
            'pending' => 'Your order is waiting for confirmation.',
            'confirmed' => 'Your order has been confirmed by our team.',
            'processing' => 'Our bakers are preparing your order with care!',
            'ready' => 'Your order is ready.',
            'completed' => 'Your order has been completed.',
            'cancelled' => 'This order has been cancelled.',
        ];

        $status = strtolower($order->order_status ?? 'pending');

        $orderData = [
            'id' => $order->order_number,
            'date' => optional($order->placed_at ?? $order->created_at)->format('d F Y'),
            'status' => Str::headline($status),
            'status_message' => $statusMessages[$status] ?? 'Your order status is being updated.',
            'delivery_date' => $expectedDate
                ? $expectedDate->format('d F Y')
                : 'To be confirmed',
            'delivery_time' => $expectedDate
                ? $expectedDate->format('h:i A')
                : 'To be confirmed',
            'delivery_type' => Str::headline($order->order_type ?? 'Order'),
            'address' => !empty($addressParts)
                ? implode(', ', $addressParts)
                : 'No delivery address provided',
            'customer' => $order->customer_name ?? 'Customer',
            'items' => $order->items
                ->pluck('product_name')
                ->filter()
                ->implode(', '),
        ];

        $trackingSteps = collect();

        $trackingSteps->push([
            'title' => 'Order Placed',
            'description' => 'Your order was successfully placed.',
            'date' => optional($order->placed_at ?? $order->created_at)->format('d M Y'),
            'time' => optional($order->placed_at ?? $order->created_at)->format('h:i A'),
            'icon' => 'bi-bag-check',
            'state' => 'completed',
        ]);

        $history = $order->statusHistories
            ->sortBy('created_at')
            ->values();

        foreach ($history as $index => $event) {
            $eventStatus = strtolower($event->new_status ?? 'pending');

            $trackingSteps->push([
                'title' => Str::headline($eventStatus),
                'description' => $event->notes
                    ?: 'Your order status was updated.',
                'date' => optional($event->created_at)->format('d M Y'),
                'time' => optional($event->created_at)->format('h:i A'),
                'icon' => match ($eventStatus) {
                    'confirmed' => 'bi-check-circle',
                    'processing' => 'bi-gear',
                    'ready' => 'bi-box-seam',
                    'completed' => 'bi-check2-circle',
                    'cancelled' => 'bi-x-circle',
                    default => 'bi-clock-history',
                },
                'state' => 'completed',
            ]);
        }

        $lastHistoryStatus = strtolower(
            optional($history->last())->new_status ?? ''
        );

        if ($lastHistoryStatus !== $status) {
            $trackingSteps->push([
                'title' => Str::headline($status),
                'description' => $statusMessages[$status] ?? 'Your order status is being updated.',
                'date' => optional($order->updated_at)->format('d M Y'),
                'time' => optional($order->updated_at)->format('h:i A'),
                'icon' => 'bi-clock-history',
                'state' => 'current',
            ]);
        } elseif ($trackingSteps->isNotEmpty()) {
            $lastStep = $trackingSteps->pop();
            $lastStep['state'] = 'current';
            $trackingSteps->push($lastStep);
        }

        if ($status === 'cancelled' && $trackingSteps->isNotEmpty()) {
            $lastStep = $trackingSteps->pop();
            $lastStep['state'] = 'current';
            $trackingSteps->push($lastStep);
        }

        return view('customer.orders.track', [
            'order' => $orderData,
            'trackingSteps' => $trackingSteps->all(),
        ]);
    }

    /**
     * Redirect to the latest order belonging to this customer.
     */
    public function latestTrack(): RedirectResponse
    {
        $order = Order::query()
            ->where('customer_account_id', Auth::guard('customer')->id())
            ->orderByDesc('placed_at')
            ->orderByDesc('created_at')
            ->first();

        if (!$order) {
            return redirect()
                ->route('customer.orders.index')
                ->with('info', 'You do not have any orders to track yet.');
        }

        return redirect()->route('customer.orders.track', $order->id);
    }

    /**
     * Ownership-scoped order lookup. Other customers' orders return 404.
     */
    private function ownedOrder(int $id): Order
    {
        return Order::query()
            ->where('customer_account_id', Auth::guard('customer')->id())
            ->whereKey($id)
            ->with([
                'items',
                'payments',
                'statusHistories',
            ])
            ->firstOrFail();
    }
}


