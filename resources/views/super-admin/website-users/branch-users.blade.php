@extends('layouts.super-admin.app')

@section('title', 'Branch Website Users')
@section('page-heading', 'Branch Website Users')

@section('content')
<style>
.bwu {
    --dark: #4A2616;
    --mid: #79513b;
    --cream: #f9efe3;
    --border: #ead8c8;
    --muted: #8d7468;
    color: #5a3427;
    font-family: 'DM Sans', sans-serif;
}
.bwu-hero {
    padding: 25px 29px;
    margin-bottom: 20px;
    border-radius: 18px;
    color: #fffaf4;
    background: linear-gradient(120deg, #3a1d10, #4A2616 50%, #79513b);
    box-shadow: 0 10px 25px rgba(74,38,22,.16);
}
.bwu-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 15px;
    color: #f2ddcd;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}
.bwu-back:hover { color: #fff; }
.bwu-hero h2 {
    margin: 0 0 7px;
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
}
.bwu-hero p {
    margin: 0;
    color: #f2ddcd;
    font-size: 13px;
}
.bwu-info {
    display: flex;
    flex-wrap: wrap;
    gap: 9px 22px;
    margin-top: 17px;
}
.bwu-info span {
    font-size: 12px;
    color: #fff2e7;
}
.bwu-info strong { color: #fff; }
.bwu-stat {
    height: 100%;
    padding: 19px 21px;
    display: flex;
    align-items: center;
    gap: 15px;
    border: 1px solid var(--border);
    border-radius: 15px;
    background: #fffaf4;
}
.bwu-stat-icon {
    width: 49px;
    height: 49px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 13px;
    background: #f3e5d6;
    color: var(--dark);
    font-size: 21px;
}
.bwu-stat-label {
    color: var(--muted);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.bwu-stat-value {
    margin-top: 3px;
    color: var(--dark);
    font-family: 'DM Serif Display', serif;
    font-size: 27px;
}
.bwu-panel {
    margin-top: 21px;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 17px;
    background: #fffaf4;
    box-shadow: 0 5px 18px rgba(74,38,22,.05);
}
.bwu-panel-head {
    padding: 19px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 13px;
    border-bottom: 1px solid var(--border);
}
.bwu-panel-head h4 {
    margin: 0;
    color: var(--dark);
    font-family: 'DM Serif Display', serif;
    font-size: 20px;
}
.bwu-panel-head p {
    margin: 4px 0 0;
    color: var(--muted);
    font-size: 12px;
}
.bwu-search {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.bwu-search input {
    width: 270px;
    padding: 9px 12px;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: #fff;
    color: #5a3427;
    font-size: 13px;
    outline: none;
}
.bwu-search input:focus {
    border-color: var(--mid);
    box-shadow: 0 0 0 3px rgba(121,81,59,.12);
}
.bwu-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 14px;
    border: 0;
    border-radius: 9px;
    background: var(--dark);
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}
.bwu-btn:hover { background: var(--mid); color: #fff; }
.bwu-btn-light {
    border: 1px solid var(--border);
    background: #fff;
    color: var(--dark);
}
.bwu-btn-light:hover { background: var(--cream); color: var(--dark); }
.bwu-table-wrap { overflow-x: auto; }
.bwu-table {
    width: 100%;
    min-width: 950px;
    margin: 0;
    border-collapse: collapse;
}
.bwu-table thead th {
    padding: 14px 16px;
    background: var(--cream);
    color: #725344;
    border-bottom: 1px solid var(--border);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .55px;
    text-transform: uppercase;
    white-space: nowrap;
}
.bwu-table tbody td {
    padding: 14px 16px;
    border-bottom: 1px solid #f0e5da;
    color: #5a3427;
    font-size: 12.5px;
    vertical-align: middle;
}
.bwu-table tbody tr:last-child td { border-bottom: 0; }
.bwu-table tbody tr:hover { background: #fdf5ec; }
.bwu-customer {
    display: flex;
    align-items: center;
    gap: 10px;
}
.bwu-avatar {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 11px;
    background: #f0e2d5;
    color: var(--dark);
    font-size: 14px;
    font-weight: 800;
}
.bwu-name {
    color: var(--dark);
    font-size: 13px;
    font-weight: 800;
}
.bwu-email {
    margin-top: 3px;
    color: var(--muted);
    font-size: 11px;
}
.bwu-status {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}
.bwu-active { background: #e5f4e9; color: #267342; }
.bwu-inactive { background: #fbe9e7; color: #a43c31; }
.bwu-unlinked { background: #f3eee8; color: #806c5e; }
.bwu-empty {
    padding: 42px 20px !important;
    text-align: center;
    color: var(--muted) !important;
}
.bwu-empty i {
    display: block;
    margin-bottom: 10px;
    color: #c5a991;
    font-size: 30px;
}
.bwu-pagination {
    padding: 15px 20px;
    border-top: 1px solid var(--border);
}
.bwu-pagination nav p { margin: 0; }
@media(max-width: 767px) {
    .bwu-hero { padding: 22px 19px; }
    .bwu-panel-head { align-items: stretch; }
    .bwu-search input { width: 100%; }
    .bwu-search { width: 100%; }
}
</style>

<div class="bwu">

    <div class="bwu-hero">
        <a href="{{ route('super-admin.website-users.index') }}" class="bwu-back">
            <i class="bi bi-arrow-left"></i> Back to All Branches
        </a>

        <h2>{{ $branch->branch_name }}</h2>
        <p>Registered website customers assigned to this branch.</p>

        <div class="bwu-info">
            <span><strong>Branch Code:</strong> {{ $branch->branch_code }}</span>
            <span><strong>Status:</strong> Active</span>
            <span><strong>Registered Users:</strong> {{ number_format($totalUsers) }}</span>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="bwu-stat">
                <div class="bwu-stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="bwu-stat-label">Total Registered Users</div>
                    <div class="bwu-stat-value">{{ number_format($totalUsers) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="bwu-panel">

        <div class="bwu-panel-head">
            <div>
                <h4>Website Customer List</h4>
                <p>All website accounts permanently assigned to {{ $branch->branch_name }}.</p>
            </div>

            <form method="GET"
                  action="{{ route('super-admin.website-users.branch', $branch->id) }}"
                  class="bwu-search">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name, email or mobile..."
                >

                <button type="submit" class="bwu-btn">
                    <i class="bi bi-search"></i> Search
                </button>

                @if(request('search'))
                    <a href="{{ route('super-admin.website-users.branch', $branch->id) }}"
                       class="bwu-btn bwu-btn-light"
                       title="Clear search">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>
        </div>

        <div class="bwu-table-wrap">
            <table class="bwu-table">
                <thead>
                    <tr>
                        <th style="width:60px;">#</th>
                        <th>Customer</th>
                        <th>Mobile</th>
                        <th>Registration Date</th>
                        <th>Account Status</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $user)
                        @php
                            $linkedCustomer = $user->customers->first();
                        @endphp

                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>

                            <td>
                                <div class="bwu-customer">
                                    <div class="bwu-avatar">
                                        {{ strtoupper(substr($user->name ?: 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="bwu-name">{{ $user->name }}</div>
                                        <div class="bwu-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $user->phone ?: '—' }}</td>

                            <td>
                                {{ $user->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                @if(!$linkedCustomer)
                                    <span class="bwu-status bwu-unlinked">Not Linked</span>
                                @elseif($linkedCustomer->is_active)
                                    <span class="bwu-status bwu-active">Active</span>
                                @else
                                    <span class="bwu-status bwu-inactive">Inactive</span>
                                @endif
                            </td>

                            <td style="text-align:center;">
                                <a href="{{ route('super-admin.website-users.show', [
                                    'branch' => $branch->id,
                                    'customer' => $user->id
                                ]) }}" class="bwu-btn">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="bwu-empty">
                                <i class="bi bi-people"></i>
                                <strong>No website users found.</strong>
                                <div>
                                    @if(request('search'))
                                        Try another customer name, email or mobile number.
                                    @else
                                        This branch does not have any registered website users yet.
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="bwu-pagination">
                {{ $users->links() }}
            </div>
        @endif

    </div>
</div>
@endsection