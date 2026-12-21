
@extends('layouts.admin.app')

@section('title', 'Activity Log')
@section('page-heading', 'Activity Log')

@section('content')

<div class="activity-page">

    {{-- HERO SECTION --}}
    <section class="activity-hero">
        <div class="hero-content">

            <div class="hero-breadcrumb">
                <i class="bi bi-grid"></i>
                <span>ADMINISTRATION</span>
                <i class="bi bi-chevron-right"></i>
                <span>SETTINGS</span>
                <i class="bi bi-chevron-right"></i>
                <span>ACTIVITY LOG</span>
            </div>

            <div class="hero-eyebrow">
                <span class="eyebrow-line"></span>
                BRANCH AUDIT MANAGEMENT
            </div>

            <h2>Activity Log</h2>

            <p>
                Track staff activities, monitor important operations and
                review changes performed within your bakery branch.
            </p>

            <div class="hero-tags">
                <span><i class="bi bi-clock-history"></i> Activity History</span>
                <span><i class="bi bi-shield-check"></i> Secure Audit Records</span>
                <span><i class="bi bi-eye"></i> Read Only</span>
            </div>

        </div>

        <div class="hero-visual">
            <div class="hero-icon-circle">
                <i class="bi bi-journal-check"></i>
            </div>
            <div class="hero-decoration decoration-one"></div>
            <div class="hero-decoration decoration-two"></div>
        </div>
    </section>

    {{-- BRANCH SUMMARY --}}
    <section class="branch-summary">

        <div class="branch-summary-left">
            <div class="branch-icon">
                <i class="bi bi-shop"></i>
            </div>

            <div class="branch-information">
                <span class="section-eyebrow">CURRENT BRANCH</span>
                <h4>{{ $branch->branch_name }}</h4>
                <p>{{ $company->company_name }}</p>
            </div>
        </div>

        <div class="branch-summary-right">
            <div class="summary-stat-icon">
                <i class="bi bi-journal-text"></i>
            </div>

            <div>
                <strong>{{ $activities->total() }}</strong>
                <span>Matching Activities</span>
            </div>
        </div>

    </section>

    {{-- FILTER SECTION --}}
    <section class="activity-card">

        <div class="section-heading">
            <div class="heading-left">
                <div class="heading-icon">
                    <i class="bi bi-sliders"></i>
                </div>

                <div>
                    <span class="section-eyebrow">SEARCH & FILTER</span>
                    <h4>Find Activity Records</h4>
                    <p>Use the filters to find specific staff activities.</p>
                </div>
            </div>

            <span class="filter-indicator">
                <i class="bi bi-funnel"></i>
                Advanced Filters
            </span>
        </div>

        <form method="GET" action="{{ route('admin.settings.activity-logs') }}">

            <div class="filter-grid">

                <div class="filter-field">
                    <label for="date_from">
                        <i class="bi bi-calendar-event"></i>
                        From Date
                    </label>

                    <input
                        type="date"
                        id="date_from"
                        name="date_from"
                        value="{{ $filters['date_from'] ?? '' }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="date_to">
                        <i class="bi bi-calendar-check"></i>
                        To Date
                    </label>

                    <input
                        type="date"
                        id="date_to"
                        name="date_to"
                        value="{{ $filters['date_to'] ?? '' }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="user_id">
                        <i class="bi bi-person"></i>
                        Staff Member
                    </label>

                    <select id="user_id" name="user_id">
                        <option value="">All Staff</option>

                        @foreach($users as $staff)
                            <option
                                value="{{ $staff->id }}"
                                @selected(($filters['user_id'] ?? '') == $staff->id)
                            >
                                {{ $staff->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="role_id">
                        <i class="bi bi-person-badge"></i>
                        Role
                    </label>

                    <select id="role_id" name="role_id">
                        <option value="">All Roles</option>

                        @foreach($roles as $role)
                            <option
                                value="{{ $role->id }}"
                                @selected(($filters['role_id'] ?? '') == $role->id)
                            >
                                {{ $role->role_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="module">
                        <i class="bi bi-grid"></i>
                        Module
                    </label>

                    <select id="module" name="module">
                        <option value="">All Modules</option>

                        @foreach($modules as $module)
                            <option
                                value="{{ $module }}"
                                @selected(($filters['module'] ?? '') === $module)
                            >
                                {{ $module }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="action">
                        <i class="bi bi-lightning"></i>
                        Action
                    </label>

                    <select id="action" name="action">
                        <option value="">All Actions</option>

                        @foreach($actions as $action)
                            <option
                                value="{{ $action }}"
                                @selected(($filters['action'] ?? '') === $action)
                            >
                                {{ ucwords(str_replace('_', ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field filter-search">
                    <label for="search">
                        <i class="bi bi-search"></i>
                        Keyword Search
                    </label>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        placeholder="Search description, module or action..."
                        value="{{ $filters['search'] ?? '' }}"
                    >
                </div>

            </div>

            <div class="filter-footer">

                <span class="filter-hint">
                    <i class="bi bi-info-circle"></i>
                    Select one or more filters to narrow your results.
                </span>

                <div class="filter-buttons">
                    <a
                        href="{{ route('admin.settings.activity-logs') }}"
                        class="clear-button"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>

                    <button type="submit" class="apply-button">
                        <i class="bi bi-search"></i>
                        Search Activities
                    </button>
                </div>

            </div>

        </form>
    </section>

    {{-- ACTIVITY TABLE --}}
    <section class="activity-card table-card">

        <div class="section-heading table-section-heading">

            <div class="heading-left">
                <div class="heading-icon">
                    <i class="bi bi-list-check"></i>
                </div>

                <div>
                    <span class="section-eyebrow">BRANCH AUDIT HISTORY</span>
                    <h4>Recorded Activities</h4>
                    <p>Review the latest recorded staff activities.</p>
                </div>
            </div>

            <div class="table-status">
                <span class="status-dot"></span>
                Audit Records
            </div>

        </div>

        <div class="table-topline">
            <span>
                Showing
                <strong>{{ $activities->firstItem() ?? 0 }}</strong>
                –
                <strong>{{ $activities->lastItem() ?? 0 }}</strong>
                of
                <strong>{{ $activities->total() }}</strong>
                activities
            </span>

            <span class="readonly-label">
                <i class="bi bi-lock-fill"></i>
                View Only
            </span>
        </div>

        <div class="table-responsive activity-table-wrap">

            <table class="activity-table">

                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Staff Member</th>
                        <th>Role</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th class="text-center">Details</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($activities as $activity)

                        <tr>

                            {{-- DATE --}}
                            <td>
                                <div class="date-cell">
                                    <div class="date-icon">
                                        <i class="bi bi-calendar3"></i>
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $activity->created_at?->format('d M Y') ?? '—' }}
                                        </strong>

                                        <small>
                                            {{ $activity->created_at?->format('h:i A') ?? '—' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            {{-- STAFF --}}
                            <td>
                                <div class="staff-cell">

                                    <span class="staff-avatar">
                                        {{ strtoupper(substr($activity->user?->name ?? 'U', 0, 1)) }}
                                    </span>

                                    <div class="staff-information">
                                        <strong>
                                            {{ $activity->user?->name ?? 'Unknown User' }}
                                        </strong>
                                        <small>Staff Account</small>
                                    </div>

                                </div>
                            </td>

                            {{-- ROLE --}}
                            <td>
                                <span class="role-badge">
                                    {{ $activity->user?->role?->role_name ?? '—' }}
                                </span>
                            </td>

                            {{-- MODULE --}}
                            <td>
                                <span class="module-badge">
                                    <i class="bi bi-grid"></i>
                                    {{ $activity->module ?? '—' }}
                                </span>
                            </td>

                            {{-- ACTION --}}
                            <td>
                                <span class="action-badge">
                                    {{ ucwords(str_replace('_', ' ', $activity->action ?? '—')) }}
                                </span>
                            </td>

                            {{-- DESCRIPTION --}}
                            <td>
                                <div class="description-cell">
                                    {{ $activity->description ?? 'No description available.' }}
                                </div>
                            </td>

                            {{-- VIEW --}}
                            <td class="text-center">
                                <a
                                    href="{{ route('admin.settings.activity-logs.show', $activity->id) }}"
                                    class="view-button"
                                    title="View Activity Details"
                                >
                                    <i class="bi bi-eye"></i>
                                    <span>View</span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">

                                <div class="empty-state">

                                    <div class="empty-icon">
                                        <i class="bi bi-journal-x"></i>
                                    </div>

                                    <h5>No Activities Found</h5>

                                    <p>
                                        No activity records match your selected filters.
                                        Try adjusting your search or resetting the filters.
                                    </p>

                                    <a href="{{ route('admin.settings.activity-logs') }}">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        Clear All Filters
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($activities->hasPages())

            <div class="pagination-footer">
                {{ $activities->links() }}
            </div>

        @endif

    </section>

    {{-- FOOTER NOTE --}}
    <div class="activity-footer-note">
        <i class="bi bi-shield-lock-fill"></i>

        <span>
            Activity records are maintained for audit and monitoring purposes.
            Editing and deletion of audit records are not available on this page.
        </span>
    </div>

</div>

@endsection

@push('styles')
<style>
.activity-page {
    --brown: #4A2616;
    --brown-light: #75452c;
    --cream: #f9efe3;
    --border: #eadbca;
    --muted: #806e60;
    --text: #35251d;

    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}

/* HERO */
.activity-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    min-height: 230px;
    padding: 32px 38px;
    margin-bottom: 22px;
    border-radius: 18px;
    background: linear-gradient(115deg, #3d1e11 0%, #4A2616 52%, #805035 100%);
    box-shadow: 0 8px 24px rgba(74, 38, 22, .13);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 760px;
}

.hero-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
    color: #e4c9b0;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.hero-breadcrumb i {
    font-size: 11px;
}

.hero-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #e6c7a8;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.eyebrow-line {
    width: 23px;
    height: 2px;
    border-radius: 5px;
    background: #d9aa7e;
}

.activity-hero h2 {
    margin: 10px 0 8px;
    color: #fff8f0;
    font-family: 'DM Serif Display', serif;
    font-size: 34px;
    letter-spacing: .2px;
}

.activity-hero p {
    max-width: 620px;
    margin: 0;
    color: #e9d7c8;
    font-size: 13px;
    line-height: 1.8;
}

.hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 20px;
}

.hero-tags span {
    padding: 8px 12px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 30px;
    background: rgba(255,255,255,.07);
    color: #fff5eb;
    font-size: 10px;
    font-weight: 600;
}

.hero-tags i {
    margin-right: 5px;
    color: #e4bd99;
}

.hero-visual {
    position: relative;
    display: grid;
    flex-shrink: 0;
    place-items: center;
    width: 175px;
    height: 175px;
    margin-right: 25px;
}

.hero-icon-circle {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    width: 112px;
    height: 112px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.11);
    color: #f3ddc6;
    font-size: 53px;
    box-shadow: 0 12px 35px rgba(0,0,0,.12);
}

.hero-decoration {
    position: absolute;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
}

.decoration-one {
    width: 155px;
    height: 155px;
}

.decoration-two {
    width: 185px;
    height: 185px;
}

/* BRANCH SUMMARY */
.branch-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 20px 24px;
    margin-bottom: 22px;
    border: 1px solid var(--border);
    border-radius: 14px;
    background: #fffdfa;
    box-shadow: 0 4px 16px rgba(74,38,22,.035);
}

.branch-summary-left,
.branch-summary-right {
    display: flex;
    align-items: center;
    gap: 14px;
}

.branch-icon,
.heading-icon,
.summary-stat-icon {
    display: grid;
    flex-shrink: 0;
    place-items: center;
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: var(--cream);
    color: var(--brown);
    font-size: 21px;
}

.section-eyebrow {
    display: block;
    color: #a0785b;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.branch-information h4 {
    margin: 5px 0 3px;
    color: var(--brown);
    font-size: 16px;
    font-weight: 800;
}

.branch-information p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
}

.branch-summary-right {
    padding-left: 24px;
    border-left: 1px solid #eee3d8;
}

.summary-stat-icon {
    width: 41px;
    height: 41px;
    font-size: 18px;
}

.branch-summary-right strong {
    display: block;
    color: var(--brown);
    font-size: 23px;
    line-height: 1.1;
}

.branch-summary-right span {
    color: var(--muted);
    font-size: 10px;
}

/* CARDS */
.activity-card {
    padding: 25px;
    margin-bottom: 22px;
    border: 1px solid var(--border);
    border-radius: 15px;
    background: #fffdfa;
    box-shadow: 0 5px 20px rgba(74,38,22,.04);
}

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 24px;
}

.heading-left {
    display: flex;
    align-items: center;
    gap: 13px;
}

.heading-icon {
    width: 44px;
    height: 44px;
    font-size: 19px;
}

.section-heading h4 {
    margin: 5px 0 4px;
    color: var(--brown);
    font-size: 17px;
    font-weight: 800;
}

.section-heading p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
}

.filter-indicator,
.table-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border: 1px solid #eee1d4;
    border-radius: 30px;
    background: #fbf6f0;
    color: #76553d;
    font-size: 10px;
    font-weight: 700;
}

/* FILTERS */
.filter-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 19px 17px;
}

.filter-field {
    min-width: 0;
}

.filter-field label {
    display: block;
    margin-bottom: 8px;
    color: #594537;
    font-size: 11px;
    font-weight: 700;
}

.filter-field label i {
    margin-right: 5px;
    color: #987153;
}

.filter-field input,
.filter-field select {
    width: 100%;
    min-height: 43px;
    padding: 10px 12px;
    border: 1px solid #e6d9cd;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #49372b;
    font-family: inherit;
    font-size: 11px;
    transition: .2s ease;
}

.filter-field input:focus,
.filter-field select:focus {
    border-color: #9b7254;
    box-shadow: 0 0 0 3px rgba(155,114,84,.11);
}

.filter-search {
    grid-column: span 2;
}

.filter-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding-top: 20px;
    margin-top: 22px;
    border-top: 1px solid #f0e7de;
}

.filter-hint {
    color: #948174;
    font-size: 10px;
}

.filter-hint i {
    margin-right: 5px;
}

.filter-buttons {
    display: flex;
    gap: 9px;
}

.clear-button,
.apply-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 40px;
    padding: 10px 16px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.clear-button {
    border: 1px solid #e6d9cd;
    background: #fff;
    color: #684b38;
}

.apply-button {
    border: 1px solid var(--brown);
    background: var(--brown);
    color: #fff;
}

.clear-button:hover {
    background: var(--cream);
    color: var(--brown);
}

.apply-button:hover {
    border-color: #75452c;
    background: #75452c;
    color: #fff;
}

/* TABLE */
.table-card {
    padding-bottom: 18px;
}

.table-section-heading {
    margin-bottom: 19px;
}

.table-status {
    margin-left: auto;
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #8d9b65;
}

.table-topline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 15px;
    margin-bottom: 12px;
    border: 1px solid #eee4d9;
    border-radius: 8px;
    background: #fcf8f3;
    color: #8b7768;
    font-size: 10px;
}

.table-topline strong {
    color: var(--brown);
}

.readonly-label {
    color: #75563f;
    font-weight: 700;
}

.readonly-label i {
    margin-right: 4px;
}

.activity-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.activity-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.activity-table thead th {
    padding: 14px 12px;
    border-top: 1px solid #eee4d9;
    border-bottom: 1px solid #e9ded2;
    background: #f8f1e9;
    color: #765b47;
    text-align: left;
    white-space: nowrap;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .7px;
    text-transform: uppercase;
}

.activity-table thead th:first-child {
    border-radius: 8px 0 0 0;
}

.activity-table thead th:last-child {
    border-radius: 0 8px 0 0;
}

.activity-table tbody td {
    padding: 15px 12px;
    border-bottom: 1px solid #f0e8df;
    color: #514136;
    vertical-align: middle;
    font-size: 11px;
}

.activity-table tbody tr {
    transition: background .15s ease;
}

.activity-table tbody tr:hover {
    background: #fdf9f4;
}

.activity-table tbody tr:last-child td {
    border-bottom: 0;
}

/* DATE */
.date-cell {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 125px;
}

.date-icon {
    display: grid;
    flex-shrink: 0;
    place-items: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #f7eee4;
    color: #80563b;
    font-size: 14px;
}

.date-cell strong,
.date-cell small {
    display: block;
    white-space: nowrap;
}

.date-cell strong {
    color: #483326;
    font-size: 10px;
}

.date-cell small {
    margin-top: 4px;
    color: #968477;
    font-size: 9px;
}

/* STAFF */
.staff-cell {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 140px;
}

.staff-avatar {
    display: grid;
    flex-shrink: 0;
    place-items: center;
    width: 32px;
    height: 32px;
    border: 1px solid #eadbca;
    border-radius: 50%;
    background: #f8ecdf;
    color: var(--brown);
    font-size: 12px;
    font-weight: 800;
}

.staff-information strong,
.staff-information small {
    display: block;
}

.staff-information strong {
    color: #49362a;
    font-size: 10px;
}

.staff-information small {
    margin-top: 3px;
    color: #a08e7f;
    font-size: 9px;
}

/* BADGES */
.role-badge,
.module-badge,
.action-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border: 1px solid #eee1d4;
    border-radius: 6px;
    background: #f8f1e9;
    color: #684a36;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.module-badge {
    background: #f4eee8;
    color: #765239;
}

.action-badge {
    border-color: #e9ddcf;
    background: #fff9f1;
    color: #815b3c;
}

.description-cell {
    min-width: 210px;
    max-width: 350px;
    color: #766557;
    font-size: 10px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

/* VIEW BUTTON */
.view-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 72px;
    padding: 8px 11px;
    border: 1px solid #d9c3ad;
    border-radius: 7px;
    background: #fffaf4;
    color: #68432a;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s ease;
}

.view-button:hover {
    border-color: var(--brown);
    background: var(--brown);
    color: #fff;
    box-shadow: 0 3px 9px rgba(74,38,22,.13);
    transform: translateY(-1px);
}

/* EMPTY STATE */
.empty-state {
    padding: 48px 20px;
    text-align: center;
}

.empty-icon {
    display: grid;
    place-items: center;
    width: 65px;
    height: 65px;
    margin: 0 auto 14px;
    border-radius: 18px;
    background: var(--cream);
    color: #8d6c50;
    font-size: 28px;
}

.empty-state h5 {
    margin: 0 0 7px;
    color: var(--brown);
    font-size: 16px;
    font-weight: 800;
}

.empty-state p {
    max-width: 440px;
    margin: 0 auto 15px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.7;
}

.empty-state a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #75472d;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
}

/* PAGINATION */
.pagination-footer {
    display: flex;
    justify-content: flex-end;
    padding-top: 18px;
    margin-top: 10px;
    border-top: 1px solid #f0e7de;
}

.pagination-footer nav p {
    margin-bottom: 0;
    color: var(--muted);
    font-size: 10px;
}

/* FOOTER */
.activity-footer-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #eee1d4;
    border-radius: 9px;
    background: #fbf6f0;
    color: #806e60;
    font-size: 10px;
    line-height: 1.7;
}

.activity-footer-note i {
    flex-shrink: 0;
    color: #8b6549;
    font-size: 14px;
}

/* RESPONSIVE */
@media (max-width: 1000px) {
    .filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-search {
        grid-column: span 2;
    }

    .hero-visual {
        margin-right: 0;
    }
}

@media (max-width: 650px) {
    .activity-hero {
        min-height: auto;
        padding: 24px 20px;
    }

    .activity-hero h2 {
        font-size: 28px;
    }

    .activity-hero p {
        font-size: 12px;
    }

    .hero-visual {
        display: none;
    }

    .branch-summary {
        align-items: flex-start;
        flex-direction: column;
        padding: 18px;
    }

    .branch-summary-right {
        width: 100%;
        padding: 13px 0 0;
        border-top: 1px solid #eee3d8;
        border-left: 0;
    }

    .activity-card {
        padding: 17px;
    }

    .section-heading {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .filter-indicator,
    .table-status {
        margin-left: 57px;
    }

    .filter-grid {
        grid-template-columns: 1fr;
    }

    .filter-search {
        grid-column: span 1;
    }

    .filter-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .filter-buttons {
        width: 100%;
    }

    .filter-buttons > * {
        flex: 1;
    }

    .table-topline {
        align-items: flex-start;
        flex-direction: column;
    }

    .activity-table {
        min-width: 1000px;
    }

    .pagination-footer {
        justify-content: center;
    }
}
</style>
@endpush
