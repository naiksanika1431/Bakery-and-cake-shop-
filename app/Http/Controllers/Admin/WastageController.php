<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Company;
use App\Models\StockMovement;
use App\Models\WastageRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class WastageController extends Controller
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

    private function inventoryQuery($branchIds, Company $company)
    {
        return BranchProduct::whereIn('branch_id', $branchIds)
            ->whereHas('branch', function ($query) use ($company) {
                $query->where('company_id', $company->id)
                    ->where('is_active', true);
            })
            ->whereHas('productVariant.product', function ($query) use ($company) {
                $query->where('company_id', $company->id)
                    ->whereIn('product_type', ['raw_material', 'finished_good']);
            });
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user, 403);
        abort_unless(
            $user->hasPermission('inventory.view')
                || $user->hasPermission('inventory.manage'),
            403
        );

        $company = $this->activeCompany();
        $branchIds = $this->allowedBranchIds($user, $company);

        $isSuperAdmin = $user->role?->role_code === 'super_admin';

        $branches = Branch::whereIn('id', $branchIds)
            ->where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        $selectedBranch = $request->filled('branch_id')
            ? (int) $request->branch_id
            : null;

        if ($selectedBranch && !$branchIds->contains($selectedBranch)) {
            abort(403);
        }

        $baseQuery = WastageRecord::with([
            'branch',
            'productVariant.product',
            'productVariant.unit',
            'recordedBy',
            'branchProduct',
        ])
            ->where('company_id', $company->id)
            ->whereIn('branch_id', $branchIds);

        $totalEntries = (clone $baseQuery)->count();
        $totalQuantity = (clone $baseQuery)->sum('quantity');
        $totalWasteCost = (clone $baseQuery)->sum('total_cost');

        $monthlyWasteCost = (clone $baseQuery)
            ->whereMonth('wastage_date', now()->month)
            ->whereYear('wastage_date', now()->year)
            ->sum('total_cost');

        $recordsQuery = clone $baseQuery;

        if ($selectedBranch) {
            $recordsQuery->where('branch_id', $selectedBranch);
        }

        if ($request->filled('product_type')) {
            $recordsQuery->where('product_type', $request->product_type);
        }

        if ($request->filled('reason')) {
            $recordsQuery->where('reason', $request->reason);
        }

        if ($request->filled('date_from')) {
            $recordsQuery->whereDate('wastage_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $recordsQuery->whereDate('wastage_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $recordsQuery->where(function ($query) use ($search) {
                $query->whereHas('productVariant.product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('productVariant', function ($variantQuery) use ($search) {
                    $variantQuery->where('sku', 'like', "%{$search}%")
                        ->orWhere('variant_name', 'like', "%{$search}%");
                });
            });
        }

        $records = $recordsQuery
            ->latest('wastage_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $reasonSummary = (clone $baseQuery)
            ->select('reason')
            ->selectRaw('COUNT(*) as total_entries')
            ->selectRaw('SUM(total_cost) as total_cost')
            ->groupBy('reason')
            ->orderByDesc('total_cost')
            ->get();

        $inventoryItems = $this->inventoryQuery($branchIds, $company)
            ->when($selectedBranch, function ($query) use ($selectedBranch) {
                $query->where('branch_id', $selectedBranch);
            })
            ->where('is_enabled', true)
            ->with([
                'branch',
                'productVariant.product',
                'productVariant.unit',
            ])
            ->orderBy('branch_id')
            ->get();

        $canManageWastage = $user->hasPermission('inventory.manage');

        return view('admin.stock.wastage.index', compact(
            'branches',
            'selectedBranch',
            'isSuperAdmin',
            'inventoryItems',
            'records',
            'totalEntries',
            'totalQuantity',
            'totalWasteCost',
            'monthlyWasteCost',
            'reasonSummary',
            'canManageWastage'
        ));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        abort_unless($user, 403);
        abort_unless($user->hasPermission('inventory.manage'), 403);

        $isSuperAdmin = $user->role?->role_code === 'super_admin';

        $validated = $request->validate([
            'branch_id' => [
                $isSuperAdmin ? 'required' : 'nullable',
                'integer',
            ],
            'branch_product_id' => ['required', 'integer'],
            'product_type' => ['required', 'in:raw_material,finished_good'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'reason' => [
                'required',
                'in:expired,damaged,spoiled,production_waste,unsold,other',
            ],
            'wastage_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $company = $this->activeCompany();
        $branchIds = $this->allowedBranchIds($user, $company);

        $targetBranchId = $isSuperAdmin
            ? (int) $validated['branch_id']
            : (int) $user->branch_id;

        abort_unless($branchIds->contains($targetBranchId), 403);

        $quantity = round((float) $validated['quantity'], 3);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('wastage', 'public')
            : null;

        try {
            DB::transaction(function () use (
                $validated,
                $user,
                $company,
                $branchIds,
                $targetBranchId,
                $quantity,
                $photoPath
            ) {
                $branchProduct = $this->inventoryQuery($branchIds, $company)
                    ->where('branch_id', $targetBranchId)
                    ->whereKey($validated['branch_product_id'])
                    ->where('is_enabled', true)
                    ->lockForUpdate()
                    ->with(['productVariant.product'])
                    ->firstOrFail();

                $product = $branchProduct->productVariant->product;

                if ($product->product_type !== $validated['product_type']) {
                    throw ValidationException::withMessages([
                        'branch_product_id' => 'The selected product does not match the chosen product type.',
                    ]);
                }

                $before = round((float) $branchProduct->stock_quantity, 3);

                if ($quantity > $before) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Insufficient stock. Available stock is '
                            . number_format($before, 3) . '.',
                    ]);
                }

                $after = round($before - $quantity, 3);

                $unitCost = (float) $branchProduct->productVariant->cost_price;
                $totalCost = round($quantity * $unitCost, 2);

                $wastageRecord = WastageRecord::create([
                    'company_id' => $company->id,
                    'branch_id' => $targetBranchId,
                    'branch_product_id' => $branchProduct->id,
                    'product_variant_id' => $branchProduct->product_variant_id,
                    'product_type' => $product->product_type,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'total_cost' => $totalCost,
                    'reason' => $validated['reason'],
                    'wastage_date' => $validated['wastage_date'],
                    'notes' => $validated['notes'] ?? null,
                    'photo_path' => $photoPath,
                    'recorded_by' => $user->id,
                ]);

                $branchProduct->stock_quantity = $after;
                $branchProduct->save();

                $movementNotes = 'Wastage reason: ' . $validated['reason'];

                if (!empty($validated['notes'])) {
                    $movementNotes .= ' | ' . $validated['notes'];
                }

                StockMovement::create([
                    'branch_product_id' => $branchProduct->id,
                    'movement_type' => 'wastage',
                    'quantity' => $quantity,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference_type' => 'wastage',
                    'reference_id' => $wastageRecord->id,
                    'notes' => $movementNotes,
                    'user_id' => $user->id,
                ]);
            });
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.stock.wastage')
            ->with('success', 'Wastage recorded and stock deducted successfully.');
    }

    public function show(WastageRecord $wastage)
    {
        $user = auth()->user();

        abort_unless($user, 403);
        abort_unless(
            $user->hasPermission('inventory.view')
                || $user->hasPermission('inventory.manage'),
            403
        );

        $company = $this->activeCompany();
        $branchIds = $this->allowedBranchIds($user, $company);

        $wastage = WastageRecord::with([
            'branch',
            'branchProduct',
            'productVariant.product',
            'productVariant.unit',
            'recordedBy',
        ])
            ->where('company_id', $company->id)
            ->whereIn('branch_id', $branchIds)
            ->whereKey($wastage->id)
            ->firstOrFail();

        return view('admin.stock.wastage.show', compact('wastage'));
    }
}