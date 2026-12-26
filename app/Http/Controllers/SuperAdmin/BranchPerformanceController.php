<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BranchPerformanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role?->role_code === 'super_admin',
            403,
            'Only Super Admin can access Branch Performance.'
        );

        $company = Company::findOrFail($user->company_id);

        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $fromDate = $validated['from_date'] ?? now()->startOfMonth()->toDateString();
        $toDate = $validated['to_date'] ?? now()->toDateString();

        $branches = Branch::where('company_id', $company->id)
            ->orderBy('branch_name')
            ->get();

        $selectedBranchId = $validated['branch_id'] ?? null;

        if ($selectedBranchId) {
            abort_unless(
                $branches->contains('id', (int) $selectedBranchId),
                404,
                'Branch not found.'
            );
        }

        // Base orders query
        $ordersQuery = DB::table('orders')
            ->where('company_id', $company->id)
            ->whereBetween(DB::raw('DATE(created_at)'), [$fromDate, $toDate]);

        if ($selectedBranchId) {
            $ordersQuery->where('branch_id', $selectedBranchId);
        }

        // Sales collected through successful payments
        $paymentsQuery = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('orders.company_id', $company->id)
            ->where('payments.payment_status', 'paid')
            ->whereBetween(DB::raw('DATE(payments.paid_at)'), [$fromDate, $toDate]);

        if ($selectedBranchId) {
            $paymentsQuery->where('orders.branch_id', $selectedBranchId);
        }

        $totalSales = (clone $paymentsQuery)->sum('payments.amount');

        $totalRefunds = (clone $paymentsQuery)
            ->whereNotNull('payments.refunded_at')
            ->sum('payments.refund_amount');

        $netSales = $totalSales - $totalRefunds;

        $totalOrders = (clone $ordersQuery)->count();

        $averageOrderValue = $totalOrders > 0
            ? (clone $ordersQuery)->sum('grand_total') / $totalOrders
            : 0;

        $totalDiscounts = (clone $ordersQuery)->sum('discount');

        $totalTax = (clone $ordersQuery)->sum('tax_amount');

        // Operating expenses
        $expensesQuery = DB::table('expenses')
            ->where('company_id', $company->id)
            ->whereBetween('expense_date', [$fromDate, $toDate]);

        if ($selectedBranchId) {
            $expensesQuery->where('branch_id', $selectedBranchId);
        }

        $totalExpenses = (clone $expensesQuery)->sum('amount');

        $paidExpenses = (clone $expensesQuery)
            ->where('payment_status', 'paid')
            ->sum('amount');

        $unpaidExpenses = (clone $expensesQuery)
            ->where('payment_status', '!=', 'paid')
            ->sum('amount');

        // Received supplier purchases
        $purchasesQuery = DB::table('supplier_purchases')
            ->where('company_id', $company->id)
            ->where('status', 'received')
            ->whereBetween('purchase_date', [$fromDate, $toDate]);

        if ($selectedBranchId) {
            $purchasesQuery->where('branch_id', $selectedBranchId);
        }

        $receivedPurchaseValue = (clone $purchasesQuery)->sum('grand_total');

        // Wastage
        $wastageQuery = DB::table('wastage_records')
            ->where('company_id', $company->id)
            ->whereBetween('wastage_date', [$fromDate, $toDate]);

        if ($selectedBranchId) {
            $wastageQuery->where('branch_id', $selectedBranchId);
        }

        $wastageQuantity = (clone $wastageQuery)->sum('quantity');
        $wastageCost = (clone $wastageQuery)->sum('total_cost');

        // Branch-wise performance
        $branchPerformance = $branches
            ->when($selectedBranchId, function ($collection) use ($selectedBranchId) {
                return $collection->where('id', (int) $selectedBranchId);
            })
            ->map(function ($branch) use ($fromDate, $toDate) {

                $sales = DB::table('payments')
                    ->join('orders', 'payments.order_id', '=', 'orders.id')
                    ->where('orders.company_id', $branch->company_id)
                    ->where('orders.branch_id', $branch->id)
                    ->where('payments.payment_status', 'paid')
                    ->whereBetween(DB::raw('DATE(payments.paid_at)'), [$fromDate, $toDate])
                    ->sum('payments.amount');

                $orders = DB::table('orders')
                    ->where('company_id', $branch->company_id)
                    ->where('branch_id', $branch->id)
                    ->whereBetween(DB::raw('DATE(created_at)'), [$fromDate, $toDate])
                    ->count();

                $branch->total_sales = (float) $sales;
                $branch->total_orders = (int) $orders;

                return $branch;
            });

        // Daily sales trend
        $dailySales = [];

        $period = new \DatePeriod(
            new \DateTime($fromDate),
            new \DateInterval('P1D'),
            (new \DateTime($toDate))->modify('+1 day')
        );

        foreach ($period as $date) {
            $day = $date->format('Y-m-d');

            $dailyQuery = DB::table('payments')
                ->join('orders', 'payments.order_id', '=', 'orders.id')
                ->where('orders.company_id', $company->id)
                ->where('payments.payment_status', 'paid')
                ->whereDate('payments.paid_at', $day);

            if ($selectedBranchId) {
                $dailyQuery->where('orders.branch_id', $selectedBranchId);
            }

            $dailySales[] = [
                'date' => $day,
                'label' => $date->format('d M'),
                'sales' => (float) $dailyQuery->sum('payments.amount'),
            ];
        }

        return view('super-admin.branches.performance', compact(
            'company',
            'branches',
            'selectedBranchId',
            'fromDate',
            'toDate',
            'totalSales',
            'totalRefunds',
            'netSales',
            'totalOrders',
            'averageOrderValue',
            'totalDiscounts',
            'totalTax',
            'totalExpenses',
            'paidExpenses',
            'unpaidExpenses',
            'receivedPurchaseValue',
            'wastageQuantity',
            'wastageCost',
            'branchPerformance',
            'dailySales'
        ));
    }
}