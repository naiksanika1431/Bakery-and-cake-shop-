<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        abort_unless($user, 403);

        $companyId = $user->company_id;

        abort_unless(
            DB::table('companies')
                ->where('id', $companyId)
                ->where('is_active', true)
                ->exists(),
            403,
            'Your company is inactive or unavailable.'
        );

        $isSuperAdmin = $user->role?->role_code === 'super_admin';

        // Determine accessible active branches.
        $branchQuery = Branch::where('company_id', $companyId)
            ->where('is_active', true);

        if (!$isSuperAdmin) {
            if (!$user->branch_id) {
                $branchQuery->whereRaw('1 = 0');
            } else {
                $branchQuery->where('id', $user->branch_id);
            }
        }

        $branches = $branchQuery->get(['id', 'branch_name']);
        $branchIds = $branches->pluck('id')->all();

        // Common order scope.
        $ordersQuery = Order::where('company_id', $companyId)
            ->whereIn('branch_id', $branchIds);

        // Today's orders.
        $todayOrders = (clone $ordersQuery)
            ->whereDate('created_at', today())
            ->count();

        // Today's actual received sales from successful payments.
        $todaySales = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('orders.company_id', $companyId)
            ->whereIn('orders.branch_id', $branchIds)
            ->where('payments.payment_status', 'paid')
            ->whereDate('payments.paid_at', today())
            ->sum('payments.amount');

        // Total customers belonging to this company.
        $totalCustomers = Customer::where('company_id', $companyId)
            ->count();

        // Inventory statistics for accessible branches.
        $stockQuery = BranchProduct::with('productVariant.product')
            ->whereIn('branch_id', $branchIds);

        $lowStockProducts = (clone $stockQuery)
            ->where('stock_quantity', '>', 0)
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->count();

        // Recent orders.
        $recentOrders = (clone $ordersQuery)
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Top-selling products, including customized items.
        $topSellingProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.company_id', $companyId)
            ->whereIn('orders.branch_id', $branchIds)
            ->whereNotIn('orders.order_status', ['cancelled'])
            ->select(
                'order_items.product_name',
                DB::raw('COALESCE(categories.name, "Custom / Other") as category_name'),
                DB::raw('SUM(order_items.quantity) as units_sold'),
                DB::raw('SUM(order_items.line_total) as total_revenue')
            )
            ->groupBy('order_items.product_name', 'categories.name')
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        // Daily chart: last 7 days.
        $dailyLabels = [];
        $dailyValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $dailyLabels[] = $date->format('d M');

            $dailyValues[] = (float) DB::table('payments')
                ->join('orders', 'payments.order_id', '=', 'orders.id')
                ->where('orders.company_id', $companyId)
                ->whereIn('orders.branch_id', $branchIds)
                ->where('payments.payment_status', 'paid')
                ->whereDate('payments.paid_at', $date)
                ->sum('payments.amount');
        }

        // Weekly chart: last 8 weeks.
        $weeklyLabels = [];
        $weeklyValues = [];

        for ($i = 7; $i >= 0; $i--) {
            $start = Carbon::now()->startOfWeek()->subWeeks($i);
            $end = $start->copy()->endOfWeek();

            $weeklyLabels[] = $start->format('d M');

            $weeklyValues[] = (float) DB::table('payments')
                ->join('orders', 'payments.order_id', '=', 'orders.id')
                ->where('orders.company_id', $companyId)
                ->whereIn('orders.branch_id', $branchIds)
                ->where('payments.payment_status', 'paid')
                ->whereBetween('payments.paid_at', [$start, $end])
                ->sum('payments.amount');
        }

        // Monthly chart: last 12 months.
        $monthlyLabels = [];
        $monthlyValues = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);

            $monthlyLabels[] = $month->format('M Y');

            $monthlyValues[] = (float) DB::table('payments')
                ->join('orders', 'payments.order_id', '=', 'orders.id')
                ->where('orders.company_id', $companyId)
                ->whereIn('orders.branch_id', $branchIds)
                ->where('payments.payment_status', 'paid')
                ->whereYear('payments.paid_at', $month->year)
                ->whereMonth('payments.paid_at', $month->month)
                ->sum('payments.amount');
        }

        $salesChart = [
            'daily' => [
                'labels' => $dailyLabels,
                'values' => $dailyValues,
            ],
            'weekly' => [
                'labels' => $weeklyLabels,
                'values' => $weeklyValues,
            ],
            'monthly' => [
                'labels' => $monthlyLabels,
                'values' => $monthlyValues,
            ],
        ];

        $dashboardScope = $isSuperAdmin
            ? 'All Active Branches'
            : ($branches->first()?->branch_name ?? 'No Active Branch');

        return view('admin.dashboard', compact(
            'todaySales',
            'todayOrders',
            'totalCustomers',
            'lowStockProducts',
            'recentOrders',
            'topSellingProducts',
            'salesChart',
            'dashboardScope',
            'isSuperAdmin'
        ));
    }
}