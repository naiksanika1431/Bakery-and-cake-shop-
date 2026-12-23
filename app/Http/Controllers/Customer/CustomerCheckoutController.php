<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Cart;
use App\Models\Company;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\StockMovement;
use App\Services\LowStockAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class CustomerCheckoutController extends Controller
{
    /**
     * Display the customer checkout page.
     */
    public function index()
    {
        $company = Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();

        $customer = auth('customer')->user();

        $selectedBranch = Branch::where('company_id', $company->id)
            ->where('is_active', true)
            ->find(session('customer_branch_id'));

        if (!$selectedBranch) {
            return redirect()
                ->route('customer.products')
                ->with('error', 'Please select an active branch before checkout.');
        }

        $cart = Cart::with([
            'items.productVariant.product.category',
            'items.productVariant.unit',
            'items.branchProduct',
        ])
            ->where('company_id', $company->id)
            ->where('customer_account_id', $customer->id)
            ->where('branch_id', $selectedBranch->id)
            ->where('status', 'active')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('customer.cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $customerProfile = Customer::where('company_id', $company->id)
            ->where('customer_account_id', $customer->id)
            ->where('is_active', true)
            ->first();

        $checkoutItems = [];
        $subtotalCents = 0;
        $taxCents = 0;

        foreach ($cart->items as $item) {
            $variant = $item->productVariant;
            $product = $variant?->product;
            $branchProduct = $item->branchProduct;

            if (
                !$variant ||
                !$product ||
                $product->company_id != $company->id ||
                $product->status !== 'active' ||
                $product->product_type !== 'finished_good' ||
                !$product->category ||
                $product->category->status !== 'active' ||
                !$branchProduct ||
                $branchProduct->branch_id != $selectedBranch->id ||
                $branchProduct->product_variant_id != $variant->id ||
                !$branchProduct->is_enabled ||
                !$branchProduct->is_available ||
                !$branchProduct->online_available
            ) {
                return redirect()
                    ->route('customer.cart.index')
                    ->with('error', 'One or more products in your cart are no longer available. Please review your cart.');
            }

            $quantity = (float) $item->quantity;
            $unitPrice = (float) $branchProduct->selling_price;
            $availableStock = (float) $branchProduct->stock_quantity;

            if ($availableStock < $quantity) {
                return redirect()
                    ->route('customer.cart.index')
                    ->with('error', 'Insufficient stock for ' . $product->name . '. Please update the quantity.');
            }

            $grossCents = (int) round($unitPrice * $quantity * 100);
            $taxRate = (float) $product->gst_rate;
            $itemTaxCents = (int) round($grossCents * $taxRate / 100);

            $subtotalCents += $grossCents;
            $taxCents += $itemTaxCents;

            $productName = $product->name;

            if (!empty($variant->variant_name)) {
                $productName .= ' - ' . $variant->variant_name;
            }

            $checkoutItems[] = [
                'cart_item_id' => $item->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'branch_product_id' => $branchProduct->id,
                'product_name' => $productName,
                'product_sku' => $variant->sku ?: $product->sku,
                'product_image' => $product->image,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'tax_rate' => $taxRate,
                'tax_amount' => $itemTaxCents / 100,
                'line_total' => ($grossCents + $itemTaxCents) / 100,
            ];
        }

        $subtotal = $subtotalCents / 100;
        $taxAmount = $taxCents / 100;
        $grandTotal = ($subtotalCents + $taxCents) / 100;

        $coupons = Coupon::with([
            'branches',
            'products',
            'categories',
        ])
            ->where('company_id', $company->id)
            ->where('status', 'active')
            ->where('is_online', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereColumn('usage_count', '<', 'usage_limit');
            })
            ->get()
            ->filter(function ($coupon) use ($selectedBranch) {
                return $coupon->branches->isEmpty()
                    || $coupon->branches->contains('id', $selectedBranch->id);
            })
            ->values();

        $deliveryAreas = $selectedBranch->deliveryAreas()
            ->where('is_active', true)
            ->orderBy('pincode')
            ->get();

        return view('customer.checkout.index', compact(
            'company',
            'customer',
            'customerProfile',
            'selectedBranch',
            'cart',
            'checkoutItems',
            'subtotal',
            'taxAmount',
            'grandTotal',
            'coupons',
            'deliveryAreas'
        ));
    }

    /**
     * Validate checkout and create the customer order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => ['required', 'in:delivery,pickup'],
            'delivery_address' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:1000'],
            'delivery_city' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:100'],
            'delivery_state' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:100'],
            'delivery_pincode' => [
                'required_if:order_type,delivery',
                'nullable',
                'regex:/^[0-9]{6}$/',
            ],
            'scheduled_date' => ['nullable', 'date', 'after_or_equal:today'],
            'scheduled_time' => ['nullable', 'date_format:H:i'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', 'in:cod,online'],
        ]);

        $paymentMethod = $validated['payment_method'];

        if (
            $paymentMethod === 'cod' &&
            !config('services.cod.enabled')
        ) {
            throw ValidationException::withMessages([
                'payment_method' => 'Cash on Delivery is currently unavailable.',
            ]);
        }

        if (
            $paymentMethod === 'online' &&
            (
                !config('services.razorpay.enabled') ||
                !filled(config('services.razorpay.key')) ||
                !filled(config('services.razorpay.secret'))
            )
        ) {
            throw ValidationException::withMessages([
                'payment_method' => 'Online payment is currently unavailable. Please choose Cash on Delivery.',
            ]);
        }


        $company = Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();

        $customerAccount = auth('customer')->user();

        $selectedBranch = Branch::where('company_id', $company->id)
            ->where('is_active', true)
            ->find(session('customer_branch_id'));

        if (!$selectedBranch) {
            return redirect()
                ->route('customer.products')
                ->with('error', 'Please select an active branch before checkout.');
        }

        $customerProfile = Customer::firstOrCreate(
            [
                'company_id' => $company->id,
                'customer_account_id' => $customerAccount->id,
            ],
            [
                'customer_code' => 'WEB-' . Str::upper(Str::random(8)),
                'name' => $customerAccount->name,
                'phone' => $customerAccount->phone,
                'email' => $customerAccount->email,
                'is_active' => true,
            ]
        );

        if (!$customerProfile->is_active) {
            throw ValidationException::withMessages([
                'checkout' => 'Your customer profile is inactive. Please contact the bakery.',
            ]);
        }

        $customerProfile->update([
            'name' => $customerAccount->name,
            'phone' => $customerAccount->phone,
            'email' => $customerAccount->email,
        ]);

        $order = DB::transaction(function () use (
            $validated,
            $company,
            $customerAccount,
            $customerProfile,
            $selectedBranch,
            $paymentMethod
        ) {
            $cart = Cart::where('company_id', $company->id)
                ->where('customer_account_id', $customerAccount->id)
                ->where('branch_id', $selectedBranch->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'checkout' => 'Your shopping cart is empty. Please add products before checkout.',
                ]);
            }

            $cartItems = $cart->items()
                ->with([
                    'productVariant.product.category',
                    'branchProduct',
                ])
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'checkout' => 'Your shopping cart is empty. Please add products before checkout.',
                ]);
            }

            $itemsToCreate = [];
            $stockItems = [];
            $subtotalCents = 0;
            $taxCents = 0;

            foreach ($cartItems as $cartItem) {
                $variant = $cartItem->productVariant;
                $product = $variant?->product;
                $branchProduct = $cartItem->branchProduct;

                if (
                    !$variant ||
                    !$product ||
                    $product->company_id != $company->id ||
                    $product->status !== 'active' ||
                    $product->product_type !== 'finished_good' ||
                    !$product->category ||
                    $product->category->status !== 'active' ||
                    !$branchProduct ||
                    $branchProduct->branch_id != $selectedBranch->id ||
                    $branchProduct->product_variant_id != $variant->id ||
                    !$branchProduct->is_enabled ||
                    !$branchProduct->is_available ||
                    !$branchProduct->online_available
                ) {
                    throw ValidationException::withMessages([
                        'checkout' => 'A product in your cart is no longer available. Please review your cart.',
                    ]);
                }

                // Recheck stock and price using a locked database row.
                $lockedBranchProduct = $selectedBranch->branchProducts()
                    ->whereKey($branchProduct->id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$lockedBranchProduct ||
                    !$lockedBranchProduct->is_enabled ||
                    !$lockedBranchProduct->is_available ||
                    !$lockedBranchProduct->online_available
                ) {
                    throw ValidationException::withMessages([
                        'checkout' => $product->name . ' is no longer available.',
                    ]);
                }

                $quantity = (float) $cartItem->quantity;
                $unitPrice = (float) $lockedBranchProduct->selling_price;
                $availableStock = (float) $lockedBranchProduct->stock_quantity;

                if ($quantity <= 0 || $availableStock < $quantity) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Insufficient stock for ' . $product->name . '. Please update your cart.',
                    ]);
                }

                // Keep the locked product row for stock deduction after order creation.
                $stockItems[] = [
                    'branch_product' => $lockedBranchProduct,
                    'quantity' => $quantity,
                    'product_name' => $product->name,
                ];

                $grossCents = (int) round($unitPrice * $quantity * 100);
                $taxRate = (float) $product->gst_rate;
                $itemTaxCents = (int) round($grossCents * $taxRate / 100);

                $subtotalCents += $grossCents;
                $taxCents += $itemTaxCents;

                $productName = $product->name;

                if (!empty($variant->variant_name)) {
                    $productName .= ' - ' . $variant->variant_name;
                }

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $productName,
                    'product_sku' => $variant->sku ?: $product->sku,
                    'product_image' => $product->image,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount' => 0,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTaxCents / 100,
                    'line_total' => ($grossCents + $itemTaxCents) / 100,
                    'is_customized' => false,
                ];
            }

            $subtotal = $subtotalCents / 100;
            $taxAmount = $taxCents / 100;

            /*
             * Validate and calculate coupon discount.
             */
            $discountCents = 0;
            $coupon = null;

            $couponCode = strtoupper(trim($validated['coupon_code'] ?? ''));

            if ($couponCode !== '') {
                $coupon = Coupon::with([
                    'branches',
                    'products',
                    'categories',
                ])
                    ->where('company_id', $company->id)
                    ->whereRaw('UPPER(code) = ?', [$couponCode])
                    ->lockForUpdate()
                    ->first();

                if (
                    !$coupon ||
                    $coupon->status !== 'active' ||
                    !$coupon->is_online
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon is invalid or unavailable.',
                    ]);
                }

                if (
                    $coupon->starts_at &&
                    $coupon->starts_at->isFuture()
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon is not active yet.',
                    ]);
                }

                if (
                    $coupon->expires_at &&
                    $coupon->expires_at->isPast()
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon has expired.',
                    ]);
                }

                if (
                    $coupon->usage_limit !== null &&
                    $coupon->usage_count >= $coupon->usage_limit
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon has reached its usage limit.',
                    ]);
                }

                if (
                    $coupon->branches->isNotEmpty() &&
                    !$coupon->branches->contains('id', $selectedBranch->id)
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon is not valid for the selected branch.',
                    ]);
                }

                if ($subtotal < (float) $coupon->minimum_order_amount) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'Your order does not meet the minimum amount for this coupon.',
                    ]);
                }

                if ($coupon->first_order_only) {
                    $hasPreviousOrder = Order::where(
                        'customer_account_id',
                        $customerAccount->id
                    )
                        ->where('order_status', '!=', 'cancelled')
                        ->exists();

                    if ($hasPreviousOrder) {
                        throw ValidationException::withMessages([
                            'coupon_code' => 'This coupon is only available on your first order.',
                        ]);
                    }
                }

                if ($coupon->usage_limit_per_customer !== null) {
                    $customerUsageCount = CouponUsage::where('coupon_id', $coupon->id)
                        ->where('customer_account_id', $customerAccount->id)
                        ->where('status', 'applied')
                        ->count();

                    if ($customerUsageCount >= $coupon->usage_limit_per_customer) {
                        throw ValidationException::withMessages([
                            'coupon_code' => 'You have already reached the usage limit for this coupon.',
                        ]);
                    }
                }

                $eligibleCents = 0;

                $restrictedProducts = $coupon->products->pluck('id')->all();
                $restrictedCategories = $coupon->categories->pluck('id')->all();

                foreach ($cartItems as $cartItem) {
                    $product = $cartItem->productVariant?->product;

                    if (!$product) {
                        continue;
                    }

                    $productAllowed = empty($restrictedProducts)
                        || in_array($product->id, $restrictedProducts);

                    $categoryAllowed = empty($restrictedCategories)
                        || in_array($product->category_id, $restrictedCategories);

                    if (!$productAllowed || !$categoryAllowed) {
                        continue;
                    }

                    $eligibleCents += (int) round(
                        (float) $cartItem->branchProduct->selling_price *
                        (float) $cartItem->quantity * 100
                    );
                }

                if ($eligibleCents <= 0) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon does not apply to the products in your cart.',
                    ]);
                }

                $discountValue = (float) $coupon->discount_value;

                if ($coupon->discount_type === 'percentage') {
                    $discountCents = (int) round(
                        $eligibleCents * $discountValue / 100
                    );

                    if ($coupon->maximum_discount_amount !== null) {
                        $maximumDiscountCents = (int) round(
                            (float) $coupon->maximum_discount_amount * 100
                        );

                        $discountCents = min(
                            $discountCents,
                            $maximumDiscountCents
                        );
                    }
                } else {
                    $discountCents = (int) round($discountValue * 100);
                }

                $discountCents = max(
                    0,
                    min($discountCents, $eligibleCents, $subtotalCents)
                );
            }

            /*
             * Delivery and pickup calculations.
             */
            $deliveryChargeCents = 0;
            $deliveryAddress = null;
            $deliveryCity = null;
            $deliveryState = null;
            $deliveryPincode = null;

            if ($validated['order_type'] === 'delivery') {
                $deliveryAddress = trim($validated['delivery_address']);
                $deliveryCity = trim($validated['delivery_city']);
                $deliveryState = trim($validated['delivery_state']);
                $deliveryPincode = $validated['delivery_pincode'];

                $deliveryArea = $selectedBranch->deliveryAreas()
                    ->where('pincode', $deliveryPincode)
                    ->where('is_active', true)
                    ->first();

                if (!$deliveryArea) {
                    throw ValidationException::withMessages([
                        'delivery_pincode' => 'Delivery is not available for this pincode.',
                    ]);
                }

                if ($subtotal < (float) $deliveryArea->minimum_order_amount) {
                    throw ValidationException::withMessages([
                        'delivery_pincode' => 'Your order does not meet the minimum order amount for this delivery area.',
                    ]);
                }

                $amountAfterDiscountCents = max(
                    0,
                    $subtotalCents + $taxCents - $discountCents
                );

                if ($amountAfterDiscountCents < 10000) {
                    // Below ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¹100: flat ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¹50 replaces the area charge.
                    $deliveryChargeCents = 5000;
                } else {
                    $deliveryChargeCents = (int) round(
                        (float) $deliveryArea->delivery_charge * 100
                    );
                }
            }

            $grandTotalCents = max(
                0,
                $subtotalCents +
                $taxCents -
                $discountCents +
                $deliveryChargeCents
            );

            $discount = $discountCents / 100;
            $deliveryCharge = $deliveryChargeCents / 100;
            $grandTotal = $grandTotalCents / 100;

            /*
             * Combine optional schedule date and time.
             */
            $scheduledAt = null;

            if (!empty($validated['scheduled_date'])) {
                $scheduledAt = Carbon::parse(
                    $validated['scheduled_date'] . ' ' .
                    ($validated['scheduled_time'] ?? '12:00')
                );
            } elseif (!empty($validated['scheduled_time'])) {
                throw ValidationException::withMessages([
                    'scheduled_time' => 'Please select a scheduled date first.',
                ]);
            }

            /*
             * Generate a unique order number.
             */
            do {
                $orderNumber = 'ORD-' .
                    now()->format('Ymd') . '-' .
                    strtoupper(Str::random(6));
            } while (
                Order::where('order_number', $orderNumber)->exists()
            );

            /*
             * Create order.
             */
            $order = Order::create([
                'company_id' => $company->id,
                'branch_id' => $selectedBranch->id,
                'customer_id' => null,
                'customer_account_id' => $customerAccount->id,
                'order_number' => $orderNumber,
                'customer_name' => $customerAccount->name
                    ?: $customerProfile->name,
                'customer_email' => $customerAccount->email
                    ?: $customerProfile->email,
                'customer_phone' => $customerAccount->phone
                    ?: $customerProfile->phone,
                'order_type' => $validated['order_type'],
                'invoice_type' => 'gst',
                'delivery_address' => $deliveryAddress,
                'delivery_city' => $deliveryCity,
                'delivery_state' => $deliveryState,
                'delivery_pincode' => $deliveryPincode,
                'order_status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $paymentMethod,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax_amount' => $taxAmount,
                'delivery_charge' => $deliveryCharge,
                'grand_total' => $grandTotal,
                'scheduled_at' => $scheduledAt,
                'placed_at' => now(),
                'notes' => null,
            ]);

            /*
             * Create order item snapshots.
             */
            foreach ($itemsToCreate as $itemData) {
                $order->items()->create($itemData);
            }

            /*
             * Deduct finished-goods stock for customer website orders.
             */
            $lowStockAlertService = app(LowStockAlertService::class);

            foreach ($stockItems as $stockItem) {
                $branchProduct = $stockItem['branch_product'];
                $quantity = $stockItem['quantity'];

                $stockBefore = (float) $branchProduct->stock_quantity;
                $stockAfter = round($stockBefore - $quantity, 3);

                if ($stockAfter < 0) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Insufficient stock for ' . $stockItem['product_name'] . '.',
                    ]);
                }

                $branchProduct->stock_quantity = $stockAfter;
                $branchProduct->save();

                StockMovement::create([
                    'branch_product_id' => $branchProduct->id,
                    'movement_type' => 'sale_out',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'notes' => 'Customer website order ' . $orderNumber,
                    'user_id' => null,
                ]);

                $lowStockAlertService->sync($branchProduct);
            }


            /*
             * Create pending payment.
             * No payment is marked as paid at checkout.
             */
            $order->payments()->create([
                'payment_reference' => $orderNumber . '-PAY',
                'payment_method' => $paymentMethod,
                'payment_type' => 'payment',
                'amount' => $grandTotal,
                'payment_status' => 'pending',
                'payment_gateway' => null,
                'notes' => $paymentMethod === 'cod'
                    ? 'Cash on Delivery. Awaiting cash collection.'
                    : 'Online payment selected. Awaiting payment gateway setup and payment verification.',
            ]);

            /*
             * Record initial order status history.
             */
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => null,
                'new_status' => 'pending',
                'updated_by' => null,
                'notes' => 'Customer order placed. Payment is pending.',
            ]);

            /*
             * Record coupon usage only after successful order creation.
             */
            if ($coupon && $discountCents > 0) {
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'order_id' => $order->id,
                    'customer_id' => $customerProfile->id,
                    'customer_account_id' => $customerAccount->id,
                    'applied_by' => null,
                    'discount_amount' => $discount,
                    'status' => 'applied',
                    'used_at' => now(),
                ]);

                $coupon->increment('usage_count');
            }

            /*
             * Convert cart and remove its old items.
             */
            $cart->items()->delete();
            $cart->update([
                'status' => 'converted',
            ]);

            return $order;
        }, 3);

        /*
         * Send admin notification after successful website order creation.
         */
        app(\App\Services\AdminNotificationService::class)->create(
            companyId: (int) $company->id,
            branchId: (int) $selectedBranch->id,
            type: 'new_order',
            title: 'New Website Order',
            message: 'Order ' . $order->order_number . ' has been placed successfully.',
            data: [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
            subject: $order
        );

        /*
         * Redirect after the transaction has committed.
         */
        if ($paymentMethod === 'online') {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with(
                    'success',
                    'Your order ' . $order->order_number . ' has been placed successfully. Complete your online payment below.'
                );
        }

        return redirect()
            ->route('customer.orders.index')
            ->with(
                'success',
                'Your order ' . $order->order_number .
                ' has been placed successfully. Payment is due on delivery.'
            );
    }
}




