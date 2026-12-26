@extends('layouts.super-admin.app')

@section('title', 'View User')
@section('page-heading', 'User Details')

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
.super-user-detail { color: var(--brand-text); font-family: 'DM Sans', sans-serif; }

.super-user-detail .profile-card {
    background: var(--brand-bg); border: 1px solid var(--brand-border); border-radius: 20px;
    overflow: hidden; box-shadow: 0 8px 24px rgba(74,38,22,.08);
}
.super-user-detail .profile-banner {
    position: relative; overflow: hidden;
    background: linear-gradient(120deg, #3a1d10, var(--brand-dark) 45%, var(--brand-mid));
    color: #fffaf4; padding: 32px 32px 70px;
    display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;
}
.super-user-detail .profile-banner::before {
    content: ""; position: absolute; width: 240px; height: 240px; right: -70px; top: -100px;
    border-radius: 50%; background: rgba(255,255,255,.07);
}
.super-user-detail .profile-banner::after {
    content: ""; position: absolute; width: 150px; height: 150px; right: 160px; bottom: -90px;
    border-radius: 50%; background: rgba(255,255,255,.06);
}
.super-user-detail .profile-banner > * { position: relative; z-index: 1; }
.super-user-detail .profile-banner h2 { font-family: 'DM Serif Display', serif; margin: 0 0 4px; font-size: 26px; }
.super-user-detail .profile-banner p { margin: 0; color: #f6dfce; font-size: 14px; }
.super-user-detail .id-badge {
    background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.3);
    border-radius: 20px; padding: 7px 16px; font-weight: 700; font-size: 14px;
    display: inline-flex; align-items: center; gap: 6px;
}

.super-user-detail .profile-identity {
    display: flex; align-items: flex-end; gap: 20px; padding: 0 32px; margin-top: -48px;
    position: relative; z-index: 2; flex-wrap: wrap;
}
.super-user-detail .avatar-lg {
    width: 96px; height: 96px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--brand-mid), var(--brand-dark));
    color: #fffaf4; border: 5px solid var(--brand-bg);
    display: flex; align-items: center; justify-content: center;
    font-family: 'DM Serif Display', serif; font-size: 34px; box-shadow: 0 8px 18px rgba(74,38,22,.28);
}
.super-user-detail .identity-text { padding-bottom: 6px; min-width: 0; }
.super-user-detail .identity-name { color: var(--brand-dark); font-family: 'DM Serif Display', serif; font-size: 25px; line-height: 1.15; overflow-wrap: anywhere; }
.super-user-detail .identity-email { color: var(--brand-muted); font-size: 14px; overflow-wrap: anywhere; }
.super-user-detail .identity-chips { display: flex; gap: 8px; flex-wrap: wrap; margin-left: auto; padding-bottom: 8px; }
.super-user-detail .chip {
    display: inline-flex; align-items: center; gap: 6px; border-radius: 20px;
    padding: 6px 13px; font-size: 12.5px; font-weight: 600; white-space: nowrap;
}
.super-user-detail .chip-branch { background: #f3e5d6; color: #70452f; }
.super-user-detail .chip-role { background: #e3efe5; color: #2f6b3f; }
.super-user-detail .chip-super { background: #ece4f6; color: #5a3a8c; }
.super-user-detail .chip-pending { background: #fdecc8; color: #9a6400; }

.super-user-detail .detail-body { padding: 28px 32px 32px; }
.super-user-detail .section-title {
    font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px;
    color: var(--brand-mid); margin: 0 0 16px; display: flex; align-items: center; gap: 10px;
}
.super-user-detail .section-title::after { content: ""; flex: 1; height: 1px; background: var(--brand-border); }

.super-user-detail .detail-item {
    display: flex; align-items: center; gap: 14px; padding: 16px 18px; height: 100%;
    border: 1px solid var(--brand-border); border-radius: 14px; background: #fff;
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}
.super-user-detail .detail-item:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(74,38,22,.09); border-color: #dcc3ad; }
.super-user-detail .detail-icon {
    width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 19px;
}
.super-user-detail .ic-name { background: #f3e5d6; color: #70452f; }
.super-user-detail .ic-mail { background: #e5f0f5; color: #24566d; }
.super-user-detail .ic-phone { background: #e3efe5; color: #2f6b3f; }
.super-user-detail .ic-branch { background: #f8eddc; color: #80521f; }
.super-user-detail .ic-role { background: #ece4f6; color: #5a3a8c; }
.super-user-detail .ic-date { background: #fdecc8; color: #9a6400; }
.super-user-detail .detail-label { color: #92796b; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 3px; }
.super-user-detail .detail-value { color: var(--brand-dark); font-size: 15px; font-weight: 600; overflow-wrap: anywhere; }
.super-user-detail .detail-sub { color: var(--brand-muted); font-size: 12px; font-weight: 500; margin-top: 2px; }
.super-user-detail .detail-item > div:last-child { min-width: 0; }

.super-user-detail .actions {
    display: flex; flex-wrap: wrap; gap: 10px; margin-top: 28px; padding-top: 22px;
    border-top: 1px solid var(--brand-border);
}
.super-user-detail .btn-back {
    background: #fff; color: var(--brand-text); border: 1px solid var(--brand-border);
    border-radius: 10px; padding: 11px 22px; font-weight: 600; transition: all .2s;
}
.super-user-detail .btn-back:hover { background: var(--brand-light); color: var(--brand-dark); }
.super-user-detail .btn-edit {
    background: linear-gradient(120deg, var(--brand-dark), var(--brand-mid)); color: #fffaf4; border: 0;
    border-radius: 10px; padding: 11px 24px; font-weight: 700; box-shadow: 0 6px 16px rgba(74,38,22,.28); transition: all .2s;
}
.super-user-detail .btn-edit:hover { transform: translateY(-2px); color: #fff; box-shadow: 0 10px 20px rgba(74,38,22,.34); }

@media (max-width: 767px) {
    .super-user-detail .profile-banner { padding: 24px 22px 66px; }
    .super-user-detail .profile-identity { padding: 0 22px; }
    .super-user-detail .identity-chips { margin-left: 0; }
    .super-user-detail .detail-body { padding: 24px 22px; }
    .super-user-detail .actions > * { width: 100%; text-align: center; }
}
</style>

<div class="super-user-detail">
    <div class="profile-card">

        <div class="profile-banner">
            <div>
                <h2>User Details</h2>
                <p>Complete account information</p>
            </div>
            <span class="id-badge"><i class="bi bi-hash"></i>User {{ $user->id }}</span>
        </div>

        <div class="profile-identity">
            <div class="avatar-lg">{{ strtoupper(mb_substr($user->name, 0, 1)) }}{{ strtoupper(mb_substr(strstr($user->name, ' ') ?: '', 1, 1)) }}</div>

            <div class="identity-text">
                <div class="identity-name">{{ $user->name }}</div>
                <div class="identity-email">{{ $user->email }}</div>
            </div>

            <div class="identity-chips">
                @if($user->branch)
                    <span class="chip chip-branch"><i class="bi bi-shop"></i>{{ $user->branch->branch_name }}</span>
                @endif
                @if($user->role)
                    <span class="chip {{ $user->role->role_code === 'super_admin' ? 'chip-super' : 'chip-role' }}">
                        <i class="bi bi-patch-check"></i>{{ $user->role->role_name }}
                    </span>
                @else
                    <span class="chip chip-pending"><i class="bi bi-hourglass-split"></i>Role Not Assigned</span>
                @endif
            </div>
        </div>

        <div class="detail-body">

            <div class="section-title">Account Information</div>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-icon ic-name"><i class="bi bi-person"></i></div>
                        <div>
                            <div class="detail-label">Full Name</div>
                            <div class="detail-value">{{ $user->name }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-icon ic-mail"><i class="bi bi-envelope"></i></div>
                        <div>
                            <div class="detail-label">Email Address</div>
                            <div class="detail-value">{{ $user->email }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-icon ic-phone"><i class="bi bi-telephone"></i></div>
                        <div>
                            <div class="detail-label">Mobile Number</div>
                            <div class="detail-value">{{ $user->phone ?: '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-icon ic-branch"><i class="bi bi-shop"></i></div>
                        <div>
                            <div class="detail-label">Assigned Branch</div>
                            <div class="detail-value">{{ $user->branch?->branch_name ?? 'Not Assigned' }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-icon ic-role"><i class="bi bi-person-badge"></i></div>
                        <div>
                            <div class="detail-label">Role</div>
                            <div class="detail-value">{{ $user->role?->role_name ?? 'Not Assigned' }}</div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="section-title mt-4">Activity</div>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-icon ic-date"><i class="bi bi-calendar-plus"></i></div>
                        <div>
                            <div class="detail-label">Created On</div>
                            <div class="detail-value">{{ $user->created_at?->format('d M Y, h:i A') ?? '-' }}</div>
                            @if($user->created_at)
                                <div class="detail-sub">{{ $user->created_at->diffForHumans() }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-icon ic-date"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <div class="detail-label">Last Updated</div>
                            <div class="detail-value">{{ $user->updated_at?->format('d M Y, h:i A') ?? '-' }}</div>
                            @if($user->updated_at)
                                <div class="detail-sub">{{ $user->updated_at->diffForHumans() }}</div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <div class="actions">
                <a href="{{ route('super-admin.users.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-1"></i> Back to Users
                </a>

                @if ($user->role?->role_code !== 'super_admin')
                    <a href="{{ route('super-admin.users.edit', $user->id) }}" class="btn btn-edit">
                        <i class="bi bi-pencil-square me-1"></i> Edit User
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection