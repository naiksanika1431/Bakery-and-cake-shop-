<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ActivityLog;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

class BranchDashboardController extends Controller
{
    public function index()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role?->role_code === 'super_admin',
            403,
            'Only Super Admin can access Branch Management.'
        );

        $company = Company::findOrFail($user->company_id);

        $branchesQuery = Branch::where('company_id', $company->id);

        $totalBranches = (clone $branchesQuery)->count();

        $activeBranches = (clone $branchesQuery)
            ->where('is_active', true)
            ->count();

        $inactiveBranches = (clone $branchesQuery)
            ->where('is_active', false)
            ->count();

        $todaySales = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('orders.company_id', $company->id)
            ->where('payments.payment_status', 'paid')
            ->whereDate('payments.paid_at', today())
            ->sum('payments.amount');

        $monthlySales = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('orders.company_id', $company->id)
            ->where('payments.payment_status', 'paid')
            ->whereMonth('payments.paid_at', now()->month)
            ->whereYear('payments.paid_at', now()->year)
            ->sum('payments.amount');

        $branchSales = (clone $branchesQuery)->get()->map(function ($branch) {
            $branch->total_sales = DB::table('payments')
                ->join('orders', 'payments.order_id', '=', 'orders.id')
                ->where('orders.branch_id', $branch->id)
                ->where('orders.company_id', $branch->company_id)
                ->where('payments.payment_status', 'paid')
                ->sum('payments.amount');

            return $branch;
        });

        $recentActivities = ActivityLog::with(['user', 'branch'])
            ->where('company_id', $company->id)
            ->latest()
            ->limit(8)
            ->get();

        $salesLabels = [];
        $salesData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $salesLabels[] = $date->format('d M');

            $salesData[] = (float) DB::table('payments')
                ->join('orders', 'payments.order_id', '=', 'orders.id')
                ->where('orders.company_id', $company->id)
                ->where('payments.payment_status', 'paid')
                ->whereDate('payments.paid_at', $date->toDateString())
                ->sum('payments.amount');
        }

        return view('super-admin.branches.dashboard', compact(
            'company',
            'totalBranches',
            'activeBranches',
            'inactiveBranches',
            'todaySales',
            'monthlySales',
            'branchSales',
            'recentActivities',
            'salesLabels',
            'salesData'
        ));
    }
}
