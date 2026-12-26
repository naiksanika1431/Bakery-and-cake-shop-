@extends('layouts.super-admin.app')

@section('title', 'Website Profile')
@section('page-heading', 'Website Profile')

@section('content')

<style>
    :root {
        --brand: #4A2616;
        --brand-hover: #70432d;
        --brand-soft: #F9EFE3;
        --brand-border: #ead8c8;
        --brand-cream: #fffaf4;
        --text-muted: #8a7566;
    }

    /* ---------- Hero ---------- */
    .profile-hero {
        background: linear-gradient(135deg, #4A2616 0%, #7a4429 100%);
        border-radius: 16px;
        padding: 26px 30px;
        color: #fff;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 8px 24px rgba(74, 38, 22, .18);
    }
    .hero-logo {
        width: 76px; height: 76px;
        border-radius: 50%;
        background: #fff;
        border: 3px solid rgba(255,255,255,.55);
        object-fit: cover;
        display: flex; align-items: center; justify-content: center;
        color: var(--brand);
        font-size: 28px; font-weight: 700;
        flex-shrink: 0;
    }
    .profile-hero h2 { margin: 0; font-size: 22px; font-weight: 700; }
    .profile-hero p { margin: 4px 0 0; opacity: .85; font-size: 14px; }

    /* ---------- Cards ---------- */
    .profile-card {
        background: #fff;
        border: 1px solid var(--brand-border);
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(74, 38, 22, .05);
        transition: box-shadow .2s ease;
    }
    .profile-card:hover { box-shadow: 0 6px 18px rgba(74, 38, 22, .09); }

    .card-title-row {
        display: flex; align-items: center; gap: 12px;
        margin-bottom: 20px; padding-bottom: 14px;
        border-bottom: 1px dashed var(--brand-border);
    }
    .card-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        background: var(--brand-soft);
        color: var(--brand);
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
    }
    .profile-card h5 {
        color: var(--brand);
        font-weight: 700;
        margin: 0;
        font-size: 17px;
    }
    .card-sub { font-size: 12.5px; color: var(--text-muted); margin: 2px 0 0; }

    .profile-card label {
        font-weight: 600;
        color: var(--brand);
        margin-bottom: 7px;
        font-size: 13.5px;
    }

    /* ---------- Inputs ---------- */
    .profile-card .form-control {
        border-radius: 10px;
        padding: 11px 14px;
        border: 1px solid var(--brand-border);
        background: var(--brand-cream);
        font-size: 14px;
        transition: all .2s ease;
    }
    .profile-card .form-control:focus {
        background: #fff;
        border-color: var(--brand);
        box-shadow: 0 0 0 4px rgba(74, 38, 22, .1);
    }
    .input-icon { position: relative; }
    .input-icon > i {
        position: absolute; left: 14px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted); font-size: 14px;
        pointer-events: none;
    }
    .input-icon .form-control { padding-left: 40px; }
    .input-icon.textarea-icon > i { top: 18px; transform: none; }
    .char-count { font-size: 12px; color: var(--text-muted); float: right; }

    /* ---------- Buttons ---------- */
    .profile-btn {
        background: var(--brand);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 11px 24px;
        font-weight: 600;
        font-size: 14px;
        transition: all .2s ease;
        box-shadow: 0 4px 12px rgba(74, 38, 22, .25);
    }
    .profile-btn:hover {
        background: var(--brand-hover);
        color: #fff;
        transform: translateY(-1px);
    }
    .profile-btn:disabled { opacity: .7; cursor: not-allowed; transform: none; }

    /* ---------- Logo ---------- */
    .logo-wrap { text-align: center; }
    .logo-preview {
        width: 140px; height: 140px;
        object-fit: cover;
        border: 3px solid var(--brand-border);
        border-radius: 50%;
        padding: 4px;
        background: var(--brand-cream);
        box-shadow: 0 6px 16px rgba(74, 38, 22, .12);
    }
    .logo-empty {
        display: inline-flex; flex-direction: column;
        align-items: center; justify-content: center;
        font-size: 13px; color: var(--text-muted);
        gap: 6px;
    }
    .logo-empty i { font-size: 28px; opacity: .6; }

    .drop-zone {
        border: 2px dashed var(--brand-border);
        border-radius: 12px;
        background: var(--brand-cream);
        padding: 22px;
        text-align: center;
        cursor: pointer;
        transition: all .2s ease;
    }
    .drop-zone:hover, .drop-zone.dragover {
        border-color: var(--brand);
        background: var(--brand-soft);
    }
    .drop-zone i { font-size: 26px; color: var(--brand); margin-bottom: 6px; }
    .drop-zone .dz-text { font-weight: 600; color: var(--brand); font-size: 14px; }
    .drop-zone .dz-hint { font-size: 12px; color: var(--text-muted); }
    .drop-zone .file-name { margin-top: 8px; font-size: 12.5px; color: #2e7d32; font-weight: 600; }
    .drop-zone input[type=file] { display: none; }

    /* ---------- Favicon ---------- */
    .favicon-box {
        background: var(--brand-cream);
        border: 1px solid var(--brand-border);
        border-radius: 12px;
        padding: 14px 16px;
        display: flex; align-items: center; gap: 14px;
        margin-top: 20px;
    }
    .favicon-preview-wrapper {
        width: 64px; height: 64px;
        border-radius: 50%;
        background: #fff;
        border: 1px solid var(--brand-border);
        display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .favicon-preview {
        width: 48px; height: 48px;
        object-fit: contain;
        border-radius: 50%;
    }

    /* ---------- Live preview ---------- */
    .live-preview { position: sticky; top: 90px; }
    .browser-mock {
        border: 1px solid var(--brand-border);
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }
    .browser-tab {
        background: #f1e6da;
        padding: 8px 12px;
        display: flex; align-items: center; gap: 8px;
        font-size: 12px; color: var(--brand);
    }
    .browser-tab img, .browser-tab .fav-dot {
        width: 16px; height: 16px; border-radius: 50%;
        background: var(--brand);
    }
    .browser-tab span {
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        max-width: 200px; font-weight: 600;
    }
    .browser-body { padding: 22px 16px; text-align: center; }
    .browser-body h6 { color: var(--brand); font-weight: 700; margin: 10px 0 2px; }
    .browser-body small { color: var(--text-muted); }
    .mini-logo {
        width: 64px; height: 64px; border-radius: 50%;
        object-fit: cover; border: 2px solid var(--brand-border);
    }
    .preview-meta { font-size: 12.5px; color: var(--text-muted); margin-top: 14px; }
    .preview-meta div { margin-bottom: 6px; }
    .preview-meta i { width: 18px; color: var(--brand); }

    .save-bar {
        background: #fff;
        border: 1px solid var(--brand-border);
        border-radius: 14px;
        padding: 14px 20px;
        display: flex; justify-content: space-between; align-items: center;
        box-shadow: 0 2px 10px rgba(74, 38, 22, .05);
        margin-bottom: 30px;
    }
    .save-bar span { color: var(--text-muted); font-size: 13px; }

    .alert { border-radius: 12px; border: none; }

    @media (max-width: 767px) {
        .profile-hero { flex-direction: column; text-align: center; }
        .live-preview { position: static; }
        .save-bar { flex-direction: column; gap: 10px; }
    }
</style>

{{-- ALERTS --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</div>
        @endforeach
    </div>
@endif

{{-- HERO --}}
<div class="profile-hero">
    @if($websiteSetting->logo)
        <img src="{{ asset('storage/'.$websiteSetting->logo) }}" class="hero-logo" alt="Logo">
    @else
        <div class="hero-logo">{{ strtoupper(substr($websiteSetting->website_name ?? 'W', 0, 1)) }}</div>
    @endif
    <div>
        <h2>{{ $websiteSetting->website_name ?: 'Your Website' }}</h2>
        <p>{{ $websiteSetting->tagline ?: 'Manage your brand identity, contact details and address in one place.' }}</p>
    </div>
</div>

<div class="row g-4">

    {{-- ================= LEFT COLUMN ================= --}}
    <div class="col-lg-8">

        {{-- LOGO & FAVICON --}}
        <div class="profile-card">
            <div class="card-title-row">
                <div class="card-icon"><i class="fas fa-image"></i></div>
                <div>
                    <h5>Website Logo & Favicon</h5>
                    <p class="card-sub">Upload your logo once. A circular favicon is generated automatically.</p>
                </div>
            </div>

            <div class="row align-items-center g-4">

                <div class="col-md-4 logo-wrap">
                    @if($websiteSetting->logo)
                        <img id="logoPreview"
                             src="{{ asset('storage/'.$websiteSetting->logo) }}"
                             class="logo-preview" alt="Website Logo">
                    @else
                        <div id="logoEmpty" class="logo-preview logo-empty">
                            <i class="fas fa-camera"></i> No Logo
                        </div>
                        <img id="logoPreview" class="logo-preview d-none" alt="Website Logo">
                    @endif
                </div>

                <div class="col-md-8">

                    <form id="logoForm"
                          action="{{ route('super-admin.website-profile.logo.upload') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <label class="d-block">Choose Website Logo</label>

                        <label for="logoInput" class="drop-zone d-block mb-0" id="dropZone">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div class="dz-text">Click to browse or drag & drop</div>
                            <div class="dz-hint">JPG, PNG or WEBP &middot; Maximum 2 MB</div>
                            <div class="file-name" id="fileName"></div>
                            <input type="file" id="logoInput" name="logo"
                                   accept=".jpg,.jpeg,.png,.webp" required>
                        </label>

                        <button type="submit" class="profile-btn mt-3" id="logoBtn">
                            <i class="fas fa-magic me-1"></i> Upload Logo & Generate Favicon
                        </button>
                    </form>

                    @if($websiteSetting->logo)
                        <form action="{{ route('super-admin.website-profile.logo.remove') }}"
                              method="POST" class="mt-3"
                              onsubmit="return confirm('Remove website logo and favicon?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash-alt me-1"></i> Remove Logo
                            </button>
                        </form>
                    @endif

                    {{-- FAVICON PREVIEW --}}
                    @if($websiteSetting->favicon)
                        <div class="favicon-box">
                            <div class="favicon-preview-wrapper">
                                <img src="{{ asset('storage/'.$websiteSetting->favicon) }}?v={{ $websiteSetting->updated_at?->timestamp }}"
                                     class="favicon-preview" alt="Circular Website Favicon">
                            </div>
                            <div>
                                <div class="fw-semibold" style="color:var(--brand)">Website Favicon</div>
                                <span class="text-success fw-semibold small">
                                    <i class="fas fa-check-circle"></i> Circular favicon generated
                                </span>
                                <small class="text-muted d-block">Transparent PNG, 64 &times; 64 pixels.</small>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- MAIN PROFILE FORM --}}
        <form id="profileForm"
              action="{{ route('super-admin.website-profile.update') }}"
              method="POST">
            @csrf
            @method('PUT')

            {{-- WEBSITE DETAILS --}}
            <div class="profile-card">
                <div class="card-title-row">
                    <div class="card-icon"><i class="fas fa-globe"></i></div>
                    <div>
                        <h5>Website Details</h5>
                        <p class="card-sub">Name and title shown across your website and browser tab.</p>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Website Name <span class="text-danger">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-store"></i>
                        <input type="text" name="website_name" id="websiteName" class="form-control"
                               value="{{ old('website_name', $websiteSetting->website_name) }}"
                               placeholder="e.g. Sweet Crumbs Bakery"
                               required maxlength="255">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Website Title <span class="char-count" id="titleCount">0/255</span></label>
                    <div class="input-icon">
                        <i class="fas fa-heading"></i>
                        <input type="text" name="website_title" id="websiteTitle" class="form-control"
                               value="{{ old('website_title', $websiteSetting->website_title) }}"
                               placeholder="Title shown in the browser tab"
                               maxlength="255">
                    </div>
                </div>

                <div class="mb-0">
                    <label>Tagline</label>
                    <div class="input-icon">
                        <i class="fas fa-quote-left"></i>
                        <input type="text" name="tagline" id="websiteTagline" class="form-control"
                               value="{{ old('tagline', $websiteSetting->tagline) }}"
                               placeholder="A short line that describes your bakery"
                               maxlength="255">
                    </div>
                </div>
            </div>

            {{-- CONTACT DETAILS --}}
            <div class="profile-card">
                <div class="card-title-row">
                    <div class="card-icon"><i class="fas fa-address-book"></i></div>
                    <div>
                        <h5>Contact Details</h5>
                        <p class="card-sub">How customers can reach you.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Contact Email (Gmail)</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="contact_email" id="contactEmail" class="form-control"
                                   value="{{ old('contact_email', $websiteSetting->contact_email) }}"
                                   placeholder="example@gmail.com">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Contact Phone / Mobile Number</label>
                        <div class="input-icon">
                            <i class="fas fa-phone-alt"></i>
                            <input type="text" name="contact_phone" id="contactPhone" class="form-control"
                                   value="{{ old('contact_phone', $websiteSetting->contact_phone) }}"
                                   placeholder="+91 98765 43210">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ADDRESS --}}
            <div class="profile-card">
                <div class="card-title-row">
                    <div class="card-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h5>Bakery Address</h5>
                        <p class="card-sub">Your physical store or kitchen location.</p>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Street Address</label>
                    <div class="input-icon textarea-icon">
                        <i class="fas fa-road"></i>
                        <textarea name="address" class="form-control" rows="3"
                                  placeholder="Enter bakery street address">{{ old('address', $websiteSetting->address) }}</textarea>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label>City</label>
                        <div class="input-icon">
                            <i class="fas fa-city"></i>
                            <input type="text" name="city" id="city" class="form-control"
                                   value="{{ old('city', $websiteSetting->city) }}"
                                   placeholder="Enter city">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>State</label>
                        <div class="input-icon">
                            <i class="fas fa-map"></i>
                            <input type="text" name="state" class="form-control"
                                   value="{{ old('state', $websiteSetting->state) }}"
                                   placeholder="Enter state">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Postal Code / PIN Code</label>
                        <div class="input-icon">
                            <i class="fas fa-mail-bulk"></i>
                            <input type="text" name="postal_code" class="form-control"
                                   value="{{ old('postal_code', $websiteSetting->postal_code) }}"
                                   placeholder="Enter PIN code">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Country</label>
                        <div class="input-icon">
                            <i class="fas fa-flag"></i>
                            <input type="text" name="country" class="form-control"
                                   value="{{ old('country', $websiteSetting->country) }}"
                                   placeholder="Enter country">
                        </div>
                    </div>
                </div>
            </div>

            {{-- KEEP EXISTING COLOR SETTINGS --}}
            <input type="hidden" name="primary_color" value="{{ $websiteSetting->primary_color ?: '#4A2616' }}">
            <input type="hidden" name="secondary_color" value="{{ $websiteSetting->secondary_color ?: '#F9EFE3' }}">
            <input type="hidden" name="background_color" value="{{ $websiteSetting->background_color ?: '#FFFFFF' }}">

            <div class="save-bar">
                <span><i class="fas fa-info-circle me-1"></i> Changes apply across the whole website after saving.</span>
                <button type="submit" class="profile-btn" id="saveBtn">
                    <i class="fas fa-save me-1"></i> Save Website Profile
                </button>
            </div>
        </form>
    </div>

    {{-- ================= RIGHT COLUMN: LIVE PREVIEW ================= --}}
    <div class="col-lg-4">
        <div class="profile-card live-preview">
            <div class="card-title-row">
                <div class="card-icon"><i class="fas fa-eye"></i></div>
                <div>
                    <h5>Live Preview</h5>
                    <p class="card-sub">Updates as you type.</p>
                </div>
            </div>

            <div class="browser-mock">
                <div class="browser-tab">
                    @if($websiteSetting->favicon)
                        <img src="{{ asset('storage/'.$websiteSetting->favicon) }}?v={{ $websiteSetting->updated_at?->timestamp }}" alt="">
                    @else
                        <div class="fav-dot"></div>
                    @endif
                    <span id="pvTab">{{ $websiteSetting->website_title ?: ($websiteSetting->website_name ?: 'Website Title') }}</span>
                </div>
                <div class="browser-body">
                    @if($websiteSetting->logo)
                        <img id="pvLogo" src="{{ asset('storage/'.$websiteSetting->logo) }}" class="mini-logo" alt="">
                    @else
                        <img id="pvLogo" class="mini-logo d-none" alt="">
                    @endif
                    <h6 id="pvName">{{ $websiteSetting->website_name ?: 'Website Name' }}</h6>
                    <small id="pvTagline">{{ $websiteSetting->tagline ?: 'Your tagline appears here' }}</small>
                </div>
            </div>

            <div class="preview-meta">
                <div><i class="fas fa-envelope"></i> <span id="pvEmail">{{ $websiteSetting->contact_email ?: 'email not set' }}</span></div>
                <div><i class="fas fa-phone-alt"></i> <span id="pvPhone">{{ $websiteSetting->contact_phone ?: 'phone not set' }}</span></div>
                <div><i class="fas fa-map-marker-alt"></i> <span id="pvCity">{{ $websiteSetting->city ?: 'city not set' }}</span></div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bind = (inputId, targetId, fallback, extra) => {
        const input = document.getElementById(inputId);
        const target = document.getElementById(targetId);
        if (!input || !target) return;
        input.addEventListener('input', () => {
            target.textContent = input.value.trim() || fallback;
            if (extra) extra(input);
        });
    };

    bind('websiteName', 'pvName', 'Website Name');
    bind('websiteTagline', 'pvTagline', 'Your tagline appears here');
    bind('websiteTitle', 'pvTab', 'Website Title');
    bind('contactEmail', 'pvEmail', 'email not set');
    bind('contactPhone', 'pvPhone', 'phone not set');
    bind('city', 'pvCity', 'city not set');

    // Title character counter
    const title = document.getElementById('websiteTitle');
    const count = document.getElementById('titleCount');
    const updateCount = () => count.textContent = title.value.length + '/255';
    title.addEventListener('input', updateCount);
    updateCount();

    // Logo selection, drag & drop and instant preview
    const input = document.getElementById('logoInput');
    const zone = document.getElementById('dropZone');
    const fileName = document.getElementById('fileName');
    const preview = document.getElementById('logoPreview');
    const empty = document.getElementById('logoEmpty');
    const pvLogo = document.getElementById('pvLogo');

    function showFile(file) {
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            alert('File is larger than 2 MB. Please choose a smaller image.');
            input.value = '';
            fileName.textContent = '';
            return;
        }
        fileName.textContent = file.name;
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (empty) empty.classList.add('d-none');
            if (pvLogo) { pvLogo.src = e.target.result; pvLogo.classList.remove('d-none'); }
        };
        reader.readAsDataURL(file);
    }

    input.addEventListener('change', () => showFile(input.files[0]));

    ['dragenter', 'dragover'].forEach(ev =>
        zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('dragover'); }));
    ['dragleave', 'drop'].forEach(ev =>
        zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.remove('dragover'); }));
    zone.addEventListener('drop', e => {
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            showFile(input.files[0]);
        }
    });

    // Loading states
    const withLoader = (formId, btnId, text) => {
        const form = document.getElementById(formId);
        const btn = document.getElementById(btnId);
        if (!form || !btn) return;
        form.addEventListener('submit', () => {
            if (!form.checkValidity()) return;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>' + text;
        });
    };
    withLoader('logoForm', 'logoBtn', 'Uploading...');
    withLoader('profileForm', 'saveBtn', 'Saving...');
});
</script>

@endsection