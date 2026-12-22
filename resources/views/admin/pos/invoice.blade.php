
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('admin.partials.favicon')

    <title>Invoice {{ $order->invoice_number ?: $order->order_number }}</title>

    <style>
        :root {
            --brown: #4A2616;
            --cream: #F9EFE3;
            --text: #333333;
            --muted: #777777;
            --border: #E5E5E5;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px 15px;
            background: #F2F2F2;
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        /* TOOLBAR */

        .toolbar {
            max-width: 900px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .toolbar button {
            padding: 10px 18px;
            border: 1px solid var(--brown);
            border-radius: 4px;
            background: var(--brown);
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .toolbar button.secondary {
            background: white;
            color: var(--brown);
        }

        .toolbar button.active {
            background: #8A6048;
            border-color: #8A6048;
            color: white;
        }

        /* INVOICE */

        .invoice {
            width: 210mm;
            min-height: 180mm;
            margin: auto;
            padding: 15mm;
            background: white;
            box-shadow: 0 3px 18px rgba(0,0,0,.07);
        }

        /* HEADER */

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--brown);
        }

        .branch-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .branch-logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .brand-placeholder {
            color: var(--brown);
            font-size: 23px;
            font-weight: 700;
        }

        .branch-details {
            margin-top: 6px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .invoice-title {
            text-align: right;
            flex-shrink: 0;
        }

        .invoice-title h1 {
            margin: 0;
            color: var(--brown);
            font-size: 27px;
            letter-spacing: 1px;
        }

        .invoice-title p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 10px;
            text-transform: uppercase;
        }

        /* INVOICE DETAILS */

        .invoice-info {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin: 22px 0;
        }

        .info-block {
            flex: 1;
        }

        .info-label {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .info-value {
            color: var(--text);
            font-size: 12px;
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .info-right {
            text-align: right;
        }

        /* CUSTOMER */

        .customer-section {
            margin-bottom: 25px;
        }

        .section-title {
            margin-bottom: 10px;
            padding-bottom: 7px;
            border-bottom: 1px solid var(--border);
            color: var(--brown);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .customer-details {
            font-size: 11px;
            line-height: 1.7;
        }

        .customer-name {
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .customer-extra {
            color: var(--muted);
        }

        /* ITEMS TABLE */

        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .items-table th {
            padding: 11px 9px;
            background: var(--brown);
            color: white;
            font-size: 10px;
            font-weight: 600;
            text-align: left;
        }

        .items-table td {
            padding: 12px 9px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .items-table tbody tr:nth-child(even) {
            background: #FAFAFA;
        }

        .product-name {
            font-weight: 600;
        }

        .product-extra {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
            font-weight: normal;
        }

        .center {
            text-align: center !important;
        }

        .right {
            text-align: right !important;
        }

        /* TOTALS */

        .totals-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
        }

        .totals {
            width: 290px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 8px 3px;
            font-size: 11px;
        }

        .total-row strong {
            font-weight: 600;
            white-space: nowrap;
        }

        .grand-total {
            margin-top: 8px;
            padding: 13px;
            background: var(--cream);
            border-top: 2px solid var(--brown);
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
        }

        .grand-total strong {
            font-size: 15px;
        }

        /* FOOTER */

        .invoice-footer {
            margin-top: 35px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
            text-align: center;
        }

        /* 58MM RECEIPT */

        body.mode-58 .invoice {
            width: 58mm;
            min-height: auto;
            padding: 4mm;
            box-shadow: none;
        }

        body.mode-58 .invoice-header {
            display: block;
            text-align: center;
        }

        body.mode-58 .branch-brand {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        body.mode-58 .branch-logo {
            width: 48px;
            height: 48px;
        }

        body.mode-58 .brand-placeholder {
            font-size: 15px;
        }

        body.mode-58 .branch-details {
            font-size: 8px;
        }

        body.mode-58 .invoice-title {
            margin-top: 10px;
            text-align: center;
        }

        body.mode-58 .invoice-title h1 {
            font-size: 17px;
        }

        body.mode-58 .invoice-title p {
            font-size: 8px;
        }

        body.mode-58 .invoice-info {
            gap: 5px;
            margin: 12px 0;
        }

        body.mode-58 .info-label {
            font-size: 7px;
        }

        body.mode-58 .info-value {
            font-size: 8px;
        }

        body.mode-58 .section-title {
            font-size: 8px;
        }

        body.mode-58 .customer-section {
            margin-bottom: 14px;
        }

        body.mode-58 .customer-details {
            font-size: 8px;
        }

        body.mode-58 .customer-name {
            font-size: 9px;
        }

        body.mode-58 .items-table {
            font-size: 8px;
        }

        body.mode-58 .items-table th {
            padding: 7px 3px;
            font-size: 7px;
        }

        body.mode-58 .items-table td {
            padding: 7px 3px;
            overflow-wrap: anywhere;
        }

        body.mode-58 .product-name {
            font-size: 8px;
        }

        body.mode-58 .product-extra {
            font-size: 7px;
        }

        body.mode-58 .totals-wrapper {
            margin-top: 12px;
        }

        body.mode-58 .totals {
            width: 100%;
        }

        body.mode-58 .total-row {
            padding: 5px 0;
            font-size: 8px;
        }

        body.mode-58 .grand-total {
            padding: 9px 6px;
            font-size: 9px;
        }

        body.mode-58 .grand-total strong {
            font-size: 11px;
        }

        body.mode-58 .invoice-footer {
            margin-top: 18px;
            font-size: 8px;
        }

        /* 80MM RECEIPT */

        body.mode-80 .invoice {
            width: 80mm;
            min-height: auto;
            padding: 5mm;
            box-shadow: none;
        }

        body.mode-80 .invoice-header {
            display: block;
            text-align: center;
        }

        body.mode-80 .branch-brand {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        body.mode-80 .branch-logo {
            width: 58px;
            height: 58px;
        }

        body.mode-80 .brand-placeholder {
            font-size: 18px;
        }

        body.mode-80 .branch-details {
            font-size: 8px;
        }

        body.mode-80 .invoice-title {
            margin-top: 10px;
            text-align: center;
        }

        body.mode-80 .invoice-title h1 {
            font-size: 19px;
        }

        body.mode-80 .invoice-title p {
            font-size: 8px;
        }

        body.mode-80 .invoice-info {
            margin: 14px 0;
        }

        body.mode-80 .info-label {
            font-size: 8px;
        }

        body.mode-80 .info-value {
            font-size: 9px;
        }

        body.mode-80 .section-title {
            font-size: 9px;
        }

        body.mode-80 .customer-details {
            font-size: 9px;
        }

        body.mode-80 .customer-name {
            font-size: 10px;
        }

        body.mode-80 .items-table {
            font-size: 9px;
        }

        body.mode-80 .items-table th {
            padding: 8px 4px;
            font-size: 8px;
        }

        body.mode-80 .items-table td {
            padding: 8px 4px;
            overflow-wrap: anywhere;
        }

        body.mode-80 .product-name {
            font-size: 9px;
        }

        body.mode-80 .product-extra {
            font-size: 8px;
        }

        body.mode-80 .totals-wrapper {
            margin-top: 14px;
        }

        body.mode-80 .totals {
            width: 100%;
        }

        body.mode-80 .total-row {
            padding: 6px 0;
            font-size: 9px;
        }

        body.mode-80 .grand-total {
            padding: 10px 8px;
            font-size: 10px;
        }

        body.mode-80 .grand-total strong {
            font-size: 13px;
        }

        body.mode-80 .invoice-footer {
            margin-top: 20px;
            font-size: 9px;
        }

        /* MOBILE */

        @media screen and (max-width: 750px) {
            body {
                padding: 10px;
            }

            .invoice {
                width: 100%;
                min-height: auto;
                padding: 20px 12px;
            }

            .invoice-header {
                flex-wrap: wrap;
            }

            .invoice-title {
                text-align: left;
            }

            .invoice-title h1 {
                font-size: 22px;
            }

            .invoice-info {
                gap: 8px;
            }

            .info-value {
                font-size: 10px;
            }

            .totals {
                width: 100%;
            }

            .items-table {
                font-size: 9px;
            }

            .items-table th,
            .items-table td {
                padding: 8px 4px;
            }
        }

        /* PRINT */

        @media print {
            body {
                margin: 0;
                padding: 0;
                background: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .toolbar {
                display: none !important;
            }

            .invoice {
                margin: 0;
                box-shadow: none;
                overflow: visible;
            }

            body.mode-a4 .invoice {
                width: 210mm;
                padding: 15mm;
            }

            body.mode-58 .invoice {
                width: 58mm;
                padding: 3mm;
            }

            body.mode-80 .invoice {
                width: 80mm;
                padding: 3mm;
            }

            @page {
                margin: 0;
            }
        }
    </style>
</head>

<body class="mode-a4">

    <!-- TOOLBAR -->

    <div class="toolbar">

        <button type="button" id="a4Button"
            class="active" onclick="setPrintMode('a4')">
            A4 Invoice
        </button>

        <button type="button" id="receiptButton"
            class="secondary" onclick="setPrintMode('58')">
            58mm Receipt
        </button>

        <button type="button" id="receipt80Button"
            class="secondary" onclick="setPrintMode('80')">
            80mm Receipt
        </button>

        <button type="button" onclick="window.print()">
            Print Invoice
        </button>

        <button type="button" class="secondary"
            onclick="window.location.href='{{ route('admin.pos.sales') }}'">
            Back
        </button>

    </div>

    @php
        $money = fn ($value) => 'ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¹' . number_format((float) $value, 2);

        $invoiceDate = optional($order->placed_at)->format('d-m-Y')
            ?? $order->created_at->format('d-m-Y');

        $invoiceTime = optional($order->placed_at)->format('h:i A')
            ?? $order->created_at->format('h:i A');

        $branchLocation = collect([
            $order->branch?->city,
            $order->branch?->state,
            $order->branch?->pincode
        ])->filter()->implode(', ');

        $buyerLocation = collect([
            $order->buyer_city,
            $order->buyer_state,
            $order->buyer_pincode
        ])->filter()->implode(', ');
    @endphp

    <main class="invoice">

        <!-- HEADER -->

        <header class="invoice-header">

            <div class="branch-brand">

                @if($order->branch?->logo && file_exists(public_path('storage/' . ltrim($order->branch->logo, '/'))))
                    <img
                        src="{{ asset('storage/' . ltrim($order->branch->logo, '/')) }}"
                        alt="Bakery Logo"
                        class="branch-logo"
                    >
                @endif

                <div>

                    <div class="brand-placeholder">
                        {{ $order->branch?->branch_name ?? 'Bakery & Cake Shop' }}
                    </div>

                    <div class="branch-details">

                        @if($order->branch?->address)
                            <div>{{ $order->branch->address }}</div>
                        @endif

                        @if($branchLocation)
                            <div>{{ $branchLocation }}</div>
                        @endif

                        @if($order->branch?->phone)
                            <div>Phone: {{ $order->branch->phone }}</div>
                        @endif

                        @if($order->branch?->email)
                            <div>{{ $order->branch->email }}</div>
                        @endif

                        @if($order->seller_gstin)
                            <div>GSTIN: {{ $order->seller_gstin }}</div>
                        @endif

                    </div>
                </div>

            </div>

            <div class="invoice-title">
                <h1>INVOICE</h1>
                <p>Sales Invoice</p>
            </div>

        </header>

        <!-- INVOICE INFORMATION -->

        <section class="invoice-info">

            <div class="info-block">
                <span class="info-label">Invoice Number</span>

                <div class="info-value">
                    {{ $order->invoice_number ?: $order->order_number }}
                </div>
            </div>

            <div class="info-block info-right">
                <span class="info-label">Invoice Date</span>

                <div class="info-value">
                    {{ $invoiceDate }}
                </div>

                <div class="info-value">
                    {{ $invoiceTime }}
                </div>
            </div>

        </section>

        <!-- CUSTOMER DETAILS -->

        @if($settings->show_customer_details)
<section class="customer-section">

            <div class="section-title">Bill To</div>

            <div class="customer-details">

                <div class="customer-name">
                    {{ $order->customer_name ?: 'Walk-in Customer' }}
                </div>

                @if($order->customer_phone)
                    <div class="customer-extra">
                        Phone: {{ $order->customer_phone }}
                    </div>
                @endif

                @if($order->customer_email)
                    <div class="customer-extra">
                        Email: {{ $order->customer_email }}
                    </div>
                @endif

                @if($order->buyer_address)
                    <div class="customer-extra">
                        {{ $order->buyer_address }}
                    </div>
                @endif

                @if($buyerLocation)
                    <div class="customer-extra">
                        {{ $buyerLocation }}
                    </div>
                @endif

                @if($order->buyer_gstin)
                    <div class="customer-extra">
                        GSTIN: {{ $order->buyer_gstin }}
                    </div>
                @endif

            </div>

        </section>
@endif

        <!-- ORDER ITEMS -->

        <section>

            <div class="section-title">Order Details</div>

            <table class="items-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="center">Qty</th>
                        <th class="right">Rate</th>
                        <th class="right">Amount</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($order->items as $item)

                        <tr>
                            <td>

                                <span class="product-name">
                                    {{ $item->product_name }}
                                </span>

                                @if($item->product_sku)
                                    <span class="product-extra">
                                        SKU: {{ $item->product_sku }}
                                    </span>
                                @endif

                                @if($item->hsn_code)
                                    <span class="product-extra">
                                        HSN: {{ $item->hsn_code }}
                                    </span>
                                @endif

                                @if($settings->show_gst_breakdown && (float) $item->tax_rate > 0)
                                    <span class="product-extra">
                                        GST: {{ number_format((float) $item->tax_rate, 2) }}%
                                    </span>
                                @endif

                            </td>

                            <td class="center">
                                {{ rtrim(rtrim(number_format((float) $item->quantity, 3), '0'), '.') }}
                            </td>

                            <td class="right">
                                {{ $money($item->unit_price) }}
@if((float) $item->discount > 0)
    <span class="product-extra" style="display:block; color:#198754;">
        Discount: -{{ $money($item->discount) }}
    </span>
@endif
                            </td>

                            <td class="right">
                                <strong>{{ $money($item->line_total) }}</strong>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="center">
                                No order items found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </section>

        <!-- TOTALS -->

        <div class="totals-wrapper">

            <section class="totals">

                <div class="total-row">
                    <span>Subtotal</span>
                    <strong>{{ $money($order->subtotal) }}</strong>
                </div>

                <div class="total-row">
                    <span>Discount</span>
                    <strong>- {{ $money($order->discount) }}</strong>
                </div>

                @if($settings->show_gst_breakdown)
                <div class="total-row">
                    <span>GST / Tax</span>
                    <strong>{{ $money($order->tax_amount) }}</strong>
                </div>
                @endif

                <div class="total-row">
                    <span>Delivery Charge</span>
                    <strong>{{ $money($order->delivery_charge) }}</strong>
                </div>

                <div class="total-row grand-total">
                    <span>GRAND TOTAL</span>
                    <strong>{{ $money($order->grand_total) }}</strong>
                </div>

            </section>

        </div>

        <!-- FOOTER -->

        <footer class="invoice-footer">
            {{ $settings->receipt_footer ?: 'Thank you for your business!' }}
        </footer>

    </main>

    <script>
        function setPrintMode(mode) {

            document.body.classList.remove(
                'mode-a4',
                'mode-58',
                'mode-80'
            );

            const selectedMode = ['58', '80'].includes(mode)
                ? mode
                : 'a4';

            document.body.classList.add(
                selectedMode === '58'
                    ? 'mode-58'
                    : selectedMode === '80'
                        ? 'mode-80'
                        : 'mode-a4'
            );

            document.getElementById('a4Button')
                .classList.toggle('active', selectedMode === 'a4');

            document.getElementById('receiptButton')
                .classList.toggle('active', selectedMode === '58');

            document.getElementById('receipt80Button')
                .classList.toggle('active', selectedMode === '80');

            document.getElementById('a4Button')
                .classList.toggle('secondary', selectedMode !== 'a4');

            document.getElementById('receiptButton')
                .classList.toggle('secondary', selectedMode !== '58');

            document.getElementById('receipt80Button')
                .classList.toggle('secondary', selectedMode !== '80');
        }
        @if($settings->auto_print_invoice)
        window.addEventListener('load', function () {
            window.print();
        });
        @endif
    </script>

</body>
</html>
