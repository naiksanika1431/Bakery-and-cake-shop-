@extends('layouts.admin.app')

@section('title', 'Delivery Area Management')
@section('page-heading', 'Delivery Area Management')

@section('content')

<style>
.delivery-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}

.delivery-page * { box-sizing: border-box; }

.delivery-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 25px 28px;
    background: linear-gradient(120deg, #4A2616, #75452f);
    border-radius: 15px;
    margin-bottom: 22px;
    color: #fffaf4;
}

.delivery-header h2 {
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
    margin: 0 0 6px;
    color: #fffaf4;
}

.delivery-header p {
    margin: 0;
    color: #ead8c8;
    font-size: 13px;
}

.delivery-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 22px;
}

.delivery-panel-heading {
    padding: 20px 23px;
    border-bottom: 1px solid var(--line);
}

.delivery-panel-heading h3 {
    font-family: 'DM Serif Display', serif;
    color: var(--brown);
    font-size: 21px;
    margin: 0 0 4px;
}

.delivery-panel-heading p {
    color: var(--muted);
    font-size: 12px;
    margin: 0;
}

.delivery-form-body {
    padding: 22px 23px;
}

.delivery-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.delivery-field label {
    display: block;
    margin-bottom: 7px;
    color: var(--brown);
    font-size: 12px;
    font-weight: 700;
}

.delivery-field input,
.delivery-field select {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #e5d4c4;
    border-radius: 7px;
    background: #fff;
    color: var(--text);
    font-size: 13px;
}

.delivery-field input:focus,
.delivery-field select:focus {
    border-color: var(--brown-light);
    outline: none;
    box-shadow: 0 0 0 3px rgba(74, 38, 22, .08);
}

.delivery-field small {
    display: block;
    margin-top: 5px;
    color: var(--muted);
    font-size: 11px;
}

.delivery-branch {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding: 16px 23px;
    background: #fffdf9;
    border-bottom: 1px solid var(--line);
}

.delivery-branch label {
    font-size: 12px;
    font-weight: 700;
    color: var(--brown);
}

.delivery-branch select {
    min-width: 230px;
    height: 39px;
    padding: 0 10px;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: #fff;
    color: var(--text);
    font-size: 12px;
}

.delivery-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 39px;
    padding: 9px 17px;
    border: 0;
    border-radius: 7px;
    background: var(--brown);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.delivery-btn:hover {
    background: var(--brown-light);
    color: #fff;
}

.delivery-btn-light {
    background: #eee5da;
    color: var(--brown);
}

.delivery-btn-light:hover {
    background: #e1d0bd;
    color: var(--brown);
}

.delivery-form-actions {
    display: flex;
    gap: 9px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.delivery-alert {
    padding: 12px 16px;
    border-radius: 9px;
    margin-bottom: 17px;
    font-size: 13px;
}

.delivery-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.delivery-table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

.delivery-table thead th {
    padding: 13px 15px;
    background: #f5ebdf;
    color: #70503e;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .65px;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid var(--line);
}

.delivery-table tbody td {
    padding: 15px;
    border-bottom: 1px solid #f0e6dc;
    vertical-align: middle;
    font-size: 12px;
}

.delivery-table tbody tr:last-child td { border-bottom: 0; }
.delivery-table tbody tr:hover { background: #fff6ed; }

.delivery-pincode {
    display: inline-block;
    padding: 6px 10px;
    background: #f1e6da;
    color: var(--brown);
    border: 1px dashed #cdb49e;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
}

.delivery-amount {
    color: var(--brown);
    font-weight: 800;
    white-space: nowrap;
}

.delivery-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.delivery-status.active {
    background: #e4f2e7;
    color: #287348;
}

.delivery-status.inactive {
    background: #f8e5e1;
    color: #995044;
}

.delivery-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.delivery-actions form { margin: 0; }

.delivery-actions a,
.delivery-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 9px;
    border: 0;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
}

.delivery-edit {
    background: #eae5f1;
    color: #654b83;
}

.delivery-toggle {
    background: #fff0d8;
    color: #94631c;
}

.delivery-delete {
    background: #f8e5e1;
    color: #995044;
}

.delivery-empty {
    padding: 48px 20px !important;
    text-align: center;
    color: var(--muted);
}

.delivery-empty strong {
    display: block;
    color: var(--brown);
    font-size: 15px;
    margin-bottom: 7px;
}

.delivery-empty p {
    font-size: 12px;
    margin: 0;
}

.delivery-footer {
    padding: 14px 22px;
    border-top: 1px solid var(--line);
    background: #fffdf9;
}

.delivery-footer .pagination { margin: 0; }

@media(max-width: 650px) {
    .delivery-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 21px;
    }

    .delivery-header h2 { font-size: 23px; }

    .delivery-grid { grid-template-columns: 1fr; }

    .delivery-form-body { padding: 17px; }

    .delivery-branch {
        align-items: flex-start;
        flex-direction: column;
    }

    .delivery-branch select { width: 100%; }

    .delivery-form-actions .delivery-btn { flex: 1; }
}
</style>

<div class="delivery-page">

    {{-- PAGE HEADER --}}
    <div class="delivery-header">
        <div>
            <h2>Delivery Area Management</h2>
            <p>Configure serviceable pincodes, delivery charges and minimum order amounts for each branch.</p>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success delivery-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger delivery-alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger delivery-alert">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- BRANCH SELECTOR --}}
    @if(auth('web')->user()->role?->role_code === 'super_admin')
        <div class="delivery-panel">
            <div class="delivery-branch">
                <label for="branch_id">Manage delivery areas for:</label>

                <form method="GET" action="{{ route('admin.delivery-areas.index') }}">
                    <select name="branch_id"
                            id="branch_id"
                            onchange="this.form.submit()">
                        @foreach($branches as $branchOption)
                            <option value="{{ $branchOption->id }}"
                                {{ (int) $branch->id === (int) $branchOption->id ? 'selected' : '' }}>
                                {{ $branchOption->branch_name }} ({{ $branchOption->branch_code }})
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    @endif

    {{-- ADD / EDIT FORM --}}
    <div class="delivery-panel">
        <div class="delivery-panel-heading">
            <h3>{{ $editingArea ? 'Edit Delivery Area' : 'Add Delivery Area' }}</h3>
            <p>
                {{ $editingArea
                    ? 'Update the service pincode and its delivery settings.'
                    : 'Add a six-digit pincode that this branch can deliver to.' }}
            </p>
        </div>

        <div class="delivery-form-body">
            <form method="POST"
                  action="{{ $editingArea
                    ? route('admin.delivery-areas.update', $editingArea->id)
                    : route('admin.delivery-areas.store') }}">

                @csrf

                @if($editingArea)
                    @method('PUT')
                @endif

                <input type="hidden" name="branch_id" value="{{ $branch->id }}">

                <div class="delivery-grid">

                    <div class="delivery-field">
                        <label for="pincode">Service Pincode *</label>
                        <input
                            type="text"
                            id="pincode"
                            name="pincode"
                            value="{{ old('pincode', $editingArea?->pincode) }}"
                            placeholder="Example: 416112"
                            maxlength="6"
                            minlength="6"
                            pattern="[0-9]{6}"
                            inputmode="numeric"
                            required
                        >
                        <small>Enter exactly six digits.</small>
                    </div>

                    <div class="delivery-field">
                        <label for="delivery_charge">Delivery Charge (₹) *</label>
                        <input
                            type="number"
                            id="delivery_charge"
                            name="delivery_charge"
                            value="{{ old('delivery_charge', $editingArea?->delivery_charge ?? '0.00') }}"
                            min="0"
                            max="9999999999.99"
                            step="0.01"
                            placeholder="0.00"
                            required
                        >
                        <small>Charge applied to orders delivered to this pincode.</small>
                    </div>

                    <div class="delivery-field">
                        <label for="minimum_order_amount">Minimum Order Amount (₹) *</label>
                        <input
                            type="number"
                            id="minimum_order_amount"
                            name="minimum_order_amount"
                            value="{{ old('minimum_order_amount', $editingArea?->minimum_order_amount ?? '0.00') }}"
                            min="0"
                            max="9999999999.99"
                            step="0.01"
                            placeholder="0.00"
                            required
                        >
                        <small>Set 0.00 if there is no minimum order requirement.</small>
                    </div>

                    <div class="delivery-field">
                        <label for="is_active">Status *</label>
                        <select id="is_active" name="is_active" required>
                            <option value="1"
                                {{ (string) old('is_active', $editingArea ? (int) $editingArea->is_active : 1) === '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0"
                                {{ (string) old('is_active', $editingArea ? (int) $editingArea->is_active : 1) === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                        <small>Only active pincodes will be eligible for delivery.</small>
                    </div>

                </div>

                <div class="delivery-form-actions">
                    <button type="submit" class="delivery-btn">
                        {{ $editingArea ? 'Update Delivery Area' : 'Save Delivery Area' }}
                    </button>

                    @if($editingArea)
                        <a href="{{ route('admin.delivery-areas.index', ['branch_id' => $branch->id]) }}"
                           class="delivery-btn delivery-btn-light">
                            Cancel
                        </a>
                    @endif
                </div>

            </form>
        </div>
    </div>

    {{-- DELIVERY AREA LIST --}}
    <div class="delivery-panel">

        <div class="delivery-panel-heading">
            <h3>Configured Service Pincodes</h3>
            <p>Delivery areas configured for {{ $branch->branch_name }}.</p>
        </div>

        <div class="delivery-table-wrap">
            <table class="delivery-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pincode</th>
                        <th>Delivery Charge</th>
                        <th>Minimum Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($deliveryAreas as $area)
                        <tr>
                            <td>{{ $deliveryAreas->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="delivery-pincode">{{ $area->pincode }}</span>
                            </td>

                            <td>
                                <span class="delivery-amount">
                                    ₹{{ number_format((float) $area->delivery_charge, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="delivery-amount">
                                    ₹{{ number_format((float) $area->minimum_order_amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="delivery-status {{ $area->is_active ? 'active' : 'inactive' }}">
                                    {{ $area->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>
                                <div class="delivery-actions">

                                    <a href="{{ route('admin.delivery-areas.index', [
                                        'branch_id' => $branch->id,
                                        'edit' => $area->id
                                    ]) }}"
                                       class="delivery-edit">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.delivery-areas.status', $area->id) }}"
                                          onsubmit="return confirm('Change the status of this delivery area?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">

                                        <button type="submit" class="delivery-toggle">
                                            {{ $area->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.delivery-areas.destroy', $area->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this delivery area?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">

                                        <button type="submit" class="delivery-delete">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="delivery-empty">
                                <strong>No delivery areas configured</strong>
                                <p>Add a service pincode using the form above to enable delivery eligibility for this branch.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="delivery-footer">
            {{ $deliveryAreas->links() }}
        </div>

    </div>

</div>

@endsection