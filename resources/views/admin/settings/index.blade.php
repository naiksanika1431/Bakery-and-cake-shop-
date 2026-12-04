@extends('layouts.admin.app')

@section('title', 'Admin Settings')

@section('page-heading', 'Admin Settings')

@section('content')

<style>
    .settings-intro {
        background: linear-gradient(120deg, #4A2616, #75432e);
        color: #fffaf4;
        border-radius: 18px;
        padding: 28px 30px;
        margin-bottom: 26px;
        box-shadow: 0 8px 24px rgba(74, 38, 22, .12);
    }

    .settings-intro h2 {
        font-size: 1.65rem;
        margin-bottom: 8px;
    }

    .settings-intro p {
        margin: 0;
        color: rgba(255,255,255,.82);
        max-width: 720px;
    }

    .settings-section-card {
        height: 100%;
        background: #fffaf4;
        border: 1px solid #ead8c8;
        border-radius: 16px;
        padding: 23px;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .settings-section-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(74, 38, 22, .09);
    }

    .settings-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #f6ebdd;
        color: #4A2616;
        font-size: 1.45rem;
        margin-bottom: 17px;
    }

    .settings-section-card h5 {
        color: #4A2616;
        font-size: 1.12rem;
        margin-bottom: 9px;
    }

    .settings-section-card p {
        color: #8d7468;
        font-size: .9rem;
        line-height: 1.6;
        min-height: 46px;
        margin-bottom: 17px;
    }

    .settings-access {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: .76rem;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 20px;
        background: #f3e7d8;
        color: #68412d;
    }

    .settings-access.restricted {
        background: #f2e5e5;
        color: #8a4141;
    }

    .settings-card-footer {
        border-top: 1px solid #ead8c8;
        padding-top: 13px;
        margin-top: 15px;
        color: #9a8175;
        font-size: .8rem;
    }

    @media (max-width: 576px) {
        .settings-intro {
            padding: 22px;
        }

        .settings-intro h2 {
            font-size: 1.4rem;
        }

        .settings-section-card p {
            min-height: auto;
        }
    }
</style>

<div class="settings-intro">
    <h2>System Configuration</h2>
    <p>
        Manage your bakery business configuration, online ordering,
        communication, security, database recovery and activity monitoring
        from one place.
    </p>
</div>

<div class="row g-4">

    @foreach($settingsSections as $section)

        <div class="col-12 col-md-6 col-xl-4">

            <div class="settings-section-card">

                <div class="settings-icon">
                    <i class="bi {{ $section['icon'] }}"></i>
                </div>

                <h5>{{ $section['title'] }}</h5>

                <p>{{ $section['description'] }}</p>

                @if($section['available'])
                    <span class="settings-access">
                        <i class="bi bi-check-circle-fill"></i>
                        Available to your role
                    </span>
                @else
                    <span class="settings-access restricted">
                        <i class="bi bi-lock-fill"></i>
                        Super Admin only
                    </span>
                @endif

                <div class="settings-card-footer">
                    <i class="bi bi-gear me-1"></i>
                    Configuration section
                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection