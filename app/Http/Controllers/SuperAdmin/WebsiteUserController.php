<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CustomerAccount;
use App\Models\User;
use Illuminate\Http\Request;

class WebsiteUserController extends Controller
{
    private function authorizeSuperAdmin(Request $request): User
    {
        $user = $request->user('web');

        abort_unless(
            $user && $user->role?->role_code === 'super_admin',
            403
        );

        return $user;
    }

    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', 1)
            ->firstOrFail();
    }

    public function index(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $company = $this->activeCompany();

        $branches = Branch::where('company_id', $company->id)
            ->where('is_active', 1)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('branch_name', 'like', "%{$search}%")
                        ->orWhere('branch_code', 'like', "%{$search}%");
                });
            })
            ->orderBy('branch_name')
            ->get();

        $branchIds = Branch::where('company_id', $company->id)
            ->where('is_active', 1)
            ->pluck('id');

        $userCounts = CustomerAccount::selectRaw('branch_id, COUNT(*) as total')
            ->whereIn('branch_id', $branchIds)
            ->groupBy('branch_id')
            ->pluck('total', 'branch_id');

        foreach ($branches as $branch) {
            $branch->website_users_count = (int) ($userCounts[$branch->id] ?? 0);
        }

        $totalBranches = $branchIds->count();

        $totalWebsiteUsers = CustomerAccount::whereIn('branch_id', $branchIds)
            ->count();

        return view('super-admin.website-users.index', compact(
            'branches',
            'totalBranches',
            'totalWebsiteUsers'
        ));
    }

    public function branchUsers(Request $request, int $branch)
    {
        $this->authorizeSuperAdmin($request);

        $company = $this->activeCompany();

        $branch = Branch::where('company_id', $company->id)
            ->where('is_active', 1)
            ->findOrFail($branch);

        $users = CustomerAccount::with([
            'customers' => function ($query) use ($company) {
                $query->where('company_id', $company->id);
            }
        ])
            ->where('branch_id', $branch->id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalUsers = CustomerAccount::where('branch_id', $branch->id)
            ->count();

        return view('super-admin.website-users.branch-users', compact(
            'branch',
            'users',
            'totalUsers'
        ));
    }

    public function show(Request $request, int $branch, int $customer)
    {
        $this->authorizeSuperAdmin($request);

        $company = $this->activeCompany();

        $branch = Branch::where('company_id', $company->id)
            ->where('is_active', 1)
            ->findOrFail($branch);

        $customer = CustomerAccount::with([
            'branch',
            'customers' => function ($query) use ($company) {
                $query->where('company_id', $company->id);
            }
        ])
            ->where('branch_id', $branch->id)
            ->findOrFail($customer);

        $linkedCustomer = $customer->customers->first();

        return view('super-admin.website-users.show', compact(
            'branch',
            'customer',
            'linkedCustomer'
        ));
    }
}