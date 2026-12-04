@extends('layouts.admin.app')

@section('content')
<div class="container-fluid report-page">

    @include('admin.reports.partials._styles')

    <section class="report-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>Sales Transactions</h2>
                <p class="mb-0">Order-wise sales, payment collection and pending balances</p>
            </div>
            <div class="d-flex gap-2 report-no-print">
                <button type="button" class="btn btn-light" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
                <a href="{{ route('admin.reports.dashboard', request()->query()) }}"
                   class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Reports Dashboard
                </a>
            </div>
        </div>
    </section>

    @include('admin.reports.partials._filters', [
        'filterRoute' => route('admin.reports.transactions'),
        'filters' => $filters,
        'branches' => $branches
    ])

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Orders</div>
                    <h3 class="mt-2 mb-0">{{ number_format($totalOrders) }}</h3>
                    <small class="text-muted">Eligible sales orders</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Sales</div>
                    <h3 class="mt-2 mb-0">₹{{ number_format($totalSales, 2) }}</h3>
                    <small class="text-muted">Based on order grand totals</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Net Collected</div>
                    <h3 class="mt-2 mb-0 text-success">₹{{ number_format($totalCollected, 2) }}</h3>
                    <small class="text-muted">Paid payment records after refunds</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Pending Payments</div>
                    <h3 class="mt-2 mb-0 text-warning">₹{{ number_format($totalPending, 2) }}</h3>
                    <small class="text-muted">Not yet collected</small>
                </div>
            </div>
        </div>
    </div>

    <section class="report-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="mb-0">Sales Transaction Register</h5>
            <span class="text-muted small">
                Showing {{ $transactions->firstItem() ?? 0 }}
                – {{ $transactions->lastItem() ?? 0 }}
                of {{ $transactions->total() }} orders
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th>Order Type</th>
                        <th>Order Status</th>
                        <th>Payment Status</th>
                        <th class="text-end">Order Total</th>
                        <th class="text-end">Collected</th>
                        <th class="text-end">Pending</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $order)
                        <tr>
                            <td>
                                {{ $order->placed_at ? \Carbon\Carbon::parse($order->placed_at)->format('d M Y, h:i A') : '—' }}
                            </td>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td>
                                {{ $order->customer_name ?: 'Walk-in Customer' }}
                                @if($order->customer_phone)
                                    <small class="d-block text-muted">{{ $order->customer_phone }}</small>
                                @endif
                            </td>
                            <td>{{ $order->branch?->branch_name ?? 'Unassigned' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $order->order_type ?? '—')) }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $paymentStatus = strtolower($order->payment_status ?? 'pending');
                                    $paymentBadge = match($paymentStatus) {
                                        'paid' => 'bg-success',
                                        'partial' => 'bg-info text-dark',
                                        'refunded' => 'bg-danger',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $paymentBadge }}">
                                    {{ ucfirst($paymentStatus) }}
                                </span>
                            </td>
                            <td class="text-end fw-semibold">
                                ₹{{ number_format($order->grand_total, 2) }}
                            </td>
                            <td class="text-end text-success">
                                ₹{{ number_format($order->report_collected, 2) }}
                            </td>
                            <td class="text-end text-warning">
                                ₹{{ number_format($order->report_pending, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">
                                No sales transactions found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3 report-no-print">
            {{ $transactions->links() }}
        </div>
    </section>

</div>
@endsection
