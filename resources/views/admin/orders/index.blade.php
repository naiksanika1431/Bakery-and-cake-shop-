
@extends('layouts.admin.app')

@section('title', 'Order Management')
@section('page-heading', 'Order Management')

@section('content')

@php
    $orderStatusColors = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'processing' => 'primary',
        'ready' => 'success',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];

    $paymentStatusColors = [
        'paid' => 'success',
        'pending' => 'warning',
        'partial' => 'info',
        'failed' => 'danger',
        'refunded' => 'secondary',
    ];
@endphp

<div class="container-fluid px-0">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manage Orders</h4>
            <p class="text-muted mb-0">
                Monitor customer orders, amounts and payment progress.
            </p>
        </div>

        <a href="{{ route('admin.orders.create') }}"
           class="btn text-white px-4 py-2 shadow-sm"
           style="background:#4A2616;border-radius:10px;">
            <i class="bi bi-plus-lg me-2"></i>
            Create Order
        </a>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show rounded-3">
            <i class="bi bi-info-circle me-2"></i>
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ORDER STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small mb-2">Total Orders</div>
                            <h3 class="fw-bold mb-0">{{ number_format($totalOrders ?? 0) }}</h3>
                        </div>
                        <div class="rounded-3 p-3"
                             style="background:#f9efe3;color:#4A2616;">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small mb-2">Pending Orders</div>
                            <h3 class="fw-bold mb-0 text-warning">
                                {{ number_format($pendingOrders ?? 0) }}
                            </h3>
                        </div>
                        <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small mb-2">Completed Orders</div>
                            <h3 class="fw-bold mb-0 text-success">
                                {{ number_format($completedOrders ?? 0) }}
                            </h3>
                        </div>
                        <div class="rounded-3 p-3 bg-success-subtle text-success">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small mb-2">Cancelled Orders</div>
                            <h3 class="fw-bold mb-0 text-danger">
                                {{ number_format($cancelledOrders ?? 0) }}
                            </h3>
                        </div>
                        <div class="rounded-3 p-3 bg-danger-subtle text-danger">
                            <i class="bi bi-x-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ORDERS TABLE --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-1">All Orders</h5>
                    <p class="text-muted small mb-0">
                        View and manage your bakery orders.
                    </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#f9efe3;color:#4A2616;">
                    {{ $orders->total() }} Orders
                </span>
            </div>

            <form action="{{ route('admin.orders.index') }}"
                  method="GET"
                  class="row g-2">

                <div class="col-12 col-md-4">
                    <input type="search"
                           name="search"
                           class="form-control"
                           placeholder="Search order number, customer or phone..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-12 col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Order Status</option>

                        @foreach(['pending', 'confirmed', 'processing', 'ready', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <select name="payment_status" class="form-select">
                        <option value="">All Payment Status</option>

                        @foreach(['pending', 'paid', 'partial', 'failed', 'refunded'] as $paymentStatus)
                            <option value="{{ $paymentStatus }}"
                                @selected(request('payment_status') === $paymentStatus)>
                                {{ ucfirst($paymentStatus) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit"
                            class="btn text-white flex-grow-1"
                            style="background:#4A2616;">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-outline-secondary"
                       title="Reset filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead style="background:#f9efe3;">
                        <tr>
                            <th class="px-4 py-3 text-nowrap">#</th>
                            <th class="py-3 text-nowrap">Order Number</th>
                            <th class="py-3 text-nowrap">Customer</th>
                            <th class="py-3 text-nowrap">Order Date</th>
                            <th class="py-3 text-nowrap">Total Amount</th>
                            <th class="py-3 text-nowrap">Order Status</th>
                            <th class="py-3 text-nowrap">Payment Status</th>
                            <th class="py-3 text-end px-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                            @php
                                $orderStatus = $order->order_status ?? 'pending';
                                $paymentStatus = $order->payment_status ?? 'pending';

                                $orderStatusColor = $orderStatusColors[$orderStatus] ?? 'secondary';
                                $paymentStatusColor = $paymentStatusColors[$paymentStatus] ?? 'secondary';

                                $paymentMethod = $order->payment_method ?? 'Not selected';
                            @endphp

                            <tr>

                                <td class="px-4 text-muted">
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold" style="color:#4A2616;">
                                        {{ $order->order_number ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $order->customer?->name ?? $order->customer_name ?? 'Walk-in Customer' }}
                                    </div>
                                    @if($order->customer_phone)
                                        <small class="text-muted">
                                            {{ $order->customer_phone }}
                                        </small>
                                    @endif
                                </td>

                                <td class="text-nowrap">
                                    <div>
                                        {{ $order->created_at?->format('d M Y') ?? 'N/A' }}
                                    </div>
                                    @if($order->created_at)
                                        <small class="text-muted">
                                            {{ $order->created_at->format('h:i A') }}
                                        </small>
                                    @endif
                                </td>

                                {{-- CORRECT DATABASE FIELD: grand_total --}}
                                <td class="text-nowrap">
                                    <span class="fw-bold" style="color:#4A2616;">
                                        &#8377;{{ number_format((float) ($order->grand_total ?? 0), 2) }}
                                    </span>
                                </td>

                                {{-- CORRECT DATABASE FIELD: order_status --}}
                                <td>
                                    <span class="badge rounded-pill bg-{{ $orderStatusColor }}-subtle text-{{ $orderStatusColor }} px-3 py-2">
                                        {{ ucfirst(str_replace('_', ' ', $orderStatus)) }}
                                    </span>
                                </td>

                                {{-- PAYMENT STATUS --}}
                                <td>
                                    <div>
                                        <span class="badge rounded-pill bg-{{ $paymentStatusColor }}-subtle text-{{ $paymentStatusColor }} px-3 py-2">
                                            {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                                        </span>
                                    </div>

                                    <small class="text-muted d-block mt-1">
                                        {{ ucfirst(str_replace('_', ' ', $paymentMethod)) }}
                                    </small>
                                </td>

                                {{-- ACTIONS --}}
                                <td class="text-end px-4">
                                    <div class="d-inline-flex gap-2">

                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="View Order">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.orders.edit', $order->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit Order">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.orders.destroy', $order->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this order?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete Order">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <div class="mb-3">
                                        <i class="bi bi-receipt display-4 text-muted"></i>
                                    </div>

                                    <h5 class="fw-bold">No Orders Found</h5>

                                    <p class="text-muted mb-3">
                                        No orders match your current filters.
                                    </p>

                                    <a href="{{ route('admin.orders.create') }}"
                                       class="btn text-white px-4"
                                       style="background:#4A2616;">
                                        <i class="bi bi-plus-lg me-2"></i>
                                        Create First Order
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        @if($orders->hasPages())
            <div class="card-footer bg-white border-0 p-4">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
