@extends('layouts.admin.app')

@section('content')
<div class="container-fluid report-page">

    @include('admin.reports.partials._styles')

    <section class="report-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>Profit &amp; Loss Report</h2>
                <p class="mb-0">Revenue, estimated product costs and operating expenses</p>
            </div>
            <div class="d-flex gap-2 report-no-print">
                <button type="button" class="btn btn-light" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
                <a href="{{ route('admin.reports.dashboard', request()->query()) }}"
                   class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Reports Dashboard
                </a>
            </div>
        </div>
    </section>

    @include('admin.reports.partials._filters', [
        'filterRoute' => route('admin.reports.profit-loss'),
        'filters' => $filters,
        'branches' => $branches
    ])

    <div class="alert alert-warning border-0 shadow-sm mb-4">
        <strong><i class="bi bi-info-circle me-1"></i> Estimated financial report:</strong>
        COGS uses current product variant cost prices, not historical purchase costs.
        Profit figures are provisional where product costs are missing.
        Expenses are included by expense date whether paid or unpaid.
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Sales Revenue</div>
                    <h3 class="mt-2 mb-0">₹{{ number_format($totalRevenue, 2) }}</h3>
                    <small class="text-muted">Eligible orders by order date</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Estimated COGS</div>
                    <h3 class="mt-2 mb-0 text-danger">₹{{ number_format($estimatedCogs, 2) }}</h3>
                    <small class="text-muted">Cost of products sold</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Operating Expenses</div>
                    <h3 class="mt-2 mb-0 text-warning">₹{{ number_format($totalExpenses, 2) }}</h3>
                    <small class="text-muted">Paid and unpaid expenses</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Estimated Net Profit</div>
                    <h3 class="mt-2 mb-0 {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                        ₹{{ number_format($netProfit, 2) }}
                    </h3>
                    <small class="text-muted">Revenue − COGS − Expenses</small>
                </div>
            </div>
        </div>
    </div>

    <section class="report-panel mb-4">
        <h5 class="mb-3">Profit &amp; Loss Statement</h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <tbody>
                    <tr>
                        <th>Sales Revenue</th>
                        <td class="text-end fw-semibold">
                            ₹{{ number_format($totalRevenue, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <th>Less: Estimated Cost of Goods Sold</th>
                        <td class="text-end text-danger">
                            (₹{{ number_format($estimatedCogs, 2) }})
                        </td>
                    </tr>
                    <tr class="table-light">
                        <th>Estimated Gross Profit</th>
                        <td class="text-end fw-bold">
                            ₹{{ number_format($grossProfit, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <th>Less: Operating Expenses</th>
                        <td class="text-end text-danger">
                            (₹{{ number_format($totalExpenses, 2) }})
                        </td>
                    </tr>
                    <tr class="table-light">
                        <th>Estimated Net Profit / (Loss)</th>
                        <td class="text-end fw-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                            ₹{{ number_format($netProfit, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="report-panel mb-4">
        <h5 class="mb-3">Product Cost Coverage</h5>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="text-muted small">Total Order Lines</div>
                <h4>{{ number_format($totalOrderLines) }}</h4>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Costed Lines</div>
                <h4 class="text-success">{{ number_format($costedLines) }}</h4>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Uncosted Lines</div>
                <h4 class="text-danger">{{ number_format($uncostedLines) }}</h4>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Cost Coverage</div>
                <h4>{{ number_format($costCoverage, 1) }}%</h4>
            </div>
        </div>

        <div class="progress mb-3" style="height: 12px;">
            <div class="progress-bar bg-success"
                 role="progressbar"
                 style="width: {{ min(max($costCoverage, 0), 100) }}%"
                 aria-valuenow="{{ $costCoverage }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
        </div>

        @if($uncostedLines > 0)
            <div class="alert alert-danger mb-0">
                <strong>{{ number_format($uncostedLines) }} order line(s)</strong>
                have missing or zero product variant costs.
                Their sales value is
                <strong>₹{{ number_format($uncostedSalesValue, 2) }}</strong>.
                Estimated profit may be overstated until these costs are entered.
            </div>
        @else
            <div class="alert alert-success mb-0">
                All order lines in this period have a positive product variant cost.
            </div>
        @endif
    </section>

    <section class="report-panel mb-4">
        <h5 class="mb-3">Expense Breakdown by Category</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Expense Category</th>
                        <th class="text-end">Expense Count</th>
                        <th class="text-end">Total Expense</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Unpaid</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenseBreakdown as $expense)
                        <tr>
                            <td>{{ $expense->category_name }}</td>
                            <td class="text-end">{{ $expense->expense_count }}</td>
                            <td class="text-end fw-semibold">
                                ₹{{ number_format($expense->total_amount, 2) }}
                            </td>
                            <td class="text-end text-success">
                                ₹{{ number_format($expense->paid_amount, 2) }}
                            </td>
                            <td class="text-end text-warning">
                                ₹{{ number_format($expense->unpaid_amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No expenses found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($expenseBreakdown->isNotEmpty())
                    <tfoot>
                        <tr class="fw-bold">
                            <td>Total</td>
                            <td class="text-end">{{ $expenseBreakdown->sum('expense_count') }}</td>
                            <td class="text-end">₹{{ number_format($totalExpenses, 2) }}</td>
                            <td class="text-end">₹{{ number_format($paidExpenses, 2) }}</td>
                            <td class="text-end">₹{{ number_format($unpaidExpenses, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

</div>
@endsection
