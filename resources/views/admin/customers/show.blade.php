@extends('layouts.admin.app')

@section('title', 'Customer Details')
@section('page-heading', 'Customer Details')

@section('content')

<style>
.customer-show-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    padding-bottom: 30px;
}
.customer-show-page * { box-sizing: border-box; }

.customer-show-hero {
    background: linear-gradient(130deg, #4A2616, #75452f);
    color: #fffaf4;
    padding: 26px 30px;
    border-radius: 18px;
    margin-bottom: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}
.customer-show-hero h2 {
    color: #fffaf4;
    font-size: 1.65rem;
    margin: 0 0 7px;
}
.customer-show-hero p {
    color: #f3dfd0;
    margin: 0;
}
.customer-show-actions {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
}
.customer-show-actions a {
    padding: 10px 17px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 600;
}
.customer-show-edit {
    background: #fffaf4;
    color: var(--brown);
}
.customer-show-back {
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
}
.customer-show-edit:hover,
.customer-show-back:hover { opacity: .88; }

.customer-show-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 22px;
}
.customer-show-stat {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 19px;
}
.customer-show-stat span {
    color: var(--muted);
    font-size: .84rem;
    font-weight: 600;
}
.customer-show-stat h3 {
    color: var(--brown);
    font-size: 1.55rem;
    margin: 9px 0 0;
    overflow-wrap: anywhere;
}
.customer-show-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 23px;
    margin-bottom: 22px;
}
.customer-show-panel h3 {
    color: var(--brown);
    font-size: 1.2rem;
    margin: 0 0 19px;
}
.customer-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}
.customer-info-item {
    padding-bottom: 13px;
    border-bottom: 1px solid var(--line);
    min-width: 0;
}
.customer-info-item.full-width { grid-column: 1 / -1; }
.customer-info-item span {
    display: block;
    color: var(--muted);
    font-size: .8rem;
    font-weight: 600;
    margin-bottom: 6px;
}
.customer-info-item strong {
    color: var(--text);
    font-size: .94rem;
    overflow-wrap: anywhere;
}
.customer-status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: .78rem;
    font-weight: 700;
}
.customer-status.active {
    background: #e4f4e8;
    color: #26733b;
}
.customer-status.inactive {
    background: #fce8e8;
    color: #b02a37;
}
.customer-orders-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}
.customer-orders-table th {
    background: var(--cream);
    color: var(--brown);
    padding: 13px 12px;
    text-align: left;
    font-size: .82rem;
    white-space: nowrap;
}
.customer-orders-table td {
    padding: 13px 12px;
    border-bottom: 1px solid var(--line);
    font-size: .87rem;
    vertical-align: middle;
}
.customer-orders-table tr:last-child td { border-bottom: 0; }
.customer-orders-table .amount {
    font-weight: 700;
    color: var(--brown);
    white-space: nowrap;
}
.customer-order-number {
    font-weight: 700;
    color: var(--brown);
}
.customer-order-subtitle {
    color: var(--muted);
    font-size: .76rem;
    margin-top: 4px;
}
.customer-order-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: var(--cream);
    color: var(--brown);
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
}
.customer-empty-orders {
    padding: 35px 15px;
    text-align: center;
    color: var(--muted);
}
.customer-empty-orders i {
    font-size: 2rem;
    color: #c9aa95;
    margin-bottom: 12px;
}
.customer-notes {
    background: #fff5e9;
    border: 1px solid var(--line);
    padding: 15px;
    border-radius: 10px;
    white-space: pre-line;
    overflow-wrap: anywhere;
}
@media(max-width:767px) {
    .customer-show-stats { grid-template-columns: 1fr; }
    .customer-info-grid { grid-template-columns: 1fr; }
    .customer-show-panel { padding: 16px; }
    .customer-show-hero { padding: 21px; }
    .customer-info-item.full-width { grid-column: auto; }
}
</style>

@php
    $orders = $customer->orders;
    $totalOrders = $orders->count();
    $totalPurchase = $orders->sum('grand_total');
    $paidOrders = $orders->where('payment_status', 'paid')->count();

    $statusClasses = [
        'completed' => 'success',
        'paid' => 'success',
        'ready' => 'success',
        'confirmed' => 'info',
        'processing' => 'primary',
        'pending' => 'warning',
        'unpaid' => 'warning',
        'cancelled' => 'danger',
        'failed' => 'danger',
        'refunded' => 'secondary',
    ];
@endphp

<div class="customer-show-page">

    <div class="customer-show-hero">
        <div>
            <h2><i class="fas fa-user-circle me-2"></i>{{ $customer->name }}</h2>
            <p>Customer Code: {{ $customer->customer_code }}</p>
        </div>

        <div class="customer-show-actions">
            <a href="{{ route('admin.customers.index') }}" class="customer-show-back">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <a href="{{ route('admin.customers.edit', $customer->id) }}" class="customer-show-edit">
                <i class="fas fa-edit me-1"></i> Edit Customer
            </a>
        </div>
    </div>

    <div class="customer-show-stats">
        <div class="customer-show-stat">
            <span><i class="fas fa-shopping-bag me-1"></i> Total Orders</span>
            <h3>{{ number_format($totalOrders) }}</h3>
        </div>

        <div class="customer-show-stat">
            <span><i class="fas fa-wallet me-1"></i> Total Purchase Amount</span>
            <h3>₹{{ number_format((float) $totalPurchase, 2) }}</h3>
        </div>

        <div class="customer-show-stat">
            <span><i class="fas fa-check-circle me-1"></i> Paid Orders</span>
            <h3>{{ number_format($paidOrders) }}</h3>
        </div>
    </div>

    <div class="customer-show-panel">
        <h3><i class="fas fa-user me-2"></i>Customer Information</h3>

        <div class="customer-info-grid">
            <div class="customer-info-item">
                <span>Customer Name</span>
                <strong>{{ $customer->name }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Customer Code</span>
                <strong>{{ $customer->customer_code }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Phone Number</span>
                <strong>{{ $customer->phone ?: 'Not provided' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Email Address</span>
                <strong>{{ $customer->email ?: 'Not provided' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Customer Status</span>
                <strong>
                    @if($customer->is_active)
                        <span class="customer-status active">Active</span>
                    @else
                        <span class="customer-status inactive">Inactive</span>
                    @endif
                </strong>
            </div>

            <div class="customer-info-item">
                <span>GST Number</span>
                <strong>{{ $customer->gst_number ?: 'Not provided' }}</strong>
            </div>
        </div>
    </div>

    <div class="customer-show-panel">
        <h3><i class="fas fa-map-marker-alt me-2"></i>Address Information</h3>

        <div class="customer-info-grid">
            <div class="customer-info-item full-width">
                <span>Address</span>
                <strong>{{ $customer->address ?: 'Not provided' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>City</span>
                <strong>{{ $customer->city ?: 'Not provided' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>State</span>
                <strong>{{ $customer->state ?: 'Not provided' }}</strong>
            </div>

            <div class="customer-info-item">
                <span>Pincode</span>
                <strong>{{ $customer->pincode ?: 'Not provided' }}</strong>
            </div>
        </div>
    </div>

    @if($customer->notes)
        <div class="customer-show-panel">
            <h3><i class="fas fa-sticky-note me-2"></i>Customer Notes</h3>
            <div class="customer-notes">{{ $customer->notes }}</div>
        </div>
    @endif

    <div class="customer-show-panel">
        <h3><i class="fas fa-receipt me-2"></i>Customer Order History</h3>

        @if($orders->isNotEmpty())
            <div class="table-responsive">
                <table class="customer-orders-table">
                    <thead>
                        <tr>
                            <th>Order Details</th>
                            <th>Order Date</th>
                            <th>Order Type</th>
                            <th>Order Status</th>
                            <th>Payment Status</th>
                            <th>Payment Method</th>
                            <th class="text-end">Total Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $order)
                            @php
                                $orderStatus = strtolower($order->order_status ?? 'pending');
                                $paymentStatus = strtolower($order->payment_status ?? 'pending');

                                $orderColor = $statusClasses[$orderStatus] ?? 'secondary';
                                $paymentColor = $statusClasses[$paymentStatus] ?? 'secondary';

                                $orderDate = $order->placed_at
                                    ?? $order->scheduled_at
                                    ?? $order->created_at;
                            @endphp

                            <tr>
                                <td>
                                    <div class="customer-order-number">
                                        {{ $order->order_number ?: 'Order #' . $order->id }}
                                    </div>
                                    @if($order->invoice_number)
                                        <div class="customer-order-subtitle">
                                            Invoice: {{ $order->invoice_number }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $orderDate ? $orderDate->format('d M Y, h:i A') : '—' }}
                                </td>

                                <td>{{ ucfirst(str_replace('_', ' ', $order->order_type ?? '—')) }}</td>

                                <td>
                                    <span class="badge text-bg-{{ $orderColor }}">
                                        {{ ucfirst(str_replace('_', ' ', $orderStatus)) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $paymentColor }}">
                                        {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->payment_method
                                        ? ucfirst(str_replace('_', ' ', $order->payment_method))
                                        : '—' }}
                                </td>

                                <td class="text-end amount">
                                    ₹{{ number_format((float) $order->grand_total, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="customer-empty-orders">
                <i class="fas fa-shopping-basket d-block"></i>
                <strong>No Orders Found</strong>
                <p class="mb-0 mt-2">This customer has not placed any orders yet.</p>
            </div>
        @endif
    </div>

    <div class="text-end text-muted small">
        Customer created:
        {{ $customer->created_at ? $customer->created_at->format('d M Y, h:i A') : '—' }}
    </div>

</div>

@endsection