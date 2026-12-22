
@extends('layouts.admin.app')

@section('title', 'Monthly Sales Details')
@section('page-heading', 'Monthly Sales Details')

@section('content')

@include('admin.reports.partials._styles')

@php
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Storage;

    $printBranch = $branch ?? $orders->first()?->branch;

    $printLogoPath = $printBranch?->logo ?? $printBranch?->logo_path ?? null;

    $printLogoPath = $printLogoPath
        ? ltrim(str_replace('storage/', '', $printLogoPath), '/')
        : null;

    $printLogoUrl = $printLogoPath && Storage::disk('public')->exists($printLogoPath)
        ? Storage::disk('public')->url($printLogoPath)
        : null;

    $reportPeriod = Carbon::parse($month)->startOfMonth();

    $branchName = $printBranch?->branch_name ?? 'ZAPCODEX Bakery';

    $monthlySubtotal = $orders->sum('subtotal');
    $monthlyDiscount = $orders->sum('discount');
    $monthlyTax = $orders->sum('tax_amount');
    $monthlyGrandTotal = $orders->sum('grand_total');

    $badge = fn ($v) => match (strtolower((string) $v)) {
        'completed', 'paid'                  => 'b-green',
        'ready'                              => 'b-teal',
        'processing', 'confirmed', 'partial' => 'b-blue',
        'pending'                            => 'b-amber',
        'cancelled', 'failed', 'refunded'    => 'b-red',
        default                              => 'b-grey',
    };
@endphp

<style>
    /* ================= SCREEN ================= */

    .monthly-report {
        --brown: #4A2616;
        --line: #eadfd5;
        --muted: #8b796d;
        font-family: 'DM Sans', sans-serif;
        color: #38251b;
    }

    .monthly-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        padding: 30px 34px;
        margin-bottom: 20px;
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(120deg, #3a1d10, #6B3A24);
        box-shadow: 0 10px 26px rgba(48, 28, 13, .18);
    }

    .monthly-header .eyebrow {
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        opacity: .75;
        font-weight: 700;
    }

    .monthly-header h2 {
        color: #fff;
        font-size: 28px;
        font-weight: 700;
        margin: 8px 0 6px;
    }

    .monthly-header p {
        color: #f1dfd2;
        font-size: 13px;
        margin: 0;
    }

    .monthly-header .branch-pill {
        padding: 9px 18px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.28);
    }

    /* ACTIONS */

    .monthly-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .monthly-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 22px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
        border-radius: 10px;
        border: 1px solid var(--brown);
        text-decoration: none;
        cursor: pointer;
        background: linear-gradient(120deg, #4A2616, #795039);
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(74, 38, 22, .25);
        transition: .2s ease;
    }

    .monthly-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(74, 38, 22, .32);
        color: #fff !important;
    }

    .monthly-btn-light {
        background: #fff;
        color: var(--brown) !important;
        border-color: #d9c8b9;
        box-shadow: none;
    }

    .monthly-btn-light:hover {
        background: #f8f0e8;
        color: var(--brown) !important;
        box-shadow: none;
    }

    /* SUMMARY */

    .monthly-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .summary-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 22px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
    }

    .summary-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #f6ede4;
        color: var(--brown);
        font-size: 20px;
        flex-shrink: 0;
    }

    .summary-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .summary-value {
        color: var(--brown);
        font-size: 22px;
        font-weight: 800;
    }

    /* ORDER SECTION */

    .order-section {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .order-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 18px 24px;
        border-bottom: 1px solid var(--line);
        background: #fbf7f2;
    }

    .order-title {
        color: var(--brown);
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .order-date {
        color: var(--muted);
        font-size: 12px;
        margin-top: 4px;
    }

    .order-right {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .order-total {
        color: var(--brown);
        font-size: 20px;
        font-weight: 800;
        margin-left: 6px;
        white-space: nowrap;
    }

    .order-content {
        padding: 22px 24px;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 1px dashed var(--line);
    }

    .info-label {
        display: block;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .info-value {
        display: block;
        color: #38251b;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* STATUS BADGES */

    .badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .badge-pill::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .b-green { background: #e5f1e5; color: #3b7a4b; }
    .b-teal  { background: #e2f1ef; color: #2f7a72; }
    .b-blue  { background: #e8edf7; color: #4a62a0; }
    .b-amber { background: #fff0d9; color: #a87922; }
    .b-red   { background: #fbe9e8; color: #b6534d; }
    .b-grey  { background: #eeeae6; color: #7a6c62; }

    /* TABLE */

    .table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .items-table th {
        padding: 13px 10px;
        text-align: left;
        white-space: nowrap;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        border-bottom: 2px solid var(--brown);
    }

    .items-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #f0e8df;
        vertical-align: middle;
        color: #49382e;
    }

    .items-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .items-table tbody tr:hover {
        background: #fcfaf8;
    }

    .items-table .number {
        text-align: right;
        white-space: nowrap;
    }

    .items-table .center {
        text-align: center;
    }

    .items-table .invoice {
        color: var(--brown);
        font-weight: 800;
        white-space: nowrap;
    }

    .customer-name {
        font-weight: 700;
        color: #38251b;
        display: block;
    }

    .customer-phone {
        display: block;
        color: var(--muted);
        font-size: 10px;
        margin-top: 3px;
    }

    .product-name {
        font-weight: 700;
        color: #38251b;
    }

    .product-qty {
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
    }

    .product-line {
        margin-bottom: 5px;
    }

    .product-line:last-child {
        margin-bottom: 0;
    }

    .payment-method {
        font-weight: 700;
        color: var(--brown);
    }

    .grand-total {
        color: var(--brown);
        font-weight: 900;
    }

    /* TOTALS */

    .order-bottom {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 12px;
        padding-top: 18px;
        border-top: 1px solid var(--line);
    }

    .payment-note {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.9;
    }

    .payment-note strong {
        display: block;
        color: var(--brown);
        font-size: 12px;
        margin-bottom: 2px;
    }

    .payment-note b {
        color: #38251b;
    }

    .totals-table {
        width: 300px;
        max-width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .totals-table td {
        padding: 6px 0;
        color: #655247;
    }

    .totals-table td:last-child {
        text-align: right;
        font-weight: 700;
        white-space: nowrap;
        color: #38251b;
    }

    .totals-table .final-total td {
        padding-top: 12px;
        color: var(--brown);
        font-size: 17px;
        font-weight: 800;
        border-top: 2px solid var(--brown);
    }

    /* EMPTY STATE */

    .empty-state {
        background: #fff;
        border: 1px dashed #d9c8b9;
        border-radius: 14px;
        text-align: center;
        padding: 50px 15px;
        color: var(--muted);
    }

    .empty-state h3 {
        color: var(--brown);
        font-size: 18px;
        font-weight: 700;
    }

    .report-footer {
        text-align: center;
        color: #9a897e;
        font-size: 11px;
        margin: 26px 0 6px;
    }

    .print-report {
        display: none;
    }

    @media (max-width: 900px) {
        .order-info {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .monthly-summary {
            grid-template-columns: 1fr;
        }

        .monthly-header {
            padding: 24px 22px;
        }

        .order-header,
        .order-content {
            padding-left: 16px;
            padding-right: 16px;
        }

        .order-bottom {
            flex-direction: column;
            align-items: stretch;
        }

        .totals-table {
            width: 100%;
        }

        .items-table {
            min-width: 1000px;
        }

        .monthly-actions {
            justify-content: stretch;
        }

        .monthly-btn {
            flex: 1;
        }
    }

    /* ================= PRINT REPORT ================= */

    @media print {

        @page {
            size: A4 landscape;
            margin: 12mm 10mm 14mm 10mm;
        }

        html,
        body {
            background: #fff !important;
            color: #222 !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 10px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .monthly-report,
        .monthly-actions,
        .report-no-print,
        .main-sidebar,
        .main-header,
        .app-header,
        .app-sidebar,
        .sidebar-wrapper,
        .navbar,
        .sidebar,
        footer {
            display: none !important;
        }

        .content-wrapper,
        .app-content,
        .content {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        .print-report {
            display: block !important;
            width: 100%;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            color: #222;
        }

        /* PRINT HEADER */

        .print-head {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #4A2616;
            margin-bottom: 14px;
        }

        .print-head td {
            padding: 0 0 10px;
            vertical-align: middle;
        }

        .print-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            display: block;
        }

        .print-branch {
            font-size: 20px;
            font-weight: 700;
            color: #4A2616 !important;
        }

        .print-subtitle {
            font-size: 9px;
            color: #777 !important;
            margin-top: 4px;
        }

        .print-title {
            text-align: right;
            font-size: 15px;
            font-weight: 700;
            color: #4A2616 !important;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .print-date {
            text-align: right;
            font-size: 10px;
            color: #666 !important;
            margin-top: 5px;
        }

        /* PRINT SUMMARY */

        .print-summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .print-summary td {
            width: 33.33%;
            border: 1px solid #e0d4ca;
            padding: 9px 12px;
            text-align: center;
        }

        .print-summary span {
            display: block;
            font-size: 9px;
            color: #796354 !important;
            font-weight: 700;
            text-transform: uppercase;
        }

        .print-summary strong {
            display: block;
            font-size: 15px;
            color: #4A2616 !important;
            margin-top: 5px;
        }

        /* PRINT TABLE */

        .print-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        .print-table thead {
            display: table-header-group;
        }

        .print-table th {
            background: #4A2616 !important;
            color: #fff !important;
            padding: 10px 7px;
            text-align: left;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .print-table td {
            padding: 9px 7px;
            border-bottom: 1px solid #e6dcd2;
            vertical-align: middle;
        }

        .print-table tbody tr:nth-child(even) td {
            background: #fbf8f5 !important;
        }

        .print-table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .print-table .num {
            text-align: right;
            white-space: nowrap;
        }

        .print-table .ctr {
            text-align: center;
        }

        .print-table .inv {
            font-weight: 700;
            color: #4A2616 !important;
        }

        .print-table .customer {
            font-weight: 700;
        }

        .print-table .products {
            line-height: 1.7;
        }

        .print-table tfoot td {
            border-top: 2px solid #4A2616;
            border-bottom: 0;
            font-weight: 700;
            color: #4A2616 !important;
            padding: 11px 7px;
            font-size: 10px;
            background: #f7eee6 !important;
        }

        .print-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            text-align: center;
            font-size: 8px;
            color: #888 !important;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    }
</style>

<div class="monthly-report">

    {{-- ================= SCREEN HEADER ================= --}}

    <section class="monthly-header">

        <div>
            <div class="eyebrow">
                Sales Management · Monthly Report
            </div>

            <h2>Monthly Sales Report</h2>

            <p>
                Detailed sales statement for
                {{ $reportPeriod->format('F Y') }}
            </p>
        </div>

        <div class="branch-pill">
            <i class="bi bi-shop"></i>
            {{ $branchName }}
        </div>

    </section>

    {{-- ================= ACTIONS ================= --}}

    <div class="monthly-actions report-no-print">

        <button type="button"
                class="monthly-btn"
                onclick="window.print()">

            <i class="bi bi-printer"></i>
            Print Report

        </button>

        <a href="{{ route('admin.reports.monthly.details.pdf', array_merge(['month' => $month], request()->query())) }}"
           class="monthly-btn">

            <i class="bi bi-file-earmark-pdf"></i>
            Download PDF

        </a>

        <a href="{{ route('admin.reports.monthly', request()->query()) }}"
           class="monthly-btn monthly-btn-light">

            <i class="bi bi-arrow-left"></i>
            Back to Reports

        </a>

    </div>

    {{-- ================= SUMMARY ================= --}}

    <div class="monthly-summary">

        <div class="summary-item">

            <span class="summary-icon">
                <i class="bi bi-calendar3"></i>
            </span>

            <div>
                <div class="summary-label">Reporting Month</div>

                <div class="summary-value">
                    {{ $reportPeriod->format('M Y') }}
                </div>
            </div>

        </div>

        <div class="summary-item">

            <span class="summary-icon">
                <i class="bi bi-receipt"></i>
            </span>

            <div>
                <div class="summary-label">Total Orders</div>

                <div class="summary-value">
                    {{ number_format($totalOrders) }}
                </div>
            </div>

        </div>

        <div class="summary-item">

            <span class="summary-icon">
                <i class="bi bi-currency-rupee"></i>
            </span>

            <div>
                <div class="summary-label">Total Monthly Sales</div>

                <div class="summary-value">
                    ₹{{ number_format($totalSales, 2) }}
                </div>
            </div>

        </div>

    </div>

    {{-- ================= MONTHLY ORDER TABLE ================= --}}

    <section class="order-section">

        <div class="order-header">

            <div>
                <h3 class="order-title">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    Complete Monthly Order Details
                </h3>

                <div class="order-date">
                    {{ $reportPeriod->format('d M Y') }}
                    -
                    {{ $reportPeriod->copy()->endOfMonth()->format('d M Y') }}
                </div>
            </div>

            <div class="order-right">

                <span class="badge-pill b-blue">
                    {{ number_format($totalOrders) }} Orders
                </span>

                <div class="order-total">
                    ₹{{ number_format($totalSales, 2) }}
                </div>

            </div>

        </div>

        <div class="order-content">

            <div class="table-scroll">

                <table class="items-table">

                    <thead>
                        <tr>
                            <th class="center" style="width:45px;">#</th>
                            <th>Invoice Number</th>
                            <th>Date & Time</th>
                            <th>Customer Details</th>
                            <th>Products / Quantity</th>
                            <th>Payment</th>
                            <th>Order Status</th>
                            <th class="number">Subtotal</th>
                            <th class="number">Discount</th>
                            <th class="number">Tax</th>
                            <th class="number">Grand Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $index => $order)

                            <tr>

                                <td class="center">
                                    {{ $index + 1 }}
                                </td>

                                <td class="invoice">
                                    {{ $order->invoice_number ?? $order->order_number ?? $order->id }}
                                </td>

                                <td>
                                    {{ $order->placed_at
                                        ? Carbon::parse($order->placed_at)->format('d M Y, h:i A')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $order->customer_name ?? 'Walk-in Customer' }}
                                    </span>

                                    <span class="customer-phone">
                                        {{ $order->customer_phone ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    @forelse($order->items as $item)

                                        <div class="product-line">

                                            <span class="product-name">
                                                {{ $item->product_name ?? 'Custom Product' }}
                                            </span>

                                            <span class="product-qty">
                                                × {{ number_format((float) $item->quantity, 2) }}
                                            </span>

                                        </div>

                                    @empty
                                        -
                                    @endforelse
                                </td>

                                <td>
                                    <span class="payment-method">
                                        {{ strtoupper($order->payment_method ?? '-') }}
                                    </span>

                                    <br>

                                    <span class="customer-phone">
                                        {{ ucfirst($order->payment_status ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge-pill {{ $badge($order->order_status) }}">
                                        {{ $order->order_status ?? '-' }}
                                    </span>
                                </td>

                                <td class="number">
                                    ₹{{ number_format((float) ($order->subtotal ?? 0), 2) }}
                                </td>

                                <td class="number">
                                    ₹{{ number_format((float) ($order->discount ?? 0), 2) }}
                                </td>

                                <td class="number">
                                    ₹{{ number_format((float) ($order->tax_amount ?? 0), 2) }}
                                </td>

                                <td class="number grand-total">
                                    ₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="center">
                                    No sales records found for this month.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- ================= MONTHLY TOTALS ================= --}}

            @if($orders->isNotEmpty())

                <div class="order-bottom">

                    <div class="payment-note">

                        <strong>Monthly Sales Summary</strong>

                        Reporting Period:
                        <b>{{ $reportPeriod->format('F Y') }}</b>
                        <br>

                        Total Orders:
                        <b>{{ number_format($totalOrders) }}</b>
                        <br>

                        Branch:
                        <b>{{ $branchName }}</b>

                    </div>

                    <table class="totals-table">

                        <tbody>

                            <tr>
                                <td>Total Subtotal</td>
                                <td>
                                    ₹{{ number_format($monthlySubtotal, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Total Discount</td>
                                <td>
                                    ₹{{ number_format($monthlyDiscount, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Total Tax</td>
                                <td>
                                    ₹{{ number_format($monthlyTax, 2) }}
                                </td>
                            </tr>

                            <tr class="final-total">
                                <td>Grand Total</td>
                                <td>
                                    ₹{{ number_format($totalSales, 2) }}
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </section>

    <div class="report-footer">
        End of Monthly Sales Report · ZAPCODEX Bakery Management System
    </div>

</div>

{{-- ================= SIMPLE PRINT REPORT ================= --}}

<div class="print-report">

    {{-- BRANCH LOGO AND NAME --}}

    <table class="print-head">

        <tr>

            @if($printLogoUrl)

                <td style="width:70px;">

                    <img src="{{ $printLogoUrl }}"
                         class="print-logo"
                         alt="Branch Logo">

                </td>

            @endif

            <td>

                <div class="print-branch">
                    {{ $branchName }}
                </div>

                <div class="print-subtitle">
                    Sales Management · Monthly Statement
                </div>

            </td>

            <td style="width:38%;">

                <div class="print-title">
                    Monthly Sales Report
                </div>

                <div class="print-date">
                    {{ $reportPeriod->format('F Y') }}
                </div>

                <div class="print-date">
                    {{ $reportPeriod->format('d M Y') }}
                    -
                    {{ $reportPeriod->copy()->endOfMonth()->format('d M Y') }}
                </div>

            </td>

        </tr>

    </table>

    {{-- PRINT SUMMARY --}}

    <table class="print-summary">

        <tr>

            <td>
                <span>Total Orders</span>
                <strong>{{ number_format($totalOrders) }}</strong>
            </td>

            <td>
                <span>Total Monthly Sales</span>
                <strong>₹{{ number_format($totalSales, 2) }}</strong>
            </td>

            <td>
                <span>Average Order Value</span>
                <strong>₹{{ number_format($averageOrderValue, 2) }}</strong>
            </td>

        </tr>

    </table>

    {{-- PRINT ORDER TABLE --}}

    <table class="print-table">

        <thead>

            <tr>
                <th style="width:4%;" class="ctr">#</th>
                <th style="width:16%;">Invoice</th>
                <th style="width:14%;">Date & Time</th>
                <th style="width:17%;">Customer</th>
                <th>Products / Quantity</th>
                <th style="width:12%;">Payment</th>
                <th style="width:10%;">Status</th>
                <th style="width:14%;" class="num">Amount</th>
            </tr>

        </thead>

        <tbody>

            @forelse($orders as $index => $order)

                <tr>

                    <td class="ctr">
                        {{ $index + 1 }}
                    </td>

                    <td class="inv">
                        {{ $order->invoice_number ?? $order->order_number ?? $order->id }}
                    </td>

                    <td>
                        {{ $order->placed_at
                            ? Carbon::parse($order->placed_at)->format('d M Y, h:i A')
                            : '-' }}
                    </td>

                    <td class="customer">
                        {{ $order->customer_name ?? 'Walk-in Customer' }}

                        @if($order->customer_phone)
                            <br>
                            <span style="font-size:8px;color:#777;">
                                {{ $order->customer_phone }}
                            </span>
                        @endif
                    </td>

                    <td class="products">

                        @forelse($order->items as $item)

                            {{ $item->product_name ?? 'Custom Product' }}
                            × {{ number_format((float) $item->quantity, 2) }}

                            <br>

                        @empty
                            -
                        @endforelse

                    </td>

                    <td>
                        {{ strtoupper($order->payment_method ?? '-') }}
                        <br>
                        {{ ucfirst($order->payment_status ?? '-') }}
                    </td>

                    <td>
                        {{ ucfirst($order->order_status ?? '-') }}
                    </td>

                    <td class="num">
                        ₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8" class="ctr">
                        No sales records found for this month.
                    </td>
                </tr>

            @endforelse

        </tbody>

        @if($orders->isNotEmpty())

            <tfoot>

                <tr>

                    <td colspan="7" class="num">
                        MONTHLY TOTAL ({{ number_format($totalOrders) }} ORDERS)
                    </td>

                    <td class="num">
                        ₹{{ number_format($totalSales, 2) }}
                    </td>

                </tr>

            </tfoot>

        @endif

    </table>

    {{-- PRINT FOOTER --}}

    <div class="print-footer">
        {{ $branchName }}
        · Monthly Sales Report
        · Generated {{ now()->format('d M Y, h:i A') }}
        <br>
        This is a computer-generated sales statement.
    </div>

</div>

@endsection
