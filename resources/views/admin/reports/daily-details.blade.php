@extends('layouts.admin.app')

@section('title', 'Daily Sales Details')
@section('page-heading', 'Daily Sales Details')

@section('content')

@include('admin.reports.partials._styles')

@php
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Storage;

    $printBranch = $branch ?? $orders->first()?->branch;

    $printLogoPath = $printBranch->logo ?? $printBranch->logo_path ?? null;
    $printLogoPath = $printLogoPath
        ? ltrim(str_replace('storage/', '', $printLogoPath), '/')
        : null;

    $printLogoUrl = $printLogoPath && Storage::disk('public')->exists($printLogoPath)
        ? Storage::disk('public')->url($printLogoPath)
        : null;

    $reportDate = Carbon::parse($date);
    $branchName = $printBranch?->branch_name ?? 'ZAPCODEX Bakery';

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
    .daily-report {
        --brown: #4A2616;
        --line: #eadfd5;
        --muted: #8b796d;
        font-family: 'DM Sans', sans-serif;
        color: #38251b;
    }

    .daily-header {
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 18px;
        padding: 30px 34px; margin-bottom: 20px; border-radius: 16px; color: #fff;
        background: linear-gradient(120deg, #3a1d10, #6B3A24);
        box-shadow: 0 10px 26px rgba(48, 28, 13, .18);
    }
    .daily-header .eyebrow { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; opacity: .75; font-weight: 700; }
    .daily-header h2 { color: #fff; font-size: 28px; font-weight: 700; margin: 8px 0 6px; }
    .daily-header p { color: #f1dfd2; font-size: 13px; margin: 0; }
    .daily-header .branch-pill {
        padding: 9px 18px; border-radius: 30px; font-size: 13px; font-weight: 700;
        background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.28);
    }

    .daily-actions { display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap; margin-bottom: 22px; }
    .daily-btn {
        display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px;
        font-size: 13px; font-weight: 700; line-height: 1; border-radius: 10px;
        border: 1px solid var(--brown); text-decoration: none; cursor: pointer;
        background: linear-gradient(120deg, #4A2616, #795039); color: #fff !important;
        box-shadow: 0 4px 12px rgba(74, 38, 22, .25); transition: .2s ease;
    }
    .daily-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(74, 38, 22, .32); color: #fff !important; }
    .daily-btn-light { background: #fff; color: var(--brown) !important; border-color: #d9c8b9; box-shadow: none; }
    .daily-btn-light:hover { background: #f8f0e8; color: var(--brown) !important; box-shadow: none; }

    .daily-summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
    .summary-item {
        display: flex; align-items: center; gap: 16px; padding: 20px 22px;
        background: #fff; border: 1px solid var(--line); border-radius: 14px;
    }
    .summary-icon {
        display: grid; place-items: center; width: 46px; height: 46px; border-radius: 12px;
        background: #f6ede4; color: var(--brown); font-size: 20px; flex-shrink: 0;
    }
    .summary-label { color: var(--muted); font-size: 12px; font-weight: 600; margin-bottom: 3px; }
    .summary-value { color: var(--brown); font-size: 22px; font-weight: 800; }

    .order-section { background: #fff; border: 1px solid var(--line); border-radius: 14px; margin-bottom: 22px; overflow: hidden; }
    .order-header {
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;
        padding: 18px 24px; border-bottom: 1px solid var(--line); background: #fbf7f2;
    }
    .order-title { color: var(--brown); font-size: 16px; font-weight: 800; margin: 0; }
    .order-date { color: var(--muted); font-size: 12px; margin-top: 4px; }
    .order-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .order-total { color: var(--brown); font-size: 20px; font-weight: 800; margin-left: 6px; white-space: nowrap; }
    .order-content { padding: 22px 24px; }

    .order-info {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px;
        padding-bottom: 20px; margin-bottom: 20px; border-bottom: 1px dashed var(--line);
    }
    .info-label { display: block; color: var(--muted); font-size: 11px; font-weight: 600; margin-bottom: 4px; }
    .info-value { display: block; color: #38251b; font-size: 13px; font-weight: 700; overflow-wrap: anywhere; }

    .badge-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 30px;
        font-size: 11px; font-weight: 700; text-transform: capitalize; white-space: nowrap;
    }
    .badge-pill::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .b-green { background: #e5f1e5; color: #3b7a4b; }
    .b-teal  { background: #e2f1ef; color: #2f7a72; }
    .b-blue  { background: #e8edf7; color: #4a62a0; }
    .b-amber { background: #fff0d9; color: #a87922; }
    .b-red   { background: #fbe9e8; color: #b6534d; }
    .b-grey  { background: #eeeae6; color: #7a6c62; }

    .items-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .items-table th {
        padding: 12px 10px; text-align: left; white-space: nowrap;
        color: var(--muted); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px;
        border-bottom: 2px solid var(--brown);
    }
    .items-table td { padding: 14px 10px; border-bottom: 1px solid #f0e8df; vertical-align: middle; color: #49382e; }
    .items-table tbody tr:last-child td { border-bottom: 0; }
    .items-table .number { text-align: right; white-space: nowrap; }
    .items-table .center { text-align: center; }
    .product-name { font-weight: 700; color: #38251b; }
    .product-sku { display: block; color: var(--muted); font-size: 11px; margin-top: 3px; }

    .order-bottom {
        display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px;
        margin-top: 12px; padding-top: 18px; border-top: 1px solid var(--line);
    }
    .payment-note { font-size: 12px; color: var(--muted); line-height: 1.9; }
    .payment-note strong { display: block; color: var(--brown); font-size: 12px; margin-bottom: 2px; }
    .payment-note b { color: #38251b; }

    .totals-table { width: 300px; max-width: 100%; border-collapse: collapse; font-size: 13px; }
    .totals-table td { padding: 6px 0; color: #655247; }
    .totals-table td:last-child { text-align: right; font-weight: 700; white-space: nowrap; color: #38251b; }
    .totals-table .final-total td { padding-top: 12px; color: var(--brown); font-size: 17px; font-weight: 800; border-top: 2px solid var(--brown); }

    .empty-state { background: #fff; border: 1px dashed #d9c8b9; border-radius: 14px; text-align: center; padding: 50px 15px; color: var(--muted); }
    .empty-state h3 { color: var(--brown); font-size: 18px; font-weight: 700; }

    .report-footer { text-align: center; color: #9a897e; font-size: 11px; margin: 26px 0 6px; }

    .print-report { display: none; }

    @media (max-width: 900px) {
        .order-info { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
        .daily-summary { grid-template-columns: 1fr; }
        .daily-header { padding: 24px 22px; }
        .order-header, .order-content { padding-left: 16px; padding-right: 16px; }
        .order-bottom { flex-direction: column; align-items: stretch; }
        .totals-table { width: 100%; }
        .items-table { min-width: 620px; }
        .table-scroll { overflow-x: auto; }
        .daily-actions { justify-content: stretch; }
        .daily-btn { flex: 1; justify-content: center; }
    }

    /* ================= PRINT (SIMPLE) ================= */
    @media print {
        @page { size: A4 portrait; margin: 14mm 14mm 16mm 14mm; }

        html, body {
            background: #fff !important; color: #222 !important;
            margin: 0 !important; padding: 0 !important; font-size: 11px !important;
            -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;
        }

        .daily-report, .daily-actions, .report-no-print,
        .main-sidebar, .main-header, .app-header, .app-sidebar, .sidebar-wrapper,
        .navbar, .sidebar, footer { display: none !important; }

        .content-wrapper, .app-content, .content {
            width: 100% !important; margin: 0 !important; padding: 0 !important; background: #fff !important;
        }

        .print-report { display: block !important; width: 100%; font-family: 'DejaVu Sans', Arial, sans-serif; color: #222; }

        .print-head { width: 100%; border-collapse: collapse; border-bottom: 2px solid #4A2616; margin-bottom: 14px; }
        .print-head td { padding: 0 0 10px; vertical-align: middle; }
        .print-logo { width: 54px; height: 54px; object-fit: contain; display: block; }
        .print-branch { font-size: 19px; font-weight: 700; color: #4A2616; }
        .print-title { text-align: right; font-size: 14px; font-weight: 700; color: #4A2616; text-transform: uppercase; letter-spacing: 1px; }
        .print-date { text-align: right; font-size: 11px; color: #666; margin-top: 4px; }

        .print-table { width: 100%; border-collapse: collapse; font-size: 11px; }
        .print-table thead { display: table-header-group; }
        .print-table th {
            background: #4A2616 !important; color: #fff !important;
            padding: 9px 8px; text-align: left; font-size: 10.5px; font-weight: 700;
        }
        .print-table td { padding: 9px 8px; border-bottom: 1px solid #e6dcd2; vertical-align: middle; }
        .print-table tbody tr:nth-child(even) td { background: #fbf8f5 !important; }
        .print-table tr { page-break-inside: avoid; }
        .print-table .num { text-align: right; white-space: nowrap; }
        .print-table .ctr { text-align: center; }
        .print-table .inv { font-weight: 700; color: #4A2616; }

        .print-table tfoot td {
            border-top: 2px solid #4A2616; border-bottom: 0;
            font-weight: 700; color: #4A2616; padding: 11px 8px; font-size: 12px;
        }

        .print-footer {
            position: fixed; bottom: 0; left: 0; right: 0; background: #fff;
            text-align: center; font-size: 9px; color: #888; border-top: 1px solid #ddd; padding-top: 5px;
        }
    }
</style>

<div class="daily-report">

    <section class="daily-header">
        <div>
            <div class="eyebrow">Sales Management · Report</div>
            <h2>Daily Sales Report</h2>
            <p>Detailed sales statement for {{ $reportDate->format('l, d F Y') }}</p>
        </div>
        <div class="branch-pill"><i class="bi bi-shop"></i> {{ $branchName }}</div>
    </section>

    <div class="daily-actions report-no-print">
        <button type="button" class="daily-btn" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Report
        </button>

        <a href="{{ route('admin.reports.daily.details.pdf', array_merge(['date' => $date], request()->query())) }}"
           class="daily-btn">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>

        <a href="{{ route('admin.reports.daily', array_merge(['start_date' => $date, 'end_date' => $date], request()->query())) }}"
           class="daily-btn daily-btn-light">
            <i class="bi bi-arrow-left"></i> Back to Reports
        </a>
    </div>

    <div class="daily-summary">
        <div class="summary-item">
            <span class="summary-icon"><i class="bi bi-calendar3"></i></span>
            <div>
                <div class="summary-label">Report Date</div>
                <div class="summary-value">{{ $reportDate->format('d M Y') }}</div>
            </div>
        </div>

        <div class="summary-item">
            <span class="summary-icon"><i class="bi bi-receipt"></i></span>
            <div>
                <div class="summary-label">Total Orders</div>
                <div class="summary-value">{{ number_format($totalOrders) }}</div>
            </div>
        </div>

        <div class="summary-item">
            <span class="summary-icon"><i class="bi bi-currency-rupee"></i></span>
            <div>
                <div class="summary-label">Total Sales</div>
                <div class="summary-value">₹{{ number_format($totalSales, 2) }}</div>
            </div>
        </div>
    </div>

    @forelse($orders as $order)
        <section class="order-section">

            <div class="order-header">
                <div>
                    <h3 class="order-title">Order #{{ $order->invoice_number ?? $order->order_number ?? $order->id }}</h3>
                    <div class="order-date">
                        {{ $order->placed_at ? Carbon::parse($order->placed_at)->format('d M Y, h:i A') : '-' }}
                    </div>
                </div>

                <div class="order-right">
                    <span class="badge-pill {{ $badge($order->order_status) }}">{{ $order->order_status ?? '-' }}</span>
                    <span class="badge-pill {{ $badge($order->payment_status) }}">{{ $order->payment_status ?? '-' }}</span>
                    <div class="order-total">₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}</div>
                </div>
            </div>

            <div class="order-content">

                <div class="order-info">
                    <div>
                        <span class="info-label">Customer</span>
                        <span class="info-value">{{ $order->customer_name ?? 'Walk-in Customer' }}</span>
                    </div>
                    <div>
                        <span class="info-label">Phone</span>
                        <span class="info-value">{{ $order->customer_phone ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="info-label">Payment Method</span>
                        <span class="info-value">{{ strtoupper($order->payment_method ?? '-') }}</span>
                    </div>
                    <div>
                        <span class="info-label">Order Date</span>
                        <span class="info-value">
                            {{ $order->placed_at ? Carbon::parse($order->placed_at)->format('d M Y') : '-' }}
                        </span>
                    </div>
                </div>

                <div class="table-scroll">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th class="center" style="width:50px;">#</th>
                                <th>Product</th>
                                <th class="number">Qty</th>
                                <th class="number">Unit Price</th>
                                <th class="number">Discount</th>
                                <th class="number">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $itemIndex => $item)
                                <tr>
                                    <td class="center">{{ $itemIndex + 1 }}</td>
                                    <td>
                                        <span class="product-name">{{ $item->product_name ?? 'Custom Product' }}</span>
                                        @if($item->product_sku)
                                            <span class="product-sku">SKU: {{ $item->product_sku }}</span>
                                        @endif
                                    </td>
                                    <td class="number">{{ number_format((float) $item->quantity, 2) }}</td>
                                    <td class="number">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="number">₹{{ number_format((float) ($item->discount ?? 0), 2) }}</td>
                                    <td class="number"><strong>₹{{ number_format((float) ($item->line_total ?? 0), 2) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="center">No product details available.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="order-bottom">
                    <div class="payment-note">
                        <strong>Payment Summary</strong>
                        Method: <b>{{ strtoupper($order->payment_method ?? '-') }}</b><br>
                        Status: <b>{{ ucfirst($order->payment_status ?? '-') }}</b>
                    </div>

                    <table class="totals-table">
                        <tbody>
                            <tr><td>Subtotal</td><td>₹{{ number_format((float) ($order->subtotal ?? 0), 2) }}</td></tr>
                            <tr><td>Discount</td><td>₹{{ number_format((float) ($order->discount ?? 0), 2) }}</td></tr>
                            <tr><td>Tax</td><td>₹{{ number_format((float) ($order->tax_amount ?? 0), 2) }}</td></tr>
                            <tr><td>Delivery Charge</td><td>₹{{ number_format((float) ($order->delivery_charge ?? 0), 2) }}</td></tr>
                            <tr class="final-total"><td>Grand Total</td><td>₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}</td></tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </section>
    @empty
        <div class="empty-state">
            <h3>No Sales Records Found</h3>
            <p>There are no eligible sales orders for the selected date.</p>
        </div>
    @endforelse

    <div class="report-footer">
        End of Daily Sales Report · ZAPCODEX Bakery Management System
    </div>
</div>

{{-- ================= SIMPLE PRINT REPORT ================= --}}
<div class="print-report">

    <table class="print-head">
        <tr>
            @if($printLogoUrl)
                <td style="width:66px;">
                    <img src="{{ $printLogoUrl }}" class="print-logo" alt="Logo">
                </td>
            @endif

            <td>
                <div class="print-branch">{{ $branchName }}</div>
            </td>

            <td style="width:38%;">
                <div class="print-title">Daily Sales Report</div>
                <div class="print-date">{{ $reportDate->format('d F Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="print-table">
        <thead>
            <tr>
                <th style="width:6%;" class="ctr">#</th>
                <th style="width:20%;">Invoice</th>
                <th style="width:16%;">Time</th>
                <th>Customer</th>
                <th style="width:14%;">Payment</th>
                <th style="width:16%;" class="num">Amount</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $index => $order)
                <tr>
                    <td class="ctr">{{ $index + 1 }}</td>
                    <td class="inv">{{ $order->invoice_number ?? $order->order_number ?? $order->id }}</td>
                    <td>{{ $order->placed_at ? Carbon::parse($order->placed_at)->format('h:i A') : '-' }}</td>
                    <td>{{ $order->customer_name ?? 'Walk-in Customer' }}</td>
                    <td>{{ strtoupper($order->payment_method ?? '-') }}</td>
                    <td class="num">₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="ctr">No eligible sales orders found for this date.</td></tr>
            @endforelse
        </tbody>

        @if($orders->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" class="num">Total ({{ number_format($totalOrders) }} orders)</td>
                    <td class="num">₹{{ number_format($totalSales, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="print-footer">
        {{ $branchName }} · Generated {{ now()->format('d M Y, h:i A') }}
    </div>
</div>

@endsection