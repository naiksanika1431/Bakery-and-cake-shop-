<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Sales Report</title>
    <style>
        @page { size: A4 landscape; margin: 25px; }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #38251b;
            font-size: 9px;
        }

        .header {
            border-bottom: 3px solid #4A2616;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        h1 {
            color: #4A2616;
            font-size: 21px;
            margin: 0 0 6px;
        }

        .muted { color: #88766a; }

        .summary {
            width: 100%;
            margin-bottom: 15px;
        }

        .summary td {
            width: 33.33%;
            background: #f8f0e8;
            border: 1px solid #e5d8cc;
            padding: 12px;
        }

        .summary strong {
            display: block;
            color: #4A2616;
            font-size: 16px;
            margin-top: 5px;
        }

        h3 {
            color: #4A2616;
            font-size: 12px;
            margin-bottom: 8px;
        }

        table.sales {
            width: 100%;
            border-collapse: collapse;
            font-size: 7px;
        }

        .sales th {
            background: #4A2616;
            color: white;
            padding: 7px 5px;
            text-align: left;
        }

        .sales td {
            border: 1px solid #e8ddd3;
            padding: 7px 5px;
            vertical-align: top;
        }

        .sales tr:nth-child(even) td {
            background: #fcfaf8;
        }

        .amount { text-align: right; white-space: nowrap; }

        .total td {
            background: #f3e8dd !important;
            color: #4A2616;
            font-weight: bold;
        }

        .footer {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #e5d8cc;
            text-align: center;
            color: #88766a;
            font-size: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $branch?->branch_name ?? 'ZAPCODEX Bakery' }}</h1>
        <strong>MONTHLY SALES REPORT — {{ strtoupper($period->format('F Y')) }}</strong>
        <p class="muted">
            {{ $period->format('d M Y') }} to {{ $period->copy()->endOfMonth()->format('d M Y') }}
        </p>
    </div>

    <table class="summary">
        <tr>
            <td>Total Monthly Sales<strong>₹{{ number_format($totalSales, 2) }}</strong></td>
            <td>Total Orders<strong>{{ number_format($totalOrders) }}</strong></td>
            <td>Average Order Value<strong>₹{{ number_format($averageOrderValue, 2) }}</strong></td>
        </tr>
    </table>

    <h3>Daily Sales Overview</h3>

    <table class="sales">
        <thead>
            <tr>
                <th>Date</th>
                <th>Orders</th>
                <th class="amount">Daily Sales</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dailySales as $day)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($day->report_date)->format('d M Y') }}</td>
                    <td>{{ $day->total_orders }}</td>
                    <td class="amount">₹{{ number_format($day->total_sales, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="margin-top:18px;">Complete Order Details</h3>

    <table class="sales">
        <thead>
            <tr>
                <th>#</th>
                <th>Invoice</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Products</th>
                <th>Payment</th>
                <th>Status</th>
                <th class="amount">Subtotal</th>
                <th class="amount">Discount</th>
                <th class="amount">Tax</th>
                <th class="amount">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->invoice_number ?? $order->order_number ?? $order->id }}</td>
                    <td>
                        {{ $order->placed_at
                            ? \Carbon\Carbon::parse($order->placed_at)->format('d/m/Y h:i A')
                            : '-' }}
                    </td>
                    <td>{{ $order->customer_name ?? 'Walk-in Customer' }}</td>
                    <td>
                        @foreach($order->items as $item)
                            {{ $item->product_name ?? 'Custom Product' }}
                            × {{ number_format((float) $item->quantity, 2) }}<br>
                        @endforeach
                    </td>
                    <td>{{ strtoupper($order->payment_method ?? '-') }} / {{ ucfirst($order->payment_status ?? '-') }}</td>
                    <td>{{ ucfirst($order->order_status ?? '-') }}</td>
                    <td class="amount">₹{{ number_format((float) ($order->subtotal ?? 0), 2) }}</td>
                    <td class="amount">₹{{ number_format((float) ($order->discount ?? 0), 2) }}</td>
                    <td class="amount">₹{{ number_format((float) ($order->tax_amount ?? 0), 2) }}</td>
                    <td class="amount">₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="11">No sales records found.</td></tr>
            @endforelse
        </tbody>

        @if($orders->isNotEmpty())
            <tfoot>
                <tr class="total">
                    <td colspan="7" class="amount">MONTHLY TOTAL</td>
                    <td class="amount">₹{{ number_format($orders->sum('subtotal'), 2) }}</td>
                    <td class="amount">₹{{ number_format($orders->sum('discount'), 2) }}</td>
                    <td class="amount">₹{{ number_format($orders->sum('tax_amount'), 2) }}</td>
                    <td class="amount">₹{{ number_format($totalSales, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        ZAPCODEX Bakery Management System · Monthly Sales Report
    </div>

</body>
</html>