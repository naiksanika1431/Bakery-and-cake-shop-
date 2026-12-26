@extends('layouts.super-admin.app')

@section('title', 'Website Users')
@section('page-heading', 'Website Users')

@section('content')
<style>
.wu-page {
    --dark: #4A2616;
    --mid: #79513b;
    --cream: #f9efe3;
    --border: #ead8c8;
    --muted: #8d7468;
    color: #5a3427;
    font-family: 'DM Sans', sans-serif;
}
.wu-hero {
    position: relative;
    overflow: hidden;
    padding: 28px 32px;
    margin-bottom: 22px;
    border-radius: 18px;
    color: #fffaf4;
    background: linear-gradient(120deg, #3a1d10, #4A2616 50%, #79513b);
    box-shadow: 0 10px 28px rgba(74,38,22,.18);
}
.wu-hero::after {
    content: "";
    position: absolute;
    width: 190px;
    height: 190px;
    right: -45px;
    top: -85px;
    border-radius: 50%;
    background: rgba(255,255,255,.07);
}
.wu-hero h2 {
    position: relative;
    z-index: 1;
    font-family: 'DM Serif Display', serif;
    font-size: 28px;
    margin: 0 0 6px;
}
.wu-hero p {
    position: relative;
    z-index: 1;
    margin: 0;
    color: #f2ddcd;
    font-size: 13px;
}
.wu-stat {
    height: 100%;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 21px;
    border: 1px solid var(--border);
    border-radius: 16px;
    background: #fffaf4;
    box-shadow: 0 4px 15px rgba(74,38,22,.05);
}
.wu-stat-icon {
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 22px;
    background: #f3e5d6;
    color: var(--dark);
}
.wu-stat-icon.users {
    background: #e8eee8;
    color: #386346;
}
.wu-stat-label {
    color: var(--muted);
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.wu-stat-value {
    color: var(--dark);
    font-family: 'DM Serif Display', serif;
    font-size: 29px;
    line-height: 1.2;
    margin-top: 3px;
}
.wu-panel {
    margin-top: 22px;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 17px;
    background: #fffaf4;
    box-shadow: 0 5px 18px rgba(74,38,22,.05);
}
.wu-panel-head {
    padding: 20px 23px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    border-bottom: 1px solid var(--border);
}
.wu-panel-head h4 {
    margin: 0;
    color: var(--dark);
    font-family: 'DM Serif Display', serif;
    font-size: 21px;
}
.wu-panel-head p {
    margin: 4px 0 0;
    color: var(--muted);
    font-size: 12px;
}
.wu-search {
    display: flex;
    gap: 8px;
}
.wu-search input {
    width: 260px;
    padding: 10px 13px;
    border: 1px solid var(--border);
    border-radius: 9px;
    outline: none;
    background: #fff;
    color: #5a3427;
    font-size: 13px;
}
.wu-search input:focus {
    border-color: var(--mid);
    box-shadow: 0 0 0 3px rgba(121,81,59,.12);
}
.wu-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 15px;
    border: 0;
    border-radius: 9px;
    background: var(--dark);
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}
.wu-btn:hover {
    background: var(--mid);
    color: #fff;
}
.wu-btn-light {
    border: 1px solid var(--border);
    background: #fff;
    color: var(--dark);
}
.wu-btn-light:hover {
    background: var(--cream);
    color: var(--dark);
}
.wu-table-wrap {
    overflow-x: auto;
}
.wu-table {
    width: 100%;
    min-width: 760px;
    margin: 0;
    border-collapse: collapse;
}
.wu-table thead th {
    padding: 14px 18px;
    background: var(--cream);
    color: #725344;
    border-bottom: 1px solid var(--border);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: .6px;
    text-transform: uppercase;
    white-space: nowrap;
}
.wu-table tbody td {
    padding: 16px 18px;
    border-bottom: 1px solid #f0e5da;
    color: #5a3427;
    font-size: 13px;
    vertical-align: middle;
}
.wu-table tbody tr:last-child td {
    border-bottom: 0;
}
.wu-table tbody tr:hover {
    background: #fdf5ec;
}
.wu-branch-name {
    color: var(--dark);
    font-size: 13.5px;
    font-weight: 800;
    text-decoration: none;
}
.wu-branch-name:hover {
    color: var(--mid);
    text-decoration: underline;
}
.wu-code {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 7px;
    background: #f3e5d6;
    color: #70452f;
    font-family: monospace;
    font-size: 11px;
    font-weight: 700;
}
.wu-count {
    color: var(--dark);
    font-weight: 800;
    font-size: 15px;
}
.wu-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border-radius: 20px;
    background: #e7f4e9;
    color: #267342;
    font-size: 11px;
    font-weight: 800;
}
.wu-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}
.wu-empty {
    padding: 42px 20px !important;
    text-align: center;
    color: var(--muted) !important;
}
.wu-empty i {
    display: block;
    margin-bottom: 10px;
    font-size: 30px;
    color: #c5a991;
}
@media(max-width: 767px) {
    .wu-hero { padding: 23px 20px; }
    .wu-panel-head { align-items: stretch; }
    .wu-search { width: 100%; }
    .wu-search input { width: 100%; min-width: 0; }
}
</style>

<div class="wu-page">

    <div class="wu-hero">
        <h2>Website Users</h2>
        <p>Manage and view registered website customers branch by branch.</p>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <div class="wu-stat">
                <div class="wu-stat-icon">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <div class="wu-stat-label">Total Active Branches</div>
                    <div class="wu-stat-value">{{ number_format($totalBranches) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="wu-stat">
                <div class="wu-stat-icon users">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="wu-stat-label">Total Website Users</div>
                    <div class="wu-stat-value">{{ number_format($totalWebsiteUsers) }}</div>
                </div>
            </div>
        </div>

    </div>

    <div class="wu-panel">

        <div class="wu-panel-head">
            <div>
                <h4>Branch-wise Website Users</h4>
                <p>Select a branch to view its registered website customers.</p>
            </div>

            <form action="{{ route('super-admin.website-users.index') }}"
                  method="GET"
                  class="wu-search">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search branch name or code..."
                >

                <button type="submit" class="wu-btn">
                    <i class="bi bi-search"></i> Search
                </button>

                @if(request('search'))
                    <a href="{{ route('super-admin.website-users.index') }}"
                       class="wu-btn wu-btn-light"
                       title="Clear search">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>
        </div>

        <div class="wu-table-wrap">
            <table class="wu-table">
                <thead>
                    <tr>
                        <th style="width:65px;">#</th>
                        <th>Branch Name</th>
                        <th>Branch Code</th>
                        <th>Website Users</th>
                        <th>Status</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branches as $index => $branch)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <a href="{{ route('super-admin.website-users.branch', $branch->id) }}"
                                   class="wu-branch-name">
                                    {{ $branch->branch_name }}
                                </a>
                            </td>

                            <td>
                                <span class="wu-code">{{ $branch->branch_code }}</span>
                            </td>

                            <td>
                                <span class="wu-count">
                                    {{ number_format($branch->website_users_count) }}
                                </span>
                            </td>

                            <td>
                                <span class="wu-status">Active</span>
                            </td>

                            <td style="text-align:center;">
                                <a href="{{ route('super-admin.website-users.branch', $branch->id) }}"
                                   class="wu-btn">
                                    <i class="bi bi-eye"></i> View Users
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="wu-empty">
                                <i class="bi bi-shop"></i>
                                <strong>No branches found.</strong>
                                <div>
                                    @if(request('search'))
                                        Try another branch name or code.
                                    @else
                                        No active branches are available.
                                    @endif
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