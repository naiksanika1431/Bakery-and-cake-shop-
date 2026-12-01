@extends('layouts.admin.app')

@section('title', 'Finished Goods Stock')
@section('page-heading', 'Finished Goods Stock')

@section('content')

<style>
    .fg-page {
        --brown: #4A2616;
        --brown-light: #75452f;
        --cream: #f9efe3;
        --paper: #fffaf4;
        --text: #4a2f26;
        --muted: #8d7468;
        --line: #ead9ca;
        color: var(--text);
    }

    .fg-hero {
        background: linear-gradient(120deg, #75452f, #3b2015);
        color: #fffaf4;
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 24px;
    }

    .fg-hero h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .fg-hero p {
        color: #f0ded0;
        margin: 0;
        font-size: 14px;
    }

    .fg-card, .fg-panel {
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(74, 38, 22, .04);
    }

    .fg-card {
        padding: 18px 20px;
        height: 100%;
    }

    .fg-card-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .fg-card-value {
        color: var(--brown);
        font-size: 26px;
        font-weight: 800;
        margin-top: 6px;
    }

    .fg-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: var(--cream);
        color: var(--brown);
        font-size: 18px;
    }

    .fg-panel {
        overflow: hidden;
        margin-bottom: 24px;
    }

    .fg-panel-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--line);
        background: #fdf8f3;
    }

    .fg-panel-header h5 {
        color: var(--brown);
        font-weight: 700;
        margin: 0 0 3px;
        font-size: 17px;
    }

    .fg-panel-header small {
        color: var(--muted);
        font-size: 13px;
    }

    .fg-page .form-control,
    .fg-page .form-select {
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13.5px;
    }

    .fg-page .form-control:focus,
    .fg-page .form-select:focus {
        border-color: var(--brown-light);
        box-shadow: 0 0 0 3px rgba(117, 69, 47, .12);
    }

    .btn-fg {
        background: var(--brown);
        color: white;
        border: 0;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-fg:hover {
        background: var(--brown-light);
        color: white;
    }

    .btn-fg-light {
        background: var(--cream);
        color: var(--brown);
        border: 0;
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .fg-page .table {
        margin: 0;
        vertical-align: middle;
    }

    .fg-page .table thead th {
        background: #f6eadf;
        color: #6b4a3a;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 13px 15px;
        white-space: nowrap;
    }

    .fg-page .table tbody td {
        padding: 14px 15px;
        border-color: #f0e5dc;
        font-size: 13.5px;
    }

    .product-name {
        font-weight: 700;
        color: var(--brown);
        font-size: 14px;
    }

    .product-sku {
        color: var(--muted);
        font-size: 11.5px;
        margin-top: 3px;
    }

    .stock-number {
        font-weight: 700;
        font-size: 14px;
    }

    .stock-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 4px 11px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-in {
        background: #e5f3e8;
        color: #26713b;
    }

    .badge-low {
        background: #fff0d7;
        color: #98610c;
    }

    .badge-out {
        background: #fbe5e2;
        color: #b23b30;
    }

    .product-select {
        background: transparent;
        border: 0;
        padding: 0;
        text-align: left;
        cursor: pointer;
    }

    .product-select:hover .product-name {
        text-decoration: underline;
    }

    .stock-entry-row {
        display: none;
        background: #fff8f0;
    }

    .stock-entry-row.active {
        display: table-row;
    }

    .stock-entry-box {
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 18px;
        background: white;
    }

    .stock-entry-title {
        color: var(--brown);
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .stock-label {
        display: block;
        color: var(--brown);
        font-size: 12.5px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .help-text {
        color: var(--muted);
        font-size: 12px;
        margin-top: 4px;
    }

    .empty-state {
        padding: 50px 20px;
        text-align: center;
        color: var(--muted);
    }

    .empty-state i {
        display: block;
        font-size: 38px;
        margin-bottom: 14px;
        color: #b99882;
    }

    @media(max-width: 767px) {
        .fg-hero {
            padding: 20px;
        }

        .fg-hero h2 {
            font-size: 20px;
        }
    }
</style>

<div class="fg-page">

    {{-- HERO --}}
    <div class="fg-hero">
        <h2><i class="bi bi-box-seam me-2"></i>Finished Goods Stock</h2>
        <p>Click a product to add stock and set its minimum stock quantity.</p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="fg-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fg-card-label">Total Products</div>
                        <div class="fg-card-value">
                            {{ number_format($totalProducts) }}
                        </div>
                    </div>
                    <div class="fg-icon">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="fg-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fg-card-label">Total Available Stock</div>
                        <div class="fg-card-value">
                            {{ number_format($totalStock, 3) }}
                        </div>
                    </div>
                    <div class="fg-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PRODUCT LIST --}}
    <div class="fg-panel">

        <div class="fg-panel-header">
            <h5>All Finished Goods Products</h5>
            <small>Select any product to update its stock.</small>

            {{-- SEARCH AND FILTER --}}
            <form method="GET"
                  action="{{ route('admin.stock.finished-goods') }}"
                  class="row g-2 mt-3">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search product name or SKU..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="in_stock"
                            @selected(request('status') === 'in_stock')>
                            In Stock
                        </option>
                        <option value="low_stock"
                            @selected(request('status') === 'low_stock')>
                            Low Stock
                        </option>
                        <option value="out_of_stock"
                            @selected(request('status') === 'out_of_stock')>
                            Out of Stock
                        </option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-fg flex-grow-1">
                        <i class="bi bi-search me-1"></i> Search
                    </button>

                    <a href="{{ route('admin.stock.finished-goods') }}"
                       class="btn-fg-light">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Branch</th>
                        <th>Available Stock</th>
                        <th>Minimum Stock</th>
                        <th>Unit</th>
                        <th>Status</th>
                        @if($canManageStock)
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($stockItems as $index => $item)

                        @php
                            $quantity = (float) $item->stock_quantity;
                            $minimum = (float) $item->min_stock;
                            $product = $item->productVariant?->product;

                            if ($quantity <= 0) {
                                $status = 'Out of Stock';
                                $badge = 'badge-out';
                            } elseif ($quantity <= $minimum) {
                                $status = 'Low Stock';
                                $badge = 'badge-low';
                            } else {
                                $status = 'In Stock';
                                $badge = 'badge-in';
                            }
                        @endphp

                        {{-- PRODUCT ROW --}}
                        <tr>
                            <td>{{ $stockItems->firstItem() + $index }}</td>

                            <td>
                                @if($canManageStock)
                                    <button type="button"
                                            class="product-select"
                                            onclick="toggleStockForm({{ $item->id }})">
                                        <div class="product-name">
                                            {{ $product?->name ?? 'Unknown Product' }}
                                        </div>
                                        <div class="product-sku">
                                            SKU: {{ $item->productVariant?->sku ?? 'N/A' }}
                                        </div>
                                    </button>
                                @else
                                    <div class="product-name">
                                        {{ $product?->name ?? 'Unknown Product' }}
                                    </div>
                                    <div class="product-sku">
                                        SKU: {{ $item->productVariant?->sku ?? 'N/A' }}
                                    </div>
                                @endif
                            </td>

                            <td>{{ $product?->category?->name ?? '—' }}</td>

                            <td>{{ $item->branch?->branch_name ?? '—' }}</td>

                            <td>
                                <span class="stock-number">
                                    {{ number_format($quantity, 3) }}
                                </span>
                            </td>

                            <td>{{ number_format($minimum, 3) }}</td>

                            <td>
                                {{ $item->productVariant?->unit?->abbreviation ?? '—' }}
                            </td>

                            <td>
                                <span class="stock-badge {{ $badge }}">
                                    {{ $status }}
                                </span>
                            </td>

                            @if($canManageStock)
                                <td>
                                    <button type="button"
                                            class="btn-fg"
                                            onclick="toggleStockForm({{ $item->id }})">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Add Stock
                                    </button>
                                </td>
                            @endif
                        </tr>

                        {{-- DIRECT STOCK ENTRY FORM --}}
                        @if($canManageStock)
                            <tr id="stock-form-{{ $item->id }}"
                                class="stock-entry-row">

                                <td colspan="9">
                                    <div class="stock-entry-box">

                                        <div class="stock-entry-title">
                                            <i class="bi bi-box-seam me-2"></i>
                                            Update Stock:
                                            {{ $product?->name ?? 'Unknown Product' }}
                                            <span class="text-muted fw-normal">
                                                ({{ $item->branch?->branch_name ?? 'Branch' }})
                                            </span>
                                        </div>

                                        <div class="mb-3">
                                            <span class="help-text">
                                                Current available stock:
                                                <strong>
                                                    {{ number_format($quantity, 3) }}
                                                    {{ $item->productVariant?->unit?->abbreviation }}
                                                </strong>
                                            </span>
                                        </div>

                                        <form method="POST"
                                              action="{{ route('admin.stock.finished-goods.save') }}">

                                            @csrf

                                            <input type="hidden"
                                                   name="branch_product_id"
                                                   value="{{ $item->id }}">

                                            <div class="row g-3 align-items-end">

                                                <div class="col-md-4">
                                                    <label class="stock-label">
                                                        Added Stock Quantity
                                                    </label>

                                                    <input type="number"
                                                           name="quantity"
                                                           class="form-control"
                                                           min="0.001"
                                                           step="0.001"
                                                           placeholder="Enter added quantity"
                                                           required>

                                                    <div class="help-text">
                                                        This quantity will be added to current stock.
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="stock-label">
                                                        Minimum Stock Quantity
                                                    </label>

                                                    <input type="number"
                                                           name="min_stock"
                                                           class="form-control"
                                                           min="0"
                                                           step="0.001"
                                                           value="{{ number_format($minimum, 3, '.', '') }}"
                                                           placeholder="Enter minimum stock"
                                                           required>

                                                    <div class="help-text">
                                                        Low-stock alert starts at this quantity.
                                                    </div>
                                                </div>

                                                <div class="col-md-4 d-flex gap-2">
                                                    <button type="submit"
                                                            class="btn-fg flex-grow-1">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Save Stock
                                                    </button>

                                                    <button type="button"
                                                            class="btn-fg-light"
                                                            onclick="toggleStockForm({{ $item->id }})">
                                                        Cancel
                                                    </button>
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endif

                    @empty
                        <tr>
                            <td colspan="{{ $canManageStock ? 9 : 8 }}">
                                <div class="empty-state">
                                    <i class="bi bi-inboxes"></i>
                                    <h6 class="fw-bold">No products found</h6>
                                    <p class="mb-0">
                                        Add finished-good products in the Product Module
                                        or change your search filters.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($stockItems->hasPages())
            <div class="p-3 border-top">
                {{ $stockItems->links() }}
            </div>
        @endif

    </div>

</div>

<script>
    function toggleStockForm(productId) {
        const selectedForm = document.getElementById('stock-form-' + productId);

        if (!selectedForm) {
            return;
        }

        const isOpen = selectedForm.classList.contains('active');

        document.querySelectorAll('.stock-entry-row').forEach(function(row) {
            row.classList.remove('active');
        });

        if (!isOpen) {
            selectedForm.classList.add('active');
            selectedForm.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
    }
</script>

@endsection
