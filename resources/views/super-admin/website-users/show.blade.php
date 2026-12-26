@extends('layouts.super-admin.app')

@section('title', 'Website Customer Details')
@section('page-heading', 'Website Customer Details')

@section('content')
<style>
.wud {
    --dark: #4A2616;
    --mid: #79513b;
    --cream: #f9efe3;
    --border: #ead8c8;
    --muted: #8d7468;
    color: #5a3427;
    font-family: 'DM Sans', sans-serif;
}
.wud-hero {
    padding: 25px 28px;
    margin-bottom: 22px;
    border-radius: 18px;
    color: #fffaf4;
    background: linear-gradient(120deg, #3a1d10, #4A2616 55%, #79513b);
}
.wud-back {
    display: inline-flex;
    gap: 7px;
    margin-bottom: 14px;
    color: #f2ddcd;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}
.wud-back:hover { color: #fff; }
.wud-hero h2 {
    margin: 0 0 6px;
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
}
.wud-hero p {
    margin: 0;
    color: #f2ddcd;
    font-size: 13px;
}
.wud-card {
    height: 100%;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 16px;
    background: #fffaf4;
}
.wud-card-head {
    padding: 17px 21px;
    border-bottom: 1px solid var(--border);
    background: var(--cream);
}
.wud-card-head h4 {
    margin: 0;
    color: var(--dark);
    font-family: 'DM Serif Display', serif;
    font-size: 19px;
}
.wud-card-body { padding: 21px; }
.wud-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-bottom: 20px;
    margin-bottom: 5px;
    border-bottom: 1px solid var(--border);
}
.wud-avatar {
    width: 62px;
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    background: #f0e2d5;
    color: var(--dark);
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
}
.wud-profile h3 {
    margin: 0 0 5px;
    color: var(--dark);
    font-family: 'DM Serif Display', serif;
    font-size: 22px;
}
.wud-profile p {
    margin: 0;
    color: var(--muted);
    font-size: 12px;
}
.wud-detail {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #f0e5da;
    font-size: 12px;
}
.wud-detail:last-child { border-bottom: 0; }
.wud-label {
    color: var(--muted);
    font-weight: 700;
}
.wud-value {
    color: var(--dark);
    font-weight: 700;
    text-align: right;
    overflow-wrap: anywhere;
}
.wud-status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}
.wud-active { background: #e5f4e9; color: #267342; }
.wud-inactive { background: #fbe9e7; color: #a43c31; }
.wud-unlinked { background: #f3eee8; color: #806c5e; }
.wud-note {
    padding: 13px 15px;
    margin-top: 17px;
    border-radius: 10px;
    background: #f7eee4;
    color: #79513b;
    font-size: 12px;
    line-height: 1.6;
}
.wud-empty {
    padding: 22px;
    border-radius: 11px;
    background: #f7eee4;
    color: var(--muted);
    font-size: 12px;
}
</style>

<div class="wud">

    <div class="wud-hero">
        <a href="{{ route('super-admin.website-users.branch', $branch->id) }}"
           class="wud-back">
            <i class="bi bi-arrow-left"></i> Back to Branch Users
        </a>

        <h2>Customer Account Details</h2>
        <p>Website registration information and linked customer record.</p>
    </div>

    @php
        $accountStatus = !$linkedCustomer
            ? 'Not Linked'
            : ($linkedCustomer->is_active ? 'Active' : 'Inactive');
    @endphp

    <div class="row g-3">

        <div class="col-lg-6">
            <div class="wud-card">
                <div class="wud-card-head">
                    <h4><i class="bi bi-person-circle me-2"></i>Website Account</h4>
                </div>

                <div class="wud-card-body">

                    <div class="wud-profile">
                        <div class="wud-avatar">
                            {{ strtoupper(substr($customer->name ?: 'U', 0, 1)) }}
                        </div>
                        <div>
                            <h3>{{ $customer->name }}</h3>
                            <p>Registered website customer</p>
                        </div>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Full Name</span>
                        <span class="wud-value">{{ $customer->name ?: '—' }}</span>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Email Address</span>
                        <span class="wud-value">{{ $customer->email ?: '—' }}</span>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Mobile Number</span>
                        <span class="wud-value">{{ $customer->phone ?: '—' }}</span>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Registration Date</span>
                        <span class="wud-value">
                            {{ $customer->created_at?->format('d M Y, h:i A') ?? '—' }}
                        </span>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Email Verification</span>
                        <span class="wud-value">
                            {{ $customer->email_verified_at ? 'Verified' : 'Not Verified' }}
                        </span>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Account Status</span>
                        <span class="wud-value">
                            @if($accountStatus === 'Active')
                                <span class="wud-status wud-active">Active</span>
                            @elseif($accountStatus === 'Inactive')
                                <span class="wud-status wud-inactive">Inactive</span>
                            @else
                                <span class="wud-status wud-unlinked">Not Linked</span>
                            @endif
                        </span>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Assigned Branch</span>
                        <span class="wud-value">{{ $branch->branch_name }}</span>
                    </div>

                    <div class="wud-detail">
                        <span class="wud-label">Branch Code</span>
                        <span class="wud-value">{{ $branch->branch_code }}</span>
                    </div>

                    <div class="wud-note">
                        <i class="bi bi-info-circle me-1"></i>
                        The account remains permanently assigned to its registration branch.
                        Changing the shopping branch does not change this assignment.
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="wud-card">
                <div class="wud-card-head">
                    <h4><i class="bi bi-person-vcard me-2"></i>Linked Customer Record</h4>
                </div>

                <div class="wud-card-body">

                    @if($linkedCustomer)

                        <div class="wud-detail">
                            <span class="wud-label">Customer Code</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->customer_code ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">Customer Name</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->name ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">Email</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->email ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">Phone</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->phone ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">Address</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->address ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">City</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->city ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">State</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->state ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">Pincode</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->pincode ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">GST Number</span>
                            <span class="wud-value">
                                {{ $linkedCustomer->gst_number ?: '—' }}
                            </span>
                        </div>

                        <div class="wud-detail">
                            <span class="wud-label">Customer Status</span>
                            <span class="wud-value">
                                @if($linkedCustomer->is_active)
                                    <span class="wud-status wud-active">Active</span>
                                @else
                                    <span class="wud-status wud-inactive">Inactive</span>
                                @endif
                            </span>
                        </div>

                    @else

                        <div class="wud-empty">
                            <i class="bi bi-info-circle me-1"></i>
                            No customer master record is linked to this website account.
                            The website account is still registered and assigned to this branch.
                        </div>

                    @endif

                </div>
            </div>
        </div>

    </div>
</div>
@endsection