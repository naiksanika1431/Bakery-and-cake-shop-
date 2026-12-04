@extends('layouts.admin.app')

@section('title', 'Branch Details')
@section('page-heading', 'Branch Details')

@section('content')
<div class="branch-settings-page">

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="branch-alert success-alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="branch-alert error-alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Please correct the following errors:</strong>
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

    {{-- PAGE HERO --}}
    <div class="branch-hero">
        <div class="hero-content">
            <div class="hero-breadcrumb">
                <i class="bi bi-gear"></i>
                <span>ADMIN SETTINGS</span>
                <i class="bi bi-chevron-right"></i>
                <span>COMPANY & BRANCH</span>
            </div>

            <span class="hero-label">BUSINESS CONFIGURATION</span>
            <h2>Branch Details</h2>

            <p>
                Manage your bakery branch profile, branding, contact information
                and business location from one place.
            </p>

            <div class="hero-tags">
                <span><i class="bi bi-shield-check"></i> Secure Settings</span>
                <span><i class="bi bi-shop"></i> Branch Management</span>
            </div>
        </div>

        <div class="hero-art">
            <div class="hero-ring ring-one"></div>
            <div class="hero-ring ring-two"></div>
            <div class="hero-art-icon">
                <i class="bi bi-shop-window"></i>
            </div>
            <span class="hero-decoration decoration-one"><i class="bi bi-stars"></i></span>
            <span class="hero-decoration decoration-two"><i class="bi bi-flower1"></i></span>
        </div>
    </div>

    {{-- PAGE INTRO --}}
    <div class="section-heading">
        <div>
            <span class="section-kicker">YOUR BUSINESS LOCATION</span>
            <h3>Branch Information</h3>
            <p>Keep your branch profile accurate and up to date.</p>
        </div>

        <div class="branch-count">
            <div class="count-icon">
                <i class="bi bi-buildings"></i>
            </div>
            <div>
                <strong>{{ $branches->count() }}</strong>
                <span>{{ Str::plural('Branch', $branches->count()) }} Available</span>
            </div>
        </div>
    </div>

    {{-- BRANCH PROFILES --}}
    @forelse($branches as $branch)

        <section class="branch-card">

            {{-- BRANCH HEADER --}}
            <div class="branch-card-header">
                <div class="branch-identity">
                    <div class="branch-identity-icon">
                        <i class="bi bi-shop"></i>
                    </div>

                    <div>
                        <span class="card-kicker">BRANCH PROFILE</span>
                        <h3>{{ $branch->branch_name }}</h3>
                        <p>
                            <i class="bi bi-geo-alt"></i>
                            {{ $branch->city ?: 'Location not specified' }}
                            @if($branch->state)
                                , {{ $branch->state }}
                            @endif
                        </p>
                    </div>
                </div>

                <span class="active-status">
                    <span class="status-dot"></span>
                    Active Branch
                </span>
            </div>

            <div class="branch-card-body">

                <form
                    method="POST"
                    action="{{ route('admin.settings.branch.update', $branch->id) }}"
                    enctype="multipart/form-data"
                    class="branch-form"
                >
                    @csrf
                    @method('PUT')

                    {{-- BRANDING --}}
                    <div class="form-section">
                        <div class="form-section-heading">
                            <div class="section-icon">
                                <i class="bi bi-image"></i>
                            </div>
                            <div>
                                <h4>Branch Branding</h4>
                                <p>Upload a professional logo for your bakery branch.</p>
                            </div>
                        </div>

                        <div class="logo-upload-card">
                            <div class="logo-preview"
                                 id="logoPreviewBox{{ $branch->id }}">

                                @if($branch->logo)
                                    <img
                                        id="logoPreview{{ $branch->id }}"
                                        src="{{ asset('storage/' . ltrim($branch->logo, '/')) }}"
                                        alt="{{ $branch->branch_name }} logo"
                                    >
                                    <div class="logo-placeholder"
                                         id="logoPlaceholder{{ $branch->id }}"
                                         style="display:none;">
                                        <i class="bi bi-shop"></i>
                                        <span>Your Logo</span>
                                    </div>
                                @else
                                    <div class="logo-placeholder"
                                         id="logoPlaceholder{{ $branch->id }}">
                                        <i class="bi bi-shop"></i>
                                        <span>Your Logo</span>
                                    </div>

                                    <img
                                        id="logoPreview{{ $branch->id }}"
                                        src=""
                                        alt="Branch logo preview"
                                        style="display:none;"
                                    >
                                @endif

                                <div class="logo-overlay">
                                    <i class="bi bi-camera"></i>
                                </div>
                            </div>

                            <div class="logo-upload-content">
                                <h5>Branch Logo</h5>
                                <p>
                                    Choose a clear image that represents your bakery.
                                    A square image with a transparent or clean background
                                    works best.
                                </p>

                                <label
                                    class="upload-button"
                                    for="branch_logo_{{ $branch->id }}"
                                >
                                    <i class="bi bi-cloud-arrow-up"></i>
                                    Upload / Replace Logo
                                </label>

                                <input
                                    type="file"
                                    id="branch_logo_{{ $branch->id }}"
                                    name="logo"
                                    class="logo-input"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    data-preview="logoPreview{{ $branch->id }}"
                                    data-placeholder="logoPlaceholder{{ $branch->id }}"
                                >

                                <span class="upload-hint">
                                    <i class="bi bi-info-circle"></i>
                                    JPG, JPEG, PNG or WebP · Maximum 2 MB
                                </span>

                                @error('logo')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    {{-- BASIC INFORMATION --}}
                    <div class="form-section">
                        <div class="form-section-heading">
                            <div class="section-icon">
                                <i class="bi bi-info-circle"></i>
                            </div>
                            <div>
                                <h4>Basic Information</h4>
                                <p>Branch identity and ownership information.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <div class="form-field">
                                <label for="branch_name_{{ $branch->id }}">
                                    Branch Name <span class="required">*</span>
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-shop input-icon"></i>
                                    <input
                                        type="text"
                                        id="branch_name_{{ $branch->id }}"
                                        name="branch_name"
                                        value="{{ $branches->count() === 1 ? old('branch_name', $branch->branch_name) : $branch->branch_name }}"
                                        maxlength="150"
                                        placeholder="Enter branch name"
                                        required
                                    >
                                </div>
                                @error('branch_name')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label for="owner_name_{{ $branch->id }}">
                                    Branch Owner Name
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-person input-icon"></i>
                                    <input
                                        type="text"
                                        id="owner_name_{{ $branch->id }}"
                                        name="owner_name"
                                        value="{{ $branches->count() === 1 ? old('owner_name', $branch->owner_name) : $branch->owner_name }}"
                                        maxlength="150"
                                        placeholder="Enter owner name"
                                    >
                                </div>
                                @error('owner_name')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label for="branch_code_{{ $branch->id }}">
                                    Branch Code
                                    <span class="readonly-badge">
                                        <i class="bi bi-lock-fill"></i> Read Only
                                    </span>
                                </label>
                                <div class="input-wrap readonly-wrap">
                                    <i class="bi bi-upc-scan input-icon"></i>
                                    <input
                                        type="text"
                                        id="branch_code_{{ $branch->id }}"
                                        value="{{ $branch->branch_code }}"
                                        disabled
                                    >
                                    <i class="bi bi-lock-fill readonly-icon"></i>
                                </div>
                                <small class="field-hint">
                                    Only Super Admin can change the branch code.
                                </small>
                            </div>

                            <div class="form-field">
                                <label for="website_{{ $branch->id }}">
                                    Branch Website
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-globe input-icon"></i>
                                    <input
                                        type="url"
                                        id="website_{{ $branch->id }}"
                                        name="website"
                                        value="{{ $branches->count() === 1 ? old('website', $branch->website) : $branch->website }}"
                                        maxlength="255"
                                        placeholder="https://example.com"
                                    >
                                </div>
                                @error('website')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="section-divider"></div>

                    {{-- CONTACT INFORMATION --}}
                    <div class="form-section">
                        <div class="form-section-heading">
                            <div class="section-icon">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div>
                                <h4>Contact Information</h4>
                                <p>Manage your branch phone, WhatsApp and email contacts.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            {{-- EMAIL --}}
                            <div class="form-field">
                                <label for="branch_email_{{ $branch->id }}">
                                    Email Address
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-envelope input-icon"></i>
                                    <input
                                        type="email"
                                        id="branch_email_{{ $branch->id }}"
                                        name="email"
                                        value="{{ $branches->count() === 1 ? old('email', $branch->email) : $branch->email }}"
                                        maxlength="150"
                                        placeholder="branch@example.com"
                                        autocomplete="email"
                                    >
                                </div>
                                @error('email')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- PHONE --}}
                            <div class="form-field">
                                <label for="branch_phone_{{ $branch->id }}">
                                    Branch Phone Number
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-telephone input-icon"></i>
                                    <input
                                        type="tel"
                                        id="branch_phone_{{ $branch->id }}"
                                        name="phone"
                                        value="{{ $branches->count() === 1 ? old('phone', $branch->phone) : $branch->phone }}"
                                        maxlength="20"
                                        placeholder="Enter branch contact number"
                                        autocomplete="tel"
                                    >
                                </div>
                                <small class="field-hint">
                                    Primary contact number for your branch.
                                </small>
                                @error('phone')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- WHATSAPP --}}
                            <div class="form-field">
                                <label for="branch_whatsapp_{{ $branch->id }}">
                                    WhatsApp Number
                                    <span class="optional-badge">Optional</span>
                                </label>
                                <div class="input-wrap whatsapp-wrap">
                                    <i class="bi bi-whatsapp input-icon whatsapp-icon"></i>
                                    <input
                                        type="tel"
                                        id="branch_whatsapp_{{ $branch->id }}"
                                        name="whatsapp_number"
                                        value="{{ $branches->count() === 1 ? old('whatsapp_number', $branch->whatsapp_number) : $branch->whatsapp_number }}"
                                        maxlength="20"
                                        placeholder="Enter WhatsApp number"
                                        autocomplete="tel"
                                    >
                                </div>
                                <small class="field-hint">
                                    <i class="bi bi-chat-dots"></i>
                                    Customers can contact your branch through WhatsApp.
                                </small>
                                @error('whatsapp_number')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="section-divider"></div>

                    {{-- LOCATION --}}
                    <div class="form-section">
                        <div class="form-section-heading">
                            <div class="section-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <h4>Location Information</h4>
                                <p>Enter the physical address of your bakery branch.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <div class="form-field full-width">
                                <label for="branch_address_{{ $branch->id }}">
                                    Street Address
                                </label>
                                <div class="input-wrap textarea-wrap">
                                    <i class="bi bi-pin-map input-icon"></i>
                                    <textarea
                                        id="branch_address_{{ $branch->id }}"
                                        name="address"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Enter complete branch address"
                                    >{{ $branches->count() === 1 ? old('address', $branch->address) : $branch->address }}</textarea>
                                </div>
                                @error('address')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label for="branch_city_{{ $branch->id }}">
                                    City
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-buildings input-icon"></i>
                                    <input
                                        type="text"
                                        id="branch_city_{{ $branch->id }}"
                                        name="city"
                                        value="{{ $branches->count() === 1 ? old('city', $branch->city) : $branch->city }}"
                                        maxlength="100"
                                        placeholder="Enter city"
                                    >
                                </div>
                                @error('city')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label for="branch_state_{{ $branch->id }}">
                                    State
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-map input-icon"></i>
                                    <input
                                        type="text"
                                        id="branch_state_{{ $branch->id }}"
                                        name="state"
                                        value="{{ $branches->count() === 1 ? old('state', $branch->state) : $branch->state }}"
                                        maxlength="100"
                                        placeholder="Enter state"
                                    >
                                </div>
                                @error('state')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label for="branch_pincode_{{ $branch->id }}">
                                    PIN Code
                                </label>
                                <div class="input-wrap">
                                    <i class="bi bi-mailbox input-icon"></i>
                                    <input
                                        type="text"
                                        id="branch_pincode_{{ $branch->id }}"
                                        name="pincode"
                                        value="{{ $branches->count() === 1 ? old('pincode', $branch->pincode) : $branch->pincode }}"
                                        maxlength="6"
                                        inputmode="numeric"
                                        pattern="[0-9]{6}"
                                        placeholder="6-digit PIN code"
                                    >
                                </div>
                                @error('pincode')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- SAVE FOOTER --}}
                    <div class="form-footer">
                        <div class="footer-note">
                            <i class="bi bi-shield-check"></i>
                            <span>Your branch information is securely stored.</span>
                        </div>

                        <button type="submit" class="btn-save">
                            <i class="bi bi-check2-circle"></i>
                            Save Branch Details
                            <i class="bi bi-arrow-right save-arrow"></i>
                        </button>
                    </div>

                </form>
            </div>
        </section>

    @empty
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-shop"></i>
            </div>
            <h4>No Accessible Branches</h4>
            <p>There are currently no active branches available for your account.</p>
        </div>
    @endforelse

</div>

<style>
.branch-settings-page {
    --branch-brown: #4A2616;
    --branch-brown-light: #75452f;
    --branch-cream: #f9efe3;
    --branch-paper: #fffdf9;
    --branch-text: #493329;
    --branch-muted: #8c796e;
    --branch-border: #ecdfd2;
    --branch-gold: #c69a64;
    color: var(--branch-text);
    font-family: 'DM Sans', sans-serif;
    padding-bottom: 25px;
}

/* ALERTS */
.branch-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 17px;
    margin-bottom: 20px;
    border-radius: 10px;
    font-size: 13px;
}

.success-alert {
    background: #edf7ef;
    color: #28643a;
    border: 1px solid #cce6d1;
}

.error-alert {
    background: #fff1ef;
    color: #a63e32;
    border: 1px solid #f1d0cb;
}

.branch-alert > i {
    font-size: 17px;
    margin-top: 1px;
}

.branch-alert ul {
    margin: 7px 0 0;
    padding-left: 18px;
}

.branch-alert button {
    margin-left: auto;
    border: 0;
    background: transparent;
    color: inherit;
    cursor: pointer;
}

/* HERO */
.branch-hero {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 225px;
    overflow: hidden;
    padding: 30px 38px;
    margin-bottom: 30px;
    border-radius: 18px;
    background: linear-gradient(115deg, #3d1e12 0%, #592f1d 55%, #805137 100%);
    box-shadow: 0 12px 30px rgba(74,38,22,.13);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.hero-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 16px;
    color: #d9b99d;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.hero-label {
    display: inline-block;
    margin-bottom: 7px;
    color: #e3bd91;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 2px;
}

.hero-content h2 {
    margin: 0 0 10px;
    color: #fffaf3;
    font-family: 'DM Serif Display', serif;
    font-size: 34px;
}

.hero-content > p {
    max-width: 540px;
    margin: 0;
    color: #e8d5c5;
    font-size: 13px;
    line-height: 1.8;
}

.hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 19px;
}

.hero-tags span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 30px;
    background: rgba(255,255,255,.08);
    color: #fff5e9;
    font-size: 10px;
    font-weight: 700;
}

.hero-art {
    position: relative;
    display: grid;
    place-items: center;
    width: 190px;
    height: 165px;
    flex-shrink: 0;
}

.hero-ring {
    position: absolute;
    border: 1px solid rgba(255,239,220,.16);
    border-radius: 50%;
}

.ring-one {
    width: 155px;
    height: 155px;
}

.ring-two {
    width: 120px;
    height: 120px;
}

.hero-art-icon {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    width: 91px;
    height: 91px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 25px;
    background: linear-gradient(145deg, rgba(255,255,255,.2), rgba(255,255,255,.06));
    color: #f4d5ad;
    font-size: 43px;
    box-shadow: 0 10px 30px rgba(0,0,0,.12);
}

.hero-decoration {
    position: absolute;
    color: #e4bd8d;
    font-size: 21px;
}

.decoration-one {
    top: 9px;
    right: 15px;
}

.decoration-two {
    bottom: 9px;
    left: 12px;
}

/* PAGE INTRO */
.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 17px;
}

.section-kicker,
.card-kicker {
    display: block;
    margin-bottom: 6px;
    color: #b1845d;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1.5px;
}

.section-heading h3 {
    margin: 0 0 5px;
    color: var(--branch-brown);
    font-family: 'DM Serif Display', serif;
    font-size: 24px;
}

.section-heading p {
    margin: 0;
    color: var(--branch-muted);
    font-size: 12px;
}

.branch-count {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 15px;
    border: 1px solid var(--branch-border);
    border-radius: 12px;
    background: var(--branch-paper);
}

.count-icon {
    display: grid;
    place-items: center;
    width: 37px;
    height: 37px;
    border-radius: 9px;
    background: var(--branch-cream);
    color: var(--branch-brown);
    font-size: 17px;
}

.branch-count strong,
.branch-count span {
    display: block;
}

.branch-count strong {
    color: var(--branch-brown);
    font-size: 17px;
    line-height: 1.2;
}

.branch-count span {
    margin-top: 3px;
    color: var(--branch-muted);
    font-size: 10px;
}

/* BRANCH CARD */
.branch-card {
    overflow: hidden;
    border: 1px solid var(--branch-border);
    border-radius: 15px;
    background: var(--branch-paper);
    box-shadow: 0 5px 20px rgba(74,38,22,.045);
}

.branch-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 19px 24px;
    border-bottom: 1px solid var(--branch-border);
    background: linear-gradient(110deg, #fffaf3, #fffdf9);
}

.branch-identity {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.branch-identity-icon {
    display: grid;
    place-items: center;
    width: 47px;
    height: 47px;
    flex-shrink: 0;
    border: 1px solid #ead9c6;
    border-radius: 12px;
    background: var(--branch-cream);
    color: var(--branch-brown);
    font-size: 21px;
}

.branch-identity h3 {
    margin: 0 0 4px;
    color: var(--branch-brown);
    font-family: 'DM Serif Display', serif;
    font-size: 20px;
}

.branch-identity p {
    margin: 0;
    color: var(--branch-muted);
    font-size: 11px;
}

.branch-identity p i {
    margin-right: 4px;
}

.active-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    border: 1px solid #d6e9d8;
    border-radius: 30px;
    background: #f0f8f0;
    color: #397347;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #4c9b5d;
}

.branch-card-body {
    padding: 25px;
}

/* FORM SECTIONS */
.form-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 19px;
}

.section-icon {
    display: grid;
    place-items: center;
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 10px;
    background: var(--branch-cream);
    color: var(--branch-brown);
    font-size: 17px;
}

.form-section-heading h4 {
    margin: 0 0 4px;
    color: var(--branch-brown);
    font-size: 14px;
    font-weight: 800;
}

.form-section-heading p {
    margin: 0;
    color: var(--branch-muted);
    font-size: 11px;
}

.section-divider {
    height: 1px;
    margin: 25px 0;
    background: var(--branch-border);
}

/* LOGO UPLOAD */
.logo-upload-card {
    display: flex;
    align-items: center;
    gap: 21px;
    padding: 17px;
    border: 1px dashed #ddc8b4;
    border-radius: 12px;
    background: #fffaf4;
}

.logo-preview {
    position: relative;
    display: grid;
    place-items: center;
    width: 118px;
    height: 118px;
    flex-shrink: 0;
    overflow: hidden;
    border: 1px solid #eadbc9;
    border-radius: 13px;
    background: #fff;
}

.logo-preview > img {
    width: 100%;
    height: 100%;
    padding: 7px;
    object-fit: contain;
}

.logo-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    color: #b69b83;
    font-size: 10px;
    font-weight: 700;
}

.logo-placeholder i {
    font-size: 35px;
}

.logo-overlay {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    background: rgba(61,30,18,.55);
    color: #fff;
    font-size: 24px;
    opacity: 0;
    transition: opacity .2s;
    pointer-events: none;
}

.logo-preview:hover .logo-overlay {
    opacity: 1;
}

.logo-upload-content h5 {
    margin: 0 0 6px;
    color: var(--branch-brown);
    font-size: 13px;
    font-weight: 800;
}

.logo-upload-content p {
    max-width: 440px;
    margin: 0 0 12px;
    color: var(--branch-muted);
    font-size: 11px;
    line-height: 1.7;
}

.logo-input {
    display: none;
}

.upload-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border: 1px solid #d7c2ad;
    border-radius: 7px;
    background: #fff;
    color: var(--branch-brown);
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: all .2s;
}

.upload-button:hover {
    border-color: var(--branch-brown);
    background: var(--branch-cream);
    transform: translateY(-1px);
}

.upload-hint {
    display: block;
    margin-top: 9px;
    color: var(--branch-muted);
    font-size: 10px;
}

/* FORM GRID AND INPUTS */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px 23px;
}

.form-field {
    min-width: 0;
}

.form-field.full-width {
    grid-column: 1 / -1;
}

.form-field > label {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 8px;
    color: #563827;
    font-size: 11px;
    font-weight: 800;
}

.required {
    color: #c34b3e;
}

.optional-badge {
    padding: 3px 7px;
    border-radius: 20px;
    background: #f1eee9;
    color: #81766d;
    font-size: 9px;
    font-weight: 800;
}

.readonly-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 7px;
    border-radius: 20px;
    background: #f0ede8;
    color: #81766d;
    font-size: 9px;
    font-weight: 800;
}

.input-wrap {
    position: relative;
}

.input-icon {
    position: absolute;
    top: 50%;
    left: 13px;
    z-index: 1;
    color: #a18b7a;
    font-size: 14px;
    transform: translateY(-50%);
    pointer-events: none;
}

.input-wrap input,
.input-wrap textarea {
    display: block;
    width: 100%;
    min-height: 43px;
    padding: 10px 13px 10px 38px;
    border: 1px solid #e8dbcf;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: var(--branch-text);
    font-family: inherit;
    font-size: 12px;
    transition: border-color .2s, box-shadow .2s, background .2s;
}

.input-wrap input::placeholder,
.input-wrap textarea::placeholder {
    color: #b4a59a;
}

.input-wrap input:focus,
.input-wrap textarea:focus {
    border-color: #986b4e;
    background: #fffefa;
    box-shadow: 0 0 0 3px rgba(116,69,47,.09);
}

.input-wrap input:disabled {
    border-color: #e6ded6;
    background: #f4f1ed;
    color: #85796f;
    cursor: not-allowed;
}

.readonly-icon {
    position: absolute;
    top: 50%;
    right: 13px;
    color: #9d8d81;
    font-size: 12px;
    transform: translateY(-50%);
}

.readonly-wrap input {
    padding-right: 35px;
}

.textarea-wrap .input-icon {
    top: 15px;
    transform: none;
}

.input-wrap textarea {
    min-height: 91px;
    resize: vertical;
    line-height: 1.6;
}

/* WHATSAPP FIELD */
.whatsapp-wrap input {
    border-color: #d5e8d8;
    background: #fbfefb;
}

.whatsapp-wrap input:focus {
    border-color: #299b55;
    box-shadow: 0 0 0 3px rgba(41,155,85,.10);
}

.whatsapp-icon {
    color: #249b55;
    font-size: 16px;
}

.field-hint {
    display: block;
    margin-top: 6px;
    color: var(--branch-muted);
    font-size: 10px;
}

.field-hint i {
    margin-right: 4px;
}

.field-error {
    display: block;
    margin-top: 6px;
    color: #bd493b;
    font-size: 10px;
    font-weight: 600;
}

/* SAVE FOOTER */
.form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 29px;
    padding-top: 20px;
    border-top: 1px solid var(--branch-border);
}

.footer-note {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--branch-muted);
    font-size: 10px;
}

.footer-note i {
    color: #54805b;
    font-size: 15px;
}

.btn-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 44px;
    padding: 11px 19px;
    border: 0;
    border-radius: 8px;
    background: linear-gradient(110deg, #4A2616, #75452f);
    color: #fffaf3;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    box-shadow: 0 5px 13px rgba(74,38,22,.16);
    cursor: pointer;
    transition: all .2s;
}

.btn-save:hover {
    background: linear-gradient(110deg, #60351f, #89583b);
    color: #fff;
    box-shadow: 0 7px 17px rgba(74,38,22,.23);
    transform: translateY(-2px);
}

.save-arrow {
    margin-left: 3px;
    transition: transform .2s;
}

.btn-save:hover .save-arrow {
    transform: translateX(3px);
}

/* EMPTY STATE */
.empty-state {
    padding: 55px 20px;
    border: 1px dashed #dfcbb8;
    border-radius: 14px;
    background: var(--branch-paper);
    text-align: center;
}

.empty-icon {
    display: grid;
    place-items: center;
    width: 67px;
    height: 67px;
    margin: 0 auto 15px;
    border-radius: 18px;
    background: var(--branch-cream);
    color: var(--branch-brown);
    font-size: 29px;
}

.empty-state h4 {
    margin: 0 0 7px;
    color: var(--branch-brown);
    font-family: 'DM Serif Display', serif;
    font-size: 21px;
}

.empty-state p {
    margin: 0;
    color: var(--branch-muted);
    font-size: 12px;
}

/* RESPONSIVE */
@media (max-width: 767px) {
    .branch-hero {
        min-height: 0;
        padding: 23px;
    }

    .hero-content h2 {
        font-size: 27px;
    }

    .hero-art {
        width: 105px;
        height: 115px;
    }

    .ring-one {
        width: 105px;
        height: 105px;
    }

    .ring-two {
        width: 80px;
        height: 80px;
    }

    .hero-art-icon {
        width: 61px;
        height: 61px;
        border-radius: 17px;
        font-size: 29px;
    }

    .hero-decoration {
        font-size: 15px;
    }

    .branch-card-body {
        padding: 18px;
    }
}

@media (max-width: 575px) {
    .branch-hero {
        padding: 21px 18px;
    }

    .hero-art {
        display: none;
    }

    .hero-content h2 {
        font-size: 25px;
    }

    .hero-content > p {
        font-size: 12px;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .branch-count {
        width: 100%;
    }

    .branch-card-header {
        align-items: flex-start;
        padding: 16px;
    }

    .branch-identity h3 {
        font-size: 17px;
    }

    .active-status {
        padding: 6px 8px;
        font-size: 9px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .form-field.full-width {
        grid-column: auto;
    }

    .logo-upload-card {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .btn-save {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.logo-input').forEach(function (input) {

        input.addEventListener('change', function () {

            const file = this.files && this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            const preview = document.getElementById(this.dataset.preview);
            const placeholder = document.getElementById(this.dataset.placeholder);

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, JPEG, PNG or WebP image.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('The logo image must not exceed 2 MB.');
                this.value = '';
                return;
            }

            if (!preview) {
                return;
            }

            if (preview.dataset.objectUrl) {
                URL.revokeObjectURL(preview.dataset.objectUrl);
            }

            const objectUrl = URL.createObjectURL(file);

            preview.src = objectUrl;
            preview.dataset.objectUrl = objectUrl;
            preview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        });

    });

});
</script>
@endsection