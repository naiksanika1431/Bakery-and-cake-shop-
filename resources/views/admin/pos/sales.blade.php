@extends('layouts.admin.app')

@section('title', 'POS Sales History')
@section('page-heading', 'Sales History')

@section('content')

<div class="pos-screen sales-history-page">

    <div class="pos-topbar">
        <div>
            <h3><i class="bi bi-clock-history"></i> Sales History</h3>
            <p>View and manage completed POS transactions</p>
        </div>

        <div class="pos-top-actions">
            <a href="{{ route('admin.pos.index', ['branch_id' => $branch->id]) }}"
               class="pos-top-btn">
                <i class="bi bi-arrow-left"></i> Back to POS
            </a>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mt-2">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sales-summary-card">
                <div class="sales-summary-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <span>Total Bills</span>
                    <h4>{{ number_format($sales->total()) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sales-summary-card">
                <div class="sales-summary-icon">
                    <i class="bi bi-currency-rupee"></i>
                </div>
                <div>
                    <span>Current Page Sales</span>
                    <h4>
                        ₹{{ number_format($sales->getCollection()->sum('grand_total'), 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sales-summary-card">
                <div class="sales-summary-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span>Paid Bills</span>
                    <h4>
                        {{ $sales->getCollection()->where('payment_status', 'paid')->count() }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sales-summary-card">
                <div class="sales-summary-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <span>Pending / Partial</span>
                    <h4>
                        {{ $sales->getCollection()->whereIn('payment_status', ['pending', 'partial'])->count() }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTERS --}}
    <div class="card border-0 shadow-sm mt-4 sales-filter-card">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.pos.sales') }}"
                  class="row g-3 align-items-end">

                <input type="hidden"
                       name="branch_id"
                       value="{{ $branch->id }}">

                <div class="col-12 col-md-4 col-xl-3">
                    <label class="form-label">Search Sales</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Invoice, order, customer..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label">From Date</label>
                    <input type="date"
                           name="from_date"
                           class="form-control"
                           value="{{ request('from_date') }}">
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label">To Date</label>
                    <input type="date"
                           name="to_date"
                           class="form-control"
                           value="{{ request('to_date') }}">
                </div>

                <div class="col-12 col-md-6 col-xl-2">
                    <label class="form-label">Payment Status</label>
                    <select name="payment_status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="paid" @selected(request('payment_status') === 'paid')>
                            Paid
                        </option>
                        <option value="pending" @selected(request('payment_status') === 'pending')>
                            Pending
                        </option>
                        <option value="partial" @selected(request('payment_status') === 'partial')>
                            Partial
                        </option>
                        <option value="refunded" @selected(request('payment_status') === 'refunded')>
                            Refunded
                        </option>
                    </select>
                </div>

                <div class="col-6 col-md-3 col-xl-1">
                    <button type="submit" class="sales-filter-btn w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>

                <div class="col-6 col-md-3 col-xl-2">
                    <a href="{{ route('admin.pos.sales', ['branch_id' => $branch->id]) }}"
                       class="sales-reset-btn w-100">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- SALES TABLE --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white border-0 px-3 px-md-4 pt-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-1">POS Transactions</h5>
                    <p class="text-muted small mb-0">
                        Branch: {{ $branch->branch_name }}
                    </p>
                </div>

                <span class="sales-count-badge">
                    {{ $sales->total() }} Records
                </span>
            </div>
        </div>

        <div class="card-body p-0 mt-3">

            @if($sales->isEmpty())

                <div class="text-center py-5">
                    <i class="bi bi-receipt-cutoff sales-empty-icon"></i>
                    <h5 class="mt-3">No Sales Found</h5>
                    <p class="text-muted mb-0">
                        No POS transactions match your search criteria.
                    </p>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table sales-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>Invoice Details</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Payment</th>
                                <th>Total Amount</th>
                                <th>Date & Time</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($sales as $sale)

                                <tr>
                                    <td>
                                        <strong class="sales-invoice-number">
                                            {{ $sale->invoice_number ?: $sale->order_number }}
                                        </strong>
                                        <small class="d-block text-muted">
                                            {{ $sale->order_number }}
                                        </small>
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $sale->customer_name ?: 'Walk-in Customer' }}
                                        </strong>
                                        <small class="d-block text-muted">
                                            {{ $sale->customer_phone ?: 'No phone' }}
                                        </small>
                                    </td>

                                    <td>
                                        <strong>{{ $sale->items->count() }} Products</strong>
                                        <small class="d-block text-muted">
                                            {{ number_format((float) $sale->items->sum('quantity'), 3) }}
                                            Qty
                                        </small>
                                    </td>

                                    <td>
                                        @php
                                            $paymentStatus = strtolower($sale->payment_status ?? 'pending');
                                        @endphp

                                        <span class="sales-status-badge status-{{ $paymentStatus }}">
                                            {{ ucfirst($paymentStatus) }}
                                        </span>

                                        <small class="d-block text-muted mt-1">
                                            {{ ucfirst(str_replace('_', ' ', $sale->payment_method ?? 'N/A')) }}
                                        </small>
                                    </td>

                                    <td>
                                        <strong class="sales-amount">
                                            ₹{{ number_format((float) $sale->grand_total, 2) }}
                                        </strong>
                                    </td>

                                    <td>
                                        <strong>
                                            {{ optional($sale->placed_at)->format('d M Y') }}
                                        </strong>
                                        <small class="d-block text-muted">
                                            {{ optional($sale->placed_at)->format('h:i A') }}
                                        </small>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.pos.invoice', $sale->id) }}"
                                           class="sales-view-btn"
                                           target="_blank"
                                           title="View Invoice">
                                            <i class="bi bi-eye"></i>
                                            <span>Invoice</span>
                                        </a>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="sales-pagination px-3 px-md-4 py-3">
                    {{ $sales->links() }}
                </div>

            @endif

        </div>
    </div>

</div>

<style>
    .sales-history-page {
        --sales-brown: #4A2616;
        --sales-cream: #f9efe3;
        --sales-muted: #8b7568;
    }

    .sales-summary-card {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        border: 1px solid #eee4dc;
        border-radius: 13px;
        padding: 19px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(74,38,22,.04);
    }

    .sales-summary-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--sales-cream);
        color: var(--sales-brown);
        font-size: 21px;
    }

    .sales-summary-card span {
        display: block;
        color: var(--sales-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .sales-summary-card h4 {
        margin: 5px 0 0;
        color: var(--sales-brown);
        font-size: 21px;
        font-weight: 700;
    }

    .sales-filter-card,
    .sales-table {
        border-radius: 12px;
    }

    .sales-history-page .form-label {
        color: var(--sales-brown);
        font-size: 12px;
        font-weight: 700;
    }

    .sales-history-page .form-control,
    .sales-history-page .form-select,
    .sales-history-page .input-group-text {
        min-height: 41px;
        border-color: #e9ded5;
        font-size: 13px;
    }

    .sales-history-page .form-control:focus,
    .sales-history-page .form-select:focus {
        border-color: var(--sales-brown);
        box-shadow: 0 0 0 3px rgba(74,38,22,.08);
    }

    .sales-filter-btn,
    .sales-reset-btn {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .sales-filter-btn {
        border: 1px solid var(--sales-brown);
        background: var(--sales-brown);
        color: #fff;
    }

    .sales-reset-btn {
        border: 1px solid #e4d7cc;
        background: #fff;
        color: var(--sales-brown);
    }

    .sales-count-badge {
        background: var(--sales-cream);
        color: var(--sales-brown);
        border-radius: 30px;
        padding: 8px 13px;
        font-size: 12px;
        font-weight: 700;
    }

    .sales-table {
        min-width: 950px;
    }

    .sales-table thead th {
        padding: 14px 16px;
        background: #fbf7f3;
        color: var(--sales-brown);
        border-bottom: 1px solid #eee4dc;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sales-table tbody td {
        padding: 15px 16px;
        border-color: #f1eae4;
        font-size: 12px;
    }

    .sales-table tbody tr:hover {
        background: #fdfaf7;
    }

    .sales-invoice-number {
        color: var(--sales-brown);
    }

    .sales-amount {
        color: var(--sales-brown);
        white-space: nowrap;
    }

    .sales-status-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 10px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-paid {
        background: #e4f5e9;
        color: #247442;
    }

    .status-pending {
        background: #fff2d8;
        color: #93600b;
    }

    .status-partial {
        background: #e8efff;
        color: #3458a5;
    }

    .status-refunded {
        background: #fce7e7;
        color: #a83232;
    }

    .sales-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 7px;
        background: var(--sales-cream);
        color: var(--sales-brown);
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .sales-view-btn:hover {
        background: var(--sales-brown);
        color: #fff;
    }

    .sales-empty-icon {
        color: #c5ad9a;
        font-size: 48px;
    }

    .sales-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .sales-pagination .pagination {
        margin-bottom: 0;
    }

    .sales-pagination .page-link {
        color: var(--sales-brown);
        border-color: #eadfd6;
        font-size: 12px;
    }

    .sales-pagination .active > .page-link {
        background: var(--sales-brown);
        border-color: var(--sales-brown);
        color: #fff;
    }

    @media (max-width: 767px) {
        .sales-summary-card {
            padding: 14px;
        }

        .sales-summary-card h4 {
            font-size: 18px;
        }
    }
</style>

@endsection