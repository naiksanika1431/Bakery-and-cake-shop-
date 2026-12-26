@extends('layouts.super-admin.app')

@section('title', 'Branch List')
@section('page-heading', 'Branch Management')

@section('content')

{{-- Uncomment if Bootstrap Icons are not already loaded in your layout --}}
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> --}}

<style>
.bl{--ink:#301c0d;--brown:#6B3A24;--tan:#c58b62;--cream:#FBF6F0;--line:#EADFD3;--muted:#958477;color:var(--ink);font-family:'DM Sans',sans-serif}

/* Hero */
.bl-hero{
    position:relative;overflow:hidden;color:#fff;border-radius:18px;padding:28px 32px;margin-bottom:22px;
    background:linear-gradient(120deg,#3D2115 0%,#5a3220 55%,#805139 100%);
    box-shadow:0 10px 30px rgba(61,33,21,.22);
}
.bl-hero::before,.bl-hero::after{content:"";position:absolute;border-radius:50%;background:rgba(255,255,255,.06)}
.bl-hero::before{width:260px;height:260px;right:-60px;top:-110px}
.bl-hero::after{width:160px;height:160px;right:150px;bottom:-95px}
.bl-hero-inner{position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px}
.bl-title{font-family:'DM Serif Display',serif;font-size:29px;margin:0 0 5px}
.bl-hero p{margin:0;color:#ead8c9;font-size:13.5px}
.bl-btn{
    background:#fff;color:var(--brown);border:0;border-radius:11px;padding:11px 18px;font-size:12.5px;font-weight:800;
    text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all .2s;cursor:pointer;
}
.bl-btn:hover{background:var(--cream);color:var(--ink);transform:translateY(-2px);box-shadow:0 8px 18px rgba(0,0,0,.18)}
.bl-btn-solid{background:linear-gradient(135deg,#6B3A24,#8a5136);color:#fff}
.bl-btn-solid:hover{background:linear-gradient(135deg,#3D2115,#6B3A24);color:#fff}

/* Cards */
.bl-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:20px;height:100%;box-shadow:0 2px 10px rgba(48,28,13,.04)}
.bl-stat-card{display:flex;align-items:center;gap:16px;position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s}
.bl-stat-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(48,28,13,.10)}
.bl-stat-card::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--ac)}
.bl-icon{width:54px;height:54px;border-radius:15px;display:flex;align-items:center;justify-content:center;font-size:24px;background:var(--bg);color:var(--ac);flex-shrink:0}
.bl-label{font-size:11px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.6px}
.bl-stat{font-size:30px;font-weight:800;line-height:1.15;margin-top:3px}
.bl-sub{font-size:11.5px;color:var(--muted);margin-top:2px}
.bl-s-total{--ac:#6b3a24;--bg:#f4e9df}
.bl-s-active{--ac:#28733d;--bg:#e5f5e9}
.bl-s-inactive{--ac:#a53d2c;--bg:#fce9e5}

/* Toolbar */
.bl-head{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px}
.bl-head h5{font-weight:800;font-size:16px;margin:0 0 3px;display:flex;align-items:center;gap:8px}
.bl-head h5 i{color:var(--tan)}
.bl-chip{font-size:11px;font-weight:700;background:#f4e9df;color:var(--brown);padding:5px 12px;border-radius:20px}
.bl-filter{background:var(--cream);border:1px solid var(--line);border-radius:14px;padding:12px;margin-bottom:20px}
.bl-input-wrap{position:relative}
.bl-input-wrap i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:14px}
.bl-search{border:1px solid var(--line);border-radius:10px;padding:10px 12px;font-size:13px;background-color:#fff}
.bl-input-wrap .bl-search{padding-left:36px}
.bl-search:focus{border-color:var(--tan);box-shadow:0 0 0 3px rgba(197,139,98,.18)}
.bl-reset{border:1px solid var(--line);background:#fff;color:var(--brown);border-radius:10px;padding:10px 14px;font-size:12.5px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px}
.bl-reset:hover{background:#f4e9df;color:var(--ink)}

/* Table */
.bl-table{border-collapse:separate;border-spacing:0 8px;margin:-8px 0 0}
.bl-table th{background:transparent;color:#725b4b;font-size:10.5px;text-transform:uppercase;letter-spacing:.8px;padding:10px 14px;white-space:nowrap;border:0}
.bl-table td{padding:14px;vertical-align:middle;font-size:13px;background:#fff;border-top:1px solid #f0e8df;border-bottom:1px solid #f0e8df;transition:background .2s}
.bl-table td:first-child{border-left:1px solid #f0e8df;border-radius:12px 0 0 12px}
.bl-table td:last-child{border-right:1px solid #f0e8df;border-radius:0 12px 12px 0}
.bl-table tbody tr:hover td{background:#fdf9f5}
.bl-avatar{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:16px;flex-shrink:0;background:linear-gradient(135deg,#6B3A24,#c58b62)}
.bl-name{font-weight:800;font-size:13.5px}
.bl-addr{font-size:11.5px;color:var(--muted);margin-top:2px;max-width:240px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.bl-code{font-family:monospace;font-size:12px;font-weight:700;background:#f4e9df;color:var(--brown);padding:5px 10px;border-radius:8px;letter-spacing:.4px}
.bl-line{display:flex;align-items:center;gap:7px}
.bl-line i{color:var(--tan);font-size:12px}
.bl-secondary{font-size:11.5px;color:var(--muted);margin-top:4px}

.bl-badge{padding:5px 12px;border-radius:20px;font-size:11px;font-weight:800;display:inline-flex;align-items:center;gap:6px}
.bl-badge::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
.bl-active{background:#e5f4e9;color:#267342}
.bl-inactive{background:#fbe9e7;color:#a43c31}

/* Actions */
.bl-action{
    width:34px;height:34px;border:1px solid var(--line);background:#fff;color:var(--brown);border-radius:10px;
    display:inline-flex;align-items:center;justify-content:center;font-size:14px;text-decoration:none;cursor:pointer;transition:all .2s;padding:0;
}
.bl-action:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(48,28,13,.12)}
.bl-view:hover{background:#e8f1fb;color:#1f5fa8;border-color:#c9ddf3}
.bl-edit:hover{background:#fbefdc;color:#a8691c;border-color:#f0dcb9}
.bl-delete{color:#b42318}
.bl-delete:hover{background:#fff0ef;color:#a21b13;border-color:#f0d4d1}

.bl-alert{border-radius:12px;padding:13px 16px;font-size:13px;margin-bottom:18px;border:0;display:flex;align-items:center;gap:10px}
.bl-empty{text-align:center;padding:55px 10px}
.bl-empty-icon{width:80px;height:80px;margin:0 auto 14px;border-radius:50%;background:#f4e9df;color:var(--tan);display:flex;align-items:center;justify-content:center;font-size:36px}

/* Modal */
.bl-modal .modal-content{border:0;border-radius:20px;overflow:hidden;box-shadow:0 25px 60px rgba(48,28,13,.3)}
.bl-m-head{background:linear-gradient(120deg,#3D2115,#805139);color:#fff;padding:26px;position:relative}
.bl-m-head .btn-close{position:absolute;right:18px;top:18px;filter:invert(1);opacity:.8}
.bl-m-top{display:flex;align-items:center;gap:16px}
.bl-m-avatar{width:62px;height:62px;border-radius:17px;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.3);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800}
.bl-m-name{font-family:'DM Serif Display',serif;font-size:23px;margin:0 0 6px}
.bl-m-code{font-family:monospace;font-size:12px;background:rgba(255,255,255,.15);padding:3px 10px;border-radius:7px;margin-right:6px}
.bl-m-body{padding:24px;background:#fff}
.bl-m-item{display:flex;gap:13px;padding:13px;border:1px solid #f0e8df;border-radius:13px;height:100%;background:#fdfaf7}
.bl-m-ico{width:38px;height:38px;border-radius:11px;background:#f4e9df;color:var(--brown);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.bl-m-key{font-size:10.5px;text-transform:uppercase;letter-spacing:.6px;color:var(--muted);font-weight:700}
.bl-m-val{font-size:13.5px;font-weight:700;margin-top:2px;word-break:break-word}
.bl-m-foot{padding:16px 24px;background:var(--cream);border-top:1px solid var(--line);display:flex;justify-content:flex-end;gap:8px}

/* Pagination */
.bl-pager .pagination{margin:0;gap:4px}
.bl-pager .page-link{border-radius:9px!important;border:1px solid var(--line);color:var(--brown);font-size:12.5px;font-weight:600}
.bl-pager .page-item.active .page-link{background:var(--brown);border-color:var(--brown);color:#fff}

@media(max-width:767px){
    .bl-hero{padding:22px 20px}
    .bl-title{font-size:23px}
    .bl-stat{font-size:25px}
}
</style>

<div class="bl">

    {{-- HERO --}}
    <div class="bl-hero">
        <div class="bl-hero-inner">
            <div>
                <h3 class="bl-title">Branch Management</h3>
                <p>Manage and monitor your company branches.</p>
            </div>
            <a href="{{ route('super-admin.branches.create') }}" class="bl-btn">
                <i class="bi bi-plus-circle-fill"></i> Add New Branch
            </a>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success bl-alert"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger bl-alert"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
    @endif

    {{-- STATS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="bl-card bl-stat-card bl-s-total">
                <div class="bl-icon"><i class="bi bi-buildings-fill"></i></div>
                <div>
                    <div class="bl-label">Total Branches</div>
                    <div class="bl-stat">{{ $totalBranches }}</div>
                    <div class="bl-sub">All registered branches</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bl-card bl-stat-card bl-s-active">
                <div class="bl-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div>
                    <div class="bl-label">Active Branches</div>
                    <div class="bl-stat" style="color:#28733d">{{ $activeBranches }}</div>
                    <div class="bl-sub">Currently operational</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bl-card bl-stat-card bl-s-inactive">
                <div class="bl-icon"><i class="bi bi-pause-circle-fill"></i></div>
                <div>
                    <div class="bl-label">Inactive Branches</div>
                    <div class="bl-stat" style="color:#a53d2c">{{ $inactiveBranches }}</div>
                    <div class="bl-sub">Currently inactive</div>
                </div>
            </div>
        </div>
    </div>

    {{-- LIST --}}
    <div class="bl-card">
        <div class="bl-head">
            <div>
                <h5><i class="bi bi-list-ul"></i> Registered Branches</h5>
                <div class="bl-sub">Search, view, edit or remove branch records.</div>
            </div>
            <span class="bl-chip">{{ $branches->total() }} Records</span>
        </div>

        <form method="GET" action="{{ route('super-admin.branches.index') }}" class="bl-filter">
            <div class="row g-2">
                <div class="col-lg-6">
                    <div class="bl-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="form-control bl-search"
                            placeholder="Search name, code, email, phone or city..."
                            value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-lg-3">
                    <select name="status" class="form-select bl-search">
                        <option value="">All Status</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-lg-3 d-flex gap-2">
                    <button type="submit" class="bl-btn bl-btn-solid flex-fill justify-content-center">
                        <i class="bi bi-funnel-fill"></i> Search
                    </button>
                    <a href="{{ route('super-admin.branches.index') }}" class="bl-reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table bl-table mb-0">
                <thead>
                    <tr>
                        <th>Branch Details</th>
                        <th>Branch Code</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bl-avatar">{{ strtoupper(mb_substr($branch->branch_name, 0, 1)) }}</div>
                                    <div style="min-width:0">
                                        <div class="bl-name">{{ $branch->branch_name }}</div>
                                        <div class="bl-addr" title="{{ $branch->address }}">{{ $branch->address ?: 'Address not added' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="bl-code">{{ $branch->branch_code }}</span></td>
                            <td>
                                <div class="bl-line"><i class="bi bi-telephone-fill"></i> {{ $branch->phone ?: '—' }}</div>
                                <div class="bl-secondary"><i class="bi bi-envelope-fill" style="color:#c58b62"></i> {{ $branch->email ?: 'No email' }}</div>
                            </td>
                            <td>
                                <div class="bl-line"><i class="bi bi-geo-alt-fill"></i> {{ $branch->city ?: '—' }}</div>
                                <div class="bl-secondary">{{ $branch->state ?: '' }}</div>
                            </td>
                            <td>
                                <span class="bl-badge {{ $branch->is_active ? 'bl-active' : 'bl-inactive' }}">
                                    {{ $branch->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button" class="bl-action bl-view" title="View"
                                        data-bs-toggle="modal" data-bs-target="#branchViewModal"
                                        data-name="{{ $branch->branch_name }}"
                                        data-code="{{ $branch->branch_code }}"
                                        data-phone="{{ $branch->phone ?: '—' }}"
                                        data-email="{{ $branch->email ?: 'No email' }}"
                                        data-address="{{ $branch->address ?: 'Address not added' }}"
                                        data-city="{{ $branch->city ?: '—' }}"
                                        data-state="{{ $branch->state ?: '—' }}"
                                        data-active="{{ $branch->is_active ? 1 : 0 }}"
                                        data-created="{{ $branch->created_at?->format('d M Y, h:i A') ?? '—' }}"
                                        data-edit="{{ route('super-admin.branches.edit', $branch->id) }}">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>

                                    <a href="{{ route('super-admin.branches.edit', $branch->id) }}" class="bl-action bl-edit" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    <form method="POST"
                                        action="{{ route('super-admin.branches.destroy', $branch->id) }}"
                                        onsubmit="return confirm('Are you sure you want to delete {{ addslashes($branch->branch_name) }}? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bl-action bl-delete" title="Delete">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="bl-empty">
                                    <div class="bl-empty-icon"><i class="bi bi-buildings"></i></div>
                                    <h6 class="fw-bold">No Branches Found</h6>
                                    <p class="text-secondary small mb-3">No branches match your search.</p>
                                    <a href="{{ route('super-admin.branches.create') }}" class="bl-btn bl-btn-solid">
                                        <i class="bi bi-plus-lg"></i> Add Branch
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
            <span class="bl-sub">
                Showing {{ $branches->firstItem() ?? 0 }} to {{ $branches->lastItem() ?? 0 }}
                of {{ $branches->total() }} branches
            </span>
            <div class="bl-pager">{{ $branches->links() }}</div>
        </div>
    </div>
</div>

{{-- VIEW MODAL --}}
<div class="modal fade bl-modal bl" id="branchViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="bl-m-head">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="bl-m-top">
                    <div class="bl-m-avatar" id="vAvatar">B</div>
                    <div>
                        <h4 class="bl-m-name" id="vName">Branch</h4>
                        <span class="bl-m-code" id="vCode">CODE</span>
                        <span class="bl-badge" id="vStatus">Active</span>
                    </div>
                </div>
            </div>

            <div class="bl-m-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="bl-m-item">
                            <div class="bl-m-ico"><i class="bi bi-telephone-fill"></i></div>
                            <div><div class="bl-m-key">Phone</div><div class="bl-m-val" id="vPhone"></div></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bl-m-item">
                            <div class="bl-m-ico"><i class="bi bi-envelope-fill"></i></div>
                            <div><div class="bl-m-key">Email</div><div class="bl-m-val" id="vEmail"></div></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bl-m-item">
                            <div class="bl-m-ico"><i class="bi bi-geo-alt-fill"></i></div>
                            <div><div class="bl-m-key">City</div><div class="bl-m-val" id="vCity"></div></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bl-m-item">
                            <div class="bl-m-ico"><i class="bi bi-map-fill"></i></div>
                            <div><div class="bl-m-key">State</div><div class="bl-m-val" id="vState"></div></div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="bl-m-item">
                            <div class="bl-m-ico"><i class="bi bi-house-door-fill"></i></div>
                            <div><div class="bl-m-key">Address</div><div class="bl-m-val" id="vAddress"></div></div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="bl-m-item">
                            <div class="bl-m-ico"><i class="bi bi-calendar-check-fill"></i></div>
                            <div><div class="bl-m-key">Created On</div><div class="bl-m-val" id="vCreated"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bl-m-foot">
                <button type="button" class="bl-reset" data-bs-dismiss="modal">Close</button>
                <a href="#" id="vEdit" class="bl-btn bl-btn-solid"><i class="bi bi-pencil-fill"></i> Edit Branch</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('branchViewModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (e) {
        var d = e.relatedTarget.dataset;
        var set = function (id, val) { document.getElementById(id).textContent = val; };

        set('vName', d.name);
        set('vCode', d.code);
        set('vPhone', d.phone);
        set('vEmail', d.email);
        set('vCity', d.city);
        set('vState', d.state);
        set('vAddress', d.address);
        set('vCreated', d.created);
        set('vAvatar', (d.name || 'B').charAt(0).toUpperCase());

        var s = document.getElementById('vStatus');
        var on = d.active === '1';
        s.textContent = on ? 'Active' : 'Inactive';
        s.className = 'bl-badge ' + (on ? 'bl-active' : 'bl-inactive');

        document.getElementById('vEdit').href = d.edit;
    });
});
</script>

@endsection