<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Company;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    /**
     * Display the logged-in customer's cart for the selected branch.
     */
    public function index()
    {
        $company = $this->activeCompany();
        $selectedBranch = $this->selectedBranch($company);
        $cart = null;

        if ($selectedBranch) {
            $cart = Cart::with([
                'items.productVariant.product',
                'items.productVariant.unit',
                'items.branchProduct',
            ])
                ->where('company_id', $company->id)
                ->where('customer_account_id', auth('customer')->id())
                ->where('branch_id', $selectedBranch->id)
                ->where('status', 'active')
                ->first();
        }

        $subtotalCents = 0;
        $taxCents = 0;
        $cartLineTotals = [];

        if ($cart) {
            foreach ($cart->items as $item) {
                $grossCents = (int) round(
                    (float) $item->unit_price * (float) $item->quantity * 100
                );

                $taxRate = (float) ($item->productVariant?->product?->gst_rate ?? 0);

                $itemTaxCents = (int) round($grossCents * $taxRate / 100);

                $subtotalCents += $grossCents;
                $taxCents += $itemTaxCents;

                $cartLineTotals[$item->id] = [
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTaxCents / 100,
                    'line_total' => ($grossCents + $itemTaxCents) / 100,
                ];
            }
        }

        $subtotal = $subtotalCents / 100;
        $taxAmount = $taxCents / 100;
        $grandTotal = ($subtotalCents + $taxCents) / 100;

        $cartItemCount = $cart
            ? $cart->items->count()
            : 0;

        return view('customer.cart.index', compact(
            'company',
            'selectedBranch',
            'cart',
            'subtotal',
            'taxAmount',
            'grandTotal',
            'cartLineTotals',
            'cartItemCount'
        ));
    }

    /**
     * Add a branch-specific product to the customer's cart.
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_variant_id' => ['required', 'integer'],
            'branch_product_id' => ['required', 'integer'],
            'quantity' => [
                'nullable',
                'numeric',
                'decimal:0,3',
                'min:0.001',
                'max:99',
            ],
        ]);

        $company = $this->activeCompany();
        $branch = $this->selectedBranch($company);

        if (!$branch) {
            return redirect()
                ->route('customer.products')
                ->with('error', 'Please select an active branch before adding products.');
        }

        $quantity = (float) ($validated['quantity'] ?? 1);

        DB::transaction(function () use (
            $validated,
            $company,
            $branch,
            $quantity
        ) {
            $variant = ProductVariant::with([
                'product.category',
            ])
                ->whereKey($validated['product_variant_id'])
                ->first();

            if (
                !$variant ||
                !$variant->product ||
                $variant->product->company_id != $company->id ||
                $variant->product->status !== 'active' ||
                $variant->product->product_type !== 'finished_good' ||
                !$variant->product->category ||
                $variant->product->category->status !== 'active'
            ) {
                throw ValidationException::withMessages([
                    'product' => 'This product is no longer available.',
                ]);
            }

            $branchProduct = BranchProduct::whereKey(
                $validated['branch_product_id']
            )
                ->where('product_variant_id', $variant->id)
                ->where('branch_id', $branch->id)
                ->lockForUpdate()
                ->first();

            if (
                !$branchProduct ||
                !$branchProduct->is_enabled ||
                !$branchProduct->is_available ||
                !$branchProduct->online_available
            ) {
                throw ValidationException::withMessages([
                    'product' => 'This product is not available for online ordering at the selected branch.',
                ]);
            }

            $cart = Cart::where('company_id', $company->id)
                ->where('customer_account_id', auth('customer')->id())
                ->where('branch_id', $branch->id)
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                $cart = Cart::create([
                    'company_id' => $company->id,
                    'customer_account_id' => auth('customer')->id(),
                    'branch_id' => $branch->id,
                    'status' => 'active',
                ]);
            } elseif ($cart->status !== 'active') {
                $cart->update([
                    'status' => 'active',
                ]);
            }

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('branch_product_id', $branchProduct->id)
                ->lockForUpdate()
                ->first();

            $newQuantity = round(
                $quantity + (float) ($cartItem?->quantity ?? 0),
                3
            );

            if ((float) $branchProduct->stock_quantity < $newQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The requested quantity is currently unavailable.',
                ]);
            }

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => number_format($newQuantity, 3, '.', ''),
                    'unit_price' => $branchProduct->selling_price,
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_variant_id' => $variant->id,
                    'branch_product_id' => $branchProduct->id,
                    'quantity' => number_format($quantity, 3, '.', ''),
                    'unit_price' => $branchProduct->selling_price,
                ]);
            }
        });

        return redirect()
            ->back()
            ->with('success', 'Product added to your shopping cart.');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0.001',
                'max:99',
            ],
        ]);

        $company = $this->activeCompany();
        $branch = $this->selectedBranch($company);

        if (!$branch) {
            return redirect()
                ->route('customer.products')
                ->with('error', 'Please select a branch first.');
        }

        DB::transaction(function () use (
            $id,
            $validated,
            $company,
            $branch
        ) {
            $cart = Cart::where('company_id', $company->id)
                ->where('customer_account_id', auth('customer')->id())
                ->where('branch_id', $branch->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->whereKey($id)
                ->firstOrFail();

            $branchProduct = BranchProduct::whereKey(
                $cartItem->branch_product_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $branchProduct->branch_id != $branch->id ||
                !$branchProduct->is_enabled ||
                !$branchProduct->is_available ||
                !$branchProduct->online_available
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'This product is no longer available at the selected branch.',
                ]);
            }

            $quantity = round((float) $validated['quantity'], 3);

            if ((float) $branchProduct->stock_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The requested quantity is currently unavailable.',
                ]);
            }

            $cartItem->update([
                'quantity' => number_format($quantity, 3, '.', ''),
                'unit_price' => $branchProduct->selling_price,
            ]);
        });

        return redirect()
            ->route('customer.cart.index')
            ->with('success', 'Cart quantity updated successfully.');
    }

    /**
     * Remove an item from the customer's selected-branch cart.
     */
    public function remove($id)
    {
        $company = $this->activeCompany();
        $branch = $this->selectedBranch($company);

        if (!$branch) {
            return redirect()
                ->route('customer.products')
                ->with('error', 'Please select a branch first.');
        }

        $cart = Cart::where('company_id', $company->id)
            ->where('customer_account_id', auth('customer')->id())
            ->where('branch_id', $branch->id)
            ->where('status', 'active')
            ->firstOrFail();

        $cart->items()
            ->whereKey($id)
            ->firstOrFail()
            ->delete();

        return redirect()
            ->route('customer.cart.index')
            ->with('success', 'Product removed from your cart.');
    }

    /**
     * Get the active DELIGHT company.
     */
    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    /**
     * Get the active branch selected by the customer.
     */
    private function selectedBranch(Company $company): ?Branch
    {
        $branchId = session('customer_branch_id');

        if (!$branchId) {
            return null;
        }

        return Branch::where('company_id', $company->id)
            ->where('is_active', true)
            ->find($branchId);
    }
}



