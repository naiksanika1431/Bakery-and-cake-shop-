<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Company;
use App\Models\Coupon;
use App\Models\Product;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CouponController extends Controller
{
    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function couponQuery(Company $company)
    {
        return Coupon::where('company_id', $company->id);
    }

    public function index(Request $request)
    {
        $company = $this->activeCompany();

        $coupons = $this->couponQuery($company)
            ->withCount([
                'usages',
                'usages as applied_usages_count' => fn ($q) => $q->where('status', 'applied'),
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($request->status, ['draft', 'active', 'inactive'], true),
                fn ($q) => $q->where('status', $request->status)
            )
            ->when(
                in_array($request->discount_type, ['percentage', 'fixed'], true),
                fn ($q) => $q->where('discount_type', $request->discount_type)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCoupons = $this->couponQuery($company)->count();
        $activeCoupons = $this->couponQuery($company)->where('status', 'active')->count();
        $draftCoupons = $this->couponQuery($company)->where('status', 'draft')->count();
        $inactiveCoupons = $this->couponQuery($company)->where('status', 'inactive')->count();

        $totalUsages = DB::table('coupon_usages')
            ->join('coupons', 'coupons.id', '=', 'coupon_usages.coupon_id')
            ->where('coupons.company_id', $company->id)
            ->where('coupon_usages.status', 'applied')
            ->count();

        $totalDiscount = DB::table('coupon_usages')
            ->join('coupons', 'coupons.id', '=', 'coupon_usages.coupon_id')
            ->where('coupons.company_id', $company->id)
            ->where('coupon_usages.status', 'applied')
            ->sum('coupon_usages.discount_amount');

        return view('admin.coupons.index', compact(
            'coupons',
            'totalCoupons',
            'activeCoupons',
            'draftCoupons',
            'inactiveCoupons',
            'totalUsages',
            'totalDiscount'
        ));
    }

    public function create()
    {
        $company = $this->activeCompany();

        $products = Product::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        $categories = Category::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        $branches = Branch::where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        return view('admin.coupons.create', compact(
            'products',
            'categories',
            'branches'
        ));
    }

    public function store(Request $request)
    {
        $company = $this->activeCompany();

        $validated = $this->validateCoupon($request, $company);

        $coupon = DB::transaction(function () use ($validated, $company) {
            $coupon = Coupon::create([
                'company_id' => $company->id,
                'code' => strtoupper(trim($validated['code'])),
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'discount_type' => $validated['discount_type'],
                'discount_value' => $validated['discount_value'],
                'minimum_order_amount' => $validated['minimum_order_amount'] ?? 0,
                'maximum_discount_amount' => $validated['maximum_discount_amount'] ?? null,
                'starts_at' => $validated['starts_at'] ?? null,
                'expires_at' => $validated['expires_at'] ?? null,
                'usage_limit' => $validated['usage_limit'] ?? null,
                'usage_limit_per_customer' => $validated['usage_limit_per_customer'] ?? null,
                'first_order_only' => $validated['first_order_only'] ?? false,
                'is_online' => $validated['is_online'] ?? false,
                'is_pos' => $validated['is_pos'] ?? false,
                'status' => $validated['status'],
                'created_by' => Auth::id(),
            ]);

            $coupon->products()->sync($validated['product_ids'] ?? []);
            $coupon->categories()->sync($validated['category_ids'] ?? []);
            $coupon->branches()->sync($validated['branch_ids'] ?? []);
        return $coupon;
        });

        app(ActivityLogService::class)->log(
            'created',
            'Coupons',
            "Coupon '{$coupon->code}' was created.",
            $coupon,
            [
                'coupon_code' => $coupon->code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
                'status' => $coupon->status,
            ]
        );

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }

    public function show(string $id)
    {
        $company = $this->activeCompany();

        $coupon = $this->couponQuery($company)
            ->with([
                'products',
                'categories',
                'branches',
                'createdBy',
                'usages.order',
                'usages.customer',
                'usages.customerAccount',
            ])
            ->findOrFail($id);

        return view('admin.coupons.show', compact('coupon'));
    }

    public function edit(string $id)
    {
        $company = $this->activeCompany();

        $coupon = $this->couponQuery($company)
            ->with(['products', 'categories', 'branches'])
            ->findOrFail($id);

        $products = Product::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        $categories = Category::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        $branches = Branch::where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        return view('admin.coupons.edit', compact(
            'coupon',
            'products',
            'categories',
            'branches'
        ));
    }

    public function update(Request $request, string $id)
    {
        $company = $this->activeCompany();

        $coupon = $this->couponQuery($company)->findOrFail($id);

        $validated = $this->validateCoupon($request, $company, $coupon->id);

        DB::transaction(function () use ($coupon, $validated) {
            $coupon->update([
                'code' => strtoupper(trim($validated['code'])),
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'discount_type' => $validated['discount_type'],
                'discount_value' => $validated['discount_value'],
                'minimum_order_amount' => $validated['minimum_order_amount'] ?? 0,
                'maximum_discount_amount' => $validated['maximum_discount_amount'] ?? null,
                'starts_at' => $validated['starts_at'] ?? null,
                'expires_at' => $validated['expires_at'] ?? null,
                'usage_limit' => $validated['usage_limit'] ?? null,
                'usage_limit_per_customer' => $validated['usage_limit_per_customer'] ?? null,
                'first_order_only' => $validated['first_order_only'] ?? false,
                'is_online' => $validated['is_online'] ?? false,
                'is_pos' => $validated['is_pos'] ?? false,
                'status' => $validated['status'],
            ]);

            $coupon->products()->sync($validated['product_ids'] ?? []);
            $coupon->categories()->sync($validated['category_ids'] ?? []);
            $coupon->branches()->sync($validated['branch_ids'] ?? []);
        return $coupon;
        });

        app(ActivityLogService::class)->log(
            'updated',
            'Coupons',
            "Coupon '{$coupon->code}' was updated.",
            $coupon,
            [
                'coupon_code' => $coupon->code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
                'status' => $coupon->status,
            ]
        );

        return redirect()
            ->route('admin.coupons.show', $coupon->id)
            ->with('success', 'Coupon updated successfully.');
    }

    public function toggleStatus(string $id)
    {
        $company = $this->activeCompany();

        $coupon = $this->couponQuery($company)->findOrFail($id);

        $oldStatus = $coupon->status;
        $newStatus = $oldStatus === 'active' ? 'inactive' : 'active';

        $coupon->update([
            'status' => $newStatus,
        ]);

        app(ActivityLogService::class)->log(
            'status_changed',
            'Coupons',
            "Coupon '{$coupon->code}' status changed from '{$oldStatus}' to '{$newStatus}'.",
            $coupon,
            [
                'coupon_code' => $coupon->code,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]
        );

        return redirect()
            ->back()
            ->with('success', 'Coupon status updated successfully.');
    }

    public function destroy(string $id)
    {
        $company = $this->activeCompany();

        $coupon = $this->couponQuery($company)->findOrFail($id);

        if ($coupon->usages()->exists()) {
            return redirect()
                ->route('admin.coupons.index')
                ->with('error', 'This coupon has usage history and cannot be deleted. Deactivate it instead.');
        }

        $couponCode = $coupon->code;
        $couponId = $coupon->id;

        DB::transaction(function () use ($coupon) {
            $coupon->products()->detach();
            $coupon->categories()->detach();
            $coupon->branches()->detach();
            $coupon->delete();
        });

        app(ActivityLogService::class)->log(
            'deleted',
            'Coupons',
            "Coupon '{$couponCode}' was deleted.",
            null,
            [
                'coupon_code' => $couponCode,
                'coupon_id' => $couponId,
            ],
            null,
            $company->id
        );

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon deleted successfully.');
    }

    private function validateCoupon(
        Request $request,
        Company $company,
        ?int $couponId = null
    ): array {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('coupons', 'code')
                    ->where('company_id', $company->id)
                    ->ignore($couponId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'minimum_order_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'maximum_discount_amount' => ['nullable', 'numeric', 'gt:0', 'max:9999999999.99'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:starts_at'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_customer' => ['nullable', 'integer', 'min:1'],
            'first_order_only' => ['sometimes', 'boolean'],
            'is_online' => ['sometimes', 'boolean'],
            'is_pos' => ['sometimes', 'boolean'],
            'status' => ['required', Rule::in(['draft', 'active', 'inactive'])],

            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('products', 'id')->where('company_id', $company->id),
            ],

            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('categories', 'id')->where('company_id', $company->id),
            ],

            'branch_ids' => ['nullable', 'array'],
            'branch_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('branches', 'id')
                    ->where('company_id', $company->id)
                    ->where('is_active', true),
            ],
        ]);

        if (
            $validated['discount_type'] === 'percentage'
            && $validated['discount_value'] > 100
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'Percentage discount cannot exceed 100%.',
            ]);
        }


        if (
            !($validated['is_online'] ?? false)
            && !($validated['is_pos'] ?? false)
        ) {
            throw ValidationException::withMessages([
                'is_online' => 'Enable at least one sales channel: Online or POS.',
            ]);
        }

        return $validated;
    }
}