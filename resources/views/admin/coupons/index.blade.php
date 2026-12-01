@extends('layouts.admin.app')

@section('title', 'Coupon Management')
@section('page-heading', 'Coupon Management')

@section('content')

<style>
.coupon-page {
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

.coupon-page * {
    box-sizing: border-box;
}

/* Page heading */
.coupon-header {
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

.coupon-header h2 {
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
    margin: 0 0 6px;
    color: #fffaf4;
}

.coupon-header p {
    margin: 0;
    color: #ead8c8;
    font-size: 13px;
}

.coupon-create-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 8px;
    background: #fffaf4;
    color: var(--brown);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    transition: .2s ease;
}

.coupon-create-btn:hover {
    background: #f3dfca;
    color: var(--brown);
    transform: translateY(-1px);
}

/* Alerts */
.coupon-alert {
    padding: 12px 16px;
    border-radius: 9px;
    margin-bottom: 17px;
    font-size: 13px;
}

/* Main panel */
.coupon-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 22px;
}

.coupon-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 21px 23px;
    border-bottom: 1px solid var(--line);
}

.coupon-panel-heading h3 {
    font-family: 'DM Serif Display', serif;
    color: var(--brown);
    font-size: 21px;
    margin: 0 0 4px;
}

.coupon-panel-heading p {
    color: var(--muted);
    font-size: 12px;
    margin: 0;
}

/* Filters */
.coupon-filter-area {
    padding: 17px 23px;
    border-bottom: 1px solid var(--line);
    background: #fffdf9;
}

.coupon-filters {
    display: grid;
    grid-template-columns: minmax(200px, 1.6fr) minmax(145px, .8fr) minmax(130px, .7fr) auto auto;
    gap: 10px;
}

.coupon-filters input,
.coupon-filters select {
    width: 100%;
    min-width: 0;
    height: 41px;
    padding: 0 12px;
    border: 1px solid #e5d4c4;
    border-radius: 7px;
    background: #fff;
    color: var(--text);
    font-size: 12px;
    outline: none;
}

.coupon-filters input:focus,
.coupon-filters select:focus {
    border-color: var(--brown-light);
    box-shadow: 0 0 0 3px rgba(74, 38, 22, .08);
}

.coupon-search-btn,
.coupon-reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 41px;
    padding: 0 17px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
}

.coupon-search-btn {
    border: 1px solid var(--brown);
    background: var(--brown);
    color: #fff;
}

.coupon-search-btn:hover {
    background: var(--brown-light);
}

.coupon-reset-btn {
    border: 1px solid var(--line);
    background: #fff;
    color: var(--brown);
}

.coupon-reset-btn:hover {
    background: var(--cream);
    color: var(--brown);
}

/* Table */
.coupon-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.coupon-table {
    width: 100%;
    min-width: 1000px;
    border-collapse: collapse;
}

.coupon-table thead th {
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

.coupon-table tbody td {
    padding: 15px;
    border-bottom: 1px solid #f0e6dc;
    vertical-align: middle;
    font-size: 12px;
}

.coupon-table tbody tr:last-child td {
    border-bottom: 0;
}

.coupon-table tbody tr:hover {
    background: #fff6ed;
}

.coupon-code {
    display: inline-block;
    padding: 6px 9px;
    background: #f1e6da;
    color: var(--brown);
    border: 1px dashed #cdb49e;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .5px;
}

.coupon-name strong {
    display: block;
    color: var(--brown);
    font-size: 13px;
    font-weight: 700;
    margin-top: 7px;
}

.coupon-name small {
    display: block;
    color: var(--muted);
    font-size: 11px;
    margin-top: 3px;
    max-width: 190px;
}

.coupon-discount {
    color: var(--brown);
    font-size: 13px;
    font-weight: 800;
    white-space: nowrap;
}

.coupon-discount small {
    display: block;
    color: var(--muted);
    font-size: 10px;
    font-weight: 500;
    margin-top: 4px;
}

.coupon-minimum {
    color: #594638;
    font-weight: 600;
    white-space: nowrap;
}

.coupon-usage {
    color: var(--brown);
    font-weight: 800;
    white-space: nowrap;
}

.coupon-usage small {
    color: var(--muted);
    font-size: 10px;
    font-weight: 500;
}

.coupon-channel {
    display: inline-block;
    padding: 4px 7px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    margin: 2px;
}

.coupon-channel.online {
    background: #e5eff8;
    color: #315d80;
}

.coupon-channel.pos {
    background: #e5f1e5;
    color: #357044;
}

.coupon-channel.none {
    background: #f8e5e1;
    color: #995044;
}

.coupon-validity {
    color: #594638;
    font-size: 11px;
    line-height: 1.7;
    white-space: nowrap;
}

.coupon-validity span {
    color: var(--muted);
}

/* Status */
.coupon-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    text-transform: capitalize;
}

.coupon-status.active {
    background: #e4f2e7;
    color: #287348;
}

.coupon-status.draft {
    background: #fff0cf;
    color: #85651d;
}

.coupon-status.inactive {
    background: #f8e5e1;
    color: #995044;
}

/* Actions */
.coupon-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.coupon-actions a,
.coupon-actions button {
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
    transition: .15s ease;
}

.coupon-view {
    background: #eee5da;
    color: #68452f;
}

.coupon-view:hover {
    background: #e1d0bd;
    color: #4A2616;
}

.coupon-edit {
    background: #eae5f1;
    color: #654b83;
}

.coupon-edit:hover {
    background: #dcd2e9;
    color: #50376d;
}

.coupon-deactivate {
    background: #fff0d8;
    color: #94631c;
}

.coupon-deactivate:hover {
    background: #f8dfb5;
    color: #795014;
}

.coupon-delete {
    background: #f8e5e1;
    color: #995044;
}

.coupon-delete:hover {
    background: #f1d1cb;
    color: #80372d;
}

.coupon-actions form {
    margin: 0;
}

/* Empty state */
.coupon-empty {
    padding: 55px 20px !important;
    text-align: center;
    color: var(--muted);
}

.coupon-empty strong {
    display: block;
    color: var(--brown);
    font-size: 15px;
    margin-bottom: 7px;
}

.coupon-empty p {
    font-size: 12px;
    margin: 0;
}

/* Footer */
.coupon-table-footer {
    padding: 14px 22px;
    border-top: 1px solid var(--line);
    background: #fffdf9;
}

.coupon-table-footer nav {
    margin: 0;
}

.coupon-table-footer .pagination {
    margin: 0;
}

/* Responsive */
@media(max-width: 1000px) {
    .coupon-filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .coupon-filters input {
        grid-column: span 2;
    }
}

@media(max-width: 600px) {
    .coupon-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 21px;
    }

    .coupon-header h2 {
        font-size: 23px;
    }

    .coupon-panel-heading {
        align-items: flex-start;
        flex-direction: column;
        padding: 17px;
    }

    .coupon-filter-area {
        padding: 14px;
    }

    .coupon-filters {
        grid-template-columns: 1fr 1fr;
    }

    .coupon-filters input {
        grid-column: span 2;
    }

    .coupon-search-btn,
    .coupon-reset-btn {
        width: 100%;
    }
}
</style>

<div class="coupon-page">

    {{-- PAGE HEADER --}}
    <div class="coupon-header">
        <div>
            <h2>Coupon Management</h2>
            <p>Manage promotional offers, discount rules and coupon usage.</p>
        </div>

        <a href="{{ route('admin.coupons.create') }}" class="coupon-create-btn">
            <span>+</span> Create New Coupon
        </a>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success coupon-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger coupon-alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger coupon-alert">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- COUPON LIST --}}
    <div class="coupon-panel">

        <div class="coupon-panel-heading">
            <div>
                <h3>All Coupons</h3>
                <p>Search, view, edit and manage your company's promotional coupons.</p>
            </div>
        </div>

        {{-- FILTERS --}}
        <div class="coupon-filter-area">
            <form method="GET"
                  action="{{ route('admin.coupons.index') }}"
                  class="coupon-filters">

                <input
                    type="text"
                    name="search"
                    placeholder="Search coupon code or name..."
                    value="{{ request('search') }}"
                >

                <select name="discount_type">
                    <option value="">All Discount Types</option>
                    <option value="percentage" {{ request('discount_type') == 'percentage' ? 'selected' : '' }}>
                        Percentage
                    </option>
                    <option value="fixed" {{ request('discount_type') == 'fixed' ? 'selected' : '' }}>
                        Fixed Amount
                    </option>
                </select>

                <select name="status">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                <button type="submit" class="coupon-search-btn">
                    Search
                </button>

                <a href="{{ route('admin.coupons.index') }}" class="coupon-reset-btn">
                    Reset
                </a>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="coupon-table-wrap">
            <table class="coupon-table">
                <thead>
                    <tr>
                        <th>Coupon</th>
                        <th>Discount</th>
                        <th>Minimum Order</th>
                        <th>Usage</th>
                        <th>Sales Channels</th>
                        <th>Validity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>

                            {{-- COUPON DETAILS --}}
                            <td>
                                <div class="coupon-name">
                                    <span class="coupon-code">{{ $coupon->code }}</span>
                                    <strong>{{ $coupon->name }}</strong>
                                    <small>{{ $coupon->description ?: 'No description provided' }}</small>
                                </div>
                            </td>

                            {{-- DISCOUNT --}}
                            <td>
                                <div class="coupon-discount">
                                    @if($coupon->discount_type === 'percentage')
                                        {{ rtrim(rtrim(number_format((float) $coupon->discount_value, 2), '0'), '.') }}% OFF
                                    @else
                                        ₹{{ number_format((float) $coupon->discount_value, 2) }} OFF
                                    @endif

                                    @if($coupon->maximum_discount_amount !== null)
                                        <small>
                                            Maximum ₹{{ number_format((float) $coupon->maximum_discount_amount, 2) }}
                                        </small>
                                    @endif
                                </div>
                            </td>

                            {{-- MINIMUM ORDER --}}
                            <td>
                                <span class="coupon-minimum">
                                    ₹{{ number_format((float) $coupon->minimum_order_amount, 2) }}
                                </span>
                            </td>

                            {{-- USAGE --}}
                            <td>
                                <div class="coupon-usage">
                                    {{ $coupon->applied_usages_count }}
                                    <small>
                                        / {{ $coupon->usage_limit ?? 'Unlimited' }}
                                    </small>
                                </div>
                            </td>

                            {{-- CHANNELS --}}
                            <td>
                                @if($coupon->is_online)
                                    <span class="coupon-channel online">Online</span>
                                @endif

                                @if($coupon->is_pos)
                                    <span class="coupon-channel pos">POS</span>
                                @endif

                                @if(!$coupon->is_online && !$coupon->is_pos)
                                    <span class="coupon-channel none">None</span>
                                @endif
                            </td>

                            {{-- VALIDITY --}}
                            <td>
                                <div class="coupon-validity">
                                    <span>From:</span>
                                    {{ $coupon->starts_at ? $coupon->starts_at->format('d M Y') : 'No start date' }}
                                    <br>
                                    <span>Until:</span>
                                    {{ $coupon->expires_at ? $coupon->expires_at->format('d M Y') : 'No expiry' }}
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="coupon-status {{ $coupon->status }}">
                                    {{ ucfirst($coupon->status) }}
                                </span>
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                <div class="coupon-actions">

                                    <a href="{{ route('admin.coupons.show', $coupon->id) }}"
                                       class="coupon-view">
                                        View
                                    </a>

                                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                       class="coupon-edit">
                                        Edit
                                    </a>

                                    @if($coupon->status === 'active')
                                        <form action="{{ route('admin.coupons.status', $coupon->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Deactivate this coupon?');">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="coupon-deactivate">
                                                Deactivate
                                            </button>
                                        </form>
                                    @endif

                                    @if($coupon->usages_count == 0)
                                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this coupon?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="coupon-delete">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="coupon-empty">
                                <strong>No coupons found</strong>
                                <p>Try changing your filters or create your first promotional coupon.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="coupon-table-footer">
            {{ $coupons->links() }}
        </div>

    </div>
</div>

@endsection