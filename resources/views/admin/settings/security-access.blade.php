
@extends('layouts.admin.app')

@section('title', 'Security & Access')
@section('page-heading', 'Security & Access')

@section('content')
@php
    $recoveryCodes = $recoveryCodes ?? [];
    $isEnabled = (bool) $twoFactorEnabled;
    $isPending = !$isEnabled && !empty($pendingSecret);
@endphp

<div class="security-page">

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="security-alert success-alert" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="security-alert error-alert" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Please correct the following errors</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    {{-- HERO --}}
    <section class="security-hero">
        <div class="hero-content">
            <div class="hero-breadcrumb">
                <i class="bi bi-grid"></i>
                <span>ADMINISTRATION</span>
                <i class="bi bi-chevron-right"></i>
                <span>SETTINGS</span>
                <i class="bi bi-chevron-right"></i>
                <span>SECURITY</span>
            </div>

            <div class="hero-eyebrow">
                <span class="hero-eyebrow-line"></span>
                ACCOUNT PROTECTION
            </div>

            <h2>Security & Access</h2>

            <p>
                Your account deserves an extra layer of protection.
                Manage two-factor authentication and keep your staff access secure.
            </p>

            <div class="hero-tags">
                <span><i class="bi bi-shield-check"></i> Two-factor authentication</span>
                <span><i class="bi bi-phone"></i> Authenticator app</span>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="hero-orbit orbit-one"></div>
            <div class="hero-orbit orbit-two"></div>
            <div class="hero-shield">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <span class="floating-icon floating-one">
                <i class="bi bi-key-fill"></i>
            </span>
            <span class="floating-icon floating-two">
                <i class="bi bi-check-lg"></i>
            </span>
        </div>

        <div class="hero-bottom-decoration"></div>
    </section>

    {{-- PAGE INTRO --}}
    <div class="page-intro">
        <div>
            <span class="section-eyebrow">SECURITY CENTRE</span>
            <h3>Account Protection</h3>
            <p>Manage how your staff account is verified during sign-in.</p>
        </div>

        <div class="security-status {{ $isEnabled ? 'status-enabled' : ($isPending ? 'status-pending' : 'status-disabled') }}">
            <span class="status-indicator"></span>
            <div>
                <strong>
                    {{ $isEnabled ? 'Protection Active' : ($isPending ? 'Setup Pending' : 'Protection Off') }}
                </strong>
                <small>Google Authenticator</small>
            </div>
        </div>
    </div>

    {{-- ACCOUNT INFORMATION --}}
    <section class="security-card account-card">
        <div class="card-heading">
            <div class="heading-icon">
                <i class="bi bi-person-vcard"></i>
            </div>
            <div>
                <span class="card-eyebrow">ACCOUNT DETAILS</span>
                <h4>Staff Account</h4>
                <p>Your authenticator will be connected to this account.</p>
            </div>
        </div>

        <div class="account-details">
            <div class="account-detail">
                <span class="detail-icon"><i class="bi bi-person"></i></span>
                <div>
                    <small>Staff Name</small>
                    <strong>{{ $user->name }}</strong>
                </div>
            </div>

            <div class="account-detail">
                <span class="detail-icon"><i class="bi bi-envelope"></i></span>
                <div>
                    <small>Email Address</small>
                    <strong>{{ $user->email }}</strong>
                </div>
            </div>

            <div class="account-detail">
                <span class="detail-icon"><i class="bi bi-shield-check"></i></span>
                <div>
                    <small>Authentication</small>
                    <strong>{{ $isEnabled ? 'Two-factor protected' : 'Password verification' }}</strong>
                </div>
            </div>
        </div>
    </section>

    {{-- INITIAL SETUP --}}
    @if(!$isEnabled && !$isPending)
        <section class="security-card setup-card">
            <div class="card-heading">
                <div class="heading-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div>
                    <span class="card-eyebrow">RECOMMENDED</span>
                    <h4>Enable Two-Factor Authentication</h4>
                    <p>Add an additional verification step to your admin login.</p>
                </div>
            </div>

            <div class="benefit-grid">
                <div class="benefit-item">
                    <span class="benefit-icon"><i class="bi bi-qr-code-scan"></i></span>
                    <div>
                        <strong>Easy pairing</strong>
                        <p>Connect your phone by scanning a QR code.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <span class="benefit-icon"><i class="bi bi-clock-history"></i></span>
                    <div>
                        <strong>Time-based codes</strong>
                        <p>Generate fresh six-digit verification codes.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <span class="benefit-icon"><i class="bi bi-key"></i></span>
                    <div>
                        <strong>Recovery access</strong>
                        <p>Use one-time backup codes if needed.</p>
                    </div>
                </div>
            </div>

            <div class="action-area">
                <form method="POST" action="{{ route('admin.two-factor.setup') }}">
                    @csrf
                    <button type="submit" class="security-btn primary-btn">
                        <i class="bi bi-shield-plus"></i>
                        Set Up Google Authenticator
                        <i class="bi bi-arrow-right btn-arrow"></i>
                    </button>
                </form>
                <small class="action-caption">
                    <i class="bi bi-lock-fill"></i>
                    Your account security settings are managed securely.
                </small>
            </div>
        </section>
    @endif

    {{-- PENDING SETUP --}}
    @if($isPending && $qrCodeDataUri)
        <section class="security-card setup-card">
            <div class="card-heading">
                <div class="heading-icon">
                    <i class="bi bi-qr-code-scan"></i>
                </div>
                <div>
                    <span class="card-eyebrow">PAIR YOUR DEVICE</span>
                    <h4>Connect Authenticator App</h4>
                    <p>Follow the steps below to activate your account protection.</p>
                </div>
                <span class="pending-pill">Setup pending</span>
            </div>

            <div class="setup-layout">
                <div class="setup-steps">
                    <div class="setup-step">
                        <span class="step-number">01</span>
                        <div>
                            <strong>Install an authenticator app</strong>
                            <p>Open Google Authenticator on your Android or iOS device.</p>
                        </div>
                    </div>

                    <div class="setup-step">
                        <span class="step-number">02</span>
                        <div>
                            <strong>Scan your QR code</strong>
                            <p>Add a new account and scan the QR code displayed here.</p>
                        </div>
                    </div>

                    <div class="setup-step">
                        <span class="step-number">03</span>
                        <div>
                            <strong>Verify your account</strong>
                            <p>Enter the current six-digit code from your authenticator app.</p>
                        </div>
                    </div>
                </div>

                <div class="qr-panel">
                    <div class="qr-panel-heading">
                        <i class="bi bi-qr-code"></i>
                        <span>SCAN TO CONNECT</span>
                    </div>

                    <div class="qr-image">
                        <img src="{{ $qrCodeDataUri }}" alt="Google Authenticator setup QR code">
                    </div>

                    <div class="qr-caption">
                        <strong>ZAPCODEX Bakery</strong>
                        <span>{{ $user->email }}</span>
                    </div>
                </div>
            </div>

            <div class="manual-secret">
                <div>
                    <strong><i class="bi bi-key"></i> Manual setup key</strong>
                    <p>Use this key if you cannot scan the QR code.</p>
                </div>

                <div class="secret-value">
                    <code>{{ $pendingSecret }}</code>
                    <button type="button" class="copy-btn"
                            onclick="copySecurityText(@js($pendingSecret), this)">
                        <i class="bi bi-copy"></i> Copy
                    </button>
                </div>

                <div class="secret-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    Keep this key private. Anyone with this key can generate your verification codes.
                </div>
            </div>

            <div class="verification-panel">
                <div class="verification-heading">
                    <span class="verification-icon"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <strong>Verify & Activate</strong>
                        <p>Enter the six-digit code shown in your authenticator app.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.two-factor.confirm') }}" class="verification-form">
                    @csrf

                    <label for="setup_code">Six-digit verification code</label>
                    <input
                        type="text"
                        id="setup_code"
                        name="code"
                        class="otp-input"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        placeholder="000000"
                        required
                    >

                    <button type="submit" class="security-btn primary-btn">
                        <i class="bi bi-check-circle"></i>
                        Verify & Activate
                    </button>
                </form>
            </div>

            <div class="information-note">
                <i class="bi bi-info-circle-fill"></i>
                Two-factor authentication remains inactive until the verification code is accepted.
            </div>
        </section>
    @endif

    {{-- RECOVERY CODES --}}
    @if($isEnabled && count($recoveryCodes) > 0)
        <section class="security-card recovery-card">
            <div class="card-heading">
                <div class="heading-icon recovery-heading-icon">
                    <i class="bi bi-key-fill"></i>
                </div>
                <div>
                    <span class="card-eyebrow">SAVE THESE SECURELY</span>
                    <h4>Your Recovery Codes</h4>
                    <p>Keep these codes somewhere safe in case you lose access to your phone.</p>
                </div>
            </div>

            <div class="recovery-warning">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Important security notice</strong>
                    <p>Each recovery code can be used only once. Never share these codes with anyone.</p>
                </div>
            </div>

            <div class="recovery-code-grid" id="recoveryCodes">
                @foreach($recoveryCodes as $code)
                    <div class="recovery-code">{{ $code }}</div>
                @endforeach
            </div>

            <div class="recovery-actions">
                <button type="button" class="security-btn secondary-btn" onclick="copyRecoveryCodes(this)">
                    <i class="bi bi-clipboard"></i>
                    Copy All Codes
                </button>

                <button type="button" class="security-btn secondary-btn" onclick="window.print()">
                    <i class="bi bi-printer"></i>
                    Print Codes
                </button>
            </div>

            <div class="recovery-reminder">
                <i class="bi bi-info-circle"></i>
                These plain-text codes are displayed only once. Save them before leaving this page.
            </div>

            <div class="recovery-actions mt-3">
                <a href="{{ auth('web')->user()?->role?->role_code === 'super_admin' ? route('super-admin.dashboard') : route('admin.dashboard') }}" class="security-btn primary-btn">
                    <i class="bi bi-speedometer2"></i>
                    Continue to Dashboard
                </a>
            </div>
        </section>
    @endif

    {{-- ACTIVE STATUS --}}
    @if($isEnabled)
        <section class="security-card enabled-card">
            <div class="enabled-banner">
                <div class="enabled-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div class="enabled-content">
                    <span class="card-eyebrow">YOUR ACCOUNT IS PROTECTED</span>
                    <h4>Google Authenticator Is Active</h4>
                    <p>Your admin login requires an authenticator code or an unused recovery code.</p>
                </div>

                <span class="active-pill">
                    <i class="bi bi-check-circle-fill"></i>
                    Active
                </span>
            </div>

            <div class="enabled-details">
                <div>
                    <i class="bi bi-phone"></i>
                    <span>Authenticator app connected</span>
                </div>
                <div>
                    <i class="bi bi-shield-lock"></i>
                    <span>Login verification required</span>
                </div>
                <div>
                    <i class="bi bi-key"></i>
                    <span>Recovery codes supported</span>
                </div>
            </div>

            <div class="mt-4 pt-3" style="border-top: 1px solid var(--line);">
                <div class="card-heading mb-3">
                    <div class="heading-icon danger-heading-icon">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </div>
                    <div>
                        <span class="card-eyebrow">AUTHENTICATOR CONTROL</span>
                        <h4>Disable Two-Factor Authentication</h4>
                        <p>Turn off authenticator verification for future logins. You can enable it again whenever you want.</p>
                    </div>
                </div>

                <div class="disable-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Two-factor authentication will be turned off. You will remain logged in, and future logins will require only your email and password.
                </div>

                <form method="POST" action="{{ route('admin.two-factor.disable') }}">
                    @csrf

                    <div class="form-grid">
                        <div class="form-field">
                            <label for="disable_password">Current Password</label>
                            <input
                                type="password"
                                id="disable_password"
                                name="password"
                                autocomplete="current-password"
                                placeholder="Enter current password"
                                required
                            >
                        </div>

                        <div class="form-field">
                            <label for="disable_code">Authenticator / Recovery Code</label>
                            <input
                                type="text"
                                id="disable_code"
                                name="code"
                                autocomplete="one-time-code"
                                placeholder="6-digit OTP or recovery code"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="security-btn" style="background: #93473C; color: #fff;">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Disable 2FA
                    </button>
                </form>
            </div>
        </section>
    @endif

</div>

<style>
.security-page {
    --cream: #F8EBDD;
    --cream-light: #FFF9F2;
    --paper: #FFFCF8;
    --peach: #F4D9C7;
    --caramel: #B9854D;
    --caramel-light: #D6B58E;
    --brown: #70401F;
    --brown-dark: #492713;
    --chocolate: #382014;
    --muted: #927B67;
    --line: #EAD9C8;
    --green: #397D51;
    --red: #A3463B;

    color: var(--chocolate);
    font-family: 'DM Sans', sans-serif;
    padding-bottom: 30px;
}

.security-page * {
    box-sizing: border-box;
}

/* ALERTS */
.security-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px 17px;
    border-radius: 13px;
    margin-bottom: 18px;
    font-size: 12px;
}

.security-alert > i { margin-top: 1px; }
.security-alert button {
    margin-left: auto;
    border: 0;
    background: transparent;
    color: inherit;
    cursor: pointer;
}
.success-alert { background: #EAF5EC; color: #28613A; border: 1px solid #CDE5D1; }
.error-alert { background: #FBECE8; color: #923A2F; border: 1px solid #EBCFC7; }
.security-alert ul { margin: 7px 0 0; padding-left: 18px; }

/* HERO */
.security-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 250px;
    padding: 38px 43px;
    overflow: hidden;
    border-radius: 23px;
    color: #FFF8F0;
    background:
        radial-gradient(circle at 80% 30%, rgba(213,173,124,.23), transparent 30%),
        linear-gradient(115deg, #382014 0%, #492713 48%, #80532F 100%);
    box-shadow: 0 12px 30px rgba(73,39,19,.13);
}

.hero-content { position: relative; z-index: 2; max-width: 650px; }

.hero-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 9px;
    color: #DCC5AE;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.35px;
}

.hero-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 29px;
    color: #E5C39D;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.hero-eyebrow-line {
    width: 25px;
    height: 2px;
    background: #D5AD7C;
}

.security-hero h2 {
    margin: 9px 0 10px;
    color: #FFF8F0;
    font: 38px 'DM Serif Display', serif;
    letter-spacing: -.5px;
}

.security-hero p {
    max-width: 550px;
    margin: 0;
    color: #EAD9C8;
    font-size: 12px;
    line-height: 1.9;
}

.hero-tags { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 21px; }

.hero-tags span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 30px;
    background: rgba(255,255,255,.075);
    color: #FFF8F0;
    font-size: 10px;
    font-weight: 700;
}

.hero-visual {
    position: relative;
    width: 190px;
    height: 190px;
    flex: 0 0 190px;
    margin-right: 18px;
}

.hero-orbit {
    position: absolute;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;
}
.orbit-one { inset: 0; }
.orbit-two { inset: 20px; border-style: dashed; }

.hero-shield {
    position: absolute;
    inset: 48px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.23);
    border-radius: 29px;
    background: linear-gradient(145deg, rgba(255,255,255,.17), rgba(255,255,255,.06));
    color: #EACBA7;
    font-size: 53px;
    box-shadow: 0 12px 30px rgba(0,0,0,.12);
}

.floating-icon {
    position: absolute;
    display: grid;
    place-items: center;
    width: 37px;
    height: 37px;
    border: 3px solid #70401F;
    border-radius: 50%;
    background: #D5AD7C;
    color: #492713;
}
.floating-one { top: 10px; right: 18px; }
.floating-two { bottom: 9px; left: 10px; background: #E8D6BB; }

.hero-bottom-decoration {
    position: absolute;
    right: -60px;
    bottom: -130px;
    width: 260px;
    height: 260px;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 50%;
}

/* PAGE INTRO */
.page-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin: 31px 2px 18px;
}

.section-eyebrow, .card-eyebrow {
    display: block;
    color: var(--caramel);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.page-intro h3 {
    margin: 5px 0;
    color: var(--brown-dark);
    font: 24px 'DM Serif Display', serif;
}
.page-intro p { margin: 0; color: var(--muted); font-size: 11px; }

.security-status {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 175px;
    padding: 12px 16px;
    border: 1px solid var(--line);
    border-radius: 13px;
    background: var(--paper);
}

.status-indicator {
    width: 10px;
    height: 10px;
    flex: 0 0 10px;
    border-radius: 50%;
    background: #C28B49;
}
.status-enabled .status-indicator { background: #3D9462; box-shadow: 0 0 0 4px #E5F1E7; }
.status-pending .status-indicator { background: #D49A43; }
.status-disabled .status-indicator { background: #B9854D; }

.security-status strong, .security-status small { display: block; }
.security-status strong { color: var(--brown-dark); font-size: 12px; }
.security-status small { margin-top: 3px; color: var(--muted); font-size: 9px; }

/* CARDS */
.security-card {
    margin-bottom: 18px;
    padding: 25px;
    border: 1px solid var(--line);
    border-radius: 19px;
    background: var(--paper);
    box-shadow: 0 5px 19px rgba(73,39,19,.045);
}

.card-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 23px;
}

.heading-icon {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    border: 1px solid #EAD7C1;
    border-radius: 14px;
    background: var(--cream);
    color: var(--brown);
    font-size: 21px;
}

.card-heading h4, .enabled-content h4 {
    margin: 4px 0;
    color: var(--brown-dark);
    font: 20px 'DM Serif Display', serif;
}
.card-heading p, .enabled-content p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.7;
}

/* ACCOUNT */
.account-details {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}

.account-detail {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 15px;
    border: 1px solid var(--line);
    border-radius: 13px;
    background: #FFFEFC;
}

.detail-icon {
    display: grid;
    place-items: center;
    width: 37px;
    height: 37px;
    flex: 0 0 37px;
    border-radius: 11px;
    background: var(--cream);
    color: var(--brown);
    font-size: 16px;
}

.account-detail small, .account-detail strong { display: block; overflow-wrap: anywhere; }
.account-detail small { margin-bottom: 5px; color: var(--muted); font-size: 9px; }
.account-detail strong { color: var(--brown-dark); font-size: 11px; }

/* BENEFITS */
.benefit-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 23px;
}

.benefit-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 15px;
    border: 1px solid var(--line);
    border-radius: 13px;
    background: #FFFEFC;
}

.benefit-icon {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    border-radius: 10px;
    background: var(--cream);
    color: var(--caramel);
    font-size: 17px;
}

.benefit-item strong { display: block; color: var(--brown-dark); font-size: 11px; }
.benefit-item p { margin: 5px 0 0; color: var(--muted); font-size: 10px; line-height: 1.6; }

/* BUTTONS */
.security-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 43px;
    padding: 11px 17px;
    border: 0;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
}

.security-btn:hover { transform: translateY(-2px); }
.primary-btn {
    background: linear-gradient(110deg, #70401F, #8C5B34);
    color: #FFF8F0;
    box-shadow: 0 5px 13px rgba(73,39,19,.14);
}
.primary-btn:hover { background: #492713; box-shadow: 0 7px 16px rgba(73,39,19,.2); }
.btn-arrow { margin-left: 5px; }

.secondary-btn {
    border: 1px solid var(--line);
    background: var(--cream);
    color: var(--brown);
}
.secondary-btn:hover { background: var(--cream-light); }

.danger-btn { background: #9B4136; color: #fff; }
.danger-btn:hover { background: #823329; }

.action-caption {
    display: block;
    margin-top: 11px;
    color: var(--muted);
    font-size: 9px;
}
.action-caption i { margin-right: 5px; color: var(--caramel); }

/* PENDING SETUP */
.pending-pill {
    margin-left: auto;
    padding: 7px 10px;
    border-radius: 30px;
    background: #FFF0D8;
    color: #805D28;
    font-size: 9px;
    font-weight: 800;
}

.setup-layout {
    display: grid;
    grid-template-columns: 1fr 270px;
    gap: 25px;
    align-items: center;
}

.setup-steps { display: grid; gap: 22px; }

.setup-step {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.step-number {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    flex: 0 0 36px;
    border: 1px solid var(--line);
    border-radius: 11px;
    background: var(--cream);
    color: var(--brown);
    font-size: 11px;
    font-weight: 800;
}

.setup-step strong { display: block; margin: 2px 0 5px; color: var(--brown-dark); font-size: 12px; }
.setup-step p { margin: 0; color: var(--muted); font-size: 10px; line-height: 1.7; }

.qr-panel {
    padding: 17px;
    border: 1px solid var(--line);
    border-radius: 16px;
    background: #fff;
    text-align: center;
}

.qr-panel-heading {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    margin-bottom: 13px;
    color: var(--caramel);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.qr-image img { display: block; width: 190px; max-width: 100%; height: auto; margin: auto; }
.qr-caption strong, .qr-caption span { display: block; }
.qr-caption strong { margin-top: 11px; color: var(--brown-dark); font-size: 11px; }
.qr-caption span { margin-top: 4px; color: var(--muted); font-size: 9px; overflow-wrap: anywhere; }

/* SECRET KEY */
.manual-secret {
    margin-top: 23px;
    padding: 16px;
    border: 1px dashed var(--caramel-light);
    border-radius: 13px;
    background: #FFFEFC;
}

.manual-secret > div:first-child strong { color: var(--brown-dark); font-size: 11px; }
.manual-secret > div:first-child p { margin: 5px 0 12px; color: var(--muted); font-size: 10px; }

.secret-value {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 12px;
    border: 1px solid var(--line);
    border-radius: 9px;
    background: #fff;
}

.secret-value code { overflow-wrap: anywhere; color: var(--brown); font-size: 12px; font-weight: 800; letter-spacing: 1px; }
.copy-btn {
    flex: 0 0 auto;
    padding: 8px 10px;
    border: 0;
    border-radius: 8px;
    background: var(--cream);
    color: var(--brown);
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.secret-warning {
    display: flex;
    gap: 7px;
    margin-top: 10px;
    color: #896536;
    font-size: 9px;
    line-height: 1.6;
}

/* VERIFICATION */
.verification-panel {
    margin-top: 22px;
    padding: 19px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: #FFFEFC;
}

.verification-heading { display: flex; align-items: center; gap: 11px; margin-bottom: 16px; }
.verification-icon {
    display: grid;
    place-items: center;
    width: 37px;
    height: 37px;
    flex: 0 0 37px;
    border-radius: 11px;
    background: #E7F2E8;
    color: var(--green);
    font-size: 17px;
}
.verification-heading strong { color: var(--brown-dark); font-size: 12px; }
.verification-heading p { margin: 4px 0 0; color: var(--muted); font-size: 10px; }

.verification-form { max-width: 410px; }
.verification-form label, .form-field label {
    display: block;
    margin-bottom: 8px;
    color: var(--brown-dark);
    font-size: 10px;
    font-weight: 800;
}

.otp-input {
    display: block;
    width: 100%;
    margin-bottom: 13px;
    padding: 12px;
    border: 1px solid var(--line);
    border-radius: 10px;
    outline: none;
    background: #fff;
    color: var(--brown-dark);
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 9px;
    text-align: center;
}
.otp-input:focus, .form-field input:focus {
    border-color: var(--caramel);
    box-shadow: 0 0 0 3px rgba(185,133,77,.12);
}

.information-note {
    display: flex;
    gap: 8px;
    margin-top: 17px;
    padding: 12px 14px;
    border-radius: 10px;
    background: var(--cream);
    color: var(--muted);
    font-size: 10px;
    line-height: 1.6;
}
.information-note i { color: var(--caramel); }

/* RECOVERY CODES */
.recovery-card { border-color: #E2D0AD; }
.recovery-heading-icon { background: #F8EBD3; color: #8A652D; }

.recovery-warning {
    display: flex;
    gap: 11px;
    padding: 14px;
    border: 1px solid #F0DCB5;
    border-radius: 11px;
    background: #FFF5E4;
    color: #795322;
}
.recovery-warning > i { margin-top: 2px; }
.recovery-warning strong { display: block; font-size: 11px; }
.recovery-warning p { margin: 4px 0 0; font-size: 10px; line-height: 1.6; }

.recovery-code-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin: 17px 0;
}

.recovery-code {
    padding: 13px;
    border: 1px solid var(--line);
    border-radius: 9px;
    background: #fff;
    color: var(--brown-dark);
    font: 800 12px monospace;
    letter-spacing: 1px;
    text-align: center;
}

.recovery-actions { display: flex; flex-wrap: wrap; gap: 10px; }
.recovery-reminder {
    display: flex;
    gap: 7px;
    margin-top: 14px;
    color: var(--muted);
    font-size: 10px;
}

/* ACTIVE STATUS */
.enabled-card { border-color: #CFE2D2; }

.enabled-banner { display: flex; align-items: center; gap: 15px; }
.enabled-icon {
    display: grid;
    place-items: center;
    width: 53px;
    height: 53px;
    flex: 0 0 53px;
    border-radius: 16px;
    background: #E6F2E8;
    color: var(--green);
    font-size: 25px;
}

.enabled-content { flex: 1; min-width: 0; }
.active-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 30px;
    background: #E6F2E8;
    color: #35784B;
    font-size: 9px;
    font-weight: 800;
}

.enabled-details {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 23px;
    margin-top: 21px;
    padding-top: 17px;
    border-top: 1px solid var(--line);
}

.enabled-details div {
    display: flex;
    align-items: center;
    gap: 7px;
    color: var(--muted);
    font-size: 10px;
}
.enabled-details i { color: var(--green); }

/* DISABLE */
.danger-heading-icon { background: #F9E8E4; color: var(--red); }

.disable-warning {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 18px;
    padding: 12px 14px;
    border-radius: 10px;
    background: #FBF0EC;
    color: #93473C;
    font-size: 10px;
    line-height: 1.6;
}

.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; }
.form-field { min-width: 0; margin-bottom: 17px; }
.form-field input {
    width: 100%;
    padding: 12px 13px;
    border: 1px solid var(--line);
    border-radius: 9px;
    outline: none;
    background: #fff;
    color: var(--brown-dark);
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .hero-visual { width: 145px; height: 145px; flex-basis: 145px; }
    .hero-shield { inset: 37px; font-size: 42px; }
    .setup-layout { grid-template-columns: 1fr 235px; }
    .account-details { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 767px) {
    .security-hero { min-height: auto; padding: 28px 23px; }
    .security-hero h2 { font-size: 31px; }
    .hero-visual { width: 95px; height: 95px; flex-basis: 95px; margin: 0; }
    .hero-shield { inset: 23px; border-radius: 18px; font-size: 29px; }
    .orbit-two { inset: 10px; }
    .floating-icon { width: 27px; height: 27px; font-size: 11px; }
    .page-intro { align-items: flex-start; flex-direction: column; }
    .security-card { padding: 19px; }
    .benefit-grid { grid-template-columns: 1fr; }
    .setup-layout { grid-template-columns: 1fr; }
    .qr-panel { width: 100%; max-width: 310px; margin: 0 auto; }
    .enabled-banner { align-items: flex-start; flex-wrap: wrap; }
}

@media (max-width: 520px) {
    .hero-visual { display: none; }
    .account-details, .form-grid { grid-template-columns: 1fr; }
    .card-heading { align-items: flex-start; }
    .card-heading h4, .enabled-content h4 { font-size: 18px; }
    .pending-pill { margin-left: 0; }
    .recovery-code-grid { grid-template-columns: 1fr; }
    .security-btn { width: 100%; }
    .recovery-actions { flex-direction: column; }
    .secret-value { align-items: flex-start; }
    .enabled-details { flex-direction: column; }
}

/* PRINT RECOVERY CODES ONLY */
@media print {
    @page { margin: 15mm; }

    body * { visibility: hidden !important; }

    #recoveryCodes,
    #recoveryCodes * { visibility: visible !important; }

    #recoveryCodes {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    #recoveryCodes::before {
        content: "ZAPCODEX Bakery - Account Recovery Codes";
        display: block;
        margin-bottom: 20px;
        color: #382014;
        font-size: 18px;
        font-weight: bold;
    }

    .recovery-code {
        break-inside: avoid;
        border: 1px solid #999;
    }
}
</style>

<script>
function copySecurityText(value, button) {
    const original = button.innerHTML;

    navigator.clipboard.writeText(value).then(function () {
        button.innerHTML = '<i class="bi bi-check2"></i> Copied';
        setTimeout(function () {
            button.innerHTML = original;
        }, 1800);
    }).catch(function () {
        alert('Unable to copy automatically. Please copy the key manually.');
    });
}

function copyRecoveryCodes(button) {
    const codes = Array.from(
        document.querySelectorAll('#recoveryCodes .recovery-code')
    ).map(function (element) {
        return element.textContent.trim();
    }).join('\n');

    const original = button.innerHTML;

    navigator.clipboard.writeText(codes).then(function () {
        button.innerHTML = '<i class="bi bi-check2"></i> Copied';
        setTimeout(function () {
            button.innerHTML = original;
        }, 1800);
    }).catch(function () {
        alert('Unable to copy automatically. Please copy the codes manually.');
    });
}
</script>
@endsection


