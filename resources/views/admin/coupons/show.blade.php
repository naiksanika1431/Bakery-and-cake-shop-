@extends('layouts.admin.app')

@section('title', 'Coupon Details')
@section('page-heading', 'Coupon Details')

@section('content')

<style>
.coupon-show-page {
    color: #4a2f26;
    font-family: 'DM Sans', sans-serif;
}
.coupon-show-page .hero {
    background: linear-gradient(120deg, #4A2616, #79513b);
    color: #fffaf4;
    border-radius: 18px;
    padding: 25px 28px;
    margin-bottom: 22px;
}
.coupon-show-page .hero h2 {
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
    margin: 0 0 7px;
}
.coupon-show-page .hero p {
    color: #f6dfce;
    margin: 0;
}
.coupon-show-page .panel {
    background: #fffaf4;
    border: 1px solid #ead8c8;
    border-radius: 16px;
    padding: 23px;
    margin-bottom: 20px;
}
.coupon-show-page .panel-heading {
    font-family: 'DM Serif Display', serif;
    color: #4A2616;
    font-size: 20px;
    padding-bottom: 13px;
    margin-bottom: 18px;
    border-bottom: 1px solid #ead8c8;
}
.coupon-show-page .detail-label {
    color: #8d7468;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 5px;
}
.coupon-show-page .detail-value {
    color: #4a2f26;
    font-weight: 600;
    overflow-wrap: anywhere;
}
.coupon-show-page .detail-item {
    background: #fff;
    border: 1px solid #f0e4d8;
    border-radius: 10px;
    padding: 13px;
    height: 100%;
}
.coupon-show-page .stat-card {
    background: #fff;
    border: 1px solid #ead8c8;
    border-radius: 13px;
    padding: 17px;
    height: 100%;
}
.coupon-show-page .stat-card small {
    color: #8d7468;
    font-weight: 600;
}
.coupon-show-page .stat-card h3 {
    font-family: 'DM Serif Display', serif;
    color: #4A2616;
    font-size: 25px;
    margin: 8px 0 0;
}
.coupon-show-page .status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: capitalize;
}
.coupon-show-page .status-active { background: #e1f1e5; color: #287342; }
.coupon-show-page .status-draft { background: #f3ead6; color: #89651e; }
.coupon-show-page .status-inactive { background: #f8e5e1; color: #995044; }
.coupon-show-page .usage-applied { color: #287342; font-weight: 700; }
.coupon-show-page .usage-reversed { color: #995044; font-weight: 700; }
.coupon-show-page .tag {
    display: inline-block;
    background: #f3e8dc;
    color: #68432f;
    border-radius: 7px;
    padding: 6px 10px;
    margin: 3px;
    font-size: 12px;
    font-weight: 600;
}
.coupon-show-page .table-wrap {
    overflow-x: auto;
}
.coupon-show-page table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}
.coupon-show-page th {
    background: #f6ebdd;
    color: #68432f;
    font-size: 12px;
    text-transform: uppercase;
    padding: 13px;
    text-align: left;
    white-space: nowrap;
}
.coupon-show-page td {
    padding: 13px;
    border-bottom: 1px solid #f0e4d8;
    vertical-align: middle;
    font-size: 13px;
}
.coupon-show-page .btn-edit {
    background: #4A2616;
    color: #fffaf4;
    padding: 10px 19px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 600;
}
.coupon-show-page .btn-back {
    background: #f6ebdd;
    color: #5a3427;
    border: 1px solid #ead8c8;
    padding: 10px 19px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 600;
}
.coupon-show-page .empty-state {
    text-align: center;
    color: #8d7468;
    padding: 35px 15px;
}
@media(max-width: 767px) {
    .coupon-show-page .panel { padding: 16px; }
    .coupon-show-page .hero { padding: 20px; }
}
</style>

<div class="coupon-show-page">

    <div class="hero d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2>{{ $coupon->name }}</h2>
            <p>Coupon code: <strong>{{ $coupon->code }}</strong> · Promotional coupon details and usage history</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.coupons.index') }}" class="btn-back">Back to Coupons</a>
            <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn-edit">Edit Coupon</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- OVERVIEW --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <small>Total Usage Records</small>
                <h3>{{ $coupon->usages->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <small>Successful Uses</small>
                <h3>{{ $coupon->usages->where('status', 'applied')->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <small>Reversed Uses</small>
                <h3>{{ $coupon->usages->where('status', 'reversed')->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <small>Total Discount Given</small>
                <h3>₹{{ number_format((float) $coupon->usages->where('status', 'applied')->sum('discount_amount'), 2) }}</h3>
            </div>
        </div>
    </div>

    {{-- BASIC DETAILS --}}
    <div class="panel">
        <h3 class="panel-heading">1. Coupon Information</h3>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Coupon Code</div>
                    <div class="detail-value">{{ $coupon->code }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Coupon Name</div>
                    <div class="detail-value">{{ $coupon->name }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="status-badge status-{{ $coupon->status }}">
                            {{ ucfirst($coupon->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Created By</div>
                    <div class="detail-value">{{ $coupon->createdBy?->name ?? 'System / Not available' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Created On</div>
                    <div class="detail-value">{{ $coupon->created_at?->format('d M Y, h:i A') ?? '—' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Description</div>
                    <div class="detail-value">{{ $coupon->description ?: 'No description provided' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- DISCOUNT AND VALIDITY --}}
    <div class="panel">
        <h3 class="panel-heading">2. Discount & Validity</h3>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Discount Type</div>
                    <div class="detail-value">{{ ucfirst($coupon->discount_type) }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Discount Value</div>
                    <div class="detail-value">
                        {{ $coupon->discount_type === 'percentage'
                            ? number_format((float) $coupon->discount_value, 2) . '%'
                            : '₹' . number_format((float) $coupon->discount_value, 2) }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Minimum Order Amount</div>
                    <div class="detail-value">₹{{ number_format((float) $coupon->minimum_order_amount, 2) }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Maximum Discount</div>
                    <div class="detail-value">
                        {{ $coupon->maximum_discount_amount !== null
                            ? '₹' . number_format((float) $coupon->maximum_discount_amount, 2)
                            : 'No maximum cap' }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Starts At</div>
                    <div class="detail-value">{{ $coupon->starts_at?->format('d M Y, h:i A') ?? 'Immediately / Not specified' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Expires At</div>
                    <div class="detail-value">{{ $coupon->expires_at?->format('d M Y, h:i A') ?? 'No expiry' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- USAGE LIMITS --}}
    <div class="panel">
        <h3 class="panel-heading">3. Usage Limits</h3>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Total Usage Limit</div>
                    <div class="detail-value">{{ $coupon->usage_limit ?? 'Unlimited' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Usage Limit Per Customer</div>
                    <div class="detail-value">{{ $coupon->usage_limit_per_customer ?? 'Unlimited' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">First Order Only</div>
                    <div class="detail-value">{{ $coupon->first_order_only ? 'Yes' : 'No' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Successful Usage Count</div>
                    <div class="detail-value">{{ $coupon->usages->where('status', 'applied')->count() }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <div class="detail-label">Remaining Uses</div>
                    <div class="detail-value">
                        {{ $coupon->usage_limit !== null
                            ? max(0, (int) $coupon->usage_limit - $coupon->usages->where('status', 'applied')->count())
                            : 'Unlimited' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SALES CHANNELS --}}
    <div class="panel">
        <h3 class="panel-heading">4. Sales Channels</h3>
        <div class="d-flex flex-wrap gap-2">
            <span class="tag">Online Store: {{ $coupon->is_online ? 'Enabled' : 'Disabled' }}</span>
            <span class="tag">POS: {{ $coupon->is_pos ? 'Enabled' : 'Disabled' }}</span>
        </div>
    </div>

    {{-- RESTRICTIONS --}}
    <div class="panel">
        <h3 class="panel-heading">5. Coupon Restrictions</h3>

        <div class="mb-4">
            <div class="detail-label">Applicable Products</div>
            @forelse($coupon->products as $product)
                <span class="tag">{{ $product->name }}</span>
            @empty
                <span class="text-muted small">All products are eligible.</span>
            @endforelse
        </div>

        <div class="mb-4">
            <div class="detail-label">Applicable Categories</div>
            @forelse($coupon->categories as $category)
                <span class="tag">{{ $category->name }}</span>
            @empty
                <span class="text-muted small">All categories are eligible.</span>
            @endforelse
        </div>

        <div>
            <div class="detail-label">Applicable Branches</div>
            @forelse($coupon->branches as $branch)
                <span class="tag">{{ $branch->branch_name }} ({{ $branch->branch_code }})</span>
            @empty
                <span class="text-muted small">All company branches are eligible.</span>
            @endforelse
        </div>
    </div>

    {{-- USAGE HISTORY --}}
    <div class="panel">
        <h3 class="panel-heading">6. Coupon Usage History</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Customer Email / Phone</th>
                        <th>Discount Amount</th>
                        <th>Used At</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupon->usages->sortByDesc('used_at') as $usage)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $usage->order?->order_number ?? 'Order unavailable' }}</td>
                            <td>
                                {{ $usage->customer?->name
                                    ?? $usage->customerAccount?->name
                                    ?? 'Guest Customer' }}
                            </td>
                            <td>
                                {{ $usage->customer?->phone
                                    ?? $usage->customerAccount?->phone
                                    ?? $usage->customerAccount?->email
                                    ?? '—' }}
                            </td>
                            <td>₹{{ number_format((float) $usage->discount_amount, 2) }}</td>
                            <td>{{ $usage->used_at?->format('d M Y, h:i A') ?? '—' }}</td>
                            <td>
                                @if($usage->status === 'applied')
                                    <span class="usage-applied">Applied</span>
                                @else
                                    <span class="usage-reversed">Reversed</span>
                                    @if($usage->reversal_reason)
                                        <div class="text-muted small mt-1">{{ $usage->reversal_reason }}</div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <h5>No coupon usage yet</h5>
                                    <p class="mb-0">Usage records will appear here after customers successfully apply this coupon to orders.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection