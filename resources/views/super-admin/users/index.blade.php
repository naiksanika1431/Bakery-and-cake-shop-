@extends('layouts.super-admin.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')
<style>
:root {
    --brand-dark: #4A2616;
    --brand-mid: #79513b;
    --brand-light: #f6ebdd;
    --brand-border: #ead8c8;
    --brand-bg: #fffaf4;
    --brand-muted: #8d7468;
    --brand-text: #5a3427;
}
.super-user-page { color: var(--brand-text); font-family: 'DM Sans', sans-serif; }

/* Hero */
.super-user-page .page-hero {
    position: relative; overflow: hidden;
    background: linear-gradient(120deg, #3a1d10, var(--brand-dark) 45%, var(--brand-mid));
    color: #fffaf4; border-radius: 20px; padding: 28px 32px; margin-bottom: 24px;
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    box-shadow: 0 12px 28px rgba(74, 38, 22, .22);
}
.super-user-page .page-hero::before,
.super-user-page .page-hero::after {
    content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.07);
}
.super-user-page .page-hero::before { width: 220px; height: 220px; right: -60px; top: -90px; }
.super-user-page .page-hero::after { width: 140px; height: 140px; right: 140px; bottom: -80px; }
.super-user-page .page-hero > * { position: relative; z-index: 1; }
.super-user-page .page-hero h2 { font-family: 'DM Serif Display', serif; margin: 0 0 6px; font-size: 28px; }
.super-user-page .page-hero p { margin: 0; color: #f6dfce; font-size: 14px; }
.super-user-page .btn-create {
    background: #fffaf4; color: var(--brand-dark); border: 0; border-radius: 10px;
    padding: 12px 20px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center;
    gap: 6px; transition: all .2s ease; box-shadow: 0 4px 12px rgba(0,0,0,.15);
}
.super-user-page .btn-create:hover { background: #f6dfce; color: var(--brand-dark); transform: translateY(-2px); }

/* Summary cards */
.super-user-page .summary-card {
    background: var(--brand-bg); border: 1px solid var(--brand-border); border-radius: 16px;
    padding: 20px 22px; height: 100%; display: flex; align-items: center; gap: 16px;
    transition: transform .2s ease, box-shadow .2s ease;
}
.super-user-page .summary-card:hover { transform: translateY(-3px); box-shadow: 0 10px 22px rgba(74,38,22,.1); }
.super-user-page .summary-icon {
    width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center;
    justify-content: center; font-size: 22px; flex-shrink: 0;
}
.super-user-page .icon-total { background: #f3e5d6; color: #70452f; }
.super-user-page .icon-page { background: #e5f0f5; color: #24566d; }
.super-user-page .icon-pending { background: #fdecc8; color: #9a6400; }
.super-user-page .summary-label { color: var(--brand-muted); font-size: 13px; font-weight: 600; }
.super-user-page .summary-value { color: var(--brand-dark); font-family: 'DM Serif Display', serif; font-size: 30px; line-height: 1.1; margin-top: 2px; }

/* Panel */
.super-user-page .table-panel {
    background: var(--brand-bg); border: 1px solid var(--brand-border); border-radius: 18px;
    overflow: hidden; box-shadow: 0 6px 20px rgba(74,38,22,.06);
}
.super-user-page .panel-heading {
    padding: 20px 24px; border-bottom: 1px solid var(--brand-border);
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
}
.super-user-page .panel-heading h3 { font-family: 'DM Serif Display', serif; font-size: 21px; color: var(--brand-dark); margin: 0; }
.super-user-page .panel-sub { color: var(--brand-muted); font-size: 13px; }

/* Toolbar */
.super-user-page .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.super-user-page .search-box { position: relative; }
.super-user-page .search-box i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--brand-muted); }
.super-user-page .search-box input,
.super-user-page .toolbar select {
    border: 1px solid var(--brand-border); background: #fff; border-radius: 10px;
    padding: 9px 12px; font-size: 14px; color: var(--brand-text); outline: none; transition: all .2s;
}
.super-user-page .search-box input { padding-left: 36px; min-width: 240px; }
.super-user-page .search-box input:focus,
.super-user-page .toolbar select:focus { border-color: var(--brand-mid); box-shadow: 0 0 0 3px rgba(121,81,59,.15); }

/* Table */
.super-user-page .table-responsive { overflow-x: auto; }
.super-user-page table { margin: 0; min-width: 1000px; border-collapse: separate; border-spacing: 0; width: 100%; }
.super-user-page thead th {
    background: var(--brand-light); color: #5a3427; font-size: 12px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .5px; padding: 14px 18px;
    border-bottom: 1px solid var(--brand-border); white-space: nowrap;
}
.super-user-page tbody td {
    padding: 16px 18px; color: var(--brand-text); border-bottom: 1px solid #f0e5da; vertical-align: middle;
}
.super-user-page tbody tr { transition: background .15s ease; }
.super-user-page tbody tr:hover { background: #fdf4e8; }
.super-user-page tbody tr:last-child td { border-bottom: 0; }
.super-user-page .row-num { color: var(--brand-muted); font-weight: 600; font-size: 13px; }

.super-user-page .user-cell { display: flex; align-items: center; gap: 13px; }
.super-user-page .avatar {
    width: 42px; height: 42px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--brand-mid), var(--brand-dark));
    color: #fffaf4; display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 15px; letter-spacing: .5px;
    box-shadow: 0 3px 8px rgba(74,38,22,.25);
}
.super-user-page .user-name { color: var(--brand-dark); font-weight: 700; line-height: 1.2; }
.super-user-page .user-email { color: var(--brand-muted); font-size: 12.5px; margin-top: 3px; }

.super-user-page .phone { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
.super-user-page .phone i { color: var(--brand-muted); }

.super-user-page .branch-badge,
.super-user-page .role-badge {
    display: inline-flex; align-items: center; gap: 6px; border-radius: 20px;
    padding: 5px 12px; font-size: 12px; font-weight: 600; white-space: nowrap;
}
.super-user-page .branch-badge { background: #f3e5d6; color: #70452f; }
.super-user-page .role-badge { background: #e3efe5; color: #2f6b3f; }
.super-user-page .role-badge.super { background: #ece4f6; color: #5a3a8c; }
.super-user-page .role-badge.pending { background: #fdecc8; color: #9a6400; }
.super-user-page .role-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

.super-user-page .date-cell { white-space: nowrap; color: var(--brand-muted); font-size: 13.5px; }
.super-user-page .date-cell i { margin-right: 5px; }

/* Actions */
.super-user-page .action-buttons { display: flex; align-items: center; gap: 7px; white-space: nowrap; }
.super-user-page .action-buttons form { margin: 0; }
.super-user-page .action-buttons .btn {
    width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center;
    justify-content: center; border-radius: 10px; font-size: 15px; transition: all .2s ease;
}
.super-user-page .action-buttons .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 12px rgba(0,0,0,.12); }
.super-user-page .btn-view { background: #e5f0f5; color: #24566d; border: 1px solid #c9dfe9; }
.super-user-page .btn-view:hover { background: #24566d; color: #fff; }
.super-user-page .btn-edit { background: #f8eddc; color: #80521f; border: 1px solid #ead6b6; }
.super-user-page .btn-edit:hover { background: #80521f; color: #fff; }
.super-user-page .btn-delete { background: #f8e5e2; color: #a33429; border: 1px solid #edcbc6; }
.super-user-page .btn-delete:hover { background: #a33429; color: #fff; }

/* Empty */
.super-user-page .empty-state { text-align: center; padding: 60px 20px; color: var(--brand-muted); }
.super-user-page .empty-state .empty-icon {
    width: 82px; height: 82px; border-radius: 50%; background: #f3e5d6; margin: 0 auto 16px;
    display: flex; align-items: center; justify-content: center; font-size: 36px; color: #b08968;
}
.super-user-page .empty-state h4 { color: var(--brand-dark); font-family: 'DM Serif Display', serif; }
.super-user-page #noMatch { display: none; }

/* Footer / pagination */
.super-user-page .panel-footer {
    padding: 14px 24px; border-top: 1px solid var(--brand-border);
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
}
.super-user-page .pagination { margin: 0; }
.super-user-page .page-link { color: var(--brand-dark); border-color: var(--brand-border); }
.super-user-page .page-link:hover { background: var(--brand-light); color: var(--brand-dark); }
.super-user-page .active > .page-link { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }

/* Alerts */
.super-user-page .alert { border-radius: 12px; border: 0; box-shadow: 0 4px 12px rgba(0,0,0,.06); }

@media (max-width: 767px) {
    .super-user-page .page-hero { padding: 22px; }
    .super-user-page .page-hero h2 { font-size: 23px; }
    .super-user-page .search-box input { min-width: 100%; }
    .super-user-page .search-box, .super-user-page .toolbar { width: 100%; }
}
</style>

<div class="super-user-page">

    <div class="page-hero">
        <div>
            <h2>User Management</h2>
            <p>Manage login accounts and their assigned bakery branches.</p>
        </div>

        <a href="{{ route('super-admin.users.create') }}" class="btn-create">
            <i class="bi bi-person-plus"></i> Create New User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon icon-total"><i class="bi bi-people"></i></div>
                <div>
                    <div class="summary-label">Total User Accounts</div>
                    <div class="summary-value">{{ $users->total() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon icon-page"><i class="bi bi-file-earmark-text"></i></div>
                <div>
                    <div class="summary-label">Current Page</div>
                    <div class="summary-value">{{ $users->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon icon-pending"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="summary-label">Pending Role Assignment</div>
                    <div class="summary-value">{{ $users->getCollection()->whereNull('role_id')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-panel">
        <div class="panel-heading">
            <div>
                <h3>All User Accounts</h3>
                <div class="panel-sub">Showing {{ $users->count() }} of {{ $users->total() }} users</div>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="userSearch" placeholder="Search name, email, phone...">
                </div>
                <select id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="assigned">Assigned</option>
                    <option value="pending">Not Assigned</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User Details</th>
                        <th>Mobile Number</th>
                        <th>Assigned Branch</th>
                        <th>Role</th>
                        <th>Created On</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr data-role="{{ $user->role ? 'assigned' : 'pending' }}">
                            <td class="row-num">{{ $users->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="user-cell">
                                    <div class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}{{ strtoupper(mb_substr(strstr($user->name, ' ') ?: '', 1, 1)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $user->name }}</div>
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($user->phone)
                                    <span class="phone"><i class="bi bi-telephone"></i>{{ $user->phone }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if($user->branch)
                                    <span class="branch-badge">
                                        <i class="bi bi-shop"></i>{{ $user->branch->branch_name }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if($user->role)
                                    <span class="role-badge {{ $user->role->role_code === 'super_admin' ? 'super' : '' }}">
                                        <span class="dot"></span>{{ $user->role->role_name }}
                                    </span>
                                @else
                                    <span class="role-badge pending"><span class="dot"></span>Not Assigned</span>
                                @endif
                            </td>

                            <td class="date-cell">
                                <i class="bi bi-calendar3"></i>{{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('super-admin.users.show', $user->id) }}"
                                       class="btn btn-view" title="View User" data-bs-toggle="tooltip">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @if ($user->role?->role_code !== 'super_admin')
                                        <a href="{{ route('super-admin.users.edit', $user->id) }}"
                                           class="btn btn-edit" title="Edit User" data-bs-toggle="tooltip">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('super-admin.users.destroy', $user->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete {{ addslashes($user->name) }}? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete"
                                                    title="Delete User" data-bs-toggle="tooltip">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-people"></i></div>
                                    <h4>No User Accounts Found</h4>
                                    <p class="mb-3">Start by creating a new user account.</p>

                                    <a href="{{ route('super-admin.users.create') }}" class="btn-create" style="background:#4A2616;color:#fffaf4;">
                                        <i class="bi bi-person-plus"></i> Create First User
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="noMatch">
                        <td colspan="7">
                            <div class="empty-state" style="padding:40px 20px;">
                                <div class="empty-icon"><i class="bi bi-search"></i></div>
                                <h4>No matching users</h4>
                                <p class="mb-0">Try a different search or filter.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="panel-footer">
                <span class="panel-sub">
                    Page {{ $users->currentPage() }} of {{ $users->lastPage() }}
                </span>
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('userSearch');
    const filter = document.getElementById('roleFilter');
    const rows = document.querySelectorAll('#usersTable tbody tr[data-role]');
    const noMatch = document.getElementById('noMatch');

    function applyFilters() {
        const q = (search.value || '').toLowerCase().trim();
        const f = filter.value;
        let visible = 0;

        rows.forEach(function (row) {
            const matchText = row.innerText.toLowerCase().includes(q);
            const matchRole = !f || row.dataset.role === f;
            const show = matchText && matchRole;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (noMatch && rows.length) {
            noMatch.style.display = visible === 0 ? 'table-row' : 'none';
        }
    }

    if (search) search.addEventListener('input', applyFilters);
    if (filter) filter.addEventListener('change', applyFilters);

    if (window.bootstrap) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }
});
</script>
@endsection