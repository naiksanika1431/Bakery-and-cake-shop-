@extends('layouts.super-admin.app')

@section('title', 'Edit User')
@section('page-heading', 'Edit User')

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
.edit-user-page { color: var(--brand-text); font-family: 'DM Sans', sans-serif; }

.edit-user-page .page-hero {
    position: relative; overflow: hidden;
    background: linear-gradient(120deg, #3a1d10, var(--brand-dark) 45%, var(--brand-mid));
    color: #fffaf4; border-radius: 20px; padding: 26px 32px; margin-bottom: 24px;
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    box-shadow: 0 12px 28px rgba(74,38,22,.22);
}
.edit-user-page .page-hero::before {
    content: ""; position: absolute; width: 220px; height: 220px; right: -60px; top: -90px;
    border-radius: 50%; background: rgba(255,255,255,.07);
}
.edit-user-page .page-hero > * { position: relative; z-index: 1; }
.edit-user-page .page-hero h2 { font-family: 'DM Serif Display', serif; margin: 0 0 6px; font-size: 27px; }
.edit-user-page .page-hero p { margin: 0; color: #f6dfce; font-size: 14px; }
.edit-user-page .btn-back {
    background: rgba(255,255,255,.14); color: #fffaf4; border: 1px solid rgba(255,255,255,.3);
    border-radius: 10px; padding: 10px 18px; font-weight: 600; text-decoration: none;
    display: inline-flex; align-items: center; gap: 6px; transition: all .2s;
}
.edit-user-page .btn-back:hover { background: #fffaf4; color: var(--brand-dark); }

.edit-user-page .user-summary {
    display: flex; align-items: center; gap: 16px; background: var(--brand-bg);
    border: 1px solid var(--brand-border); border-radius: 16px; padding: 18px 22px; margin-bottom: 22px;
    flex-wrap: wrap;
}
.edit-user-page .avatar {
    width: 56px; height: 56px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--brand-mid), var(--brand-dark));
    color: #fffaf4; display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 19px; box-shadow: 0 3px 8px rgba(74,38,22,.25);
}
.edit-user-page .summary-name { color: var(--brand-dark); font-weight: 700; font-size: 17px; line-height: 1.2; }
.edit-user-page .summary-email { color: var(--brand-muted); font-size: 13px; }
.edit-user-page .summary-meta { margin-left: auto; display: flex; gap: 8px; flex-wrap: wrap; }
.edit-user-page .chip {
    display: inline-flex; align-items: center; gap: 6px; border-radius: 20px;
    padding: 5px 12px; font-size: 12px; font-weight: 600; white-space: nowrap;
}
.edit-user-page .chip-branch { background: #f3e5d6; color: #70452f; }
.edit-user-page .chip-role { background: #e3efe5; color: #2f6b3f; }
.edit-user-page .chip-pending { background: #fdecc8; color: #9a6400; }

.edit-user-page .form-card {
    background: var(--brand-bg); border: 1px solid var(--brand-border); border-radius: 18px;
    box-shadow: 0 6px 20px rgba(74,38,22,.06); overflow: hidden;
}
.edit-user-page .form-card-header {
    padding: 20px 28px; border-bottom: 1px solid var(--brand-border);
    display: flex; align-items: center; gap: 14px;
}
.edit-user-page .header-icon {
    width: 48px; height: 48px; border-radius: 14px; background: #f3e5d6; color: #70452f;
    display: flex; align-items: center; justify-content: center; font-size: 22px;
}
.edit-user-page .form-card-header h5 { font-family: 'DM Serif Display', serif; color: var(--brand-dark); font-size: 21px; margin: 0; }
.edit-user-page .form-card-header small { color: var(--brand-muted); }
.edit-user-page .form-card-body { padding: 28px; }

.edit-user-page .section-title {
    font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px;
    color: var(--brand-mid); margin: 6px 0 14px; display: flex; align-items: center; gap: 10px;
}
.edit-user-page .section-title::after { content: ""; flex: 1; height: 1px; background: var(--brand-border); }
.edit-user-page .section-hint { color: var(--brand-muted); font-size: 13px; margin: -6px 0 16px; }

.edit-user-page .form-label { font-weight: 600; font-size: 13.5px; color: var(--brand-dark); margin-bottom: 6px; }
.edit-user-page .form-label .req { color: #a33429; }
.edit-user-page .input-icon { position: relative; }
.edit-user-page .input-icon > i.lead-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: var(--brand-muted); pointer-events: none;
}
.edit-user-page .input-icon .form-control,
.edit-user-page .input-icon .form-select {
    padding-left: 42px; height: 46px; border-radius: 10px; border: 1px solid var(--brand-border);
    background-color: #fff; color: var(--brand-text); transition: all .2s;
}
.edit-user-page .input-icon .form-control:focus,
.edit-user-page .input-icon .form-select:focus {
    border-color: var(--brand-mid); box-shadow: 0 0 0 3px rgba(121,81,59,.15);
}
.edit-user-page .input-icon .form-control.is-invalid,
.edit-user-page .input-icon .form-select.is-invalid { border-color: #dc3545; background-image: none; }
.edit-user-page .toggle-pass {
    position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
    background: none; border: 0; color: var(--brand-muted); padding: 6px 8px; cursor: pointer;
}
.edit-user-page .toggle-pass:hover { color: var(--brand-dark); }
.edit-user-page .has-toggle .form-control { padding-right: 44px; }

.edit-user-page .strength { height: 5px; background: #eee3d8; border-radius: 4px; margin-top: 8px; overflow: hidden; }
.edit-user-page .strength span { display: block; height: 100%; width: 0; border-radius: 4px; transition: all .3s; }
.edit-user-page .strength-text, .edit-user-page .match-text { font-size: 12px; margin-top: 5px; min-height: 16px; }

.edit-user-page .error-box {
    background: #fbeceb; border: 1px solid #edcbc6; color: #8a2b22; border-radius: 12px;
    padding: 14px 18px; margin-bottom: 22px;
}
.edit-user-page .error-box ul { margin: 6px 0 0; padding-left: 20px; }

.edit-user-page .form-actions {
    display: flex; justify-content: flex-end; align-items: center; gap: 12px; flex-wrap: wrap;
    padding-top: 22px; margin-top: 8px; border-top: 1px solid var(--brand-border);
}
.edit-user-page .btn-cancel {
    border: 1px solid var(--brand-border); background: #fff; color: var(--brand-text);
    border-radius: 10px; padding: 11px 22px; font-weight: 600; text-decoration: none; transition: all .2s;
}
.edit-user-page .btn-cancel:hover { background: var(--brand-light); color: var(--brand-dark); }
.edit-user-page .btn-submit {
    background: linear-gradient(120deg, var(--brand-dark), var(--brand-mid)); color: #fffaf4; border: 0;
    border-radius: 10px; padding: 11px 26px; font-weight: 700; display: inline-flex; align-items: center;
    gap: 8px; box-shadow: 0 6px 16px rgba(74,38,22,.28); transition: all .2s;
}
.edit-user-page .btn-submit:hover { transform: translateY(-2px); color: #fff; box-shadow: 0 10px 20px rgba(74,38,22,.34); }
.edit-user-page .btn-submit:disabled { opacity: .75; transform: none; cursor: not-allowed; }

@media (max-width: 767px) {
    .edit-user-page .page-hero { padding: 22px; }
    .edit-user-page .form-card-body { padding: 20px; }
    .edit-user-page .summary-meta { margin-left: 0; }
    .edit-user-page .form-actions > * { width: 100%; text-align: center; justify-content: center; }
}
</style>

<div class="container-fluid edit-user-page">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-11">

            <div class="page-hero">
                <div>
                    <h2>Edit User</h2>
                    <p>Update user information and branch assignment.</p>
                </div>
                <a href="{{ route('super-admin.users.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Back to Users
                </a>
            </div>

            <div class="user-summary">
                <div class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}{{ strtoupper(mb_substr(strstr($user->name, ' ') ?: '', 1, 1)) }}</div>
                <div>
                    <div class="summary-name">{{ $user->name }}</div>
                    <div class="summary-email">{{ $user->email }}</div>
                </div>
                <div class="summary-meta">
                    @if($user->branch)
                        <span class="chip chip-branch"><i class="bi bi-shop"></i>{{ $user->branch->branch_name }}</span>
                    @endif
                    @if($user->role)
                        <span class="chip chip-role"><i class="bi bi-person-badge"></i>{{ $user->role->role_name }}</span>
                    @else
                        <span class="chip chip-pending"><i class="bi bi-hourglass-split"></i>Not Assigned</span>
                    @endif
                    @if($user->created_at)
                        <span class="chip chip-branch"><i class="bi bi-calendar3"></i>Joined {{ $user->created_at->format('d M Y') }}</span>
                    @endif
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-header">
                    <div class="header-icon"><i class="bi bi-person-gear"></i></div>
                    <div>
                        <h5>User Information</h5>
                        <small>Fields marked with <span class="text-danger">*</span> are required.</small>
                    </div>
                </div>

                <div class="form-card-body">
                    @if ($errors->any())
                        <div class="error-box">
                            <strong><i class="bi bi-exclamation-triangle me-1"></i> Please correct the following errors:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('super-admin.users.update', $user->id) }}" id="editUserForm">
                        @csrf
                        @method('PUT')

                        <div class="section-title">Personal Information</div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="req">*</span></label>
                                <div class="input-icon">
                                    <i class="bi bi-person lead-icon"></i>
                                    <input type="text" name="name" placeholder="Enter full name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number</label>
                                <div class="input-icon">
                                    <i class="bi bi-telephone lead-icon"></i>
                                    <input type="text" name="phone" placeholder="Enter mobile number"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $user->phone) }}">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address <span class="req">*</span></label>
                                <div class="input-icon">
                                    <i class="bi bi-envelope lead-icon"></i>
                                    <input type="email" name="email" placeholder="Enter email address"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Branch Assignment <span class="req">*</span></label>
                                <div class="input-icon">
                                    <i class="bi bi-shop lead-icon"></i>
                                    <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
                                        <option value="">Select Branch</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ (string) old('branch_id', $user->branch_id) === (string) $branch->id ? 'selected' : '' }}>
                                                {{ $branch->branch_name ?? $branch->name ?? $branch->branch_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="section-title mt-3">Change Password</div>
                        <div class="section-hint">Leave both password fields blank to keep the current password.</div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <div class="input-icon has-toggle">
                                    <i class="bi bi-lock lead-icon"></i>
                                    <input type="password" name="password" id="password" placeholder="Enter new password"
                                           class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                                    <button type="button" class="toggle-pass" data-target="password" tabindex="-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="strength"><span id="strengthBar"></span></div>
                                <div class="strength-text" id="strengthText"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <div class="input-icon has-toggle">
                                    <i class="bi bi-shield-lock lead-icon"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                           placeholder="Confirm new password" class="form-control" autocomplete="new-password">
                                    <button type="button" class="toggle-pass" data-target="password_confirmation" tabindex="-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="match-text" id="matchText"></div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('super-admin.users.index') }}" class="btn-cancel">Cancel</a>
                            <button type="submit" class="btn-submit" id="submitBtn">
                                <i class="bi bi-check-circle"></i> Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pass = document.getElementById('password');
    const conf = document.getElementById('password_confirmation');
    const bar = document.getElementById('strengthBar');
    const sText = document.getElementById('strengthText');
    const mText = document.getElementById('matchText');

    document.querySelectorAll('.toggle-pass').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    function checkStrength() {
        const v = pass.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;
        const levels = [
            {w: '0%', c: '#eee3d8', t: ''},
            {w: '25%', c: '#c0392b', t: 'Weak'},
            {w: '50%', c: '#e67e22', t: 'Fair'},
            {w: '75%', c: '#d4a017', t: 'Good'},
            {w: '100%', c: '#2f8f4e', t: 'Strong'}
        ];
        const l = v ? levels[Math.max(score, 1)] : levels[0];
        bar.style.width = l.w;
        bar.style.background = l.c;
        sText.textContent = l.t ? 'Strength: ' + l.t : '';
        sText.style.color = l.c;
    }

    function checkMatch() {
        if (!conf.value) { mText.textContent = ''; return; }
        const ok = pass.value === conf.value;
        mText.textContent = ok ? 'Passwords match' : 'Passwords do not match';
        mText.style.color = ok ? '#2f8f4e' : '#c0392b';
    }

    pass.addEventListener('input', function () { checkStrength(); checkMatch(); });
    conf.addEventListener('input', checkMatch);

    document.getElementById('editUserForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Updating...';
    });
});
</script>
@endsection