@extends('layouts.admin.app')

@section('title', 'Wastage Management')
@section('page-heading', 'Wastage Management')

@section('content')

<style>
    .waste-page {
        --brown: #4A2616;
        --brown-light: #75452f;
        --cream: #f9efe3;
        --paper: #fffaf4;
        --text: #4a2f26;
        --muted: #8d7468;
        --line: #ead9ca;
        color: var(--text);
    }

    .waste-page .waste-hero {
        background: linear-gradient(120deg, #75452f, #3b2015);
        color: #fffaf4;
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 8px 20px rgba(74,38,22,.12);
    }

    .waste-page .waste-hero h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .waste-page .waste-hero p {
        margin: 0;
        color: #f0ded0;
        font-size: 14px;
    }

    .waste-page .waste-card,
    .waste-page .waste-panel {
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(74,38,22,.04);
    }

    .waste-page .waste-card {
        padding: 18px 20px;
        height: 100%;
    }

    .waste-page .card-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .waste-page .card-value {
        color: var(--brown);
        font-size: 25px;
        font-weight: 800;
        margin-top: 6px;
    }

    .waste-page .waste-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: var(--cream);
        color: var(--brown);
        font-size: 18px;
    }

    .waste-page .waste-panel {
        overflow: hidden;
        margin-bottom: 24px;
    }

    .waste-page .panel-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--line);
        background: #fdf8f3;
    }

    .waste-page .panel-header h5 {
        color: var(--brown);
        font-weight: 700;
        margin: 0 0 3px;
        font-size: 17px;
    }

    .waste-page .panel-header small,
    .waste-page .section-note {
        color: var(--muted);
        font-size: 13px;
    }

    .waste-page .form-control,
    .waste-page .form-select {
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13.5px;
        background-color: #fff;
    }

    .waste-page .form-control:focus,
    .waste-page .form-select:focus {
        border-color: var(--brown-light);
        box-shadow: 0 0 0 3px rgba(117,69,47,.12);
    }

    .waste-page .form-label {
        color: var(--brown);
        font-size: 12.5px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .waste-page .btn-waste {
        background: var(--brown);
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .waste-page .btn-waste:hover {
        background: var(--brown-light);
        color: #fff;
    }

    .waste-page .btn-reset {
        background: var(--cream);
        color: var(--brown);
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .waste-page .table {
        margin: 0;
        vertical-align: middle;
    }

    .waste-page .table thead th {
        background: #f6eadf;
        color: #6b4a3a;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 15px;
        border-bottom: 1px solid var(--line);
        white-space: nowrap;
    }

    .waste-page .table tbody td {
        padding: 14px 15px;
        border-color: #f0e5dc;
        font-size: 13.5px;
        color: var(--text);
    }

    .waste-page .product-name {
        font-weight: 700;
        color: var(--brown);
        font-size: 14px;
    }

    .waste-page .product-sub {
        color: var(--muted);
        font-size: 11.5px;
        margin-top: 3px;
    }

    .waste-page .waste-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 4px 11px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .waste-page .badge-expired,
    .waste-page .badge-spoiled {
        background: #fbe5e2;
        color: #b23b30;
    }

    .waste-page .badge-damaged {
        background: #fff0d7;
        color: #98610c;
    }

    .waste-page .badge-production {
        background: #e9e5f7;
        color: #62508f;
    }

    .waste-page .badge-unsold {
        background: #e5edf8;
        color: #365f91;
    }

    .waste-page .badge-other {
        background: #eee9e4;
        color: #68564b;
    }

    .waste-page .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: var(--muted);
    }

    .waste-page .empty-state i {
        font-size: 38px;
        color: #b99882;
        display: block;
        margin-bottom: 14px;
    }

    .waste-page .cost-preview {
        background: var(--cream);
        border: 1px dashed #c9aa95;
        border-radius: 10px;
        padding: 13px 15px;
    }

    .waste-page .cost-preview strong {
        color: var(--brown);
        font-size: 20px;
    }

    .waste-page .help-text {
        color: var(--muted);
        font-size: 12px;
        margin-top: 5px;
    }

    @media(max-width:767px) {
        .waste-page .waste-hero {
            padding: 20px;
        }

        .waste-page .waste-hero h2 {
            font-size: 20px;
        }
    }
</style>

<div class="waste-page">

    {{-- HERO --}}
    <div class="waste-hero">
        <h2><i class="bi bi-trash3 me-2"></i>Wastage Management</h2>
        <p>Record, monitor and analyze raw material and finished goods wastage across branches</p>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="waste-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Total Entries</div>
                        <div class="card-value">{{ number_format($totalEntries) }}</div>
                    </div>
                    <div class="waste-icon"><i class="bi bi-journal-text"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="waste-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Wasted Quantity</div>
                        <div class="card-value">{{ number_format((float)$totalQuantity, 3) }}</div>
                    </div>
                    <div class="waste-icon"><i class="bi bi-box-seam"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="waste-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Total Waste Cost</div>
                        <div class="card-value">₹{{ number_format((float)$totalWasteCost, 2) }}</div>
                    </div>
                    <div class="waste-icon"><i class="bi bi-currency-rupee"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="waste-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">This Month</div>
                        <div class="card-value">₹{{ number_format((float)$monthlyWasteCost, 2) }}</div>
                    </div>
                    <div class="waste-icon"><i class="bi bi-calendar-month"></i></div>
                </div>
            </div>
        </div>

    </div>

    {{-- RECORD WASTAGE --}}
    @if($canManageWastage)
        <div class="waste-panel">

            <div class="panel-header">
                <h5><i class="bi bi-plus-circle me-2"></i>Record New Wastage</h5>
                <small>Stock will be deducted immediately after this record is saved.</small>
            </div>

            <div class="p-4">
                <form method="POST"
                      action="{{ route('admin.stock.wastage.store') }}"
                      enctype="multipart/form-data"
                      id="wastageForm">
                    @csrf

                    <div class="row g-3">

                        {{-- BRANCH --}}
                        <div class="col-md-4">
                            <label class="form-label">Branch <span class="text-danger">*</span></label>

                            @if($isSuperAdmin)
                                <select name="branch_id" id="wasteBranch" class="form-select" required>
                                    <option value="">Select Branch</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            @selected((string)old('branch_id', $selectedBranch) === (string)$branch->id)>
                                            {{ $branch->branch_name }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="hidden" name="branch_id"
                                       value="{{ $branches->first()?->id }}">
                                <input type="text" class="form-control"
                                       value="{{ $branches->first()?->branch_name ?? 'Assigned Branch' }}"
                                       readonly>
                            @endif
                        </div>

                        {{-- PRODUCT TYPE --}}
                        <div class="col-md-4">
                            <label class="form-label">Product Type <span class="text-danger">*</span></label>
                            <select name="product_type" id="wasteProductType" class="form-select" required>
                                <option value="">Select Product Type</option>
                                <option value="raw_material" @selected(old('product_type') === 'raw_material')>Raw Material</option>
                                <option value="finished_good" @selected(old('product_type') === 'finished_good')>Finished Good</option>
                            </select>
                        </div>

                        {{-- INVENTORY ITEM --}}
                        <div class="col-md-4">
                            <label class="form-label">Inventory Item <span class="text-danger">*</span></label>
                            <select name="branch_product_id" id="wasteItem"
                                    class="form-select" required>
                                <option value="">Select product type and branch first</option>

                                @foreach($inventoryItems as $item)
                                    @php
                                        $product = $item->productVariant?->product;
                                        $variant = $item->productVariant;
                                        $unit = $variant?->unit?->abbreviation ?? '';
                                    @endphp

                                    <option value="{{ $item->id }}"
                                            data-branch="{{ $item->branch_id }}"
                                            data-type="{{ $product?->product_type }}"
                                            data-stock="{{ (float)$item->stock_quantity }}"
                                            data-cost="{{ (float)$variant?->cost_price }}"
                                            data-unit="{{ $unit }}"
                                            @selected((string)old('branch_product_id') === (string)$item->id)>
                                        {{ $product?->name ?? 'Unknown Product' }}
                                        - {{ $variant?->variant_name ?? 'Default' }}
                                        ({{ $item->branch?->branch_name }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="help-text">Only enabled inventory items are listed.</div>
                        </div>

                        {{-- AVAILABLE STOCK --}}
                        <div class="col-md-3">
                            <label class="form-label">Available Stock</label>
                            <input type="text" id="wasteAvailable"
                                   class="form-control" value="Select an inventory item" readonly>
                        </div>

                        {{-- QUANTITY --}}
                        <div class="col-md-3">
                            <label class="form-label">Wastage Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="wasteQuantity"
                                   class="form-control" min="0.001" step="0.001"
                                   value="{{ old('quantity') }}" placeholder="Enter quantity" required>
                            <div class="help-text">Cannot exceed available stock.</div>
                        </div>

                        {{-- REASON --}}
                        <div class="col-md-3">
                            <label class="form-label">Wastage Reason <span class="text-danger">*</span></label>
                            <select name="reason" class="form-select" required>
                                <option value="">Select Reason</option>
                                <option value="expired" @selected(old('reason') === 'expired')>Expired</option>
                                <option value="damaged" @selected(old('reason') === 'damaged')>Damaged</option>
                                <option value="spoiled" @selected(old('reason') === 'spoiled')>Spoiled</option>
                                <option value="production_waste" @selected(old('reason') === 'production_waste')>Production Waste</option>
                                <option value="unsold" @selected(old('reason') === 'unsold')>Unsold</option>
                                <option value="other" @selected(old('reason') === 'other')>Other</option>
                            </select>
                        </div>

                        {{-- DATE --}}
                        <div class="col-md-3">
                            <label class="form-label">Wastage Date <span class="text-danger">*</span></label>
                            <input type="date" name="wastage_date" class="form-control"
                                   max="{{ now()->toDateString() }}"
                                   value="{{ old('wastage_date', now()->toDateString()) }}" required>
                        </div>

                        {{-- COST PREVIEW --}}
                        <div class="col-md-6">
                            <label class="form-label">Estimated Wastage Cost</label>
                            <div class="cost-preview">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="help-text">Quantity × Unit Cost</div>
                                        <strong id="wasteCostPreview">₹0.00</strong>
                                    </div>
                                    <i class="bi bi-calculator fs-3" style="color:#75452f"></i>
                                </div>
                                <div class="help-text" id="wasteUnitCost">Select an item to calculate cost.</div>
                            </div>
                        </div>

                        {{-- PHOTO --}}
                        <div class="col-md-6">
                            <label class="form-label">Photo (Optional)</label>
                            <input type="file" name="photo" class="form-control"
                                   accept="image/*">
                            <div class="help-text">Maximum file size: 5 MB.</div>
                        </div>

                        {{-- NOTES --}}
                        <div class="col-12">
                            <label class="form-label">Additional Notes</label>
                            <textarea name="notes" class="form-control" rows="3"
                                      maxlength="2000"
                                      placeholder="Enter additional details...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn-waste"
                                    onclick="return confirm('Record this wastage and deduct the quantity from stock immediately?')">
                                <i class="bi bi-check-circle me-1"></i> Record Wastage & Deduct Stock
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- WASTAGE HISTORY --}}
    <div class="waste-panel">

        <div class="panel-header">
            <h5><i class="bi bi-clock-history me-2"></i>Wastage History</h5>
            <small>View and filter recorded wastage entries</small>

            <form method="GET" action="{{ route('admin.stock.wastage') }}"
                  class="row g-2 mt-3">

                <div class="col-lg-3 col-md-6">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search product or SKU..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-2 col-md-6">
                    <select name="branch_id" class="form-select">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                @selected((string)request('branch_id') === (string)$branch->id)>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <select name="product_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="raw_material" @selected(request('product_type') === 'raw_material')>Raw Material</option>
                        <option value="finished_good" @selected(request('product_type') === 'finished_good')>Finished Good</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <select name="reason" class="form-select">
                        <option value="">All Reasons</option>
                        <option value="expired" @selected(request('reason') === 'expired')>Expired</option>
                        <option value="damaged" @selected(request('reason') === 'damaged')>Damaged</option>
                        <option value="spoiled" @selected(request('reason') === 'spoiled')>Spoiled</option>
                        <option value="production_waste" @selected(request('reason') === 'production_waste')>Production Waste</option>
                        <option value="unsold" @selected(request('reason') === 'unsold')>Unsold</option>
                        <option value="other" @selected(request('reason') === 'other')>Other</option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-waste flex-grow-1">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.stock.wastage') }}" class="btn-reset">Reset</a>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="date_from" class="form-control"
                           value="{{ request('date_from') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="date_to" class="form-control"
                           value="{{ request('date_to') }}">
                </div>

            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Branch</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Reason</th>
                        <th>Wastage Cost</th>
                        <th>Recorded By</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($records as $index => $record)
                        @php
                            $product = $record->productVariant?->product;

                            $reasonLabel = match($record->reason) {
                                'expired' => 'Expired',
                                'damaged' => 'Damaged',
                                'spoiled' => 'Spoiled',
                                'production_waste' => 'Production Waste',
                                'unsold' => 'Unsold',
                                default => 'Other',
                            };

                            $reasonBadge = match($record->reason) {
                                'expired' => 'badge-expired',
                                'damaged' => 'badge-damaged',
                                'spoiled' => 'badge-spoiled',
                                'production_waste' => 'badge-production',
                                'unsold' => 'badge-unsold',
                                default => 'badge-other',
                            };
                        @endphp

                        <tr>
                            <td>{{ $records->firstItem() + $index }}</td>

                            <td>
                                <div class="product-name">{{ $product?->name ?? 'Unknown Product' }}</div>
                                <div class="product-sub">
                                    SKU: {{ $record->productVariant?->sku ?? 'N/A' }}
                                </div>
                            </td>

                            <td>{{ $record->branch?->branch_name ?? 'N/A' }}</td>

                            <td>
                                <span class="waste-badge badge-other">
                                    {{ $record->product_type === 'raw_material' ? 'Raw Material' : 'Finished Good' }}
                                </span>
                            </td>

                            <td class="fw-bold">
                                {{ number_format((float)$record->quantity, 3) }}
                                {{ $record->productVariant?->unit?->abbreviation }}
                            </td>

                            <td>
                                <span class="waste-badge {{ $reasonBadge }}">
                                    {{ $reasonLabel }}
                                </span>
                            </td>

                            <td class="fw-bold">
                                ₹{{ number_format((float)$record->total_cost, 2) }}
                            </td>

                            <td>{{ $record->recordedBy?->name ?? 'N/A' }}</td>

                            <td>{{ $record->wastage_date?->format('d M Y') ?? 'N/A' }}</td>

                            <td>
                                <a href="{{ route('admin.stock.wastage.show', $record) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <i class="bi bi-inboxes"></i>
                                    <h6 class="fw-bold mb-1">No wastage records found</h6>
                                    <p class="mb-0">Record wastage or change your search filters.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="p-3 border-top">
                {{ $records->links() }}
            </div>
        @endif

    </div>

</div>

{{-- COST CALCULATION AND INVENTORY FILTERING --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const branchSelect = document.getElementById('wasteBranch');
    const typeSelect = document.getElementById('wasteProductType');
    const itemSelect = document.getElementById('wasteItem');
    const quantityInput = document.getElementById('wasteQuantity');
    const availableInput = document.getElementById('wasteAvailable');
    const costPreview = document.getElementById('wasteCostPreview');
    const unitCostText = document.getElementById('wasteUnitCost');

    if (!itemSelect || !typeSelect || !quantityInput) {
        return;
    }

    const options = Array.from(itemSelect.options).filter(option => option.value !== '');

    const initialItem = itemSelect.value;
    const initialType = typeSelect.value;

    function formatNumber(value) {
        return Number(value).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function updateCost() {
        const selected = itemSelect.selectedOptions[0];

        if (!selected || !selected.value) {
            costPreview.textContent = '₹0.00';
            unitCostText.textContent = 'Select an item to calculate cost.';
            return;
        }

        const quantity = parseFloat(quantityInput.value) || 0;
        const cost = parseFloat(selected.dataset.cost) || 0;
        const total = quantity * cost;

        costPreview.textContent = '₹' + formatNumber(total);
        unitCostText.textContent = 'Unit cost: ₹' + formatNumber(cost);
    }

    function updateInventoryOptions() {
        const branch = branchSelect ? branchSelect.value : null;
        const type = typeSelect.value;

        itemSelect.innerHTML = '<option value="">Select Inventory Item</option>';

        options.forEach(option => {
            const branchMatches = !branch || option.dataset.branch === branch;
            const typeMatches = !type || option.dataset.type === type;

            if (branchMatches && typeMatches) {
                itemSelect.appendChild(option);
            }
        });

        updateStockInformation();
    }

    function updateStockInformation() {
        const selected = itemSelect.selectedOptions[0];

        if (!selected || !selected.value) {
            availableInput.value = 'Select an inventory item';
            quantityInput.removeAttribute('max');
            costPreview.textContent = '₹0.00';
            unitCostText.textContent = 'Select an item to calculate cost.';
            return;
        }

        const stock = parseFloat(selected.dataset.stock) || 0;
        const unit = selected.dataset.unit || '';

        availableInput.value = stock.toFixed(3) + ' ' + unit;
        quantityInput.max = stock;

        updateCost();
    }

    if (branchSelect) {
        branchSelect.addEventListener('change', updateInventoryOptions);
    }

    typeSelect.addEventListener('change', updateInventoryOptions);
    itemSelect.addEventListener('change', updateStockInformation);
    quantityInput.addEventListener('input', updateCost);

    updateInventoryOptions();

    if (initialItem) {
        const matchingOption = options.find(option => option.value === initialItem);

        if (matchingOption &&
            (!initialType || matchingOption.dataset.type === initialType)) {
            itemSelect.value = initialItem;
            updateStockInformation();
        }
    }
});
</script>

@endsection