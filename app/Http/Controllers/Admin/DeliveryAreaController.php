<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchDeliveryArea;
use App\Models\Company;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeliveryAreaController extends Controller
{
    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function authorizedBranch(Request $request, Company $company): Branch
    {
        $user = $request->user('web');

        abort_unless($user, 401);

        $role = $user->role?->role_code;

        if ($role === 'super_admin') {
            $branchId = $request->input('branch_id')
                ?? $request->query('branch_id');

            $query = Branch::where('company_id', $company->id)
                ->where('is_active', true);

            if ($branchId) {
                return $query->findOrFail($branchId);
            }

            return $query->orderBy('branch_name')->firstOrFail();
        }

        if ($role === 'branch_admin') {
            abort_unless($user->branch_id, 403, 'No branch is assigned to your account.');

            return Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->findOrFail($user->branch_id);
        }

        abort(403, 'You are not authorized to manage delivery areas.');
    }

    public function index(Request $request)
    {
        $company = $this->activeCompany();
        $user = $request->user('web');

        abort_unless(
            in_array($user?->role?->role_code, ['super_admin', 'branch_admin']),
            403
        );

        $branches = collect();

        if ($user->role->role_code === 'super_admin') {
            $branches = Branch::where('company_id', $company->id)
                ->where('is_active', true)
                ->orderBy('branch_name')
                ->get();
        }

        $branch = $this->authorizedBranch($request, $company);

        $deliveryAreas = BranchDeliveryArea::where('branch_id', $branch->id)
            ->orderBy('pincode')
            ->paginate(15)
            ->withQueryString();

        $editingArea = null;

        if ($request->filled('edit')) {
            $editingArea = BranchDeliveryArea::where('branch_id', $branch->id)
                ->findOrFail($request->query('edit'));
        }

        return view('admin.delivery-areas.index', compact(
            'company',
            'branch',
            'branches',
            'deliveryAreas',
            'editingArea'
        ));
    }

    public function store(Request $request)
    {
        $company = $this->activeCompany();
        $branch = $this->authorizedBranch($request, $company);

        $validated = $request->validate([
            'pincode' => [
                'required',
                'regex:/^[0-9]{6}$/',
                Rule::unique('branch_delivery_areas', 'pincode')
                    ->where('branch_id', $branch->id),
            ],
            'delivery_charge' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'minimum_order_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['branch_id'] = $branch->id;

        $area = BranchDeliveryArea::create($validated);

        app(ActivityLogService::class)->log(
            'created',
            'Delivery Areas',
            "Delivery area for pincode '{$area->pincode}' was created.",
            $area,
            [
                'pincode' => $area->pincode,
                'delivery_charge' => (float) $area->delivery_charge,
                'minimum_order_amount' => (float) $area->minimum_order_amount,
                'is_active' => (bool) $area->is_active,
            ],
            (int) $branch->id,
            (int) $company->id
        );

        return redirect()
            ->route('admin.delivery-areas.index', ['branch_id' => $branch->id])
            ->with('success', 'Delivery area added successfully.');
    }

    public function update(Request $request, string $id)
    {
        $company = $this->activeCompany();
        $branch = $this->authorizedBranch($request, $company);

        $area = BranchDeliveryArea::where('branch_id', $branch->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'pincode' => [
                'required',
                'regex:/^[0-9]{6}$/',
                Rule::unique('branch_delivery_areas', 'pincode')
                    ->where('branch_id', $branch->id)
                    ->ignore($area->id),
            ],
            'delivery_charge' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'minimum_order_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'is_active' => ['required', 'boolean'],
        ]);

        $area->update($validated);

        app(ActivityLogService::class)->log(
            'updated',
            'Delivery Areas',
            "Delivery area for pincode '{$area->pincode}' was updated.",
            $area,
            [
                'pincode' => $area->pincode,
                'delivery_charge' => (float) $area->delivery_charge,
                'minimum_order_amount' => (float) $area->minimum_order_amount,
                'is_active' => (bool) $area->is_active,
            ],
            (int) $branch->id,
            (int) $company->id
        );

        return redirect()
            ->route('admin.delivery-areas.index', ['branch_id' => $branch->id])
            ->with('success', 'Delivery area updated successfully.');
    }

    public function toggleStatus(Request $request, string $id)
    {
        $company = $this->activeCompany();
        $branch = $this->authorizedBranch($request, $company);

        $area = BranchDeliveryArea::where('branch_id', $branch->id)
            ->findOrFail($id);

        $oldStatus = (bool) $area->is_active;
        $newStatus = !$oldStatus;

        $area->update([
            'is_active' => $newStatus,
        ]);

        app(ActivityLogService::class)->log(
            'status_changed',
            'Delivery Areas',
            "Delivery area '{$area->pincode}' status changed from '" . ($oldStatus ? 'active' : 'inactive') . "' to '" . ($newStatus ? 'active' : 'inactive') . "'.",
            $area,
            [
                'pincode' => $area->pincode,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ],
            (int) $branch->id,
            (int) $company->id
        );

        return redirect()
            ->route('admin.delivery-areas.index', ['branch_id' => $branch->id])
            ->with('success', 'Delivery area status updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        $company = $this->activeCompany();
        $branch = $this->authorizedBranch($request, $company);

        $area = BranchDeliveryArea::where('branch_id', $branch->id)
            ->findOrFail($id);

        $pincode = $area->pincode;
        $areaId = $area->id;

        $area->delete();

        app(ActivityLogService::class)->log(
            'deleted',
            'Delivery Areas',
            "Delivery area for pincode '{$pincode}' was deleted.",
            null,
            [
                'pincode' => $pincode,
                'delivery_area_id' => $areaId,
            ],
            (int) $branch->id,
            (int) $company->id
        );

        return redirect()
            ->route('admin.delivery-areas.index', ['branch_id' => $branch->id])
            ->with('success', 'Delivery area deleted successfully.');
    }
}