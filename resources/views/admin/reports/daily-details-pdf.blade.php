<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Sales Report</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 32px 34px 50px 34px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333333;
            font-size: 11px;
            margin: 0;
        }

        /* Header */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #4A2616;
            margin-bottom: 18px;
        }

        .header-table td {
            padding: 0 0 12px 0;
            vertical-align: middle;
        }

        .logo {
            width: 54px;
            height: 54px;
        }

        .branch-name {
            color: #4A2616;
            font-size: 19px;
            font-weight: bold;
        }

        .report-title {
            text-align: right;
            color: #4A2616;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .report-date {
            text-align: right;
            color: #666666;
            font-size: 11px;
            margin-top: 4px;
        }

        /* Sales table */
        .sales-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .sales-table thead {
            display: table-header-group;
        }

        .sales-table th {
            background: #4A2616;
            color: #ffffff;
            padding: 9px 8px;
            text-align: left;
            font-size: 10.5px;
            font-weight: bold;
        }

        .sales-table td {
            padding: 9px 8px;
            border-bottom: 1px solid #e6dcd2;
            vertical-align: middle;
        }

        .sales-table tr.alt td {
            background: #fbf8f5;
        }

        .sales-table tr {
            page-break-inside: avoid;
        }

        .num {
            text-align: right;
            white-space: nowrap;
        }

        .ctr {
            text-align: center;
        }

        .invoice {
            color: #4A2616;
            font-weight: bold;
        }

        .sales-table tfoot td {
            background: #f3e8dd;
            border-top: 2px solid #4A2616;
            border-bottom: 0;
            color: #4A2616;
            font-weight: bold;
            font-size: 12px;
            padding: 11px 8px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #888888;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: center;
            color: #888888;
            font-size: 9px;
            border-top: 1px solid #dddddd;
            padding-top: 5px;
        }
    </style>
</head>

<body>

@php
    $headerBranch = $branch ?? $orders->first()?->branch;
    $branchName   = $headerBranch?->branch_name ?? 'ZAPCODEX Bakery';

    $logoFile = $headerBranch?->logo ?? $headerBranch?->logo_path ?? null;
    $logoFile = $logoFile ? ltrim(str_replace('storage/', '', $logoFile), '/') : null;

    $logoPath   = $logoFile ? public_path('storage/' . $logoFile) : null;
    $logoExists = $logoPath && file_exists($logoPath);

    $reportDate = \Carbon\Carbon::parse($date);
@endphp

{{-- Header --}}
<table class="header-table">
    <tr>
        @if($logoExists)
            <td style="width:66px;">
                <img src="{{ $logoPath }}" class="logo" alt="Logo">
            </td>
        @endif

        <td>
            <div class="branch-name">{{ $branchName }}</div>
        </td>

        <td style="width:38%;">
            <div class="report-title">Daily Sales Report</div>
            <div class="report-date">{{ $reportDate->format('d F Y') }}</div>
        </td>
    </tr>
</table>

{{-- Sales table --}}
<table class="sales-table">
    <thead>
        <tr>
            <th style="width:6%;" class="ctr">#</th>
            <th style="width:20%;">Invoice</th>
            <th style="width:15%;">Time</th>
            <th>Customer</th>
            <th style="width:14%;">Payment</th>
            <th style="width:17%;" class="num">Amount</th>
        </tr>
    </thead>

    <tbody>
        @forelse($orders as $index => $order)
            <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                <td class="ctr">{{ $index + 1 }}</td>
                <td class="invoice">
                    {{ $order->invoice_number ?? $order->order_number ?? $order->id }}
                </td>
                <td>
                    {{ $order->placed_at ? \Carbon\Carbon::parse($order->placed_at)->format('h:i A') : '-' }}
                </td>
                <td>{{ $order->customer_name ?? 'Walk-in Customer' }}</td>
                <td>{{ strtoupper($order->payment_method ?? '-') }}</td>
                <td class="num">₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="empty">No eligible sales orders found for this date.</td>
            </tr>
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

{{-- Footer --}}
<div class="footer">
    {{ $branchName }} · Generated {{ now()->format('d M Y, h:i A') }}
</div>

</body>
</html>