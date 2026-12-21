
@extends('layouts.admin.app')

@section('title', 'Activity Details')

@section('content')
<div class="container-fluid py-4 activity-details-page">

    {{-- Page Header --}}
    <div class="activity-header">
        <div class="header-content">
            <span class="header-label">
                <i class="bi bi-shield-check"></i>
                AUDIT MANAGEMENT
            </span>

            <h2>Activity Details</h2>
            <p>Review the details of this recorded activity.</p>
        </div>

        <a href="{{ route('admin.settings.activity-logs') }}" class="back-button">
            <i class="bi bi-arrow-left"></i>
            Back to Activity Logs
        </a>
    </div>

    {{-- Activity Summary --}}
    <div class="activity-card">

        <div class="card-header-custom">
            <div class="heading-icon">
                <i class="bi bi-journal-text"></i>
            </div>

            <div>
                <h5>Activity Information</h5>
                <p>Recorded activity overview</p>
            </div>

            <span class="activity-id">
                ID #{{ $activity->id }}
            </span>
        </div>

        <div class="activity-grid">

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-calendar3"></i>
                    Date & Time
                </span>
                <strong>
                    {{ $activity->created_at?->format('d M Y, h:i A') ?? '—' }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-person"></i>
                    Staff Member
                </span>
                <strong>
                    {{ $activity->user?->name ?? 'Unknown User' }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-person-badge"></i>
                    Role
                </span>
                <strong>
                    {{ $activity->user?->role?->role_name ?? '—' }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-grid"></i>
                    Module
                </span>
                <strong>
                    {{ $activity->module ?? '—' }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-lightning"></i>
                    Action
                </span>
                <strong class="action-value">
                    {{ ucwords(str_replace('_', ' ', $activity->action ?? '—')) }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-diagram-3"></i>
                    Record Type
                </span>
                <strong>
                    {{ $activity->subject_type ? class_basename($activity->subject_type) : '—' }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-hash"></i>
                    Record ID
                </span>
                <strong>
                    {{ $activity->subject_id ?? '—' }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-globe"></i>
                    IP Address
                </span>
                <strong>
                    {{ $activity->ip_address ?? '—' }}
                </strong>
            </div>

            <div class="info-item">
                <span class="info-label">
                    <i class="bi bi-shop"></i>
                    Branch
                </span>
                <strong>
                    {{ $branch->branch_name ?? '—' }}
                </strong>
            </div>

        </div>

        {{-- Description --}}
        <div class="description-section">
            <div class="description-heading">
                <i class="bi bi-card-text"></i>
                Activity Description
            </div>

            <p>
                {{ $activity->description ?? 'No description available for this activity.' }}
            </p>
        </div>

    </div>

    {{-- Footer --}}
    <div class="page-footer">
        <i class="bi bi-shield-lock"></i>
        Activity information is displayed according to your assigned branch access.
    </div>

</div>
@endsection

@push('styles')
<style>
.activity-details-page {
    color: #35251d;
    font-family: 'DM Sans', sans-serif;
}

/* Header */
.activity-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 30px 34px;
    margin-bottom: 25px;
    border-radius: 16px;
    background: linear-gradient(120deg, #4A2616, #75452c);
    box-shadow: 0 6px 20px rgba(74, 38, 22, .12);
}

.header-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #e8c6a7;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.header-content h2 {
    margin: 10px 0 6px;
    color: #fff8f0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
}

.header-content p {
    margin: 0;
    color: #f0dfd0;
    font-size: 13px;
}

.back-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 17px;
    border: 1px solid rgba(255, 255, 255, .35);
    border-radius: 9px;
    color: #fff8f0;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s ease;
}

.back-button:hover {
    background: rgba(255, 255, 255, .13);
    color: #fff;
    transform: translateY(-1px);
}

/* Main Card */
.activity-card {
    padding: 27px;
    border: 1px solid #eadbca;
    border-radius: 15px;
    background: #fffdfa;
    box-shadow: 0 5px 22px rgba(74, 38, 22, .055);
}

.card-header-custom {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 22px;
    margin-bottom: 25px;
    border-bottom: 1px solid #eee3d7;
}

.heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    border-radius: 11px;
    background: #f5e8d9;
    color: #4A2616;
    font-size: 19px;
}

.card-header-custom h5 {
    margin: 0 0 4px;
    color: #4A2616;
    font-size: 16px;
    font-weight: 800;
}

.card-header-custom p {
    margin: 0;
    color: #948174;
    font-size: 12px;
}

.activity-id {
    margin-left: auto;
    padding: 7px 12px;
    border: 1px solid #eadbca;
    border-radius: 7px;
    background: #faf3eb;
    color: #75452c;
    font-size: 11px;
    font-weight: 800;
}

/* Information Grid */
.activity-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.info-item {
    min-width: 0;
    padding: 17px;
    border: 1px solid #f0e6dc;
    border-radius: 10px;
    background: #fffdfa;
    transition: .2s ease;
}

.info-item:hover {
    border-color: #d9bda4;
    background: #fdf8f2;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 10px;
    color: #8b7768;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .65px;
    text-transform: uppercase;
}

.info-label i {
    color: #9b7254;
    font-size: 13px;
}

.info-item strong {
    display: block;
    color: #35251d;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.action-value {
    color: #75452c !important;
}

/* Description */
.description-section {
    padding: 20px 22px;
    margin-top: 25px;
    border: 1px solid #eadbca;
    border-left: 4px solid #75452c;
    border-radius: 10px;
    background: #f9efe3;
}

.description-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 12px;
    color: #4A2616;
    font-size: 13px;
    font-weight: 800;
}

.description-heading i {
    font-size: 16px;
}

.description-section p {
    margin: 0;
    color: #594335;
    font-size: 13px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

/* Footer */
.page-footer {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 18px;
    color: #8b7768;
    font-size: 11px;
}

.page-footer i {
    color: #75452c;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 992px) {
    .activity-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .activity-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 23px;
    }

    .header-content h2 {
        font-size: 25px;
    }

    .activity-card {
        padding: 18px;
    }

    .activity-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .card-header-custom {
        flex-wrap: wrap;
    }

    .activity-id {
        margin-left: 0;
    }
}
</style>
@endpush
