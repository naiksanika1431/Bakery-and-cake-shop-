<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\HeldBill;
use App\Models\Order;
use App\Models\PosSetting;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Services\LowStockAlertService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class POSController extends Controller
{
    /**
     * Display POS with inventory belonging to the selected branch.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $company = $user && $user->company_id
            ? Company::whereKey($user->company_id)
                ->where('is_active', true)
                ->first()
            : Company::where('is_active', true)
                ->orderBy('id')
                ->first();

        abort_unless($company, 404, 'No active company found.');

        $isSuperAdmin = $user?->role?->role_code === 'super_admin';

        $branches = collect();
        $branch = null;

        if ($isSuperAdmin) {
            $branches = Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->orderBy('branch_name')
                ->get();

            $requestedBranchId = $request->query('branch_id');

            if ($requestedBranchId) {
                $branch = $branches->firstWhere(
                    'id',
                    (int) $requestedBranchId
                );
            }

            if (!$branch && $user?->branch_id) {
                $branch = $branches->firstWhere(
                    'id',
                    (int) $user->branch_id
                );
            }

            if (!$branch) {
                $branch = $branches->first();
            }
        } else {
            $branch = Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->whereKey($user?->branch_id)
                ->first();
        }

        $catalogPreview = !$branch;

$settings = $branch
    ? PosSetting::firstOrCreate(
        [
            'company_id' => $company->id,
            'branch_id' => $branch->id,
        ]
    )
    : new PosSetting();

        $customers = Customer::where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = Category::where('company_id', $company->id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $products = collect();

        if ($branch) {
            $products = Product::with([
                'category',
                'productVariants.unit',
                'productVariants.branchProducts' => function ($query) use ($branch) {
                    $query->where('branch_id', $branch->id);
                },
            ])
                ->where('company_id', $company->id)
                ->where('product_type', 'finished_good')
                ->where('status', 'active')
                ->whereHas('productVariants.branchProducts', function ($query) use ($branch) {
                    $query->where('branch_id', $branch->id);
                })
                ->orderBy('name')
                ->get();
        }

        return view('admin.pos.index', compact(
            'company',
            'branch',
            'branches',
            'isSuperAdmin',
            'customers',
            'categories',
            'products',
            'catalogPreview',
            'settings'
        ));
    }

    /**
     * Create a new walk-in customer.
     */
    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^[6-9][0-9]{9}$/',
            ],
            'email' => [
                'nullable',
                'string',
                'email:rfc',
                'max:255',
            ],
        ], [
            'name.required' => 'Please enter the customer name.',
            'phone.required' => 'Please enter the customer mobile number.',
            'phone.regex' => 'Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $user = auth()->user();

        $companyId = $user?->company_id
            ?? Company::where('is_active', true)->value('id');

        $company = Company::whereKey($companyId)
            ->where('is_active', true)
            ->first();

        abort_unless(
            $company,
            403,
            'No active company is available to create customers.'
        );

        $customerCode = 'CUS-' . strtoupper(Str::random(8));

        $customer = Customer::create([
            'company_id' => $company->id,
            'customer_code' => $customerCode,
            'name' => trim($validated['name']),
            'phone' => $validated['phone'],
            'email' => !empty($validated['email'])
                ? trim($validated['email'])
                : null,
            'is_active' => true,
        ]);

        app(ActivityLogService::class)->log(
            'created',
            'Customers',
            "Walk-in customer '{$customer->customer_code}' was created through POS.",
            $customer,
            [
                'customer_code' => $customer->customer_code,
                'is_active' => $customer->is_active,
                'source' => 'POS',
            ],
            null,
            (int) $company->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Customer added successfully.',
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
            ],
        ], 201);
    }

    /**
     * Create a POS order, deduct branch stock and record payments.
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'items.*.discount_type' => ['nullable', 'in:percentage,fixed'],
            'items.*.discount_value' => ['nullable', 'numeric', 'min:0'],

            'customer_id' => ['nullable', 'integer'],
            'customer_name' => ['nullable', 'string', 'max:255'],

            'invoice_type' => ['required', 'in:gst,non_gst'],
            'discount_type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],

            'payment_method' => ['required', 'in:cash,upi,card,split,due'],
            'amount_received' => ['nullable', 'numeric', 'min:0'],
            'payment_reference' => ['nullable', 'string', 'max:255'],

            'split_cash_amount' => ['nullable', 'numeric', 'min:0'],
            'split_upi_amount' => ['nullable', 'numeric', 'min:0'],
            'split_card_amount' => ['nullable', 'numeric', 'min:0'],
            'split_upi_reference' => ['nullable', 'string', 'max:255'],
            'split_card_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $user = auth()->user();

        $company = $user && $user->company_id
            ? Company::whereKey($user->company_id)
                ->where('is_active', true)
                ->first()
            : Company::where('is_active', true)
                ->orderBy('id')
                ->first();

        abort_unless(
            $company,
            403,
            'No active company is available for checkout.'
        );

        /*
         * Super Admin must submit the selected branch.
         * Other staff must use their own assigned branch.
         */
        $isSuperAdmin = $user?->role?->role_code === 'super_admin';

        if ($isSuperAdmin) {
            if (empty($validated['branch_id'])) {
                throw ValidationException::withMessages([
                    'branch_id' => 'Please select a branch before checkout.',
                ]);
            }

            $branch = Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->find($validated['branch_id']);
        } else {
            $branch = Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->find($user?->branch_id);
        }

        if (!$branch) {
            throw ValidationException::withMessages([
                'branch_id' => 'No valid active branch is assigned or selected. Please select an active branch.',
            ]);
        }

        $posSettings = PosSetting::firstOrCreate(
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
            ]
        );

        $paymentMethod = $validated['payment_method'];

$paymentMethodSettings = [
    'cash' => 'allow_cash',
    'upi' => 'allow_upi',
    'card' => 'allow_card',
    'due' => 'allow_due_payment',
];

if ($paymentMethod === 'split') {
    if (!$posSettings->allow_split_payment) {
        throw ValidationException::withMessages([
            'payment_method' => 'Split Payment is disabled in POS Settings for this branch.',
        ]);
    }

    $splitMethods = [
        'cash' => 'split_cash_amount',
        'upi' => 'split_upi_amount',
        'card' => 'split_card_amount',
    ];

    foreach ($splitMethods as $method => $amountField) {
        if (
            (float) ($validated[$amountField] ?? 0) > 0 &&
            !$posSettings->{'allow_' . $method}
        ) {
            throw ValidationException::withMessages([
                'payment_method' => ucfirst($method) . ' payment is disabled in POS Settings for this branch.',
            ]);
        }
    }
} elseif (
    isset($paymentMethodSettings[$paymentMethod]) &&
    !$posSettings->{$paymentMethodSettings[$paymentMethod]}
) {
    throw ValidationException::withMessages([
        'payment_method' => ucfirst($paymentMethod) . ' payment is disabled in POS Settings for this branch.',
    ]);
}

        if (
            !$posSettings->allow_bill_discount &&
            (float) ($validated['discount_value'] ?? 0) > 0
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'Bill discount is disabled in POS Settings for this branch.',
            ]);
        }

        if (
            $validated['discount_type'] === 'percentage' &&
            ($validated['discount_value'] ?? 0) > 100
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'Percentage discount cannot exceed 100%.',
            ]);
        }

        if (!$posSettings->allow_item_discount) {
            foreach ($validated['items'] as $requestedItem) {
                if ((float) ($requestedItem['discount_value'] ?? 0) > 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Item discounts are disabled in POS Settings for this branch.',
                    ]);
                }
            }
        }

        $customer = null;

        if (!empty($validated['customer_id'])) {
            $customer = Customer::where('company_id', $company->id)
                ->where('is_active', true)
                ->find($validated['customer_id']);

            if (!$customer) {
                throw ValidationException::withMessages([
                    'customer_id' => 'The selected customer is invalid.',
                ]);
            }
        }

        $variantIds = collect($validated['items'])
            ->pluck('variant_id')
            ->unique()
            ->values();

        $variants = ProductVariant::with('product')
            ->whereIn('id', $variantIds)
            ->whereHas('product', function ($query) use ($company) {
                $query->where('company_id', $company->id)
                    ->where('status', 'active')
                    ->where('product_type', 'finished_good');
            })
            ->get()
            ->keyBy('id');

        if ($variants->count() !== $variantIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more selected finished products are unavailable.',
            ]);
        }

        return DB::transaction(function () use (
            $validated,
            $company,
            $branch,
            $customer,
            $variants,
            $user
        ) {
            $items = [];
            $subtotalCents = 0;

            /*
             * Lock each branch inventory record before calculating
             * the bill. This prevents two POS users selling the
             * same remaining stock simultaneously.
             */
            foreach ($validated['items'] as $requestedItem) {
                $variant = $variants->get($requestedItem['variant_id']);
                $product = $variant->product;
                $quantity = (float) $requestedItem['quantity'];

                $branchProduct = BranchProduct::where(
                    'branch_id',
                    $branch->id
                )
                    ->where('product_variant_id', $variant->id)
                    ->lockForUpdate()
                    ->first();

                if (!$branchProduct) {
                    throw ValidationException::withMessages([
                        'items' => $product->name . ' is not configured for this branch.',
                    ]);
                }

                if (!$branchProduct->is_enabled || !$branchProduct->is_available) {
                    throw ValidationException::withMessages([
                        'items' => $product->name . ' is disabled or unavailable at this branch.',
                    ]);
                }

                $availableStock = (float) $branchProduct->stock_quantity;

                if ($availableStock <= 0 || $availableStock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => $product->name
                            . ' has insufficient stock. Available: '
                            . number_format($availableStock, 3),
                    ]);
                }

                $unitPrice = (float) $branchProduct->selling_price;

                if (!is_finite($unitPrice) || $unitPrice < 0) {
                    throw ValidationException::withMessages([
                        'items' => $product->name . ' has an invalid branch selling price.',
                    ]);
                }

                $grossCents = (int) round($unitPrice * $quantity * 100);

                $itemDiscountType = $requestedItem['discount_type'] ?? 'fixed';
                $itemDiscountValue = (float) ($requestedItem['discount_value'] ?? 0);

                if (!is_finite($itemDiscountValue) || $itemDiscountValue < 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Invalid item discount for ' . $product->name . '.',
                    ]);
                }

                if ($itemDiscountType === 'percentage' && $itemDiscountValue > 100) {
                    throw ValidationException::withMessages([
                        'items' => 'Item discount percentage cannot exceed 100%.',
                    ]);
                }

                $individualDiscountCents = $itemDiscountType === 'percentage'
                    ? (int) round($grossCents * $itemDiscountValue / 100)
                    : (int) round($itemDiscountValue * 100);

                if ($individualDiscountCents > $grossCents) {
                    throw ValidationException::withMessages([
                        'items' => 'Item discount cannot exceed the item total for ' . $product->name . '.',
                    ]);
                }

                $items[] = [
                    'variant' => $variant,
                    'product' => $product,
                    'branch_product' => $branchProduct,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'gross_cents' => $grossCents,
                    'individual_discount_cents' => $individualDiscountCents,
                ];

                $subtotalCents += $grossCents;
            }

            $itemDiscountTotalCents = array_sum(array_column($items, 'individual_discount_cents'));
            $remainingSubtotalCents = $subtotalCents - $itemDiscountTotalCents;

            $billDiscountValue = (float) ($validated['discount_value'] ?? 0);

            $billDiscountCents = $validated['discount_type'] === 'percentage'
                ? (int) round($remainingSubtotalCents * $billDiscountValue / 100)
                : (int) round($billDiscountValue * 100);

            $billDiscountCents = min($billDiscountCents, $remainingSubtotalCents);

            $discountCents = $itemDiscountTotalCents + $billDiscountCents;

            $taxCents = 0;
            $orderItems = [];
            $allocatedBillDiscount = 0;
            $lastIndex = count($items) - 1;

            foreach ($items as $index => $item) {
                $itemRemainingCents = $item['gross_cents'] - $item['individual_discount_cents'];

                if ($index === $lastIndex) {
                    $allocatedItemBillDiscount = $billDiscountCents - $allocatedBillDiscount;
                } else {
                    $allocatedItemBillDiscount = $remainingSubtotalCents > 0
                        ? (int) round(
                            $billDiscountCents * $itemRemainingCents / $remainingSubtotalCents
                        )
                        : 0;

                    $allocatedItemBillDiscount = min(
                        $allocatedItemBillDiscount,
                        $itemRemainingCents,
                        $billDiscountCents - $allocatedBillDiscount
                    );
                }

                $allocatedBillDiscount += $allocatedItemBillDiscount;

                $combinedItemDiscountCents =
                    $item['individual_discount_cents'] + $allocatedItemBillDiscount;

                $taxRate = $validated['invoice_type'] === 'gst'
                    ? (float) $item['product']->gst_rate
                    : 0;

                $taxableCents = $item['gross_cents'] - $combinedItemDiscountCents;
                $itemTaxCents = (int) round($taxableCents * $taxRate / 100);

                $taxCents += $itemTaxCents;

                $productName = $item['product']->name;

                if (!empty($item['variant']->variant_name)) {
                    $productName .= ' - ' . $item['variant']->variant_name;
                }

                $orderItems[] = [
                    'product_id' => $item['product']->id,
                    'product_variant_id' => $item['variant']->id,
                    'product_name' => $productName,
                    'product_sku' => $item['variant']->sku
                        ?: $item['product']->sku,
                    'hsn_code' => $item['product']->hsn_code,
                    'product_image' => $item['product']->image,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount' => $combinedItemDiscountCents / 100,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTaxCents / 100,
                    'line_total' => ($taxableCents + $itemTaxCents) / 100,
                    'is_customized' => false,
                ];
            }

            $grandTotalCents = $subtotalCents - $discountCents + $taxCents;

            $paymentMethod = $validated['payment_method'];
            $totalPaidCents = 0;
            $paymentRows = [];

            $toCents = function ($amount) {
                $amount = (float) ($amount ?? 0);

                if (
                    !is_finite($amount) ||
                    abs($amount * 100 - round($amount * 100)) > 0.000001
                ) {
                    throw ValidationException::withMessages([
                        'payment' => 'Payment amounts must have up to two decimal places.',
                    ]);
                }

                return (int) round($amount * 100);
            };

            if ($paymentMethod === 'cash') {
                $receivedCents = $toCents($validated['amount_received'] ?? 0);

                if ($receivedCents < $grandTotalCents || $receivedCents <= 0) {
                    throw ValidationException::withMessages([
                        'amount_received' => 'Cash received must be at least the bill total.',
                    ]);
                }

                $totalPaidCents = $grandTotalCents;

                $paymentRows[] = [
                    'method' => 'cash',
                    'amount' => $grandTotalCents,
                    'reference' => null,
                    'notes' => 'Cash received: ' . number_format($receivedCents / 100, 2)
                        . '; Change returned: '
                        . number_format(($receivedCents - $grandTotalCents) / 100, 2),
                ];

            } elseif (in_array($paymentMethod, ['upi', 'card'], true)) {
                $receivedCents = $toCents($validated['amount_received'] ?? 0);
                $reference = trim($validated['payment_reference'] ?? '');

                if ($receivedCents !== $grandTotalCents || $receivedCents <= 0) {
                    throw ValidationException::withMessages([
                        'amount_received' => 'Payment amount must exactly match the bill total.',
                    ]);
                }

                if ($reference === '') {
                    throw ValidationException::withMessages([
                        'payment_reference' => 'Transaction reference is required.',
                    ]);
                }

                $totalPaidCents = $grandTotalCents;

                $paymentRows[] = [
                    'method' => $paymentMethod,
                    'amount' => $grandTotalCents,
                    'reference' => $reference,
                    'notes' => 'Manually recorded payment. Gateway verification not performed.',
                ];

            } elseif ($paymentMethod === 'split') {
                $cashCents = $toCents($validated['split_cash_amount'] ?? 0);
                $upiCents = $toCents($validated['split_upi_amount'] ?? 0);
                $cardCents = $toCents($validated['split_card_amount'] ?? 0);

                if ($cashCents + $upiCents + $cardCents !== $grandTotalCents) {
                    throw ValidationException::withMessages([
                        'payment' => 'Split payment amounts must exactly equal the bill total.',
                    ]);
                }

                $upiReference = trim($validated['split_upi_reference'] ?? '');
                $cardReference = trim($validated['split_card_reference'] ?? '');

                if ($upiCents > 0 && $upiReference === '') {
                    throw ValidationException::withMessages([
                        'split_upi_reference' => 'UPI transaction reference is required.',
                    ]);
                }

                if ($cardCents > 0 && $cardReference === '') {
                    throw ValidationException::withMessages([
                        'split_card_reference' => 'Card transaction reference is required.',
                    ]);
                }

                foreach ([
                    ['method' => 'cash', 'amount' => $cashCents, 'reference' => null],
                    ['method' => 'upi', 'amount' => $upiCents, 'reference' => $upiReference],
                    ['method' => 'card', 'amount' => $cardCents, 'reference' => $cardReference],
                ] as $splitPayment) {
                    if ($splitPayment['amount'] > 0) {
                        $paymentRows[] = [
                            'method' => $splitPayment['method'],
                            'amount' => $splitPayment['amount'],
                            'reference' => $splitPayment['reference'],
                            'notes' => 'Manually recorded split payment. Gateway verification not performed.',
                        ];
                    }
                }

                $totalPaidCents = $grandTotalCents;
            }

            $paymentStatus = $totalPaidCents >= $grandTotalCents
                ? 'paid'
                : ($totalPaidCents > 0 ? 'partial' : 'pending');

            do {
                $orderNumber = 'POS-' . now()->format('Ymd')
                    . '-' . strtoupper(Str::random(6));
            } while (Order::where('order_number', $orderNumber)->exists());

            $invoicePrefix = trim((string) $branch->invoice_prefix);

            if ($invoicePrefix === '') {
                throw ValidationException::withMessages([
                    'invoice' => 'Please configure the invoice prefix for this branch.',
                ]);
            }

            $currentDate = now();
            $financialYearStart = $currentDate->month >= 4
                ? $currentDate->year
                : $currentDate->year - 1;

            $financialYear = sprintf(
                '%d-%02d',
                $financialYearStart,
                ($financialYearStart + 1) % 100
            );

            DB::table('branch_invoice_sequences')->insertOrIgnore([
                'branch_id' => $branch->id,
                'financial_year' => $financialYear,
                'last_number' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $sequence = DB::table('branch_invoice_sequences')
                ->where('branch_id', $branch->id)
                ->where('financial_year', $financialYear)
                ->lockForUpdate()
                ->first();

            if (!$sequence) {
                throw new \RuntimeException('Unable to generate invoice sequence.');
            }

            $nextInvoiceNumber = (int) $sequence->last_number + 1;

            DB::table('branch_invoice_sequences')
                ->where('id', $sequence->id)
                ->update([
                    'last_number' => $nextInvoiceNumber,
                    'updated_at' => now(),
                ]);

            $invoiceNumber = $invoicePrefix . '/'
                . $financialYear . '/'
                . str_pad((string) $nextInvoiceNumber, 5, '0', STR_PAD_LEFT);

            $order = Order::create([
    'company_id' => $company->id,
    'branch_id' => $branch->id,
    'invoice_number' => $invoiceNumber,
    'customer_id' => $customer?->id,
    'order_number' => $orderNumber,

    'customer_name' => $customer?->name
        ?: trim($validated['customer_name'] ?? '')
        ?: 'Walk-in Customer',
    'customer_email' => $customer?->email,
    'customer_phone' => $customer?->phone,

    // Seller invoice snapshot
    'seller_name' => $branch->branch_name,
    'seller_gstin' => $branch->gstin,
    'seller_address' => $branch->address,
    'seller_city' => $branch->city,
    'seller_state' => $branch->state,
    'seller_pincode' => $branch->pincode,
    'seller_state_code' => $branch->gst_state_code,

    // Buyer invoice snapshot
    'buyer_gstin' => $customer?->gst_number,
    'buyer_address' => $customer?->address,
    'buyer_city' => $customer?->city,
    'buyer_state' => $customer?->state,
    'buyer_pincode' => $customer?->pincode,

    // Place of supply requires verified state-code information
    'place_of_supply' => null,
    'place_of_supply_state_code' => null,
    'gst_supply_type' => null,

    'order_type' => 'pos',
    'invoice_type' => $validated['invoice_type'],
    'order_status' => 'completed',
    'payment_status' => $paymentStatus,
    'payment_method' => $paymentMethod,
    'subtotal' => $subtotalCents / 100,
    'discount' => $discountCents / 100,
    'tax_amount' => $taxCents / 100,
    'delivery_charge' => 0,
    'grand_total' => $grandTotalCents / 100,
    'placed_at' => now(),
    'notes' => $paymentMethod === 'due'
        ? 'Unpaid POS sale. Amount recorded as Due / Credit.'
        : null,
]);

            foreach ($orderItems as $orderItem) {
                $order->items()->create($orderItem);
            }

            foreach ($paymentRows as $paymentRow) {
                $order->payments()->create([
                    'payment_method' => $paymentRow['method'],
                    'payment_type' => 'payment',
                    'amount' => $paymentRow['amount'] / 100,
                    'payment_reference' => $paymentRow['reference'],
                    'payment_status' => 'paid',
                    'notes' => $paymentRow['notes'],
                    'paid_at' => now(),
                ]);
            }

            /*
             * Deduct stock only after the order and its items have
             * been created successfully. Everything remains inside
             * the same transaction.
             */
            $lowStockAlertService = app(LowStockAlertService::class);

            foreach ($items as $item) {
                /** @var BranchProduct $branchProduct */
                $branchProduct = $item['branch_product'];

                $stockBefore = (float) $branchProduct->stock_quantity;
                $stockAfter = round($stockBefore - $item['quantity'], 3);

                $branchProduct->stock_quantity = $stockAfter;
                $branchProduct->save();

                StockMovement::create([
                    'branch_product_id' => $branchProduct->id,
                    'movement_type' => 'sale_out',
                    'quantity' => $item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'notes' => 'POS sale ' . $orderNumber,
                    'user_id' => $user?->id,
                ]);

                $lowStockAlertService->sync($branchProduct);
            }

            app(ActivityLogService::class)->log(
                'created',
                'POS',
                "POS sale '{$order->order_number}' was completed successfully.",
                $order,
                [
                    'order_number' => $order->order_number,
                    'order_type' => $order->order_type,
                    'payment_status' => $order->payment_status,
                    'payment_method' => $order->payment_method,
                    'item_count' => count($items),
                    'invoice_type' => $order->invoice_type,
                ],
                (int) $branch->id,
                (int) $company->id
            );

            return response()->json([
                'success' => true,
                'message' => 'POS sale completed successfully.',
                'invoice_url' => route('admin.pos.invoice', $order->id),
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'subtotal' => $order->subtotal,
                    'discount' => $order->discount,
                    'tax_amount' => $order->tax_amount,
                    'grand_total' => $order->grand_total,
                    'payment_status' => $order->payment_status,
                    'amount_paid' => $totalPaidCents / 100,
                    'amount_due' => ($grandTotalCents - $totalPaidCents) / 100,
                ],
            ], 201);
        }, 3);
    }

    /**
     * Display a POS invoice.
     */
    public function invoice($orderId)
    {
        $user = auth()->user();

        $company = $user && $user->company_id
            ? Company::whereKey($user->company_id)
                ->where('is_active', true)
                ->first()
            : Company::where('is_active', true)
                ->orderBy('id')
                ->first();

        abort_unless($company, 404, 'No active company found.');

        $query = Order::with([
            'company',
            'items',
            'payments',
            'customer',
            'branch',
        ])
            ->where('company_id', $company->id)
            ->where('order_type', 'pos');

        $isSuperAdmin = $user?->role?->role_code === 'super_admin';

        if (!$isSuperAdmin) {
            $query->where('branch_id', $user?->branch_id);
        }

        $order = $query->findOrFail($orderId);

        $settings = PosSetting::firstOrCreate(
    [
        'company_id' => $order->company_id,
        'branch_id' => $order->branch_id,
    ],
    [
        'default_invoice_type' => 'non_gst',
    ]
);

return view('admin.pos.invoice', compact('order', 'settings'));
    }

    public function newBill()
    {
        return view('admin.pos.new-bill');
    }

    public function sales(Request $request)
{
    [$company, $branch, $user] = $this->heldBillContext($request);

        $posSettings = PosSetting::firstOrCreate(
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
            ]
        );

        if (
            !$posSettings->allow_bill_discount &&
            (float) ($validated['discount_value'] ?? 0) > 0
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'Bill discount is disabled in POS Settings for this branch.',
            ]);
        }

        if (!$posSettings->allow_item_discount) {
            foreach ($validated['items'] as $requestedItem) {
                if ((float) ($requestedItem['discount_value'] ?? 0) > 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Item discounts are disabled in POS Settings for this branch.',
                    ]);
                }
            }
        }

    $query = Order::with(['items', 'payments'])
        ->where('company_id', $company->id)
        ->where('branch_id', $branch->id)
        ->where('order_type', 'pos');

    // Search invoice, order number and customer.
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('invoice_number', 'like', "%{$search}%")
                ->orWhere('order_number', 'like', "%{$search}%")
                ->orWhere('customer_name', 'like', "%{$search}%")
                ->orWhere('customer_phone', 'like', "%{$search}%");
        });
    }

    // Filter by payment status.
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    // Filter by date range.
    if ($request->filled('from_date')) {
        $query->whereDate('placed_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('placed_at', '<=', $request->to_date);
    }

    $sales = $query
        ->latest('placed_at')
        ->paginate(15)
        ->withQueryString();

    return view('admin.pos.sales', compact(
        'sales',
        'company',
        'branch'
    ));
}

    /**
     * Resolve the active company and authorized POS branch.
     */
    private function heldBillContext(Request $request): array
    {
        $user = auth()->user();

        abort_unless($user, 403);

        $company = $user->company_id
            ? Company::whereKey($user->company_id)
                ->where('is_active', true)
                ->first()
            : Company::where('is_active', true)
                ->orderBy('id')
                ->first();

        abort_unless($company, 403, 'No active company found.');

        $isSuperAdmin = $user->role?->role_code === 'super_admin';

        if ($isSuperAdmin) {
            $branchId = $request->input('branch_id')
                ?: $request->query('branch_id')
                ?: $user->branch_id;

            $branchQuery = Branch::where('company_id', $company->id)
                ->where('is_active', true);

            $branch = $branchId
                ? $branchQuery->whereKey($branchId)->first()
                : $branchQuery->orderBy('branch_name')->first();
        } else {
            $branch = Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->whereKey($user->branch_id)
                ->first();
        }

        abort_unless($branch, 403, 'No valid active branch is available.');

        return [$company, $branch, $user];
    }

    /**
     * Display only the logged-in staff member's held bills.
     */
    public function heldBills(Request $request)
    {
        [$company, $branch, $user] = $this->heldBillContext($request);

        $heldBills = HeldBill::with('user')
            ->where('company_id', $company->id)
            ->where('branch_id', $branch->id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('admin.pos.held-bills', compact(
            'heldBills',
            'company',
            'branch'
        ));
    }

    /**
     * Save a POS cart without creating an order or deducting stock.
     */
    public function storeHeldBill(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'items.*.discount_type' => ['nullable', 'in:percentage,fixed'],
            'items.*.discount_value' => ['nullable', 'numeric', 'min:0'],

            'customer_id' => ['nullable', 'integer'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:255'],

            'invoice_type' => ['required', 'in:gst,non_gst'],
            'discount_type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        [$company, $branch, $user] = $this->heldBillContext($request);


        if (
            $validated['discount_type'] === 'percentage' &&
            ($validated['discount_value'] ?? 0) > 100
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'Percentage discount cannot exceed 100%.',
            ]);
        }

        $variantIds = collect($validated['items'])
            ->pluck('variant_id')
            ->unique();

        $validVariantCount = ProductVariant::whereIn('id', $variantIds)
            ->whereHas('product', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->count();

        if ($validVariantCount !== $variantIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more selected products are invalid.',
            ]);
        }

        if (!empty($validated['customer_id'])) {
            $customerExists = Customer::where('company_id', $company->id)
                ->where('is_active', true)
                ->whereKey($validated['customer_id'])
                ->exists();

            if (!$customerExists) {
                throw ValidationException::withMessages([
                    'customer_id' => 'The selected customer is invalid.',
                ]);
            }
        }

        $heldBill = HeldBill::create([
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'user_id' => $user->id,
            'customer_id' => $validated['customer_id'] ?? null,
            'customer_name' => $validated['customer_name'] ?? null,
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_email' => $validated['customer_email'] ?? null,
            'invoice_type' => $validated['invoice_type'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'] ?? 0,
            'items' => $validated['items'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bill held successfully.',
            'held_bill_id' => $heldBill->id,
        ], 201);
    }

    /**
     * Retrieve a held bill belonging to the logged-in creator.
     */
    public function resumeHeldBill(Request $request, HeldBill $heldBill)
    {
        [$company, $branch, $user] = $this->heldBillContext($request);

        abort_unless(
            $heldBill->company_id === $company->id &&
            $heldBill->branch_id === $branch->id &&
            $heldBill->user_id === $user->id,
            404
        );

        return response()->json([
            'success' => true,
            'held_bill' => [
                'id' => $heldBill->id,
                'items' => $heldBill->items,
                'customer_id' => $heldBill->customer_id,
                'customer_name' => $heldBill->customer_name,
                'customer_phone' => $heldBill->customer_phone,
                'customer_email' => $heldBill->customer_email,
                'invoice_type' => $heldBill->invoice_type,
                'discount_type' => $heldBill->discount_type,
                'discount_value' => (float) $heldBill->discount_value,
            ],
        ]);
    }

    /**
     * Delete only the logged-in creator's held bill.
     */
    public function deleteHeldBill(Request $request, HeldBill $heldBill)
    {
        [$company, $branch, $user] = $this->heldBillContext($request);

        abort_unless(
            $heldBill->company_id === $company->id &&
            $heldBill->branch_id === $branch->id &&
            $heldBill->user_id === $user->id,
            404
        );

        $heldBill->delete();

        return response()->json([
            'success' => true,
            'message' => 'Held bill deleted successfully.',
        ]);
    }

    public function settings(Request $request)
    {
        [$company, $branch, $user] = $this->heldBillContext($request);

        $settings = PosSetting::firstOrCreate(
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
            ],
            [
                'default_invoice_type' => 'non_gst',
            ]
        );

        return view('admin.pos.settings', compact(
            'company',
            'branch',
            'settings'
        ));
    }

    public function updateSettings(Request $request)
    {
        [$company, $branch, $user] = $this->heldBillContext($request);

        $validated = $request->validate([
            'default_invoice_type' => ['required', 'in:gst,non_gst'],
            'allow_cash' => ['nullable', 'boolean'],
            'allow_upi' => ['nullable', 'boolean'],
            'allow_card' => ['nullable', 'boolean'],
            'allow_split_payment' => ['nullable', 'boolean'],
            'allow_due_payment' => ['nullable', 'boolean'],
            'show_customer_details' => ['nullable', 'boolean'],
            'show_gst_breakdown' => ['nullable', 'boolean'],
            'receipt_footer' => ['nullable', 'string', 'max:1000'],
            'confirm_before_checkout' => ['nullable', 'boolean'],
            'auto_print_invoice' => ['nullable', 'boolean'],
            'allow_item_discount' => ['nullable', 'boolean'],
            'allow_bill_discount' => ['nullable', 'boolean'],
        ]);

        $booleanFields = [
            'allow_cash',
            'allow_upi',
            'allow_card',
            'allow_split_payment',
            'allow_due_payment',
            'show_customer_details',
            'show_gst_breakdown',
            'confirm_before_checkout',
            'auto_print_invoice',
            'allow_item_discount',
            'allow_bill_discount',
        ];

        foreach ($booleanFields as $field) {
            $validated[$field] = $request->boolean($field);
        }

        PosSetting::updateOrCreate(
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
            ],
            $validated
        );

        return redirect()
            ->route('admin.pos.settings', ['branch_id' => $branch->id])
            ->with('success', 'POS billing settings saved successfully.');
    }
}


