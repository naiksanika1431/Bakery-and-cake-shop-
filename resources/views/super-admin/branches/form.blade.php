@extends('layouts.super-admin.app')

@section('title', $isEdit ? 'Edit Branch' : 'Add Branch')
@section('page-heading', 'Branch Management')

@section('content')

{{-- Uncomment if Bootstrap Icons are not already loaded in your layout --}}
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> --}}

<style>
.bf{--brown:#6B3A24;--dark:#492615;--ink:#301c0d;--tan:#c58b62;--cream:#FBF6F0;--line:#EADFD3;--muted:#958579;color:var(--ink);font-family:'DM Sans',sans-serif}

/* Hero */
.bf-hero{position:relative;overflow:hidden;color:#fff;border-radius:18px;padding:26px 30px;margin-bottom:22px;background:linear-gradient(120deg,#3D2115 0%,#5a3220 55%,#805139 100%);box-shadow:0 10px 30px rgba(61,33,21,.22)}
.bf-hero::before,.bf-hero::after{content:"";position:absolute;border-radius:50%;background:rgba(255,255,255,.06)}
.bf-hero::before{width:240px;height:240px;right:-60px;top:-100px}
.bf-hero::after{width:150px;height:150px;right:150px;bottom:-90px}
.bf-hero-in{position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px}
.bf-hero-l{display:flex;align-items:center;gap:16px}
.bf-hero-ico{width:54px;height:54px;border-radius:15px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center;font-size:24px}
.bf-title{font-family:'DM Serif Display',serif;font-size:27px;margin:0 0 4px}
.bf-hero p{margin:0;color:#ead8c9;font-size:13px}
.bf-back{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);color:#fff;border-radius:11px;padding:10px 16px;font-size:12.5px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:.2s}
.bf-back:hover{background:#fff;color:var(--brown)}

/* Cards */
.bf-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:24px;margin-bottom:18px;box-shadow:0 4px 16px rgba(65,37,19,.04)}
.bf-sec-head{display:flex;align-items:center;gap:13px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px dashed var(--line)}
.bf-sec-ico{width:42px;height:42px;border-radius:12px;background:#f4e9df;color:var(--brown);display:flex;align-items:center;justify-content:center;font-size:18px}
.bf-sec-head h5{font-size:15.5px;font-weight:800;margin:0}
.bf-sec-head small{color:var(--muted);font-size:11.5px}

/* Fields */
.bf-label{font-size:12px;font-weight:700;margin-bottom:7px;color:#594333;display:block}
.bf-label .req{color:#c0392b}
.bf-field{position:relative}
.bf-field>i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--tan);font-size:15px;pointer-events:none}
.bf-field.top>i{top:15px;transform:none}
.bf-control{border:1px solid var(--line);border-radius:10px;padding:11px 13px;font-size:13px;background-color:#fff;min-height:45px;transition:.2s}
.bf-field .bf-control{padding-left:40px}
.bf-control:focus{border-color:var(--tan);box-shadow:0 0 0 4px rgba(197,139,98,.18)}
.bf-control::placeholder{color:#b5a79c}
.bf-error{font-size:11.5px;color:#c0392b;margin-top:5px;display:flex;align-items:center;gap:5px}
.form-control.is-invalid{border-color:#e0a49b;background-image:none}

/* Status */
.bf-status{display:flex;align-items:center;gap:12px;padding:6px 0}
.bf-status-note{font-size:12px;color:var(--muted)}

/* Edit info */
.bf-info{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}
.bf-info span{background:#fff;border:1px solid var(--line);border-radius:20px;padding:6px 13px;font-size:11.5px;font-weight:600;color:var(--brown);display:inline-flex;align-items:center;gap:6px}

/* Actions */
.bf-actions{position:sticky;bottom:12px;z-index:5;background:rgba(255,255,255,.95);backdrop-filter:blur(6px);border:1px solid var(--line);border-radius:14px;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;box-shadow:0 8px 24px rgba(65,37,19,.1)}
.bf-hint{font-size:11.5px;color:var(--muted)}
.bf-btn{background:linear-gradient(135deg,#75452b,#492615);color:#fff;border:0;border-radius:10px;padding:11px 22px;font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:8px;box-shadow:0 5px 12px rgba(73,38,21,.18);transition:.2s}
.bf-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 8px 16px rgba(73,38,21,.25)}
.bf-cancel{background:#fff;border:1px solid var(--line);color:#765b49;border-radius:10px;padding:11px 18px;text-decoration:none;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:6px}
.bf-cancel:hover{background:var(--cream);color:var(--ink)}

@media(max-width:767px){
    .bf-hero{padding:20px}
    .bf-title{font-size:22px}
    .bf-card{padding:18px}
    .bf-actions .d-flex{width:100%}
    .bf-actions .bf-btn,.bf-actions .bf-cancel{flex:1;justify-content:center}
}
</style>

@php
    $statusValue = (string) old('is_active', $branch->exists ? (int) $branch->is_active : 1);
@endphp

<div class="bf">

    {{-- Hero --}}
    <div class="bf-hero">
        <div class="bf-hero-in">
            <div class="bf-hero-l">
                <div class="bf-hero-ico">
                    <i class="bi {{ $isEdit ? 'bi-pencil-square' : 'bi-building-add' }}"></i>
                </div>
                <div>
                    <h3 class="bf-title">{{ $isEdit ? 'Edit Branch' : 'Add New Branch' }}</h3>
                    <p>{{ $isEdit ? 'Update your branch information.' : 'Register a new company branch.' }}</p>
                </div>
            </div>
            <a href="{{ route('super-admin.branches.index') }}" class="bf-back">
                <i class="bi bi-arrow-left"></i> Back to Branch List
            </a>
        </div>
    </div>

    @if($isEdit)
        <div class="bf-info">
            <span><i class="bi bi-hash"></i> ID {{ $branch->id }}</span>
            <span><i class="bi bi-upc-scan"></i> {{ $branch->branch_code }}</span>
            @if($branch->created_at)
                <span><i class="bi bi-calendar-check"></i> Created {{ $branch->created_at->format('d M Y') }}</span>
            @endif
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('super-admin.branches.update', $branch->id) : route('super-admin.branches.store') }}">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        {{-- Basic Information --}}
        <div class="bf-card">
            <div class="bf-sec-head">
                <div class="bf-sec-ico"><i class="bi bi-info-circle-fill"></i></div>
                <div>
                    <h5>Basic Information</h5>
                    <small>Name, unique code and contact details of the branch.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="bf-label">Branch Name <span class="req">*</span></label>
                    <div class="bf-field">
                        <i class="bi bi-shop"></i>
                        <input type="text" name="branch_name"
                               class="form-control bf-control @error('branch_name') is-invalid @enderror"
                               value="{{ old('branch_name', $branch->branch_name) }}"
                               placeholder="Enter branch name" required>
                    </div>
                    @error('branch_name') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="bf-label">Branch Code <span class="req">*</span></label>
                    <div class="bf-field">
                        <i class="bi bi-upc-scan"></i>
                        <input type="text" name="branch_code"
                               class="form-control bf-control @error('branch_code') is-invalid @enderror"
                               value="{{ old('branch_code', $branch->branch_code) }}"
                               placeholder="Example: DELIGHT-MAIN" required>
                    </div>
                    @error('branch_code') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="bf-label">Email Address</label>
                    <div class="bf-field">
                        <i class="bi bi-envelope-fill"></i>
                        <input type="email" name="email"
                               class="form-control bf-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $branch->email) }}"
                               placeholder="branch@example.com">
                    </div>
                    @error('email') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="bf-label">Phone Number</label>
                    <div class="bf-field">
                        <i class="bi bi-telephone-fill"></i>
                        <input type="text" name="phone"
                               class="form-control bf-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $branch->phone) }}"
                               placeholder="Enter phone number">
                    </div>
                    @error('phone') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- Address --}}
        <div class="bf-card">
            <div class="bf-sec-head">
                <div class="bf-sec-ico"><i class="bi bi-geo-alt-fill"></i></div>
                <div>
                    <h5>Branch Address</h5>
                    <small>Where this branch is located.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="bf-label">Full Address</label>
                    <div class="bf-field top">
                        <i class="bi bi-house-door-fill"></i>
                        <textarea name="address" rows="2"
                                  class="form-control bf-control @error('address') is-invalid @enderror"
                                  placeholder="Enter complete address">{{ old('address', $branch->address) }}</textarea>
                    </div>
                    @error('address') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="bf-label">City</label>
                    <div class="bf-field">
                        <i class="bi bi-buildings-fill"></i>
                        <input type="text" name="city"
                               class="form-control bf-control @error('city') is-invalid @enderror"
                               value="{{ old('city', $branch->city) }}" placeholder="City">
                    </div>
                    @error('city') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="bf-label">State</label>
                    <div class="bf-field">
                        <i class="bi bi-map-fill"></i>
                        <input type="text" name="state"
                               class="form-control bf-control @error('state') is-invalid @enderror"
                               value="{{ old('state', $branch->state) }}" placeholder="State">
                    </div>
                    @error('state') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="bf-label">Pincode</label>
                    <div class="bf-field">
                        <i class="bi bi-signpost-2-fill"></i>
                        <input type="text" name="pincode"
                               class="form-control bf-control @error('pincode') is-invalid @enderror"
                               value="{{ old('pincode', $branch->pincode) }}" placeholder="Pincode">
                    </div>
                    @error('pincode') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="bf-card">
            <div class="bf-sec-head">
                <div class="bf-sec-ico"><i class="bi bi-toggle-on"></i></div>
                <div>
                    <h5>Branch Status</h5>
                    <small>Inactive branches are not treated as operational.</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label class="bf-label">Status <span class="req">*</span></label>
                    <div class="bf-field">
                        <i class="bi bi-activity"></i>
                        <select name="is_active" class="form-select bf-control @error('is_active') is-invalid @enderror" required>
                            <option value="1" @selected($statusValue === '1')>Active</option>
                            <option value="0" @selected($statusValue === '0')>Inactive</option>
                        </select>
                    </div>
                    @error('is_active') <div class="bf-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="bf-actions">
            <span class="bf-hint"><span class="text-danger">*</span> Required fields</span>
            <div class="d-flex gap-2">
                <a href="{{ route('super-admin.branches.index') }}" class="bf-cancel">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="submit" class="bf-btn">
                    <i class="bi {{ $isEdit ? 'bi-check2-circle' : 'bi-save-fill' }}"></i>
                    {{ $isEdit ? 'Update Branch' : 'Save Branch' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection