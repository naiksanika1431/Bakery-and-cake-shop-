@extends('layouts.super-admin.app')

@section('title', 'View Branch')
@section('page-heading', 'Branch Management')

@section('content')
<style>
.bv{--ink:#301c0d;--brown:#6B3A24;--cream:#FBF6F0;--line:#EADFD3;color:var(--ink);font-family:'DM Sans',sans-serif}
.bv-card{background:#fff;border:1px solid var(--line);border-radius:15px;padding:24px}
.bv-title{font-family:'DM Serif Display',serif;color:var(--ink)}
.bv-label{font-size:11px;color:#88796e;margin-bottom:6px}
.bv-value{font-size:14px;font-weight:600;overflow-wrap:anywhere}
.bv-item{padding:16px 0;border-bottom:1px solid #f0e8df}
.bv-btn{background:var(--brown);color:white;border-radius:8px;padding:10px 17px;text-decoration:none;font-size:13px;font-weight:600}
.bv-btn:hover{background:var(--ink);color:white}
.bv-back{border:1px solid var(--line);border-radius:8px;padding:10px 15px;text-decoration:none;color:var(--ink);font-size:13px}
.bv-badge{padding:6px 12px;border-radius:20px;font-size:11px;font-weight:700}
</style>

<div class="bv">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="bv-title mb-1">Branch Details</h3>
            <div class="text-secondary small">Complete information about this branch.</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('super-admin.branches.index') }}" class="bv-back">Back</a>
            <a href="{{ route('super-admin.branches.edit', $branch->id) }}" class="bv-btn">Edit Branch</a>
        </div>
    </div>

    <div class="bv-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h4 class="bv-title mb-1">{{ $branch->branch_name }}</h4>
                <div class="text-secondary small">Branch Code: {{ $branch->branch_code }}</div>
            </div>

            @if($branch->is_active)
                <span class="bv-badge" style="background:#e5f4e9;color:#267342">Active</span>
            @else
                <span class="bv-badge" style="background:#fbe9e7;color:#a43c31">Inactive</span>
            @endif
        </div>

        <hr>

        <h6 class="fw-bold mt-4">Contact Information</h6>
        <div class="row">
            <div class="col-md-6 bv-item">
                <div class="bv-label">Email Address</div>
                <div class="bv-value">{{ $branch->email ?: 'Not provided' }}</div>
            </div>
            <div class="col-md-6 bv-item">
                <div class="bv-label">Phone Number</div>
                <div class="bv-value">{{ $branch->phone ?: 'Not provided' }}</div>
            </div>
        </div>

        <h6 class="fw-bold mt-4">Address Information</h6>
        <div class="row">
            <div class="col-md-12 bv-item">
                <div class="bv-label">Full Address</div>
                <div class="bv-value">{{ $branch->address ?: 'Not provided' }}</div>
            </div>
            <div class="col-md-4 bv-item">
                <div class="bv-label">City</div>
                <div class="bv-value">{{ $branch->city ?: 'Not provided' }}</div>
            </div>
            <div class="col-md-4 bv-item">
                <div class="bv-label">State</div>
                <div class="bv-value">{{ $branch->state ?: 'Not provided' }}</div>
            </div>
            <div class="col-md-4 bv-item">
                <div class="bv-label">Pincode</div>
                <div class="bv-value">{{ $branch->pincode ?: 'Not provided' }}</div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6 bv-item">
                <div class="bv-label">Created On</div>
                <div class="bv-value">{{ $branch->created_at?->format('d M Y, h:i A') ?: '?' }}</div>
            </div>
            <div class="col-md-6 bv-item">
                <div class="bv-label">Last Updated</div>
                <div class="bv-value">{{ $branch->updated_at?->format('d M Y, h:i A') ?: '?' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
