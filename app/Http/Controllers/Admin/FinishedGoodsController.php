<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Company;
use App\Models\StockMovement;
use App\Services\ActivityLogService;
use App\Services\LowStockAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinishedGoodsController extends Controller
{
    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function allowedBranchIds($user, Company $company)
    {
        abort_unless($user, 403);

        if ($user->role?->role_code === 'super_admin') {
            return Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->pluck('id');
        }

        abort_unless($user->branch_id, 403);

        return Branch::where('company_id', $company->id)
            ->where('id', $user->branch_id)
            ->where('is_active', true)
            ->pluck('id');
    }

    private function finishedGoodsQuery($branchIds, Company $company)
    {
        return BranchProduct::whereIn('branch_id', $branchIds)
            ->whereHas('branch', function ($query) use ($company) {
                $query->where('company_id', $company->id)
                    ->where('is_active', true);
            })
            ->whereHas('productVariant.product', function ($query) use ($company) {
                $query->where('company_id', $company->id)
                    ->where('product_type', 'finished_good');
            });
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user, 403);

        $company = $this->activeCompany();
        $branchIds = $this->allowedBranchIds($user, $company);

        $baseQuery = $this->finishedGoodsQuery($branchIds, $company)
            ->with([
                'branch',
                'productVariant.product.category',
                'productVariant.unit',
            ]);

        $totalProducts = (clone $baseQuery)->count();
        $totalStock = (clone $baseQuery)->sum('stock_quantity');

        $stockQuery = clone $baseQuery;

        if ($request->filled('branch_product_id')) {
            $stockQuery->whereKey((int) $request->branch_product_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $stockQuery->whereHas('productVariant', function ($query) use ($search) {
                $query->where('sku', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->status === 'in_stock') {
            $stockQuery->where('stock_quantity', '>', 0)
                ->whereRaw('stock_quantity > min_stock');
        } elseif ($request->status === 'low_stock') {
            $stockQuery->where('stock_quantity', '>', 0)
                ->whereRaw('stock_quantity <= min_stock');
        } elseif ($request->status === 'out_of_stock') {
            $stockQuery->where('stock_quantity', '<=', 0);
        }

        $stockItems = $stockQuery
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        $canManageStock = $user->hasPermission('inventory.manage');

        return view('admin.stock.finished-goods', compact(
            'stockItems',
            'totalProducts',
            'totalStock',
            'canManageStock'
        ));
    }

    public function saveStock(
        Request $request,
        LowStockAlertService $lowStockAlertService
    ) {
        $user = auth()->user();

        abort_unless($user, 403);
        abort_unless($user->hasPermission('inventory.manage'), 403);

        $validated = $request->validate([
            'branch_product_id' => ['required', 'integer'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ]);

        $company = $this->activeCompany();
        $branchIds = $this->allowedBranchIds($user, $company);

        DB::transaction(function () use (
            $validated,
            $user,
            $branchIds,
            $company,
            $lowStockAlertService
        ) {
            $branchProduct = $this->finishedGoodsQuery($branchIds, $company)
                ->whereKey($validated['branch_product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $before = (float) $branchProduct->stock_quantity;
            $addedQuantity = (float) $validated['quantity'];
            $after = round($before + $addedQuantity, 3);

            $branchProduct->stock_quantity = $after;
            $branchProduct->min_stock = $validated['min_stock'];
            $branchProduct->save();

            StockMovement::create([
                'branch_product_id' => $branchProduct->id,
                'movement_type' => 'adjustment_in',
                'quantity' => $addedQuantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => 'finished_goods_stock',
                'reference_id' => $branchProduct->id,
                'notes' => 'Stock added directly from Finished Goods page.',
                'user_id' => $user->id,
            ]);

            $product = $branchProduct->productVariant?->product;
            $variant = $branchProduct->productVariant;

            app(ActivityLogService::class)->log(
                'inventory_adjusted',
                'Inventory',
                "Finished goods stock increased for " .
                    ($product?->name ?? 'Unknown product') . " - " .
                    ($variant?->variant_name ?? 'Unknown variant') . ".",
                $branchProduct,
                [
                    'product_name' => $product?->name,
                    'variant_name' => $variant?->variant_name,
                    'previous_stock' => $before,
                    'added_quantity' => $addedQuantity,
                    'new_stock' => $after,
                    'min_stock' => (float) $branchProduct->min_stock,
                ],
                (int) $branchProduct->branch_id,
                (int) $company->id
            );

            $lowStockAlertService->sync($branchProduct);
        });

        return redirect()
            ->route('admin.stock.finished-goods')
            ->with('success', 'Stock and minimum stock updated successfully.');
    }
}
