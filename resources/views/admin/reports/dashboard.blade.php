@extends('layouts.admin.app')

@section('title', 'Sales & Financial Reports')
@section('page-heading', 'Sales & Financial Reports')

@section('content')

@php
    $chartDaily = collect($dailySales)->sortBy('report_date')->values();

    $salesLabels = $chartDaily->map(fn ($d) => \Carbon\Carbon::parse($d->report_date)->format('d M'))->all();
    $salesValues = $chartDaily->map(fn ($d) => (float) $d->total_sales)->all();
    $orderValues = $chartDaily->map(fn ($d) => (int) $d->total_orders)->all();

    $productLabels = collect($topProducts)->pluck('product_name')->all();
    $productValues = collect($topProducts)->map(fn ($p) => (float) $p->total_sales)->all();

    $financeValues = [
        (float) $totalCollected,
        (float) $pendingCollections,
        (float) $totalExpenses,
    ];

    $avgOrder = (int) $totalOrders > 0 ? (float) $totalSales / (int) $totalOrders : 0;
    $collectionRate = (float) $totalSales > 0 ? min(100, ((float) $totalCollected / (float) $totalSales) * 100) : 0;
@endphp

<style>
    .report-dashboard {
        --r-cream: #F1E8DD;
        --r-paper: #FFFFFF;
        --r-brown: #4A2616;
        --r-brown-2: #6B3A24;
        --r-deep: #301c0d;
        --r-muted: #85705F;
        --r-line: #E6D7C7;
        --r-gold: #C98B4B;
        padding: 22px;
        border-radius: 22px;
        background: var(--r-cream);
        color: var(--r-deep);
        font-family: 'DM Sans', sans-serif;
    }
    .report-dashboard *, .report-dashboard *::before, .report-dashboard *::after { box-sizing: border-box; }
    .report-dashboard h2, .report-dashboard h3, .report-dashboard h4 {
        font-family: 'DM Serif Display', Georgia, serif; color: var(--r-brown);
    }

    /* ============ HERO ============ */
    .report-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 24px;
        padding: 44px 46px;
        margin-bottom: 24px;
        border-radius: 24px;
        color: #fff;
        background:
            radial-gradient(circle at 88% 18%, rgba(255,255,255,.20), transparent 36%),
            radial-gradient(circle at 8% 110%, rgba(201,139,75,.45), transparent 42%),
            linear-gradient(125deg, #2a140a 0%, #5a2f1d 55%, #7a4429 100%);
        box-shadow: 0 18px 38px rgba(48,28,13,.28);
        isolation: isolate;
    }
    .report-hero::before {
        content: "";
        position: absolute; inset: 0; z-index: -1;
        background-image: radial-gradient(rgba(255,255,255,.12) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        mask-image: linear-gradient(120deg, transparent 30%, #000 100%);
        -webkit-mask-image: linear-gradient(120deg, transparent 30%, #000 100%);
    }
    .hero-circle {
        position: absolute; border-radius: 50%; z-index: -1; pointer-events: none;
    }
    .hero-circle.c1 {
        width: 320px; height: 320px; right: -90px; top: -120px;
        border: 1px solid rgba(255,255,255,.18);
    }
    .hero-circle.c2 {
        width: 220px; height: 220px; right: 40px; bottom: -110px;
        background: rgba(201,139,75,.22);
        filter: blur(2px);
    }
    .hero-circle.c3 {
        width: 120px; height: 120px; left: 42%; top: -60px;
        border: 1px dashed rgba(255,255,255,.25);
    }

    .hero-left { display: flex; align-items: center; gap: 24px; min-width: 0; flex: 1 1 520px; }
    .hero-badge {
        flex-shrink: 0;
        display: grid; place-items: center;
        width: 84px; height: 84px; border-radius: 24px;
        font-size: 2.3rem; color: #fff;
        background: linear-gradient(135deg, rgba(255,255,255,.28), rgba(255,255,255,.08));
        border: 1px solid rgba(255,255,255,.35);
        box-shadow: 0 10px 28px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.4);
        backdrop-filter: blur(6px);
    }
    .hero-eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 14px; border-radius: 30px;
        background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.22);
        color: #F1E1D0; font-size: .68rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase;
    }
    .hero-eyebrow i { color: #F2C48D; }
    .report-hero h2 {
        margin: 14px 0 10px; color: #fff;
        font-size: clamp(2rem, 3.6vw, 2.9rem); line-height: 1.1;
        text-shadow: 0 2px 14px rgba(0,0,0,.25);
    }
    .report-hero h2 span {
        background: linear-gradient(90deg, #F8D9B0, #E9A767);
        -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .report-hero p { margin: 0; color: rgba(255,255,255,.84); max-width: 590px; font-size: .94rem; line-height: 1.6; }

    .hero-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
    .hero-chip {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 7px 14px; border-radius: 30px; font-size: .76rem; font-weight: 700; color: #fff;
        background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
        transition: .2s ease;
    }
    .hero-chip i { color: #F2C48D; }
    .hero-chip:hover { background: rgba(255,255,255,.2); transform: translateY(-2px); }

    .hero-date-card {
        flex-shrink: 0; text-align: center; min-width: 140px;
        padding: 18px 26px; border-radius: 20px;
        background: linear-gradient(160deg, rgba(255,255,255,.2), rgba(255,255,255,.06));
        border: 1px solid rgba(255,255,255,.32);
        box-shadow: 0 12px 28px rgba(0,0,0,.25);
        backdrop-filter: blur(8px);
    }
    .hero-date-card .day { font-size: .7rem; letter-spacing: .18em; text-transform: uppercase; color: #F1D9BF; font-weight: 800; }
    .hero-date-card .num { font-family: 'DM Serif Display', Georgia, serif; font-size: 3rem; line-height: 1; margin: 6px 0 4px; color: #fff; }
    .hero-date-card .month { font-size: .85rem; color: #F8E9D8; font-weight: 700; }

    /* ============ PANELS ============ */
    .report-filter, .report-panel {
        padding: 23px; margin-bottom: 22px; border: 1px solid var(--r-line);
        border-radius: 18px; background: var(--r-paper); box-shadow: 0 8px 24px rgba(48,28,13,.06);
    }
    .report-section-heading { margin: 0 0 17px; font-size: 1.3rem; }
    .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; }
    .panel-head h3 { margin: 0; font-size: 1.2rem; }
    .panel-head span { color: var(--r-muted); font-size: .75rem; font-weight: 600; }

    /* Filters */
    .report-filter-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); align-items: end; gap: 15px; }
    .report-dashboard label { display: block; margin-bottom: 7px; color: var(--r-muted); font-size: .75rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; }
    .report-dashboard input, .report-dashboard select {
        width: 100%; min-height: 44px; padding: 9px 12px; border: 1px solid var(--r-line);
        border-radius: 10px; background: #FBF7F2; color: var(--r-deep); outline: none;
    }
    .report-dashboard input:focus, .report-dashboard select:focus {
        border-color: var(--r-brown); box-shadow: 0 0 0 3px rgba(74,38,22,.1); background: #fff;
    }
    .report-btn {
        display: inline-flex; justify-content: center; align-items: center; gap: 8px;
        width: 100%; min-height: 44px; padding: 10px 18px; border: 0; border-radius: 10px;
        background: linear-gradient(120deg, #4A2616, #6B3A24); color: #fff !important;
        font-weight: 800; text-decoration: none; cursor: pointer;
        box-shadow: 0 5px 14px rgba(74,38,22,.28); transition: .2s ease;
    }
    .report-btn:hover { transform: translateY(-2px); box-shadow: 0 9px 20px rgba(74,38,22,.34); }

    /* Report link cards */
    .report-card-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .report-link-card {
        position: relative; display: flex; flex-direction: column; min-height: 168px; padding: 21px;
        overflow: hidden; border: 1px solid var(--r-line); border-radius: 17px; background: var(--r-paper);
        color: var(--r-deep); text-decoration: none; box-shadow: 0 7px 20px rgba(48,28,13,.06);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .report-link-card::after {
        content: ""; position: absolute; left: 0; bottom: 0; width: 100%; height: 4px;
        background: linear-gradient(90deg, #4A2616, #C98B4B); transform: scaleX(0); transform-origin: left; transition: .3s ease;
    }
    .report-link-card:hover { transform: translateY(-5px); box-shadow: 0 16px 30px rgba(48,28,13,.14); color: var(--r-deep); border-color: #cdb49d; }
    .report-link-card:hover::after { transform: scaleX(1); }
    .report-link-icon {
        display: grid; place-items: center; width: 50px; height: 50px; margin-bottom: 15px;
        border-radius: 14px; background: linear-gradient(135deg, #F1E3D3, #E2CDB8); color: var(--r-brown); font-size: 1.4rem;
    }
    .report-link-card h4 { margin: 0 0 6px; font-size: 1.1rem; }
    .report-link-card p { margin: 0; color: var(--r-muted); font-size: .78rem; line-height: 1.5; }
    .report-link-arrow { position: absolute; right: 19px; top: 21px; color: var(--r-muted); transition: .2s; }
    .report-link-card:hover .report-link-arrow { color: var(--r-brown); transform: translate(2px, -2px); }

    /* Stats */
    .report-stat-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 15px; margin-bottom: 22px; }
    .report-stat {
        position: relative; min-width: 0; padding: 19px; border: 1px solid var(--r-line);
        border-radius: 16px; background: var(--r-paper); box-shadow: 0 6px 18px rgba(48,28,13,.05);
        border-top: 4px solid var(--accent, #4A2616); transition: .2s ease;
    }
    .report-stat:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(48,28,13,.1); }
    .report-stat-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .report-stat-label { color: var(--r-muted); font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; }
    .report-stat-icon {
        display: grid; place-items: center; width: 36px; height: 36px; border-radius: 10px;
        background: color-mix(in srgb, var(--accent, #4A2616) 14%, #fff); color: var(--accent, #4A2616); font-size: 1rem; flex-shrink: 0;
    }
    .report-stat-value { display: block; margin-top: 12px; color: var(--r-brown); font-size: clamp(1.2rem, 1.8vw, 1.6rem); font-weight: 800; overflow-wrap: anywhere; }
    .report-stat-note { display: block; margin-top: 5px; color: var(--r-muted); font-size: .7rem; line-height: 1.4; }

    /* Charts */
    .chart-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 22px; }
    .chart-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px; }
    .chart-box { position: relative; height: 320px; }
    .chart-box.small { height: 290px; }
    .chart-empty { display: grid; place-items: center; height: 100%; color: var(--r-muted); font-size: .85rem; }
    .collection-bar { height: 9px; border-radius: 10px; background: #EBDDCD; overflow: hidden; margin-top: 12px; }
    .collection-bar div { height: 100%; border-radius: 10px; background: linear-gradient(90deg, #4A2616, #C98B4B); }
    .collection-note { display: flex; justify-content: space-between; font-size: .74rem; color: var(--r-muted); margin-top: 7px; font-weight: 600; }

    /* Tables */
    .report-table-wrap { overflow-x: auto; }
    .report-dashboard table { width: 100%; border-collapse: collapse; }
    .report-dashboard th, .report-dashboard td { padding: 12px 13px; border-bottom: 1px solid var(--r-line); text-align: left; font-size: .82rem; }
    .report-dashboard thead th {
        background: #F6EEE5; color: var(--r-muted); font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; white-space: nowrap;
    }
    .report-dashboard thead th:first-child { border-radius: 8px 0 0 8px; }
    .report-dashboard thead th:last-child { border-radius: 0 8px 8px 0; }
    .report-dashboard tbody tr:hover { background: #FBF6F0; }
    .report-dashboard tbody tr:last-child td { border-bottom: 0; }
    .report-dashboard td.num, .report-dashboard th.num { text-align: right; }
    .rank {
        display: inline-grid; place-items: center; width: 24px; height: 24px; margin-right: 8px;
        border-radius: 50%; background: #F1E3D3; color: var(--r-brown); font-size: .7rem; font-weight: 800;
    }
    .report-empty { padding: 24px !important; color: var(--r-muted); text-align: center !important; }
    .report-lower-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    .print-dashboard-btn {
        display: inline-flex; align-items: center; gap: 8px; padding: 11px 22px; border: 0; border-radius: 10px;
        background: linear-gradient(120deg, #4A2616, #6B3A24); color: #fff; font-weight: 800; font-size: .85rem;
        box-shadow: 0 5px 14px rgba(74,38,22,.28); cursor: pointer; transition: .2s;
    }
    .print-dashboard-btn:hover { transform: translateY(-2px); }

    @media (max-width: 1200px) {
        .report-stat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .chart-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 1100px) {
        .report-card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .report-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .chart-grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 760px) {
        .report-hero { padding: 28px 24px; }
        .hero-left { flex-direction: column; align-items: flex-start; gap: 16px; }
        .hero-badge { width: 66px; height: 66px; font-size: 1.8rem; border-radius: 18px; }
        .hero-date-card { display: none; }
    }
    @media (max-width: 650px) {
        .report-dashboard { padding: 12px; }
        .report-card-grid, .report-stat-grid, .report-filter-grid,
        .report-lower-grid { grid-template-columns: 1fr; }
        .report-filter, .report-panel { padding: 16px; }
    }

    @media print {
        @page { size: A4 landscape; margin: 10mm; }
        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .report-filter, .report-card-grid, .report-no-print, .main-sidebar, .main-header,
        .app-header, .sidebar, .navbar, footer { display: none !important; }
        .report-dashboard { padding: 0; background: #fff; }
        .report-hero, .report-panel, .report-stat { box-shadow: none; break-inside: avoid; }
        .chart-grid, .chart-grid-2, .report-lower-grid { break-inside: avoid; }
    }
</style>

<div class="report-dashboard">

    {{-- Hero --}}
    <section class="report-hero">
        <span class="hero-circle c1"></span>
        <span class="hero-circle c2"></span>
        <span class="hero-circle c3"></span>

        <div class="hero-left">
            <div class="hero-badge">
                <i class="bi bi-bar-chart-line-fill"></i>
            </div>

            <div>
                <span class="hero-eyebrow">
                    <i class="bi bi-stars"></i> Business Intelligence
                </span>

                <h2>Sales &amp; <span>Financial Reports</span></h2>

                <p>
                    Understand sales performance, payment collections, products and
                    business profitability from one place.
                </p>

                <div class="hero-chips">
                    <span class="hero-chip"><i class="bi bi-graph-up-arrow"></i> Sales</span>
                    <span class="hero-chip"><i class="bi bi-wallet2"></i> Collections</span>
                    <span class="hero-chip"><i class="bi bi-cake2"></i> Products</span>
                    <span class="hero-chip"><i class="bi bi-shop"></i> Branches</span>
                </div>
            </div>
        </div>

        <div class="hero-date-card">
            <div class="day">{{ now()->format('l') }}</div>
            <div class="num">{{ now()->format('d') }}</div>
            <div class="month">{{ now()->format('F Y') }}</div>
        </div>
    </section>

    {{-- Filters --}}
    <section class="report-filter report-no-print">
        <h3 class="report-section-heading">Report Filters</h3>

        <form method="GET" action="{{ route('admin.reports.dashboard') }}">
            <div class="report-filter-grid">
                <div>
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ $filters['start_date'] }}">
                </div>

                <div>
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ $filters['end_date'] }}">
                </div>

                @if(auth('web')->user()->role?->role_code === 'super_admin')
                    <div>
                        <label for="branch_id">Branch</label>
                        <select id="branch_id" name="branch_id">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ (string) ($filters['branch_id'] ?? '') === (string) $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div>
                        <label>Branch Access</label>
                        <input type="text" value="{{ $branches->first()?->branch_name ?? 'Assigned Branch' }}" disabled>
                    </div>
                @endif

                <div>
                    <button type="submit" class="report-btn">
                        <i class="bi bi-funnel"></i> Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </section>

    {{-- Business overview --}}
    <h3 class="report-section-heading">Business Overview</h3>

    <div class="report-stat-grid">
        <div class="report-stat" style="--accent:#4A2616;">
            <div class="report-stat-top">
                <span class="report-stat-label">Total Sales</span>
                <span class="report-stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
            </div>
            <strong class="report-stat-value">₹{{ number_format((float) $totalSales, 2) }}</strong>
            <span class="report-stat-note">Eligible orders placed in selected period</span>
        </div>

        <div class="report-stat" style="--accent:#C98B4B;">
            <div class="report-stat-top">
                <span class="report-stat-label">Total Orders</span>
                <span class="report-stat-icon"><i class="bi bi-receipt"></i></span>
            </div>
            <strong class="report-stat-value">{{ number_format((int) $totalOrders) }}</strong>
            <span class="report-stat-note">Confirmed, processing, ready and completed</span>
        </div>

        <div class="report-stat" style="--accent:#3E8E5A;">
            <div class="report-stat-top">
                <span class="report-stat-label">Collected</span>
                <span class="report-stat-icon"><i class="bi bi-wallet2"></i></span>
            </div>
            <strong class="report-stat-value">₹{{ number_format((float) $totalCollected, 2) }}</strong>
            <span class="report-stat-note">Successful payments, net of refunds</span>
        </div>

        <div class="report-stat" style="--accent:#D9A21B;">
            <div class="report-stat-top">
                <span class="report-stat-label">Pending</span>
                <span class="report-stat-icon"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <strong class="report-stat-value">₹{{ number_format((float) $pendingCollections, 2) }}</strong>
            <span class="report-stat-note">Payment records currently pending</span>
        </div>

        <div class="report-stat" style="--accent:#B6534D;">
            <div class="report-stat-top">
                <span class="report-stat-label">Expenses</span>
                <span class="report-stat-icon"><i class="bi bi-cash-stack"></i></span>
            </div>
            <strong class="report-stat-value">₹{{ number_format((float) $totalExpenses, 2) }}</strong>
            <span class="report-stat-note">Expenses recorded in selected period</span>
        </div>
    </div>

    {{-- Charts row 1 --}}
    <div class="chart-grid">
        <section class="report-panel" style="margin-bottom:0;">
            <div class="panel-head">
                <h3>Sales Overview</h3>
                <span>Daily sales (₹) &amp; orders</span>
            </div>
            <div class="chart-box">
                @if(count($salesValues))
                    <canvas id="salesOverviewChart"></canvas>
                @else
                    <div class="chart-empty">No sales data found for this period.</div>
                @endif
            </div>
        </section>

        <section class="report-panel" style="margin-bottom:0;">
            <div class="panel-head">
                <h3>Top Products</h3>
                <span>Share of sales</span>
            </div>
            <div class="chart-box">
                @if(count($productValues) && array_sum($productValues) > 0)
                    <canvas id="productPieChart"></canvas>
                @else
                    <div class="chart-empty">No product sales found.</div>
                @endif
            </div>
        </section>
    </div>

    <div style="height:22px;"></div>

    {{-- Charts row 2 --}}
    <div class="chart-grid-2">
        <section class="report-panel" style="margin-bottom:0;">
            <div class="panel-head">
                <h3>Collections vs Expenses</h3>
                <span>Financial split</span>
            </div>
            <div class="chart-box small">
                @if(array_sum($financeValues) > 0)
                    <canvas id="financeChart"></canvas>
                @else
                    <div class="chart-empty">No financial data found.</div>
                @endif
            </div>
        </section>

        <section class="report-panel" style="margin-bottom:0;">
            <div class="panel-head">
                <h3>Collection Progress</h3>
                <span>Collected vs total sales</span>
            </div>
            <div style="padding-top:10px;">
                <div style="font-size:2.6rem; font-weight:800; color:#4A2616; font-family:'DM Serif Display', Georgia, serif;">
                    {{ number_format($collectionRate, 1) }}%
                </div>
                <div class="collection-bar"><div style="width: {{ $collectionRate }}%;"></div></div>
                <div class="collection-note">
                    <span>Collected ₹{{ number_format((float) $totalCollected, 2) }}</span>
                    <span>Sales ₹{{ number_format((float) $totalSales, 2) }}</span>
                </div>

                <table style="margin-top:20px;">
                    <tbody>
                        <tr>
                            <td>Net after expenses</td>
                            <td class="num"><strong>₹{{ number_format((float) $totalCollected - (float) $totalExpenses, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Average order value</td>
                            <td class="num"><strong>₹{{ number_format($avgOrder, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Pending collections</td>
                            <td class="num"><strong>₹{{ number_format((float) $pendingCollections, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div style="height:22px;"></div>

    {{-- Detailed reports --}}
    <h3 class="report-section-heading">Detailed Reports</h3>

    <div class="report-card-grid">
        <a href="{{ route('admin.reports.daily', request()->query()) }}" class="report-link-card">
            <span class="report-link-arrow"><i class="bi bi-arrow-up-right"></i></span>
            <span class="report-link-icon"><i class="bi bi-calendar-day"></i></span>
            <h4>Daily Sales Report</h4>
            <p>Review daily revenue, order count and sales trends.</p>
        </a>

        <a href="{{ route('admin.reports.monthly', request()->query()) }}" class="report-link-card">
            <span class="report-link-arrow"><i class="bi bi-arrow-up-right"></i></span>
            <span class="report-link-icon"><i class="bi bi-calendar-month"></i></span>
            <h4>Monthly Sales Report</h4>
            <p>Compare monthly sales and order performance.</p>
        </a>

        <a href="{{ route('admin.reports.products', request()->query()) }}" class="report-link-card">
            <span class="report-link-arrow"><i class="bi bi-arrow-up-right"></i></span>
            <span class="report-link-icon"><i class="bi bi-cake2"></i></span>
            <h4>Product-wise Sales Report</h4>
            <p>Find best-selling products, quantities and revenue.</p>
        </a>

        <a href="{{ route('admin.reports.branches', request()->query()) }}" class="report-link-card">
            <span class="report-link-arrow"><i class="bi bi-arrow-up-right"></i></span>
            <span class="report-link-icon"><i class="bi bi-shop"></i></span>
            <h4>Branch-wise Sales Report</h4>
            <p>Compare sales performance across branches.</p>
        </a>
    </div>

    {{-- Tables --}}
    <div class="report-lower-grid">
        <section class="report-panel" style="margin-bottom:0;">
            <div class="panel-head">
                <h3>Daily Sales Summary</h3>
            </div>

            <div class="report-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th class="num">Orders</th>
                            <th class="num">Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailySales as $day)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($day->report_date)->format('d M Y') }}</td>
                                <td class="num">{{ number_format((int) $day->total_orders) }}</td>
                                <td class="num"><strong>₹{{ number_format((float) $day->total_sales, 2) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="report-empty">No sales data found for this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="report-panel" style="margin-bottom:0;">
            <div class="panel-head">
                <h3>Top Selling Products</h3>
            </div>

            <div class="report-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="num">Quantity</th>
                            <th class="num">Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $product)
                            <tr>
                                <td><span class="rank">{{ $loop->iteration }}</span>{{ $product->product_name }}</td>
                                <td class="num">{{ number_format((float) $product->total_quantity, 3) }}</td>
                                <td class="num"><strong>₹{{ number_format((float) $product->total_sales, 2) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="report-empty">No product sales found for this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="text-end report-no-print" style="margin-top:22px;">
        <button type="button" onclick="window.print()" class="print-dashboard-btn">
            <i class="bi bi-printer"></i> Print Dashboard
        </button>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#85705F';

    const palette = ['#4A2616', '#C98B4B', '#8C5A3C', '#D9B48F', '#6B3A24', '#A67B5B', '#E6CBA8', '#3E8E5A'];
    const money = v => '₹' + Number(v).toLocaleString('en-IN', { maximumFractionDigits: 2 });

    const salesCanvas = document.getElementById('salesOverviewChart');
    if (salesCanvas) {
        const ctx = salesCanvas.getContext('2d');
        const grad = ctx.createLinearGradient(0, 0, 0, 320);
        grad.addColorStop(0, 'rgba(107, 58, 36, .95)');
        grad.addColorStop(1, 'rgba(201, 139, 75, .55)');

        new Chart(ctx, {
            data: {
                labels: @json($salesLabels),
                datasets: [
                    {
                        type: 'bar',
                        label: 'Sales (₹)',
                        data: @json($salesValues),
                        backgroundColor: grad,
                        borderRadius: 8,
                        maxBarThickness: 38,
                        yAxisID: 'y',
                        order: 2
                    },
                    {
                        type: 'line',
                        label: 'Orders',
                        data: @json($orderValues),
                        borderColor: '#301c0d',
                        backgroundColor: '#301c0d',
                        borderWidth: 2.5,
                        tension: .4,
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#301c0d',
                        pointBorderWidth: 2,
                        yAxisID: 'y1',
                        order: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } },
                    tooltip: {
                        backgroundColor: '#301c0d', padding: 12, cornerRadius: 10,
                        callbacks: {
                            label: c => c.dataset.type === 'bar'
                                ? ' Sales: ' + money(c.parsed.y)
                                : ' Orders: ' + c.parsed.y
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(133,112,95,.15)', borderDash: [4, 4] },
                        ticks: { callback: v => '₹' + Number(v).toLocaleString('en-IN') }
                    },
                    y1: {
                        beginAtZero: true, position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    const pieCanvas = document.getElementById('productPieChart');
    if (pieCanvas) {
        new Chart(pieCanvas, {
            type: 'pie',
            data: {
                labels: @json($productLabels),
                datasets: [{
                    data: @json($productValues),
                    backgroundColor: palette,
                    borderColor: '#fff',
                    borderWidth: 3,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 12, font: { size: 11 } } },
                    tooltip: {
                        backgroundColor: '#301c0d', padding: 12, cornerRadius: 10,
                        callbacks: {
                            label: c => {
                                const total = c.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total ? (c.parsed / total * 100).toFixed(1) : 0;
                                return ' ' + c.label + ': ' + money(c.parsed) + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    const financeCanvas = document.getElementById('financeChart');
    if (financeCanvas) {
        new Chart(financeCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Collected', 'Pending', 'Expenses'],
                datasets: [{
                    data: @json($financeValues),
                    backgroundColor: ['#3E8E5A', '#D9A21B', '#B6534D'],
                    borderColor: '#fff',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } },
                    tooltip: {
                        backgroundColor: '#301c0d', padding: 12, cornerRadius: 10,
                        callbacks: { label: c => ' ' + c.label + ': ' + money(c.parsed) }
                    }
                }
            }
        });
    }
});
</script>

@endsection