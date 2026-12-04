@extends('layouts.admin.app')

@section('title', 'My Profile')
@section('page-heading', 'My Profile')

@section('content')

@php
    $profileBranch = $branch;

    $profileName = $profileBranch->owner_name ?: 'Admin';
    $profileBranchName = $profileBranch->branch_name ?? 'Not Assigned';

    $branchAddress = collect([
        $profileBranch->address,
        $profileBranch->city,
        $profileBranch->state,
        $profileBranch->pincode,
    ])->filter()->implode(', ');

    $websiteUrl = $profileBranch->website
        ? (\Illuminate\Support\Str::startsWith($profileBranch->website, ['http://', 'https://'])
            ? $profileBranch->website
            : 'https://' . $profileBranch->website)
        : null;
@endphp

<div class="admin-profile-page">

    <div class="mb-4">
        <h4 class="mb-1">My Profile</h4>
        <p class="text-muted mb-0">
            Manage branch owner contact information and view branch details.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ADMIN PROFILE SUMMARY --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center gap-3">

                @if($profileBranch->logo)
                    <img
                        src="{{ asset('storage/' . ltrim($profileBranch->logo, '/')) }}"
                        alt="{{ $profileBranchName }} Logo"
                        class="rounded-circle border"
                        style="width:76px;height:76px;object-fit:cover;"
                    >
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:76px;height:76px;background:#f9efe3;color:#4A2616;font-size:2rem;">
                        <i class="bi bi-person-circle"></i>
                    </div>
                @endif

                <div>
                    <h4 class="mb-1">{{ $profileName }}</h4>
                    <div class="text-muted">Admin</div>
                    <div class="small text-muted mt-1">
                        <i class="bi bi-shop me-1"></i>
                        {{ $profileBranchName }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- BRANCH OWNER INFORMATION --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-person-badge me-2"></i>
                        Branch Owner Information
                    </h5>
                    <small class="text-muted">
                        Changes are automatically reflected in Company & Branch Settings.
                    </small>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="owner_name" class="form-label fw-semibold">
                                Owner Name
                            </label>
                            <input
                                type="text"
                                id="owner_name"
                                name="owner_name"
                                class="form-control @error('owner_name') is-invalid @enderror"
                                value="{{ old('owner_name', $profileBranch->owner_name) }}"
                                placeholder="Enter branch owner name"
                                required
                                maxlength="255"
                            >
                            @error('owner_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">
                                Owner Phone
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $profileBranch->phone) }}"
                                placeholder="Enter 10-digit mobile number"
                                required
                                maxlength="16"
                            >
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="whatsapp_number" class="form-label fw-semibold">
                                Owner WhatsApp
                            </label>
                            <input
                                type="tel"
                                id="whatsapp_number"
                                name="whatsapp_number"
                                class="form-control @error('whatsapp_number') is-invalid @enderror"
                                value="{{ old('whatsapp_number', $profileBranch->whatsapp_number) }}"
                                placeholder="Enter WhatsApp mobile number"
                                maxlength="16"
                            >
                            @error('whatsapp_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                Owner Email
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $profileBranch->email) }}"
                                placeholder="Enter owner email address"
                                maxlength="255"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-1"></i>
                                Save Owner Profile
                            </button>

                            <a href="{{ route('admin.dashboard') }}"
                               class="btn btn-outline-secondary px-4">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        {{-- BRANCH DETAILS --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-shop me-2"></i>
                        Branch Details
                    </h5>
                    <small class="text-muted">
                        Branch information from Company & Branch Settings
                    </small>
                </div>

                <div class="card-body p-4">

                    @if($profileBranch->logo)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . ltrim($profileBranch->logo, '/')) }}"
                                alt="Branch Logo"
                                style="max-width:120px;max-height:100px;object-fit:contain;"
                            >
                        </div>
                    @endif

                    <div class="mb-3">
                        <small class="text-muted d-block">Branch Name</small>
                        <strong>{{ $profileBranch->branch_name ?: 'Not Available' }}</strong>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Branch Code</small>
                        <strong>{{ $profileBranch->branch_code ?: 'Not Available' }}</strong>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Website</small>
                        @if($websiteUrl)
                            <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer">
                                {{ $profileBranch->website }}
                            </a>
                        @else
                            <strong>Not Available</strong>
                        @endif
                    </div>

                    <hr>

                    <div class="mb-0">
                        <small class="text-muted d-block">Address</small>
                        <strong>{{ $branchAddress ?: 'Not Available' }}</strong>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="alert alert-info mt-4">
        <i class="bi bi-info-circle me-2"></i>
        Owner contact information is shared with Company & Branch Settings.
        Login credentials are not changed from this page.
    </div>

</div>

@endsection