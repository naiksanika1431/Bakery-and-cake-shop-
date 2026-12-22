@extends('layouts.admin.app')

@section('title', 'Profit & Loss Report')
@section('page-heading', 'Profit & Loss Report')

@section('content')

@php
    $revenue       = (float) $totalRevenue;
    $cogs          = (float) $estimatedCogs;
    $gross         = (float) $grossProfit;
    $expensesTotal = (float) $totalExpenses;
    $net           = (float) $netProfit;

    $grossMargin = $revenue > 0 ? ($gross / $revenue) * 100 : 0;
    $netMargin   = $revenue > 0 ? ($net / $revenue) * 100 : 0;

    $plLabels  = ['Revenue', 'COGS', 'Gross Profit', 'Expenses', 'Net Profit'];
    $plValues  = [$revenue, $cogs, $gross, $expensesTotal, $net];
    $plPercent = array_map(fn ($v) => $revenue > 0 ? round(($v / $revenue) * 100, 2) : 0, $plValues);

    // Top 8 categories + "Others"
    $expenseCollection = collect($expenseBreakdown)->map(fn ($e) => [
        'label' => (string) $e->category_name,
        'value' => (float) $e->total_amount,
    ])->sortByDesc('value')->values();

    $topExpenses = $expenseCollection->take(8);
    $otherTotal  = $expenseCollection->slice(8)->sum('value');
    if ($otherTotal > 0) {
        $topExpenses->push(['label' => 'Others', 'value' => $otherTotal]);
    }

    $expenseLabels = $topExpenses->pluck('label')->map(fn ($l) => \Illuminate\Support\Str::limit($l, 22))->values()->all();
    $expenseValues = $topExpenses->pluck('value')->values()->all();

    $hasPlData      = collect($plValues)->contains(fn ($v) => $v != 0);
    $hasExpenseData = count($expenseValues) > 0 && array_sum($expenseValues) > 0;
@endphp

@include('admin.reports.partials._styles')

<style>
    .pl-page {
        --pl-cream: #F1E8DD;
        --pl-paper: #FFFFFF;
        --pl-brown: #4A2616;
        --pl-brown-2: #6B3A24;
        --pl-deep: #301c0d;
        --pl-muted: #85705F;
        --pl-line: #E6D7C7;
        --pl-gold: #C98B4B;
        --pl-green: #3E8E5A;
        --pl-red: #B6534D;
        --pl-amber: #D9A21B;
        padding: 22px;
        border-radius: 22px;
        background: var(--pl-cream);
        color: var(--pl-deep);
        font-family: 'DM Sans', sans-serif;
    }
    .pl-page *, .pl-page *::before, .pl-page *::after { box-sizing: border-box; }
    .pl-page h2, .pl-page h3, .pl-page h4, .pl-page h5 {
        font-family: 'DM Serif Display', Georgia, serif;
        color: var(--pl-brown);
    }

    /* Hero */
    .pl-hero {
        position: relative; overflow: hidden; isolation: isolate;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 22px;
        padding: 40px 44px; margin-bottom: 24px; border-radius: 24px; color: #fff;
        background:
            radial-gradient(circle at 88% 18%, rgba(255,255,255,.20), transparent 36%),
            radial-gradient(circle at 8% 110%, rgba(201,139,75,.45), transparent 42%),
            linear-gradient(125deg, #2a140a 0%, #5a2f1d 55%, #7a4429 100%);
        box-shadow: 0 18px 38px rgba(48,28,13,.28);
    }
    .pl-hero::before {
        content: ""; position: absolute; inset: 0; z-index: -1;
        background-image: radial-gradient(rgba(255,255,255,.12) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        -webkit-mask-image: linear-gradient(120deg, transparent 30%, #000 100%);
        mask-image: linear-gradient(120deg, transparent 30%, #000 100%);
    }
    .pl-circle { position: absolute; border-radius: 50%; z-index: -1; pointer-events: none; }
    .pl-circle.c1 { width: 300px; height: 300px; right: -90px; top: -120px; border: 1px solid rgba(255,255,255,.18); }
    .pl-circle.c2 { width: 200px; height: 200px; right: 50px; bottom: -110px; background: rgba(201,139,75,.22); }
    .pl-hero-left { display: flex; align-items: center; gap: 22px; flex: 1 1 480px; min-width: 0; }
    .pl-hero-badge {
        flex-shrink: 0; display: grid; place-items: center; width: 80px; height: 80px;
        border-radius: 22px; font-size: 2.1rem; color: #fff;
        background: linear-gradient(135deg, rgba(255,255,255,.28), rgba(255,255,255,.08));
        border: 1px solid rgba(255,255,255,.35);
        box-shadow: 0 10px 28px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.4);
    }
    .pl-eyebrow {
        display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 30px;
        background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.22);
        color: #F1E1D0; font-size: .68rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase;
    }
    .pl-eyebrow i { color: #F2C48D; }
    .pl-hero h2 {
        margin: 12px 0 8px; color: #fff; line-height: 1.1;
        font-size: clamp(1.9rem, 3.4vw, 2.7rem); text-shadow: 0 2px 14px rgba(0,0,0,.25);
    }
    .pl-hero h2 span {
        background: linear-gradient(90deg, #F8D9B0, #E9A767);
        -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .pl-hero p { margin: 0; color: rgba(255,255,255,.84); font-size: .92rem; }
    .pl-hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .pl-btn {
        display: inline-flex; align-items: center; gap: 8px; padding: 11px 20px; border-radius: 10px;
        font-weight: 800; font-size: .85rem; text-decoration: none; cursor: pointer; transition: .2s ease;
    }
    .pl-btn-light { background: #fff; color: var(--pl-brown); border: 0; }
    .pl-btn-light:hover { transform: translateY(-2px); color: var(--pl-brown); box-shadow: 0 8px 18px rgba(0,0,0,.2); }
    .pl-btn-outline { background: rgba(255,255,255,.1); color: #fff; border: 1px solid rgba(255,255,255,.4); }
    .pl-btn-outline:hover { background: rgba(255,255,255,.22); color: #fff; transform: translateY(-2px); }

    /* Notice */
    .pl-notice {
        display: flex; gap: 14px; padding: 16px 18px; margin-bottom: 22px;
        border: 1px solid #F0D9A8; border-radius: 16px; background: #FFF8E8; color: #6b4a12; font-size: .86rem;
    }
    .pl-notice-icon {
        flex: 0 0 38px; width: 38px; height: 38px; display: grid; place-items: center;
        border-radius: 11px; background: #FBE7B5; color: #a56b00; font-size: 1.1rem;
    }

    /* KPI */
    .pl-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 15px; margin-bottom: 22px; }
    .pl-kpi {
        position: relative; padding: 20px; border: 1px solid var(--pl-line); border-radius: 16px;
        background: var(--pl-paper); border-top: 4px solid var(--accent, #4A2616);
        box-shadow: 0 6px 18px rgba(48,28,13,.05); transition: .2s ease; min-width: 0;
    }
    .pl-kpi:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(48,28,13,.1); }
    .pl-kpi-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .pl-kpi-label { color: var(--pl-muted); font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; }
    .pl-kpi-icon {
        display: grid; place-items: center; width: 38px; height: 38px; border-radius: 11px; flex-shrink: 0;
        background: color-mix(in srgb, var(--accent, #4A2616) 14%, #fff); color: var(--accent, #4A2616); font-size: 1.05rem;
    }
    .pl-kpi-value { display: block; margin-top: 12px; font-size: clamp(1.25rem, 1.9vw, 1.65rem); font-weight: 800; color: var(--pl-brown); overflow-wrap: anywhere; }
    .pl-kpi-note { display: block; margin-top: 5px; color: var(--pl-muted); font-size: .72rem; }
    .pl-pos { color: var(--pl-green) !important; }
    .pl-neg { color: var(--pl-red) !important; }

    /* Panels */
    .pl-panel {
        padding: 23px; margin-bottom: 22px; border: 1px solid var(--pl-line);
        border-radius: 18px; background: var(--pl-paper); box-shadow: 0 8px 24px rgba(48,28,13,.06);
    }
    .pl-panel-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
    .pl-panel-head h5 { margin: 0; font-size: 1.2rem; }
    .pl-panel-head small { display: block; color: var(--pl-muted); font-size: .76rem; margin-top: 2px; }
    .pl-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 6px 13px; border-radius: 30px;
        background: #F6EEE5; color: var(--pl-brown-2); font-size: .72rem; font-weight: 700;
    }

    /* Charts */
    .pl-chart-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 22px; }
    .pl-chart-grid .pl-panel { margin-bottom: 0; }
    .pl-chart-box { position: relative; height: 330px; width: 100%; }
    .pl-chart-empty { display: grid; place-items: center; height: 100%; color: var(--pl-muted); font-size: .88rem; text-align: center; }

    /* Margin chips */
    .pl-margins { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
    .pl-margin-chip {
        padding: 8px 14px; border-radius: 12px; background: #FBF7F2; border: 1px solid var(--pl-line);
        font-size: .78rem; color: var(--pl-muted); font-weight: 600;
    }
    .pl-margin-chip strong { color: var(--pl-brown); margin-left: 4px; }

    /* Tables */
    .pl-table-wrap { overflow-x: auto; }
    .pl-table { width: 100%; border-collapse: collapse; }
    .pl-table th, .pl-table td { padding: 13px 14px; border-bottom: 1px solid var(--pl-line); font-size: .86rem; text-align: left; }
    .pl-table thead th {
        background: #F6EEE5; color: var(--pl-muted); font-size: .7rem; text-transform: uppercase;
        letter-spacing: .06em; white-space: nowrap;
    }
    .pl-table tbody tr:hover { background: #FBF6F0; }
    .pl-table tbody tr:last-child td { border-bottom: 0; }
    .pl-table .num { text-align: right; }
    .pl-table tfoot td { background: #F6EEE5; font-weight: 800; border-bottom: 0; }
    .pl-statement th { font-weight: 600; color: #4b3a2e; width: 62%; }
    .pl-statement tr.pl-total th, .pl-statement tr.pl-total td { background: #F6EEE5; font-weight: 800; color: var(--pl-brown); }
    .pl-statement tr.pl-final th, .pl-statement tr.pl-final td {
        background: linear-gradient(120deg, #4A2616, #6B3A24); color: #fff; font-weight: 800; font-size: .95rem;
    }
    .pl-dot { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: 8px; vertical-align: middle; }
    .pl-empty { padding: 26px !important; text-align: center !important; color: var(--pl-muted); }

    /* Coverage */
    .pl-cov-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 16px; }
    .pl-cov-stat { padding: 16px; border: 1px solid var(--pl-line); border-radius: 14px; background: #FBF7F2; }
    .pl-cov-stat span { display: block; color: var(--pl-muted); font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; }
    .pl-cov-stat strong { display: block; margin-top: 6px; font-size: 1.5rem; font-weight: 800; color: var(--pl-brown); }
    .pl-progress { height: 11px; border-radius: 20px; background: #EBDDCD; overflow: hidden; margin-bottom: 16px; }
    .pl-progress div { height: 100%; border-radius: 20px; background: linear-gradient(90deg, #3E8E5A, #7BC08F); }
    .pl-alert { padding: 14px 16px; border-radius: 12px; font-size: .86rem; }
    .pl-alert-danger { background: #FDECEA; color: #8a2b25; border: 1px solid #F5C6C1; }
    .pl-alert-success { background: #E9F6EE; color: #20613a; border: 1px solid #BFE3CC; }

    @media (max-width: 1200px) {
        .pl-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .pl-chart-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 760px) {
        .pl-hero { padding: 28px 22px; }
        .pl-hero-left { flex-direction: column; align-items: flex-start; }
        .pl-cov-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .pl-page { padding: 12px; }
        .pl-kpi-grid, .pl-cov-grid { grid-template-columns: 1fr; }
        .pl-panel { padding: 16px; }
    }

    @media print {
        @page { size: A4 landscape; margin: 10mm; }
        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .report-no-print, .main-sidebar, .main-header, .app-header, .sidebar, .navbar, footer { display: none !important; }
        .pl-page { padding: 0; background: #fff; }
        .pl-hero, .pl-panel, .pl-kpi { box-shadow: none; break-inside: avoid; }
        .pl-chart-grid { break-inside: avoid; }
    }
</style>

<div class="pl-page report-page">

    {{-- Hero --}}
    <section class="pl-hero">
        <span class="pl-circle c1"></span>
        <span class="pl-circle c2"></span>

        <div class="pl-hero-left">
            <div class="pl-hero-badge"><i class="bi bi-graph-up-arrow"></i></div>
            <div>
                <span class="pl-eyebrow"><i class="bi bi-stars"></i> Financial Analytics</span>
                <h2>Profit &amp; <span>Loss Report</span></h2>
                <p>Revenue, estimated product costs and operating expenses</p>
            </div>
        </div>

        <div class="pl-hero-actions report-no-print">
            <button type="button" class="pl-btn pl-btn-light" onclick="window.print()">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="{{ route('admin.reports.dashboard', request()->query()) }}" class="pl-btn pl-btn-outline">
                <i class="bi bi-arrow-left"></i> Reports Dashboard
            </a>
        </div>
    </section>

    {{-- Filters --}}
    <div class="report-no-print">
        @include('admin.reports.partials._filters', [
            'filterRoute' => route('admin.reports.profit-loss'),
            'filters' => $filters,
            'branches' => $branches
        ])
    </div>

    {{-- Notice --}}
    <div class="pl-notice">
        <div class="pl-notice-icon"><i class="bi bi-info-circle"></i></div>
        <div>
            <strong>Estimated financial report:</strong>
            COGS uses current product variant cost prices, not historical purchase costs.
            Profit figures are provisional where product costs are missing.
            Expenses are included by expense date whether paid or unpaid.
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="pl-kpi-grid">
        <div class="pl-kpi" style="--accent:#4A2616;">
            <div class="pl-kpi-top">
                <span class="pl-kpi-label">Sales Revenue</span>
                <span class="pl-kpi-icon"><i class="bi bi-cash-stack"></i></span>
            </div>
            <strong class="pl-kpi-value">₹{{ number_format($revenue, 2) }}</strong>
            <span class="pl-kpi-note">Eligible orders by order date</span>
        </div>

        <div class="pl-kpi" style="--accent:#B6534D;">
            <div class="pl-kpi-top">
                <span class="pl-kpi-label">Estimated COGS</span>
                <span class="pl-kpi-icon"><i class="bi bi-box-seam"></i></span>
            </div>
            <strong class="pl-kpi-value pl-neg">₹{{ number_format($cogs, 2) }}</strong>
            <span class="pl-kpi-note">Cost of products sold</span>
        </div>

        <div class="pl-kpi" style="--accent:#D9A21B;">
            <div class="pl-kpi-top">
                <span class="pl-kpi-label">Operating Expenses</span>
                <span class="pl-kpi-icon"><i class="bi bi-receipt-cutoff"></i></span>
            </div>
            <strong class="pl-kpi-value" style="color:#b9830f;">₹{{ number_format($expensesTotal, 2) }}</strong>
            <span class="pl-kpi-note">Paid and unpaid expenses</span>
        </div>

        <div class="pl-kpi" style="--accent: {{ $net >= 0 ? '#3E8E5A' : '#B6534D' }};">
            <div class="pl-kpi-top">
                <span class="pl-kpi-label">Estimated Net Profit</span>
                <span class="pl-kpi-icon">
                    <i class="bi {{ $net >= 0 ? 'bi-graph-up' : 'bi-graph-down' }}"></i>
                </span>
            </div>
            <strong class="pl-kpi-value {{ $net >= 0 ? 'pl-pos' : 'pl-neg' }}">₹{{ number_format($net, 2) }}</strong>
            <span class="pl-kpi-note">Revenue − COGS − Expenses</span>
        </div>
    </div>

    {{-- Charts --}}
    <div class="pl-chart-grid">
        <section class="pl-panel">
            <div class="pl-panel-head">
                <div>
                    <h5>Profit &amp; Loss Overview</h5>
                    <small>Amount (₹) &amp; share of revenue (%)</small>
                </div>
                <span class="pl-pill"><i class="bi bi-bar-chart-line"></i> Financial Summary</span>
            </div>

            <div class="pl-chart-box">
                @if($hasPlData)
                    <canvas id="profitLossChart"></canvas>
                @else
                    <div class="pl-chart-empty">No financial data found for the selected filters.</div>
                @endif
            </div>

            <div class="pl-margins">
                <span class="pl-margin-chip">Gross margin <strong>{{ number_format($grossMargin, 1) }}%</strong></span>
                <span class="pl-margin-chip">Net margin
                    <strong class="{{ $net >= 0 ? 'pl-pos' : 'pl-neg' }}">{{ number_format($netMargin, 1) }}%</strong>
                </span>
            </div>
        </section>

        <section class="pl-panel">
            <div class="pl-panel-head">
                <div>
                    <h5>Expense Breakdown</h5>
                    <small>Share by expense category</small>
                </div>
                <span class="pl-pill"><i class="bi bi-pie-chart"></i> Categories</span>
            </div>

            <div class="pl-chart-box">
                @if($hasExpenseData)
                    <canvas id="expensePieChart"></canvas>
                @else
                    <div class="pl-chart-empty">No expenses found for the selected filters.</div>
                @endif
            </div>
        </section>
    </div>

    {{-- P&L Statement --}}
    <section class="pl-panel">
        <div class="pl-panel-head">
            <div>
                <h5>Profit &amp; Loss Statement</h5>
                <small>Estimated statement for the selected period</small>
            </div>
            <span class="pl-pill"><i class="bi bi-file-earmark-text"></i> Summary</span>
        </div>

        <div class="pl-table-wrap">
            <table class="pl-table pl-statement">
                <tbody>
                    <tr>
                        <th>Sales Revenue</th>
                        <td class="num"><strong>₹{{ number_format($revenue, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Less: Estimated Cost of Goods Sold</th>
                        <td class="num pl-neg">(₹{{ number_format($cogs, 2) }})</td>
                    </tr>
                    <tr class="pl-total">
                        <th>Estimated Gross Profit</th>
                        <td class="num">₹{{ number_format($gross, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Less: Operating Expenses</th>
                        <td class="num pl-neg">(₹{{ number_format($expensesTotal, 2) }})</td>
                    </tr>
                    <tr class="pl-final">
                        <th>Estimated Net Profit / (Loss)</th>
                        <td class="num">₹{{ number_format($net, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Cost coverage --}}
    <section class="pl-panel">
        <div class="pl-panel-head">
            <div>
                <h5>Product Cost Coverage</h5>
                <small>How many order lines have a valid product cost</small>
            </div>
            <span class="pl-pill"><i class="bi bi-shield-check"></i> Data Quality</span>
        </div>

        <div class="pl-cov-grid">
            <div class="pl-cov-stat">
                <span>Total Order Lines</span>
                <strong>{{ number_format($totalOrderLines) }}</strong>
            </div>
            <div class="pl-cov-stat">
                <span>Costed Lines</span>
                <strong class="pl-pos">{{ number_format($costedLines) }}</strong>
            </div>
            <div class="pl-cov-stat">
                <span>Uncosted Lines</span>
                <strong class="pl-neg">{{ number_format($uncostedLines) }}</strong>
            </div>
            <div class="pl-cov-stat">
                <span>Cost Coverage</span>
                <strong>{{ number_format($costCoverage, 1) }}%</strong>
            </div>
        </div>

        <div class="pl-progress">
            <div style="width: {{ min(max((float) $costCoverage, 0), 100) }}%"></div>
        </div>

        @if($uncostedLines > 0)
            <div class="pl-alert pl-alert-danger">
                <strong>{{ number_format($uncostedLines) }} order line(s)</strong>
                have missing or zero product variant costs. Their sales value is
                <strong>₹{{ number_format($uncostedSalesValue, 2) }}</strong>.
                Estimated profit may be overstated until these costs are entered.
            </div>
        @else
            <div class="pl-alert pl-alert-success">
                All order lines in this period have a positive product variant cost.
            </div>
        @endif
    </section>

    {{-- Expense table --}}
    <section class="pl-panel">
        <div class="pl-panel-head">
            <div>
                <h5>Expense Breakdown by Category</h5>
                <small>Paid and unpaid operating expenses</small>
            </div>
            <span class="pl-pill"><i class="bi bi-wallet2"></i> Expenses</span>
        </div>

        <div class="pl-table-wrap">
            <table class="pl-table">
                <thead>
                    <tr>
                        <th>Expense Category</th>
                        <th class="num">Expense Count</th>
                        <th class="num">Total Expense</th>
                        <th class="num">Paid</th>
                        <th class="num">Unpaid</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenseBreakdown as $expense)
                        <tr>
                            <td>
                                <span class="pl-dot" data-color-index="{{ $loop->index }}"></span>
                                {{ $expense->category_name }}
                            </td>
                            <td class="num">{{ $expense->expense_count }}</td>
                            <td class="num"><strong>₹{{ number_format((float) $expense->total_amount, 2) }}</strong></td>
                            <td class="num pl-pos">₹{{ number_format((float) $expense->paid_amount, 2) }}</td>
                            <td class="num" style="color:#b9830f;">₹{{ number_format((float) $expense->unpaid_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="pl-empty">No expenses found for the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>

                @if($expenseBreakdown->isNotEmpty())
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td class="num">{{ $expenseBreakdown->sum('expense_count') }}</td>
                            <td class="num">₹{{ number_format($expensesTotal, 2) }}</td>
                            <td class="num">₹{{ number_format((float) $paidExpenses, 2) }}</td>
                            <td class="num">₹{{ number_format((float) $unpaidExpenses, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        console.error('Chart.js failed to load.');
        return;
    }

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#85705F';

    const money = value => '₹' + Number(value || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    const palette = [
        '#4A2616',
        '#C98B4B',
        '#8C5A3C',
        '#D9B48F',
        '#6B3A24',
        '#A67B5B',
        '#E6CBA8',
        '#3E8E5A',
        '#B6534D',
        '#D9A21B',
        '#2F6F8F',
        '#7A5CB0'
    ];

    // Match expense table dots with pie chart colors.
    document.querySelectorAll('.pl-dot[data-color-index]').forEach(function (dot) {
        const index = parseInt(dot.getAttribute('data-color-index'), 10) || 0;
        dot.style.backgroundColor = palette[index % palette.length];
    });

    const plLabels = @json($plLabels);
    const plValues = @json($plValues);
    const revenue = {{ $revenue }};
    const netPositive = {{ $net >= 0 ? 'true' : 'false' }};

    // Financial percentage relative to revenue.
    const percentageValues = plValues.map(function (value) {
        return revenue > 0 ? (Number(value) / revenue) * 100 : 0;
    });

    // PROFIT & LOSS OVERVIEW
    const plCanvas = document.getElementById('profitLossChart');

    if (plCanvas) {

        new Chart(plCanvas.getContext('2d'), {

            type: 'bar',

            data: {
                labels: plLabels,

                datasets: [
                    {
                        type: 'bar',
                        label: 'Financial Amount (₹)',
                        data: plValues,

                        backgroundColor: function (context) {
                            const chart = context.chart;
                            const area = chart.chartArea;

                            if (!area) {
                                return 'rgba(107, 58, 36, 0.85)';
                            }

                            const gradient = chart.ctx.createLinearGradient(
                                0,
                                area.top,
                                0,
                                area.bottom
                            );

                            gradient.addColorStop(0, 'rgba(107, 58, 36, 0.95)');
                            gradient.addColorStop(1, 'rgba(201, 139, 75, 0.55)');

                            return gradient;
                        },

                        borderColor: [
                            '#4A2616',
                            '#B6534D',
                            '#3E8E5A',
                            '#D9A21B',
                            netPositive ? '#3E8E5A' : '#B6534D'
                        ],

                        borderWidth: 1.5,
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 48,
                        order: 2
                    },

                    {
                        type: 'line',
                        label: 'Percentage of Revenue (%)',
                        data: percentageValues,

                        yAxisID: 'y1',

                        borderColor: '#301C0D',
                        backgroundColor: '#C98B4B',
                        borderWidth: 2.5,

                        pointBackgroundColor: '#C98B4B',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 8,

                        tension: 0.4,
                        fill: false,
                        order: 1
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                animation: {
                    duration: 1100,
                    easing: 'easeOutQuart'
                },

                plugins: {

                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 8,
                            padding: 18,
                            font: {
                                size: 11,
                                weight: '600'
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#301C0D',
                        titleColor: '#F8D9B0',
                        bodyColor: '#FFFFFF',
                        padding: 13,
                        cornerRadius: 10,
                        displayColors: true,

                        callbacks: {
                            label: function (context) {
                                if (context.dataset.yAxisID === 'y1') {
                                    return ' ' + context.dataset.label + ': ' +
                                        Number(context.raw).toFixed(1) + '%';
                                }

                                return ' ' + context.dataset.label + ': ' +
                                    money(context.raw);
                            }
                        }
                    }
                },

                scales: {

                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            font: {
                                weight: '600',
                                size: 11
                            },
                            color: '#6B3A24'
                        },

                        border: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,

                        grid: {
                            color: 'rgba(133, 112, 95, 0.13)',
                            drawBorder: false
                        },

                        ticks: {
                            callback: function (value) {
                                return '₹' + Number(value).toLocaleString('en-IN');
                            },
                            font: {
                                size: 10
                            }
                        },

                        border: {
                            display: false
                        }
                    },

                    y1: {
                        position: 'right',
                        beginAtZero: true,

                        grid: {
                            drawOnChartArea: false
                        },

                        ticks: {
                            callback: function (value) {
                                return Number(value).toFixed(0) + '%';
                            },
                            font: {
                                size: 10
                            }
                        },

                        border: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // EXPENSE BREAKDOWN PIE CHART
    const pieCanvas = document.getElementById('expensePieChart');

    if (pieCanvas) {

        const expenseLabels = @json($expenseLabels);
        const expenseValues = @json($expenseValues);

        new Chart(pieCanvas.getContext('2d'), {

            type: 'pie',

            data: {
                labels: expenseLabels,

                datasets: [{
                    data: expenseValues,

                    backgroundColor: expenseLabels.map(function (_, index) {
                        return palette[index % palette.length];
                    }),

                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 12,
                    spacing: 2
                }]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 1100,
                    easing: 'easeOutQuart'
                },

                plugins: {

                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 9,
                            boxHeight: 9,
                            padding: 15,

                            color: '#6B3A24',

                            font: {
                                size: 11,
                                weight: '600'
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#301C0D',
                        titleColor: '#F8D9B0',
                        bodyColor: '#FFFFFF',
                        padding: 13,
                        cornerRadius: 10,

                        callbacks: {

                            label: function (context) {

                                const total = context.dataset.data.reduce(
                                    (sum, value) => sum + Number(value || 0),
                                    0
                                );

                                const amount = Number(context.parsed || 0);

                                const percentage = total > 0
                                    ? ((amount / total) * 100).toFixed(1)
                                    : '0.0';

                                return ' ' + context.label + ': ' +
                                    money(amount) + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

@endsection