
@extends('layouts.admin.app')

@section('title', 'Purchases')
@section('page-heading', 'Purchase Management')

@section('content')

<style>
.purchase-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    --caramel: #d9a066;
    color: var(--text);
    font-family: 'DM Sans', 'Inter', sans-serif;
}

.purchase-page .page-header {
    background: linear-gradient(125deg, #4A2616, #75452f);
    border-radius: 20px;
    padding: 28px 30px;
    color: #fffaf4;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 24px;
    box-shadow: 0 8px 24px rgba(74, 38, 22, .12);
}

.purchase-page .page-header h2 {
    margin: 0 0 7px;
    font-size: 25px;
    font-weight: 700;
}

.purchase-page .page-header p {
    margin: 0;
    color: #f0d9c5;
    font-size: 13px;
}

.purchase-page .primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 19px;
    border-radius: 11px;
    background: var(--caramel);
    color: #3d2115;
    text-decoration: none;
    font-weight: 700;
    font-size: 13px;
    border: none;
    transition: .2s ease;
    white-space: nowrap;
}

.purchase-page .primary-btn:hover {
    background: #edbd89;
    color: #3d2115;
    transform: translateY(-1px);
}

.purchase-page .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 24px;
}

.purchase-page .stat-card {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 21px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 14px rgba(74, 38, 22, .035);
}

.purchase-page .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.purchase-page .stat-icon.total {
    background: #f3e1cf;
    color: var(--brown);
}

.purchase-page .stat-icon.draft {
    background: #fff0d7;
    color: #94611f;
}

.purchase-page .stat-icon.received {
    background: #e3eee2;
    color: #47734a;
}

.purchase-page .stat-label {
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 5px;
}

.purchase-page .stat-value {
    font-size: 25px;
    font-weight: 750;
    color: var(--brown);
    line-height: 1.2;
}

.purchase-page .content-card {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(74, 38, 22, .035);
}

.purchase-page .card-heading {
    padding: 21px 23px;
    border-bottom: 1px solid var(--line);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.purchase-page .card-heading h4 {
    margin: 0;
    color: var(--brown);
    font-size: 17px;
    font-weight: 750;
}

.purchase-page .card-heading p {
    margin: 4px 0 0;
    font-size: 12px;
    color: var(--muted);
}

.purchase-page .filter-area {
    padding: 19px 23px;
    border-bottom: 1px solid var(--line);
    background: #fffdf9;
}

.purchase-page .filter-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto auto;
    gap: 11px;
    align-items: end;
}

.purchase-page .filter-group label {
    display: block;
    color: var(--brown-light);
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 7px;
}

.purchase-page .filter-control {
    width: 100%;
    min-height: 42px;
    border: 1px solid var(--line);
    border-radius: 9px;
    padding: 9px 12px;
    color: var(--text);
    background: #fffaf4;
    font-size: 13px;
    outline: none;
}

.purchase-page .filter-control:focus {
    border-color: var(--caramel);
    box-shadow: 0 0 0 3px rgba(217, 160, 102, .13);
}

.purchase-page .filter-btn,
.purchase-page .reset-btn {
    min-height: 42px;
    padding: 10px 17px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    white-space: nowrap;
}

.purchase-page .filter-btn {
    background: var(--brown);
    color: white;
    border: 1px solid var(--brown);
}

.purchase-page .filter-btn:hover {
    background: var(--brown-light);
    color: white;
}

.purchase-page .reset-btn {
    background: #fff;
    color: var(--brown-light);
    border: 1px solid var(--line);
}

.purchase-page .reset-btn:hover {
    background: var(--cream);
    color: var(--brown);
}

.purchase-page .table-responsive {
    width: 100%;
    overflow-x: auto;
}

.purchase-page table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.purchase-page thead {
    background: #f5e9dc;
}

.purchase-page thead th {
    padding: 14px 17px;
    text-align: left;
    font-size: 10px;
    letter-spacing: .55px;
    text-transform: uppercase;
    color: var(--brown-light);
    font-weight: 800;
    white-space: nowrap;
    border-bottom: 1px solid var(--line);
}

.purchase-page tbody td {
    padding: 16px 17px;
    border-bottom: 1px solid #f0e5d9;
    font-size: 12px;
    color: var(--text);
    vertical-align: middle;
}

.purchase-page tbody tr:last-child td {
    border-bottom: none;
}

.purchase-page tbody tr:hover {
    background: #fff7ee;
}

.purchase-page .purchase-number {
    color: var(--brown);
    font-weight: 750;
    text-decoration: none;
    font-size: 12px;
}

.purchase-page .purchase-number:hover {
    color: #a4673d;
    text-decoration: underline;
}

.purchase-page .secondary-text {
    display: block;
    color: var(--muted);
    font-size: 11px;
    margin-top: 4px;
}

.purchase-page .amount {
    font-weight: 750;
    color: var(--brown);
    white-space: nowrap;
}

.purchase-page .status {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
    text-transform: capitalize;
}

.purchase-page .status.draft {
    background: #fff0d7;
    color: #93601f;
}

.purchase-page .status.received {
    background: #e4efe3;
    color: #47734a;
}

.purchase-page .status.other {
    background: #eee8e2;
    color: #6d5548;
}

.purchase-page .view-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 12px;
    border: 1px solid var(--line);
    border-radius: 8px;
    color: var(--brown);
    background: #fffaf4;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    transition: .2s ease;
}

.purchase-page .view-btn:hover {
    background: var(--brown);
    color: white;
    border-color: var(--brown);
}

.purchase-page .empty-state {
    padding: 55px 20px;
    text-align: center;
}

.purchase-page .empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    background: var(--cream);
    color: var(--brown-light);
    font-size: 27px;
}

.purchase-page .empty-state h5 {
    color: var(--brown);
    font-size: 16px;
    font-weight: 750;
    margin-bottom: 7px;
}

.purchase-page .empty-state p {
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 17px;
}

.purchase-page .pagination-area {
    padding: 17px 22px;
    border-top: 1px solid var(--line);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.purchase-page .pagination-info {
    font-size: 11px;
    color: var(--muted);
}

.purchase-page .pagination {
    margin: 0;
}

.purchase-page .pagination .page-link {
    color: var(--brown);
    border-color: var(--line);
    background: #fffaf4;
    font-size: 12px;
}

.purchase-page .pagination .active .page-link {
    background: var(--brown);
    border-color: var(--brown);
    color: white;
}

.purchase-page .alert {
    border-radius: 11px;
    font-size: 13px;
    margin-bottom: 20px;
}

@media (max-width: 900px) {
    .purchase-page .filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .purchase-page .stats-grid {
        gap: 12px;
    }
}

@media (max-width: 600px) {
    .purchase-page .page-header {
        padding: 22px;
        flex-direction: column;
        align-items: flex-start;
    }

    .purchase-page .page-header h2 {
        font-size: 21px;
    }

    .purchase-page .stats-grid {
        grid-template-columns: 1fr;
    }

    .purchase-page .filter-grid {
        grid-template-columns: 1fr;
    }

    .purchase-page .filter-btn,
    .purchase-page .reset-btn {
        width: 100%;
    }

    .purchase-page .card-heading {
        padding: 17px;
    }
}
</style>

<div class="purchase-page">

    {{-- SUCCESS / ERROR MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div>
            <h2><i class="fas fa-shopping-basket me-2"></i> Purchase Management</h2>
            <p>Manage supplier purchases, track incoming raw materials and monitor stock receipts.</p>
        </div>

        <a href="{{ route('admin.supplier-purchases.create') }}" class="primary-btn">
            <i class="fas fa-plus"></i>
            Create Purchase
        </a>
    </div>

    {{-- STATISTICS --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon total">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div>
                <div class="stat-label">Total Purchases</div>
                <div class="stat-value">{{ number_format($totalPurchases) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon draft">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <div class="stat-label">Draft Purchases</div>
                <div class="stat-value">{{ number_format($draftPurchases) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon received">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div class="stat-label">Received Purchases</div>
                <div class="stat-value">{{ number_format($receivedPurchases) }}</div>
            </div>
        </div>

    </div>

    {{-- PURCHASE LIST --}}
    <div class="content-card">

        <div class="card-heading">
            <div>
                <h4><i class="fas fa-list me-2"></i> Purchase Records</h4>
                <p>View and manage all supplier purchase records.</p>
            </div>

            <span class="secondary-text">
                {{ $purchases->total() }} records found
            </span>
        </div>

        {{-- FILTERS --}}
        <div class="filter-area">
            <form method="GET" action="{{ route('admin.supplier-purchases.index') }}">
                <div class="filter-grid">

                    <div class="filter-group">
                        <label for="search">SEARCH PURCHASE</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="filter-control"
                            placeholder="Purchase no., invoice no. or supplier..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="filter-group">
                        <label for="status">PURCHASE STATUS</label>
                        <select name="status" id="status" class="filter-control">
                            <option value="">All Statuses</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>
                                Received
                            </option>
                        </select>
                    </div>

                    @if($branches->count() > 1)
                        <div class="filter-group">
                            <label for="branch_id">BRANCH</label>
                            <select name="branch_id" id="branch_id" class="filter-control">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option
                                        value="{{ $branch->id }}"
                                        {{ (string) request('branch_id') === (string) $branch->id ? 'selected' : '' }}
                                    >
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="filter-group">
                            <label>BRANCH</label>
                            <input
                                type="text"
                                class="filter-control"
                                value="{{ $branches->first()?->branch_name ?? 'Current Branch' }}"
                                disabled
                            >
                        </div>
                    @endif

                    <button type="submit" class="filter-btn">
                        <i class="fas fa-search"></i> Search
                    </button>

                    <a href="{{ route('admin.supplier-purchases.index') }}" class="reset-btn">
                        <i class="fas fa-undo"></i> Reset
                    </a>

                </div>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Purchase Details</th>
                        <th>Supplier</th>
                        <th>Branch</th>
                        <th>Purchase Date</th>
                        <th>Invoice Number</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>

                            <td>
                                <a
                                    href="{{ route('admin.supplier-purchases.show', $purchase) }}"
                                    class="purchase-number"
                                >
                                    {{ $purchase->purchase_number }}
                                </a>
                                <span class="secondary-text">
                                    Purchase ID: #{{ $purchase->id }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ $purchase->supplier?->supplier_name ?? 'Supplier unavailable' }}
                                </strong>
                            </td>

                            <td>
                                {{ $purchase->branch?->branch_name ?? '—' }}
                            </td>

                            <td>
                                {{ $purchase->purchase_date
                                    ? \Illuminate\Support\Carbon::parse($purchase->purchase_date)->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>
                                {{ $purchase->supplier_invoice_number ?: '—' }}
                            </td>

                            <td>
                                <span class="amount">
                                    ₹{{ number_format((float) $purchase->grand_total, 2) }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $status = strtolower($purchase->status ?? 'unknown');
                                    $statusClass = in_array($status, ['draft', 'received'])
                                        ? $status
                                        : 'other';
                                @endphp

                                <span class="status {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.supplier-purchases.show', $purchase) }}"
                                    class="view-btn"
                                >
                                    <i class="fas fa-eye"></i>
                                    View Details
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-shopping-basket"></i>
                                    </div>

                                    <h5>No Purchases Found</h5>

                                    <p>
                                        No purchase records match your search.
                                        Create a new supplier purchase to get started.
                                    </p>

                                    <a
                                        href="{{ route('admin.supplier-purchases.create') }}"
                                        class="primary-btn"
                                    >
                                        <i class="fas fa-plus"></i>
                                        Create First Purchase
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($purchases->hasPages() || $purchases->total() > 0)
            <div class="pagination-area">

                <div class="pagination-info">
                    Showing
                    <strong>{{ $purchases->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $purchases->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $purchases->total() }}</strong>
                    purchases
                </div>

                <div>
                    {{ $purchases->links() }}
                </div>

            </div>
        @endif

    </div>

</div>

@endsection
