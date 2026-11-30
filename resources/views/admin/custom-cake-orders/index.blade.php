
@extends('layouts.admin.app')

@section('title', 'Custom Cake Orders')
@section('page-heading', 'Custom Cake Orders')

@section('content')

@php
    $formatMoney = fn ($amount) => '₹' . number_format((float) $amount, 2);

    $statusStyles = [
        'pending' => 'status-pending',
        'confirmed' => 'status-confirmed',
        'processing' => 'status-processing',
        'ready' => 'status-ready',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
        'rejected' => 'status-rejected',
    ];
@endphp

<style>
.custom-cake-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    --caramel: #d9a066;
    color: var(--text);
    padding-bottom: 30px;
}

/* Page header */
.custom-cake-page .page-heading {
    background: linear-gradient(130deg, #4A2616, #75452f);
    border-radius: 18px;
    padding: 28px 30px;
    color: #fffaf4;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(74,38,22,.12);
}

.custom-cake-page .page-heading::after {
    content: "✿";
    position: absolute;
    right: 35px;
    top: -35px;
    font-size: 150px;
    line-height: 1;
    color: rgba(255,255,255,.07);
    pointer-events: none;
}

.custom-cake-page .page-heading h2 {
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
    font-weight: 700;
    letter-spacing: -.4px;
    color: #fffaf4;
}

.custom-cake-page .page-heading p {
    color: #f3dfd0;
    font-size: 13px;
}

.custom-cake-page .add-order-btn {
    background: #fffaf4;
    color: #4A2616;
    border: 0;
    border-radius: 10px;
    font-weight: 800;
    font-size: 13px;
    padding: 12px 18px;
    position: relative;
    z-index: 1;
    transition: .2s ease;
    text-decoration: none;
}

.custom-cake-page .add-order-btn:hover {
    background: #f9efe3;
    color: #75452f;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(0,0,0,.12);
}

/* Statistics */
.custom-cake-page .stat-card {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 15px;
    padding: 19px;
    height: 100%;
    transition: .2s ease;
}

.custom-cake-page .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(74,38,22,.07);
}

.custom-cake-page .stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.custom-cake-page .stat-label {
    color: var(--muted);
    font-size: 11px;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: .6px;
}

.custom-cake-page .stat-value {
    color: var(--brown);
    font-size: 29px;
    font-weight: 800;
    margin-top: 10px;
    line-height: 1.2;
}

.custom-cake-page .stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 19px;
}

.custom-cake-page .icon-total {
    background: #f3e5d7;
    color: #75452f;
}

.custom-cake-page .icon-pending {
    background: #fff0d9;
    color: #a87922;
}

.custom-cake-page .icon-production {
    background: #f0e8e0;
    color: #805b43;
}

.custom-cake-page .icon-completed {
    background: #e9f0e4;
    color: #55744c;
}

/* Panels */
.custom-cake-page .panel-card {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(74,38,22,.035);
}

.custom-cake-page .filter-card {
    padding: 20px;
}

.custom-cake-page .section-title {
    color: var(--brown);
    font-size: 14px;
    font-weight: 800;
}

/* Form fields */
.custom-cake-page .form-control,
.custom-cake-page .form-select {
    border: 1px solid var(--line);
    border-radius: 9px;
    min-height: 43px;
    font-size: 13px;
    color: var(--text);
    background-color: #fffdf9;
}

.custom-cake-page .form-control::placeholder {
    color: #ad9a8e;
}

.custom-cake-page .form-control:focus,
.custom-cake-page .form-select:focus {
    border-color: var(--caramel);
    box-shadow: 0 0 0 3px rgba(217,160,102,.16);
}

.custom-cake-page .filter-label {
    display: block;
    color: var(--brown-light);
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 7px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.custom-cake-page .btn-filter {
    background: var(--brown);
    color: #fffaf4;
    border: 1px solid var(--brown);
    border-radius: 9px;
    font-size: 13px;
    font-weight: 750;
    min-height: 43px;
    transition: .2s ease;
}

.custom-cake-page .btn-filter:hover {
    background: var(--brown-light);
    border-color: var(--brown-light);
    color: #fffaf4;
}

.custom-cake-page .btn-reset {
    border: 1px solid var(--line);
    color: var(--brown-light);
    border-radius: 9px;
    min-height: 43px;
    font-size: 13px;
    background: #fffdf9;
}

.custom-cake-page .btn-reset:hover {
    background: var(--cream);
    color: var(--brown);
}

/* Table header */
.custom-cake-page .table-heading {
    padding: 19px 22px;
    border-bottom: 1px solid var(--line);
}

.custom-cake-page .table-heading h5 {
    font-size: 16px;
    font-weight: 800;
    color: var(--brown);
}

.custom-cake-page .table-heading p {
    color: var(--muted);
    font-size: 12px;
    margin: 4px 0 0;
}

.custom-cake-page .order-count {
    background: var(--cream);
    color: var(--brown);
    font-weight: 800;
    font-size: 11px;
}

/* Table */
.custom-cake-page .table {
    margin: 0;
    min-width: 950px;
}

.custom-cake-page .table thead th {
    background: var(--cream);
    color: var(--brown-light);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .65px;
    padding: 14px 15px;
    border-bottom: 1px solid var(--line);
    white-space: nowrap;
}

.custom-cake-page .table tbody td {
    padding: 16px 15px;
    border-color: #f0e5da;
    color: var(--text);
    font-size: 12px;
    vertical-align: middle;
}

.custom-cake-page .table tbody tr:hover {
    background: #fff8ef;
}

.custom-cake-page .order-number {
    color: var(--brown);
    font-weight: 800;
    font-size: 12px;
    white-space: nowrap;
}

.custom-cake-page .customer-name {
    color: var(--text);
    font-weight: 750;
    font-size: 12px;
}

.custom-cake-page .customer-phone,
.custom-cake-page .muted-text {
    color: var(--muted);
    font-size: 11px;
    margin-top: 4px;
}

.custom-cake-page .amount {
    color: var(--brown);
    font-weight: 800;
    white-space: nowrap;
}

.custom-cake-page .balance-amount {
    color: #a66f2d;
    font-weight: 800;
    white-space: nowrap;
}

/* Status badges */
.custom-cake-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
    text-transform: capitalize;
}

.custom-cake-page .status-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.custom-cake-page .status-pending {
    background: #fff0d9;
    color: #a87922;
}

.custom-cake-page .status-confirmed {
    background: #f0e8df;
    color: #805b43;
}

.custom-cake-page .status-processing {
    background: #eee8f1;
    color: #765a82;
}

.custom-cake-page .status-ready {
    background: #e9f0e4;
    color: #55744c;
}

.custom-cake-page .status-completed {
    background: #e5f1e5;
    color: #428052;
}

.custom-cake-page .status-cancelled,
.custom-cake-page .status-rejected {
    background: #fbe9e8;
    color: #b6534d;
}

/* View button */
.custom-cake-page .view-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: var(--cream);
    border: 1px solid var(--line);
    color: var(--brown);
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s ease;
}

.custom-cake-page .view-btn:hover {
    background: var(--brown);
    border-color: var(--brown);
    color: #fffaf4;
}

/* Empty state */
.custom-cake-page .empty-state {
    padding: 55px 20px;
    text-align: center;
}

.custom-cake-page .empty-icon {
    width: 65px;
    height: 65px;
    border-radius: 20px;
    background: var(--cream);
    color: var(--brown-light);
    display: grid;
    place-items: center;
    font-size: 28px;
    margin: 0 auto 15px;
}

.custom-cake-page .empty-state h6 {
    color: var(--brown);
    font-weight: 800;
}

.custom-cake-page .empty-state p {
    color: var(--muted);
    font-size: 12px;
}

/* Pagination */
.custom-cake-page .pagination {
    margin: 0;
}

.custom-cake-page .pagination .page-link {
    color: var(--brown-light);
    border-color: var(--line);
    font-size: 12px;
    background: #fffdf9;
}

.custom-cake-page .pagination .page-link:hover {
    background: var(--cream);
    color: var(--brown);
}

.custom-cake-page .pagination .active .page-link {
    background: var(--brown);
    border-color: var(--brown);
    color: #fffaf4;
}

/* Responsive */
@media (max-width: 767px) {
    .custom-cake-page .page-heading {
        padding: 22px 20px;
    }

    .custom-cake-page .page-heading h2 {
        font-size: 22px;
    }

    .custom-cake-page .page-heading::after {
        right: 10px;
        font-size: 100px;
    }

    .custom-cake-page .add-order-btn {
        margin-top: 15px;
    }

    .custom-cake-page .stat-value {
        font-size: 25px;
    }

    .custom-cake-page .filter-card {
        padding: 15px;
    }
}
</style>

<div class="container-fluid custom-cake-page">

    {{-- Page Header --}}
    <div class="page-heading mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <div class="small mb-2"
                     style="color:rgba(255,255,255,.65); letter-spacing:1.2px; text-transform:uppercase;">
                    Bakery Management / Orders
                </div>

                <h2 class="mb-1">Custom Cake Orders</h2>

                <p class="mb-0">
                    Manage customer bookings, quotations, payments and cake production.
                </p>
            </div>

            <a href="{{ route('admin.custom-cake-orders.create') }}" class="btn add-order-btn">
                <i class="bi bi-plus-lg me-2"></i>
                New Custom Order
            </a>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total Orders', $totalOrders ?? 0, 'bi-receipt-cutoff', 'icon-total'],
            ['Pending Orders', $pendingOrders ?? 0, 'bi-clock-history', 'icon-pending'],
            ['In Production', $processingOrders ?? 0, 'bi-gear-wide-connected', 'icon-production'],
            ['Completed Orders', $completedOrders ?? 0, 'bi-check2-circle', 'icon-completed'],
        ] as $stat)
            <div class="col-xl-3 col-md-6 col-6">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">{{ $stat[0] }}</div>

                        <div class="stat-icon {{ $stat[3] }}">
                            <i class="bi {{ $stat[2] }}"></i>
                        </div>
                    </div>

                    <div class="stat-value">
                        {{ number_format((int) $stat[1]) }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Search and Filters --}}
    <div class="panel-card filter-card mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-funnel" style="color:#75452f;"></i>
            <h6 class="section-title mb-0">Search & Filter Orders</h6>
        </div>

        <form method="GET" action="{{ route('admin.custom-cake-orders.index') }}">
            <div class="row g-3 align-items-end">

                <div class="col-xl-4 col-md-6">
                    <label class="filter-label">Search</label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Order number, customer name or phone"
                    >
                </div>

                <div class="col-xl-3 col-md-6">
                    <label class="filter-label">Order Status</label>

                    <select name="status" class="form-select">
                        <option value="">All Order Statuses</option>

                        @foreach(['pending','confirmed','processing','ready','completed','cancelled','rejected'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-3 col-md-6">
                    <label class="filter-label">Payment Status</label>

                    <select name="payment_status" class="form-select">
                        <option value="">All Payment Statuses</option>

                        @foreach(['pending','partial','paid','failed','refunded'] as $status)
                            <option value="{{ $status }}" @selected(request('payment_status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-2 col-md-6">
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-filter flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Apply
                        </button>

                        <a
                            href="{{ route('admin.custom-cake-orders.index') }}"
                            class="btn btn-reset"
                            title="Reset filters"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>

                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="panel-card overflow-hidden">

        <div class="table-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-0">Custom Cake Booking List</h5>
                <p>Review customer bookings, quotations and order progress.</p>
            </div>

            <span class="order-count px-3 py-2 rounded-pill">
                <i class="bi bi-list-check me-1"></i>
                {{ $orders->total() }} Orders
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Order Details</th>
                        <th>Customer</th>
                        <th>Required Date</th>
                        <th>Total Amount</th>
                        <th>Advance Paid</th>
                        <th>Balance</th>
                        <th>Order Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)

                        @php
                            $paidAmount = (float) $order->payments
                                ->where('payment_status', 'paid')
                                ->where('payment_type', 'payment')
                                ->sum(fn ($payment) => (float) $payment->amount - (float) ($payment->refund_amount ?? 0));

                            $balance = max(0, (float) $order->grand_total - $paidAmount);
                            $orderStatus = strtolower($order->order_status ?? 'pending');
                            $statusClass = $statusStyles[$orderStatus] ?? 'status-pending';
                        @endphp

                        <tr>
                            <td>
                                <div class="order-number">
                                    {{ $order->order_number }}
                                </div>

                                <div class="muted-text">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $order->created_at?->format('d M Y') ?? '—' }}
                                </div>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $order->customer_name ?: 'Customer' }}
                                </div>

                                <div class="customer-phone">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $order->customer_phone ?: 'No phone' }}
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $order->scheduled_at?->format('d M Y') ?? '—' }}
                                </div>

                                <div class="muted-text">
                                    {{ $order->scheduled_at?->format('h:i A') ?? 'Not scheduled' }}
                                </div>
                            </td>

                            <td>
                                <span class="amount">
                                    {{ $formatMoney($order->grand_total) }}
                                </span>
                            </td>

                            <td>
                                <span class="amount">
                                    {{ $formatMoney($paidAmount) }}
                                </span>
                            </td>

                            <td>
                                <span class="{{ $balance > 0 ? 'balance-amount' : 'amount' }}">
                                    {{ $formatMoney($balance) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst($orderStatus) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.custom-cake-orders.show', $order->id) }}"
                                    class="view-btn"
                                >
                                    <i class="bi bi-eye"></i>
                                    View
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="bi bi-cake2"></i>
                                    </div>

                                    <h6>No Custom Cake Orders Found</h6>

                                    <p class="mb-0">
                                        Try changing your filters or add a new custom cake order.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div
                class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-3 border-top"
                style="border-color:#ead8c8 !important;"
            >
                <div class="small" style="color:#8d7468;">
                    Showing {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}
                    of {{ $orders->total() }} orders
                </div>

                {{ $orders->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
