@extends('layouts.admin.app')

@section('title', 'Sales & Financial Reports')
@section('page-heading', 'Sales & Financial Reports')

@section('content')

<style>
    .report-dashboard {
        --r-cream: #EADFD3;
        --r-paper: #F4EDE5;
        --r-brown: #4A2616;
        --r-deep: #301c0d;
        --r-muted: #85705F;
        --r-line: #D9C8B7;
        padding: 22px;
        border-radius: 22px;
        background: var(--r-cream);
        color: var(--r-deep);
        font-family: 'DM Sans', sans-serif;
    }

    .report-dashboard *,
    .report-dashboard *::before,
    .report-dashboard *::after {
        box-sizing: border-box;
    }

    .report-dashboard h2,
    .report-dashboard h3,
    .report-dashboard h4 {
        font-family: 'DM Serif Display', Georgia, serif;
        color: var(--r-brown);
    }

    .report-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        padding: 38px;
        margin-bottom: 24px;
        border-radius: 20px;
        color: #fff;
        background:
            radial-gradient(circle at 85% 20%, rgba(255,255,255,.16), transparent 35%),
            linear-gradient(125deg, #30170d, #6B3A24, #4A2616);
        box-shadow: 0 12px 28px rgba(48,28,13,.16);
    }

    .report-hero small {
        color: #DDCEBF;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .report-hero h2 {
        margin: 9px 0;
        color: #fff;
        font-size: clamp(1.8rem, 3vw, 2.5rem);
    }

    .report-hero p {
        margin: 0;
        color: rgba(255,255,255,.82);
        max-width: 600px;
        font-size: .9rem;
    }

    .report-hero-date {
        padding: 12px 18px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-filter,
    .report-panel {
        padding: 23px;
        margin-bottom: 24px;
        border: 1px solid var(--r-line);
        border-radius: 18px;
        background: var(--r-paper);
        box-shadow: 0 7px 22px rgba(48,28,13,.06);
    }

    .report-section-heading {
        margin: 0 0 17px;
        font-size: 1.35rem;
    }

    .report-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        align-items: end;
        gap: 15px;
    }

    .report-dashboard label {
        display: block;
        margin-bottom: 7px;
        color: var(--r-muted);
        font-size: .78rem;
        font-weight: 800;
    }

    .report-dashboard input,
    .report-dashboard select {
        width: 100%;
        min-height: 43px;
        padding: 9px 12px;
        border: 1px solid var(--r-line);
        border-radius: 9px;
        background: #fff;
        color: var(--r-deep);
        outline: none;
    }

    .report-dashboard input:focus,
    .report-dashboard select:focus {
        border-color: var(--r-brown);
        box-shadow: 0 0 0 3px rgba(74,38,22,.1);
    }

    .report-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        width: 100%;
        min-height: 43px;
        padding: 10px 16px;
        border: 0;
        border-radius: 9px;
        background: var(--r-brown);
        color: #fff;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .report-btn:hover {
        background: #30170d;
        color: #fff;
    }

    .report-card-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .report-link-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 175px;
        padding: 21px;
        overflow: hidden;
        border: 1px solid var(--r-line);
        border-radius: 17px;
        background: var(--r-paper);
        color: var(--r-deep);
        text-decoration: none;
        box-shadow: 0 7px 20px rgba(48,28,13,.06);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .report-link-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 27px rgba(48,28,13,.13);
        color: var(--r-deep);
    }

    .report-link-icon {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        margin-bottom: 15px;
        border-radius: 14px;
        background: #E5D5C6;
        color: var(--r-brown);
        font-size: 1.35rem;
    }

    .report-link-card h4 {
        margin: 0 0 6px;
        font-size: 1.12rem;
    }

    .report-link-card p {
        margin: 0;
        color: var(--r-muted);
        font-size: .78rem;
        line-height: 1.5;
    }

    .report-link-arrow {
        position: absolute;
        right: 19px;
        top: 23px;
        color: var(--r-muted);
    }

    .report-stat-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .report-stat {
        min-width: 0;
        padding: 19px;
        border: 1px solid var(--r-line);
        border-radius: 15px;
        background: var(--r-paper);
        box-shadow: 0 6px 18px rgba(48,28,13,.05);
    }

    .report-stat-label {
        color: var(--r-muted);
        font-size: .76rem;
        font-weight: 800;
    }

    .report-stat-value {
        display: block;
        margin-top: 10px;
        color: var(--r-brown);
        font-size: clamp(1.25rem, 2vw, 1.8rem);
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .report-stat-note {
        display: block;
        margin-top: 5px;
        color: var(--r-muted);
        font-size: .7rem;
    }

    .report-table-wrap {
        overflow-x: auto;
    }

    .report-dashboard table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-dashboard th,
    .report-dashboard td {
        padding: 12px 13px;
        border-bottom: 1px solid var(--r-line);
        text-align: left;
        font-size: .82rem;
    }

    .report-dashboard th {
        color: var(--r-muted);
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        white-space: nowrap;
    }

    .report-dashboard tbody tr:last-child td {
        border-bottom: 0;
    }

    .report-empty {
        padding: 24px !important;
        color: var(--r-muted);
        text-align: center !important;
    }

    .report-lower-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 1100px) {
        .report-card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .report-stat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .report-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 650px) {
        .report-dashboard { padding: 12px; }
        .report-hero { padding: 25px; }
        .report-card-grid,
        .report-stat-grid,
        .report-filter-grid,
        .report-lower-grid { grid-template-columns: 1fr; }
        .report-filter,
        .report-panel { padding: 16px; }
    }

    @media print {
        .report-filter,
        .report-card-grid,
        .report-no-print,
        .main-sidebar,
        .main-header,
        .app-header,
        .sidebar {
            display: none !important;
        }

        .report-dashboard {
            padding: 0;
            background: #fff;
        }

        .report-hero,
        .report-panel,
        .report-stat {
            box-shadow: none;
            break-inside: avoid;
        }
    }
</style>

<div class="report-dashboard">

    <section class="report-hero">
        <div>
            <small>Business intelligence · Sales · Finance</small>
            <h2>Sales &amp; Financial Reports</h2>
            <p>Understand sales performance, payment collections, products and business profitability from one place.</p>
        </div>

        <div class="report-hero-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('d M Y') }}
        </div>
    </section>

    <section class="report-filter">
        <h3 class="report-section-heading">Report Filters</h3>

        <form method="GET" action="{{ route('admin.reports.dashboard') }}">
            <div class="report-filter-grid">
                <div>
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date"
                           value="{{ $filters['start_date'] }}">
                </div>

                <div>
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date"
                           value="{{ $filters['end_date'] }}">
                </div>

                @if(auth('web')->user()->role?->role_code === 'super_admin')
                    <div>
                        <label for="branch_id">Branch</label>
                        <select id="branch_id" name="branch_id">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ (string)($filters['branch_id'] ?? '') === (string)$branch->id ? 'selected' : '' }}>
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

    <h3 class="report-section-heading">Business Overview</h3>

    <div class="report-stat-grid">

        <div class="report-stat">
            <span class="report-stat-label"><i class="bi bi-graph-up"></i> Total Sales</span>
            <strong class="report-stat-value">₹{{ number_format((float)$totalSales, 2) }}</strong>
            <span class="report-stat-note">Eligible orders placed in selected period</span>
        </div>

        <div class="report-stat">
            <span class="report-stat-label"><i class="bi bi-receipt"></i> Total Orders</span>
            <strong class="report-stat-value">{{ number_format((int)$totalOrders) }}</strong>
            <span class="report-stat-note">Confirmed, processing, ready and completed</span>
        </div>

        <div class="report-stat">
            <span class="report-stat-label"><i class="bi bi-wallet2"></i> Collected</span>
            <strong class="report-stat-value">₹{{ number_format((float)$totalCollected, 2) }}</strong>
            <span class="report-stat-note">Successful payment records, net of refunds</span>
        </div>

        <div class="report-stat">
            <span class="report-stat-label"><i class="bi bi-hourglass-split"></i> Pending Collection</span>
            <strong class="report-stat-value">₹{{ number_format((float)$pendingCollections, 2) }}</strong>
            <span class="report-stat-note">Payment records currently pending</span>
        </div>

        <div class="report-stat">
            <span class="report-stat-label"><i class="bi bi-cash-stack"></i> Expenses</span>
            <strong class="report-stat-value">₹{{ number_format((float)$totalExpenses, 2) }}</strong>
            <span class="report-stat-note">Expenses recorded in selected period</span>
        </div>

    </div>

    <div class="report-lower-grid">

        <section class="report-panel">
            <h3 class="report-section-heading">Daily Sales Summary</h3>

            <div class="report-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Orders</th>
                            <th>Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailySales as $day)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($day->report_date)->format('d M Y') }}</td>
                                <td>{{ number_format((int)$day->total_orders) }}</td>
                                <td>₹{{ number_format((float)$day->total_sales, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="report-empty">No sales data found for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="report-panel">
            <h3 class="report-section-heading">Top Selling Products</h3>

            <div class="report-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $product)
                            <tr>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ number_format((float)$product->total_quantity, 3) }}</td>
                                <td>₹{{ number_format((float)$product->total_sales, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="report-empty">No product sales found for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>

    <div class="text-end report-no-print mb-3">
        <button type="button" onclick="window.print()" class="btn btn-outline-dark">
            <i class="bi bi-printer"></i> Print Dashboard
        </button>
    </div>

</div>

@endsection