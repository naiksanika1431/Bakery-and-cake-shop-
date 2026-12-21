@extends('layouts.admin.app')

@section('title', 'Order Management')
@section('page-heading', 'Order Management')

@section('content')
    @php
        $orderStatusColors = [
            'pending' => 'status-pending',
            'confirmed' => 'status-confirmed',
            'processing' => 'status-processing',
            'ready' => 'status-ready',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
        ];

        $paymentStatusColors = [
            'paid' => 'status-completed',
            'pending' => 'status-pending',
            'partial' => 'status-confirmed',
            'failed' => 'status-cancelled',
            'refunded' => 'status-cancelled',
        ];

        $orderStatuses = ['pending', 'confirmed', 'processing', 'ready', 'completed', 'cancelled'];
        $paymentStatuses = ['pending', 'paid', 'partial', 'failed', 'refunded'];
    @endphp

    <style>
        .order-page {
            --brown: #4a2616;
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

        /* Header */
        .order-page .page-heading {
            position: relative;
            overflow: hidden;
            padding: 28px 30px;
            color: #fffaf4;
            background: linear-gradient(130deg, #4a2616, #75452f);
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(74, 38, 22, 0.12);
        }
        .order-page .page-heading::after {
            content: "✿";
            position: absolute;
            top: -35px;
            right: 35px;
            font-size: 150px;
            color: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }
        .order-page .page-heading h2 {
            margin-bottom: 4px;
            font-size: 27px;
            font-weight: 700;
            color: #fffaf4;
        }
        .order-page .page-heading p {
            margin: 0;
            font-size: 13px;
            color: #f3dfd0;
        }
        .order-page .add-order-btn {
            padding: 12px 18px;
            font-size: 13px;
            font-weight: 800;
            color: #4a2616;
            text-decoration: none;
            background: #fffaf4;
            border: 0;
            border-radius: 10px;
            transition: 0.2s ease;
        }
        .order-page .add-order-btn:hover {
            color: #75452f;
            background: #f9efe3;
            box-shadow: 0 5px 14px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        /* Stats */
        .order-page .stat-card {
            height: 100%;
            padding: 19px;
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 15px;
            transition: 0.2s ease;
        }
        .order-page .stat-card:hover {
            box-shadow: 0 9px 22px rgba(74, 38, 22, 0.07);
            transform: translateY(-3px);
        }
        .order-page .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .order-page .stat-value {
            margin-top: 10px;
            font-size: 28px;
            font-weight: 800;
            color: var(--brown);
        }
        .order-page .stat-icon {
            display: grid;
            width: 44px;
            height: 44px;
            font-size: 19px;
            border-radius: 12px;
            place-items: center;
        }
        .order-page .icon-total { color: #75452f; background: #f3e5d7; }
        .order-page .icon-pending { color: #a87922; background: #fff0d9; }
        .order-page .icon-completed { color: #55744c; background: #e9f0e4; }
        .order-page .icon-cancelled { color: #b6534d; background: #fbe9e8; }

        /* Panels */
        .order-page .panel-card {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(74, 38, 22, 0.035);
        }
        .order-page .filter-card { padding: 20px; }
        .order-page .section-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--brown);
        }

        /* Forms */
        .order-page .form-control,
        .order-page .form-select {
            min-height: 43px;
            font-size: 13px;
            color: var(--text);
            background-color: #fffdf9;
            border: 1px solid var(--line);
            border-radius: 9px;
        }
        .order-page .form-control:focus,
        .order-page .form-select:focus {
            border-color: var(--caramel);
            box-shadow: 0 0 0 3px rgba(217, 160, 102, 0.16);
        }
        .order-page .filter-label {
            display: block;
            margin-bottom: 7px;
            font-size: 11px;
            font-weight: 800;
            color: var(--brown-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .order-page .btn-filter {
            min-height: 43px;
            font-size: 13px;
            font-weight: 700;
            color: #fffaf4;
            background: var(--brown);
            border: 1px solid var(--brown);
            border-radius: 9px;
        }
        .order-page .btn-filter:hover {
            color: #fffaf4;
            background: var(--brown-light);
        }
        .order-page .btn-reset {
            display: inline-flex;
            align-items: center;
            min-height: 43px;
            color: var(--brown-light);
            background: #fffdf9;
            border: 1px solid var(--line);
            border-radius: 9px;
        }
        .order-page .btn-reset:hover {
            color: var(--brown);
            background: var(--cream);
        }

        /* Table */
        .order-page .table-heading {
            padding: 19px 22px;
            border-bottom: 1px solid var(--line);
        }
        .order-page .table-heading h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--brown);
        }
        .order-page .table-heading p {
            margin: 4px 0 0;
            font-size: 12px;
            color: var(--muted);
        }
        .order-page .order-count {
            font-size: 11px;
            font-weight: 800;
            color: var(--brown);
            background: var(--cream);
        }
        .order-page .table {
            min-width: 950px;
            margin: 0;
        }
        .order-page .table thead th {
            padding: 14px 15px;
            font-size: 10px;
            font-weight: 800;
            color: var(--brown-light);
            text-transform: uppercase;
            letter-spacing: 0.65px;
            white-space: nowrap;
            background: var(--cream);
            border-bottom: 1px solid var(--line);
        }
        .order-page .table tbody td {
            padding: 16px 15px;
            font-size: 12px;
            vertical-align: middle;
            border-color: #f0e5da;
        }
        .order-page .table tbody tr:hover { background: #fff8ef; }
        .order-page .order-number { font-weight: 800; color: var(--brown); }
        .order-page .customer-name { font-weight: 700; }
        .order-page .muted-text {
            margin-top: 4px;
            font-size: 11px;
            color: var(--muted);
        }
        .order-page .amount { font-weight: 800; color: var(--brown); }

        /* Status badges */
        .order-page .status-badge {
            display: inline-flex;
            gap: 6px;
            align-items: center;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
            white-space: nowrap;
            border-radius: 30px;
        }
        .order-page .status-badge::before {
            width: 6px;
            height: 6px;
            content: "";
            background: currentColor;
            border-radius: 50%;
        }
        .order-page .status-pending { color: #a87922; background: #fff0d9; }
        .order-page .status-confirmed { color: #805b43; background: #f0e8df; }
        .order-page .status-processing { color: #765a82; background: #eee8f1; }
        .order-page .status-ready { color: #55744c; background: #e9f0e4; }
        .order-page .status-completed { color: #428052; background: #e5f1e5; }
        .order-page .status-cancelled { color: #b6534d; background: #fbe9e8; }

        /* Action buttons */
        .order-page .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            padding: 0;
            font-size: 14px;
            color: var(--brown-light);
            text-decoration: none;
            background: #fffdf9;
            border: 1px solid var(--line);
            border-radius: 8px;
            transition: 0.2s ease;
        }
        .order-page .action-btn:hover {
            color: #fffaf4;
            background: var(--brown);
            border-color: var(--brown);
        }
        .order-page .action-btn.danger:hover {
            background: #b6534d;
            border-color: #b6534d;
        }

        /* Empty state */
        .order-page .empty-state { padding: 55px 20px; text-align: center; }
        .order-page .empty-icon {
            display: grid;
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            font-size: 28px;
            color: var(--brown-light);
            background: var(--cream);
            border-radius: 20px;
            place-items: center;
        }

        /* Pagination */
        .order-page .pagination-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            background: #fffdf9;
            border-top: 1px solid var(--line);
        }
        .order-page .pagination-info {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
        }
        .order-page .pagination-info strong { color: var(--brown); }

        /* Hide the extra mobile block and "Showing x to y" text from Laravel's view */
        .order-page .pagination-links nav > div:first-child.d-flex,
        .order-page .pagination-links nav > div > p {
            display: none !important;
        }
        .order-page .pagination-links nav > div:last-child {
            display: block !important;
        }
        .order-page .pagination-links nav > div:last-child > div:first-child:not(:last-child) {
            display: none !important;
        }

        .order-page .pagination {
            display: flex !important;
            flex-wrap: wrap;
            gap: 6px;
            padding-left: 0;
            margin: 0;
            list-style: none;
        }
        .order-page .pagination .page-item { margin: 0 !important; }
        .order-page .pagination .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 38px;
            padding: 0 14px;
            font-size: 13px;
            font-weight: 600;
            color: var(--brown-light) !important;
            text-decoration: none !important;
            background-color: #fff !important;
            border: 1px solid var(--line) !important;
            border-radius: 8px !important;
            box-shadow: none !important;
            transition: all 0.2s ease;
        }
        .order-page .pagination .page-link:hover {
            color: var(--brown) !important;
            background-color: var(--cream) !important;
        }
        .order-page .pagination .page-item.active .page-link {
            color: #fffaf4 !important;
            background-color: var(--brown) !important;
            border-color: var(--brown) !important;
            box-shadow: 0 2px 8px rgba(74, 38, 22, 0.18) !important;
        }
        .order-page .pagination .page-item.disabled .page-link {
            color: #c4b0a3 !important;
            pointer-events: none;
            background-color: #f8f1e9 !important;
            opacity: 0.7;
        }
        .order-page .pagination svg {
            width: 14px !important;
            height: 14px !important;
        }

        /* Responsive */
        @media (max-width: 767px) {
            .order-page .page-heading { padding: 22px 20px; }
            .order-page .page-heading h2 { font-size: 22px; }
            .order-page .add-order-btn { margin-top: 15px; }
            .order-page .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="container-fluid order-page">
        {{-- Page Header --}}
        <div class="page-heading mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <div class="small mb-2" style="color: rgba(255, 255, 255, 0.65); letter-spacing: 1.2px; text-transform: uppercase;">
                        Bakery Management / Orders
                    </div>
                    <h2>Manage Orders</h2>
                    <p>Monitor customer orders, amounts and payment progress.</p>
                </div>

                <a href="{{ route('admin.orders.create') }}" class="btn add-order-btn">
                    <i class="bi bi-plus-lg me-2"></i>Create Order
                </a>
            </div>
        </div>

        {{-- Alerts --}}
        @foreach (['success' => 'check-circle', 'error' => 'exclamation-circle', 'warning' => 'info-circle'] as $type => $icon)
            @if (session($type))
                <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4">
                    <i class="bi bi-{{ $icon }} me-2"></i>{{ session($type) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        {{-- Statistics --}}
        <div class="row g-3 mb-4">
            @foreach ([
                ['Total Orders', $totalOrders ?? 0, 'icon-total', 'bi-receipt'],
                ['Pending Orders', $pendingOrders ?? 0, 'icon-pending', 'bi-clock-history'],
                ['Completed Orders', $completedOrders ?? 0, 'icon-completed', 'bi-check-circle'],
                ['Cancelled Orders', $cancelledOrders ?? 0, 'icon-cancelled', 'bi-x-circle'],
            ] as [$label, $value, $iconClass, $icon])
                <div class="col-xl-3 col-md-6 col-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="stat-label">{{ $label }}</div>
                            <div class="stat-icon {{ $iconClass }}"><i class="bi {{ $icon }}"></i></div>
                        </div>
                        <div class="stat-value">{{ number_format($value) }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="panel-card filter-card mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-funnel" style="color: #75452f;"></i>
                <h6 class="section-title mb-0">Search &amp; Filter Orders</h6>
            </div>

            <form action="{{ route('admin.orders.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-4 col-md-6">
                        <label class="filter-label" for="search">Search</label>
                        <input type="search" id="search" name="search" class="form-control"
                               placeholder="Order number, customer or phone..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <label class="filter-label" for="status">Order Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Order Status</option>
                            @foreach ($orderStatuses as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <label class="filter-label" for="payment_status">Payment Status</label>
                        <select name="payment_status" id="payment_status" class="form-select">
                            <option value="">All Payment Status</option>
                            @foreach ($paymentStatuses as $paymentStatus)
                                <option value="{{ $paymentStatus }}" @selected(request('payment_status') === $paymentStatus)>
                                    {{ ucfirst($paymentStatus) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-filter flex-grow-1">
                                <i class="bi bi-search me-1"></i> Apply
                            </button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-reset" title="Reset filters">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Orders Table --}}
        <div class="panel-card overflow-hidden">
            <div class="table-heading d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5>All Orders</h5>
                    <p>View and manage your bakery orders.</p>
                </div>

                <span class="order-count px-3 py-2 rounded-pill">
                    <i class="bi bi-list-check me-1"></i>{{ $orders->total() }} Orders
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Order Date</th>
                            <th>Total Amount</th>
                            <th>Order Status</th>
                            <th>Payment Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($orders as $order)
                            @php
                                $orderStatus = $order->order_status ?? 'pending';
                                $paymentStatus = $order->payment_status ?? 'pending';
                                $orderStatusClass = $orderStatusColors[$orderStatus] ?? 'status-pending';
                                $paymentStatusClass = $paymentStatusColors[$paymentStatus] ?? 'status-pending';
                                $paymentMethod = $order->payment_method ?? 'Not selected';
                            @endphp

                            <tr>
                                <td class="ps-4 text-muted">{{ $orders->firstItem() + $loop->index }}</td>

                                <td><div class="order-number">{{ $order->order_number ?? 'N/A' }}</div></td>

                                <td>
                                    <div class="customer-name">
                                        {{ $order->customer?->name ?? $order->customer_name ?? 'Walk-in Customer' }}
                                    </div>
                                    @if ($order->customer_phone)
                                        <div class="muted-text">
                                            <i class="bi bi-telephone me-1"></i>{{ $order->customer_phone }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $order->created_at?->format('d M Y') ?? 'N/A' }}</div>
                                    @if ($order->created_at)
                                        <div class="muted-text">{{ $order->created_at->format('h:i A') }}</div>
                                    @endif
                                </td>

                                <td><span class="amount">₹{{ number_format((float) ($order->grand_total ?? 0), 2) }}</span></td>

                                <td>
                                    <span class="status-badge {{ $orderStatusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $orderStatus)) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status-badge {{ $paymentStatusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                                    </span>
                                    <div class="muted-text mt-1">
                                        {{ ucfirst(str_replace('_', ' ', $paymentMethod)) }}
                                    </div>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="action-btn" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="action-btn" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $order->id) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this order?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="bi bi-receipt"></i></div>
                                        <h6 class="fw-bold" style="color: var(--brown);">No Orders Found</h6>
                                        <p class="text-muted mb-3">No orders match your current filters.</p>
                                        <a href="{{ route('admin.orders.create') }}" class="btn add-order-btn" style="background: var(--brown); color: #fffaf4;">
                                            <i class="bi bi-plus-lg me-2"></i>Create First Order
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($orders->hasPages())
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Showing <strong>{{ $orders->firstItem() }}</strong>
                        – <strong>{{ $orders->lastItem() }}</strong>
                        of <strong>{{ $orders->total() }}</strong> orders
                    </div>

                    <div class="pagination-links">
                        {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection