<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private function currentUser()
    {
        return auth('web')->user();
    }

    private function isSuperAdmin(): bool
    {
        return $this->currentUser()?->role?->role_code === 'super_admin';
    }

    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function accessibleBranches(Company $company)
    {
        $query = Branch::where('company_id', $company->id)
            ->where('is_active', true);

        if (! $this->isSuperAdmin()) {
            $branchId = $this->currentUser()?->branch_id;

            abort_unless(
                $branchId && Branch::where('company_id', $company->id)
                    ->where('id', $branchId)
                    ->where('is_active', true)
                    ->exists(),
                403,
                'You are not assigned to an active branch in this company.'
            );

            $query->where('id', $branchId);
        }

        return $query;
    }

    private function selectedBranchId(Request $request, Company $company): ?int
    {
        if (! $this->isSuperAdmin()) {
            $branchId = $this->currentUser()?->branch_id;

            abort_unless(
                $branchId && Branch::where('company_id', $company->id)
                    ->where('id', $branchId)
                    ->where('is_active', true)
                    ->exists(),
                403,
                'You are not assigned to an active branch in this company.'
            );

            return (int) $branchId;
        }

        if (! $request->filled('branch_id')) {
            return null;
        }

        $branchId = $request->validate([
            'branch_id' => ['required', 'integer'],
        ])['branch_id'];

        $exists = Branch::where('company_id', $company->id)
            ->where('id', $branchId)
            ->exists();

        abort_unless($exists, 404, 'Selected branch was not found.');

        return (int) $branchId;
    }

    private function accessibleOrders(Company $company, ?int $branchId = null)
    {
        return Order::query()
            ->where('orders.company_id', $company->id)
            ->whereIn('orders.order_status', [
                'confirmed',
                'processing',
                'ready',
                'completed',
            ])
            ->when($branchId, fn ($query) =>
                $query->where('orders.branch_id', $branchId)
            );
    }

    private function accessiblePayments(Company $company, ?int $branchId = null)
    {
        return Payment::query()
            ->join('orders', 'orders.id', '=', 'payments.order_id')
            ->where('orders.company_id', $company->id)
            ->when($branchId, fn ($query) =>
                $query->where('orders.branch_id', $branchId)
            );
    }

    private function accessibleExpenses(Company $company, ?int $branchId = null)
    {
        return Expense::query()
            ->where('expenses.company_id', $company->id)
            ->when($branchId, fn ($query) =>
                $query->where('expenses.branch_id', $branchId)
            );
    }

    private function reportFilters(Request $request, Company $company): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        return [
            'start_date' => $validated['start_date'] ?? now()->startOfMonth()->toDateString(),
            'end_date' => $validated['end_date'] ?? now()->toDateString(),
            'branch_id' => $this->selectedBranchId($request, $company),
        ];
    }

    private function applyOrderDates($query, array $filters)
    {
        return $query
            ->whereDate('orders.placed_at', '>=', $filters['start_date'])
            ->whereDate('orders.placed_at', '<=', $filters['end_date']);
    }

    private function applyPaymentDates($query, array $filters)
    {
        return $query
            ->whereDate('payments.paid_at', '>=', $filters['start_date'])
            ->whereDate('payments.paid_at', '<=', $filters['end_date']);
    }

    public function dashboard(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $orders = $this->applyOrderDates(
            $this->accessibleOrders($company, $filters['branch_id']),
            $filters
        );

        $payments = $this->applyPaymentDates(
            $this->accessiblePayments($company, $filters['branch_id'])
                ->where('payments.payment_status', 'paid')
                ->where('payments.payment_type', 'payment'),
            $filters
        );

        $totalSales = (clone $orders)->sum('orders.grand_total');

        $totalOrders = (clone $orders)->count('orders.id');

        $totalCollected = (clone $payments)->selectRaw(
            'COALESCE(SUM(GREATEST(payments.amount - COALESCE(payments.refund_amount, 0), 0)), 0) as total'
        )->value('total') ?? 0;

        $pendingCollections = $this->accessiblePayments(
            $company,
            $filters['branch_id']
        )
            ->where('payments.payment_status', 'pending')
            ->where('payments.payment_type', 'payment')
            ->whereBetween(DB::raw('DATE(orders.placed_at)'), [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->sum('payments.amount');

        $totalExpenses = $this->accessibleExpenses(
            $company,
            $filters['branch_id']
        )
            ->whereBetween('expense_date', [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->sum('amount');

        $dailySales = (clone $orders)
            ->selectRaw('DATE(orders.placed_at) as report_date')
            ->selectRaw('SUM(orders.grand_total) as total_sales')
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->groupBy(DB::raw('DATE(orders.placed_at)'))
            ->orderBy('report_date')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.company_id', $company->id)
            ->whereIn('orders.order_status', [
                'confirmed',
                'processing',
                'ready',
                'completed',
            ])
            ->when($filters['branch_id'], fn ($query) =>
                $query->where('orders.branch_id', $filters['branch_id'])
            )
            ->whereBetween(DB::raw('DATE(orders.placed_at)'), [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->select('order_items.product_name')
            ->selectRaw('SUM(order_items.quantity) as total_quantity')
            ->selectRaw('SUM(order_items.line_total) as total_sales')
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get();

        return view('admin.reports.dashboard', compact(
            'branches',
            'filters',
            'totalSales',
            'totalOrders',
            'totalCollected',
            'pendingCollections',
            'totalExpenses',
            'dailySales',
            'topProducts'
        ));
    }
    /**
     * Daily Sales Report
     */
    public function daily(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $dailySales = $this->applyOrderDates(
            $this->accessibleOrders($company, $filters['branch_id']),
            $filters
        )
            ->selectRaw('DATE(orders.placed_at) as report_date')
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->selectRaw('SUM(orders.grand_total) as total_sales')
            ->groupBy(DB::raw('DATE(orders.placed_at)'))
            ->orderBy('report_date')
            ->get();

        return view('admin.reports.daily', compact(
            'filters',
            'branches',
            'dailySales'
        ));
    }

    /**
     * Prepare selected-date daily sales details.
     */
    private function dailyDetailsData(Request $request, string $date): array
    {
        \Illuminate\Support\Facades\Validator::make(
            ['date' => $date],
            ['date' => ['required', 'date_format:Y-m-d']]
        )->validate();

        $company = $this->activeCompany();
        $branchId = $this->selectedBranchId($request, $company);

        $orders = $this->accessibleOrders($company, $branchId)
            ->whereDate('orders.placed_at', $date)
            ->with(['branch', 'items'])
            ->orderBy('orders.placed_at')
            ->get();

        $branch = $branchId
            ? $this->accessibleBranches($company)
                ->where('id', $branchId)
                ->firstOrFail()
            : null;

        return [
            'date' => $date,
            'branch' => $branch,
            'orders' => $orders,
            'totalOrders' => $orders->count(),
            'totalSales' => (float) $orders->sum('grand_total'),
        ];
    }

    /**
     * Show daily sales details.
     */
    public function dailyDetails(Request $request, string $date)
    {
        $data = $this->dailyDetailsData($request, $date);

        return view('admin.reports.daily-details', $data);
    }

    /**
     * Download daily sales details as PDF.
     */
    public function dailyDetailsPdf(Request $request, string $date)
    {
        $data = $this->dailyDetailsData($request, $date);

        return Pdf::loadView('admin.reports.daily-details-pdf', $data)
            ->setPaper('a4', 'landscape')
            ->download('daily-sales-' . $date . '.pdf');
    }
    /**
     * Monthly Sales Report
     */
    public function monthly(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $monthlySales = $this->applyOrderDates(
            $this->accessibleOrders($company, $filters['branch_id']),
            $filters
        )
            ->selectRaw('YEAR(orders.placed_at) as report_year')
            ->selectRaw('MONTH(orders.placed_at) as report_month')
            ->selectRaw("DATE_FORMAT(orders.placed_at, '%M %Y') as month_label")
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->selectRaw('SUM(orders.grand_total) as total_sales')
            ->groupBy(
                DB::raw('YEAR(orders.placed_at)'),
                DB::raw('MONTH(orders.placed_at)'),
                DB::raw("DATE_FORMAT(orders.placed_at, '%M %Y')")
            )
            ->orderBy('report_year')
            ->orderBy('report_month')
            ->get();

        return view('admin.reports.monthly', compact(
            'filters',
            'branches',
            'monthlySales'
        ));
    }

    /**
     * Prepare selected-month sales details.
     */
    private function monthlyDetailsData(Request $request, string $month): array
    {
        \Illuminate\Support\Facades\Validator::make(
            ['month' => $month],
            ['month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/']]
        )->validate();

        $period = \Carbon\Carbon::createFromFormat('!Y-m', $month);
        $startDate = $period->copy()->startOfMonth()->toDateString();
        $endDate = $period->copy()->endOfMonth()->toDateString();

        $company = $this->activeCompany();
        $branchId = $this->selectedBranchId($request, $company);

        $orders = $this->accessibleOrders($company, $branchId)
            ->whereBetween('orders.placed_at', [
                $period->copy()->startOfMonth(),
                $period->copy()->endOfMonth()->endOfDay(),
            ])
            ->with(['branch', 'items'])
            ->orderBy('orders.placed_at')
            ->get();

        $dailySales = $this->accessibleOrders($company, $branchId)
            ->whereBetween('orders.placed_at', [
                $period->copy()->startOfMonth(),
                $period->copy()->endOfMonth()->endOfDay(),
            ])
            ->selectRaw('DATE(orders.placed_at) as report_date')
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->selectRaw('SUM(orders.grand_total) as total_sales')
            ->groupBy(DB::raw('DATE(orders.placed_at)'))
            ->orderBy('report_date')
            ->get();

        $branch = $branchId
            ? $this->accessibleBranches($company)
                ->where('id', $branchId)
                ->firstOrFail()
            : null;

        return [
            'month' => $month,
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'branch' => $branch,
            'orders' => $orders,
            'dailySales' => $dailySales,
            'totalOrders' => $orders->count(),
            'totalSales' => (float) $orders->sum('grand_total'),
            'averageOrderValue' => $orders->count()
                ? (float) $orders->sum('grand_total') / $orders->count()
                : 0,
        ];
    }

    /**
     * Show selected-month sales details.
     */
    public function monthlyDetails(Request $request, string $month)
    {
        $data = $this->monthlyDetailsData($request, $month);

        return view('admin.reports.monthly-details', $data);
    }

    /**
     * Download selected-month sales report as PDF.
     */
    public function monthlyDetailsPdf(Request $request, string $month)
    {
        $data = $this->monthlyDetailsData($request, $month);

        return Pdf::loadView('admin.reports.monthly-details-pdf', $data)
            ->setPaper('a4', 'landscape')
            ->download('monthly-sales-' . $month . '.pdf');
    }
    /**
     * Product-wise Sales Report
     */
    public function products(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $productSales = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.company_id', $company->id)
            ->whereIn('orders.order_status', [
                'confirmed',
                'processing',
                'ready',
                'completed',
            ])
            ->when($filters['branch_id'], fn ($query) =>
                $query->where('orders.branch_id', $filters['branch_id'])
            )
            ->whereBetween(DB::raw('DATE(orders.placed_at)'), [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->select([
                'order_items.product_name',
                'order_items.product_sku',
                'order_items.product_variant_id',
            ])
            ->selectRaw('SUM(order_items.quantity) as total_quantity')
            ->selectRaw('SUM(order_items.line_total) as total_sales')
            ->selectRaw('COUNT(DISTINCT orders.id) as total_orders')
            ->groupBy(
                'order_items.product_name',
                'order_items.product_sku',
                'order_items.product_variant_id'
            )
            ->orderByDesc('total_sales')
            ->get();

        return view('admin.reports.products', compact(
            'filters',
            'branches',
            'productSales'
        ));
    }

    /**
     * Branch-wise Sales Report
     */
    public function branches(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $branchSales = $this->applyOrderDates(
            $this->accessibleOrders($company, $filters['branch_id']),
            $filters
        )
            ->leftJoin('branches', function ($join) use ($company) {
                $join->on('branches.id', '=', 'orders.branch_id')
                    ->where('branches.company_id', '=', $company->id);
            })
            ->select('orders.branch_id')
            ->selectRaw("COALESCE(branches.branch_name, 'Unassigned Branch') as branch_name")
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->selectRaw('SUM(orders.grand_total) as total_sales')
            ->groupBy('orders.branch_id', 'branches.branch_name')
            ->orderByDesc('total_sales')
            ->get();

        return view('admin.reports.branches', compact(
            'filters',
            'branches',
            'branchSales'
        ));
    }
    /**
     * Payment Report
     */
    public function payments(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $paidPayments = $this->applyPaymentDates(
            $this->accessiblePayments($company, $filters['branch_id'])
                ->where('payments.payment_status', 'paid')
                ->where('payments.payment_type', 'payment'),
            $filters
        )
            ->leftJoin('branches', function ($join) use ($company) {
                $join->on('branches.id', '=', 'orders.branch_id')
                    ->where('branches.company_id', '=', $company->id);
            })
            ->select([
                'payments.id',
                'payments.order_id',
                'payments.payment_method',
                'payments.payment_reference',
                'payments.payment_gateway',
                'payments.gateway_transaction_id',
                'payments.amount',
                'payments.refund_amount',
                'payments.paid_at',
                'orders.order_number',
                'branches.branch_name',
            ])
            ->selectRaw(
                'GREATEST(payments.amount - COALESCE(payments.refund_amount, 0), 0) as net_collected'
            )
            ->orderByDesc('payments.paid_at')
            ->get();

        $pendingPayments = $this->accessiblePayments(
            $company,
            $filters['branch_id']
        )
            ->where('payments.payment_status', 'pending')
            ->where('payments.payment_type', 'payment')
            ->whereBetween(DB::raw('DATE(orders.placed_at)'), [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->leftJoin('branches', function ($join) use ($company) {
                $join->on('branches.id', '=', 'orders.branch_id')
                    ->where('branches.company_id', '=', $company->id);
            })
            ->select([
                'payments.id',
                'payments.order_id',
                'payments.payment_method',
                'payments.payment_reference',
                'payments.payment_gateway',
                'payments.gateway_transaction_id',
                'payments.amount',
                'payments.refund_amount',
                'payments.created_at as payment_created_at',
                'orders.order_number',
                'orders.placed_at as order_placed_at',
                'branches.branch_name',
            ])
            ->orderByDesc('orders.placed_at')
            ->get();

        $totalCollected = $paidPayments->sum('net_collected');
        $totalRefunds = $paidPayments->sum('refund_amount');
        $totalPending = $pendingPayments->sum('amount');

        $paymentMethods = $paidPayments
            ->pluck('payment_method')
            ->merge($pendingPayments->pluck('payment_method'))
            ->filter()
            ->unique()
            ->values();

        $paymentSummary = $paymentMethods->map(function ($method) use (
            $paidPayments,
            $pendingPayments
        ) {
            $paid = $paidPayments->where('payment_method', $method);
            $pending = $pendingPayments->where('payment_method', $method);

            return (object) [
                'payment_method' => $method,
                'paid_count' => $paid->count(),
                'gross_collected' => $paid->sum('amount'),
                'refund_amount' => $paid->sum('refund_amount'),
                'net_collected' => $paid->sum('net_collected'),
                'pending_count' => $pending->count(),
                'pending_amount' => $pending->sum('amount'),
            ];
        })->sortBy('payment_method')->values();

        return view('admin.reports.payments', compact(
            'filters',
            'branches',
            'paidPayments',
            'pendingPayments',
            'paymentSummary',
            'totalCollected',
            'totalRefunds',
            'totalPending'
        ));
    }

    /**
     * Sales Transactions Report
     */
    public function transactions(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $transactionQuery = $this->applyOrderDates(
            $this->accessibleOrders($company, $filters['branch_id']),
            $filters
        );

        $totalOrders = (clone $transactionQuery)->count('orders.id');

        $totalSales = (clone $transactionQuery)->sum('orders.grand_total');

        $paymentQuery = $this->accessiblePayments(
            $company,
            $filters['branch_id']
        )->whereBetween(DB::raw('DATE(orders.placed_at)'), [
            $filters['start_date'],
            $filters['end_date'],
        ]);

        $totalCollected = (clone $paymentQuery)
            ->where('payments.payment_status', 'paid')
            ->where('payments.payment_type', 'payment')
            ->selectRaw(
                'COALESCE(SUM(GREATEST(payments.amount - COALESCE(payments.refund_amount, 0), 0)), 0) as total'
            )
            ->value('total') ?? 0;

        $totalPending = (clone $paymentQuery)
            ->where('payments.payment_status', 'pending')
            ->where('payments.payment_type', 'payment')
            ->sum('payments.amount');

        $transactions = $transactionQuery
            ->with([
                'branch',
                'items',
                'payments',
            ])
            ->orderByDesc('orders.placed_at')
            ->orderByDesc('orders.id')
            ->paginate(25)
            ->withQueryString();

        $transactions->getCollection()->transform(function ($order) {
            $paymentRows = $order->payments
                ->where('payment_type', 'payment');

            $collected = $paymentRows
                ->where('payment_status', 'paid')
                ->sum(function ($payment) {
                    return max(
                        (float) $payment->amount - (float) $payment->refund_amount,
                        0
                    );
                });

            $pending = $paymentRows
                ->where('payment_status', 'pending')
                ->sum('amount');

            $order->setAttribute('report_collected', $collected);
            $order->setAttribute('report_pending', $pending);

            return $order;
        });

        return view('admin.reports.transactions', compact(
            'filters',
            'branches',
            'transactions',
            'totalOrders',
            'totalSales',
            'totalCollected',
            'totalPending'
        ));
    }
    /**
     * Profit & Loss Report
     */
    public function profitLoss(Request $request)
    {
        $company = $this->activeCompany();
        $filters = $this->reportFilters($request, $company);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        // Revenue from eligible sales orders.
        $orders = $this->applyOrderDates(
            $this->accessibleOrders($company, $filters['branch_id']),
            $filters
        );

        $totalRevenue = (float) (clone $orders)
            ->sum('orders.grand_total');

        // Estimate COGS using the current product variant cost price.
        $costLines = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin(
                'product_variants',
                'product_variants.id',
                '=',
                'order_items.product_variant_id'
            )
            ->where('orders.company_id', $company->id)
            ->whereIn('orders.order_status', [
                'confirmed',
                'processing',
                'ready',
                'completed',
            ])
            ->when($filters['branch_id'], fn ($query) =>
                $query->where('orders.branch_id', $filters['branch_id'])
            )
            ->whereBetween(DB::raw('DATE(orders.placed_at)'), [
                $filters['start_date'],
                $filters['end_date'],
            ]);

        $costSummary = (clone $costLines)
            ->selectRaw('COUNT(order_items.id) as total_lines')
            ->selectRaw(
                'SUM(CASE WHEN product_variants.cost_price > 0 THEN 1 ELSE 0 END) as costed_lines'
            )
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN product_variants.cost_price > 0 THEN order_items.quantity * product_variants.cost_price ELSE 0 END), 0) as estimated_cogs'
            )
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN product_variants.cost_price IS NULL OR product_variants.cost_price <= 0 THEN order_items.line_total ELSE 0 END), 0) as uncosted_sales_value'
            )
            ->first();

        $totalOrderLines = (int) ($costSummary->total_lines ?? 0);
        $costedLines = (int) ($costSummary->costed_lines ?? 0);
        $uncostedLines = max($totalOrderLines - $costedLines, 0);
        $estimatedCogs = (float) ($costSummary->estimated_cogs ?? 0);
        $uncostedSalesValue = (float) ($costSummary->uncosted_sales_value ?? 0);

        $costCoverage = $totalOrderLines > 0
            ? ($costedLines / $totalOrderLines) * 100
            : 0;

        // Expenses are counted by expense date, including unpaid expenses.
        $expenses = $this->accessibleExpenses(
            $company,
            $filters['branch_id']
        )->whereBetween('expenses.expense_date', [
            $filters['start_date'],
            $filters['end_date'],
        ]);

        $totalExpenses = (float) (clone $expenses)->sum('expenses.amount');

        $paidExpenses = (float) (clone $expenses)
            ->where('expenses.payment_status', 'paid')
            ->sum('expenses.amount');

        $unpaidExpenses = (float) (clone $expenses)
            ->where(function ($query) {
                $query->whereNull('expenses.payment_status')
                    ->orWhere('expenses.payment_status', '!=', 'paid');
            })
            ->sum('expenses.amount');

        $expenseBreakdown = (clone $expenses)
            ->leftJoin(
                'expense_categories',
                'expense_categories.id',
                '=',
                'expenses.expense_category_id'
            )
            ->selectRaw(
                "COALESCE(expense_categories.name, 'Uncategorized') as category_name"
            )
            ->selectRaw('COUNT(expenses.id) as expense_count')
            ->selectRaw('SUM(expenses.amount) as total_amount')
            ->selectRaw(
                "SUM(CASE WHEN expenses.payment_status = 'paid' THEN expenses.amount ELSE 0 END) as paid_amount"
            )
            ->selectRaw(
                "SUM(CASE WHEN expenses.payment_status IS NULL OR expenses.payment_status != 'paid' THEN expenses.amount ELSE 0 END) as unpaid_amount"
            )
            ->groupBy('expense_categories.name')
            ->orderByDesc('total_amount')
            ->get();

        $grossProfit = $totalRevenue - $estimatedCogs;
        $netProfit = $grossProfit - $totalExpenses;

        return view('admin.reports.profit-loss', compact(
            'filters',
            'branches',
            'totalRevenue',
            'estimatedCogs',
            'uncostedLines',
            'uncostedSalesValue',
            'totalOrderLines',
            'costedLines',
            'costCoverage',
            'totalExpenses',
            'paidExpenses',
            'unpaidExpenses',
            'expenseBreakdown',
            'grossProfit',
            'netProfit'
        ));
    }
}
