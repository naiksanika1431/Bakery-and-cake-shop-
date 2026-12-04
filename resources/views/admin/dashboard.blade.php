
@extends('layouts.admin.app')

@section('title', 'Branch Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700;800&display=swap');

    .sb {
        --sb-cream: #EADFD3;
        --sb-cream-2: #DDCEBF;
        --sb-paper: #F4EDE5;
        --sb-mauve: #6B3A24;
        --sb-mauve-deep: #4A2616;
        --sb-choc: #301c0d;
        --sb-choc-deep: #1f1108;
        --sb-blush: #E5D5C6;
        --sb-beige: #D6C5B3;
        --sb-lilac: #BFA990;
        --sb-peach: #CDB8A4;
        --sb-line: #D9C8B7;
        --sb-text: #301c0d;
        --sb-muted: #85705F;

        box-sizing: border-box;
        padding: 22px;
        border-radius: 24px;
        background: var(--sb-cream);
        color: var(--sb-text);
        font-family: 'DM Sans', system-ui, sans-serif;
    }

    .sb *,
    .sb *::before,
    .sb *::after {
        box-sizing: border-box;
    }

    .sb h1, .sb h2, .sb h3, .sb h4, .sb h5 {
        font-family: 'DM Serif Display', Georgia, serif;
        font-weight: 400;
        letter-spacing: 0;
        color: var(--sb-mauve);
    }

    body.sb-body .sb-sidebar .sidebar-wrapper {
        scrollbar-width: none;
    }

    body.sb-body .sb-sidebar .sidebar-wrapper::-webkit-scrollbar {
        display: none;
    }

    /* Hero */
    .sb-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        min-height: 205px;
        padding: 48px 44px;
        margin-bottom: 24px;
        color: #fff;
        background:
            radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.5px) 0 0 / 7px 7px,
            radial-gradient(circle at 88% 30%, rgba(214,197,179,.25), transparent 45%),
            linear-gradient(135deg, #4A2616, var(--sb-mauve) 55%, var(--sb-mauve-deep));
        clip-path: polygon(
            0 5%, 4% 1%, 9% 6%, 15% 1%, 22% 5%, 30% 0, 38% 5%,
            46% 1%, 54% 6%, 62% 1%, 70% 5%, 78% 0, 86% 5%, 93% 1%, 100% 5%,
            100% 95%, 94% 99%, 87% 94%, 79% 100%, 71% 95%, 63% 99%,
            55% 94%, 47% 100%, 39% 95%, 31% 99%, 23% 94%, 15% 100%,
            8% 95%, 0 99%
        );
        animation: sbFade .8s ease both;
    }

    .sb-hero::after {
        content: "\F4D0";
        font-family: 'bootstrap-icons';
        position: absolute;
        z-index: -1;
        right: 60px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 170px;
        line-height: 1;
        color: rgba(255,255,255,.13);
        pointer-events: none;
    }

    .sb-hero-content {
        position: relative;
        z-index: 1;
    }

    .sb-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: var(--sb-beige);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .15em;
        text-transform: uppercase;
    }

    .sb-hero h2 {
        margin: 0 0 12px;
        color: #fff;
        font-size: clamp(2rem, 3vw, 2.7rem);
        line-height: 1.12;
    }

    .sb-hero h2 span {
        display: block;
        color: var(--sb-beige);
    }

    .sb-hero p {
        max-width: 550px;
        margin: 0;
        color: rgba(255,255,255,.85);
        font-size: .9rem;
        line-height: 1.7;
    }

    .sb-hero-date {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 999px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: .82rem;
        font-weight: 600;
        white-space: nowrap;
        backdrop-filter: blur(8px);
    }

    .sb-hero-date i {
        color: var(--sb-beige);
    }

    @keyframes sbFade {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: none; }
    }

    /* Statistics */
    .sb-stat-card {
        position: relative;
        height: 100%;
        overflow: hidden;
        padding: 22px;
        border: 1px solid var(--sb-line);
        border-radius: 22px;
        background: var(--sb-paper);
        box-shadow: 0 10px 26px rgba(48,28,13,.08);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .sb-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 34px rgba(48,28,13,.16);
    }

    .sb-stat-card::after {
        content: '';
        position: absolute;
        right: -32px;
        bottom: -48px;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        background: var(--stat-tint, var(--sb-blush));
        opacity: .48;
    }

    .sb-stat-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 18px;
    }

    .sb-stat-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: var(--stat-tint, var(--sb-blush));
        color: var(--stat-color, var(--sb-mauve));
        font-size: 1.35rem;
        transition: background .25s ease, color .25s ease;
    }

    .sb-stat-card:hover .sb-stat-icon {
        background: var(--sb-mauve);
        color: #fff;
    }

    .sb-stat-caption {
        color: var(--sb-muted);
        font-size: .76rem;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .sb-stat-value {
        position: relative;
        z-index: 1;
        margin: 0 0 18px;
        color: var(--sb-mauve);
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: clamp(1.9rem, 2.5vw, 2.7rem);
        line-height: 1.1;
        overflow-wrap: anywhere;
    }

    .sb-stat-footer {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 14px;
        border-top: 1px dashed var(--sb-line);
    }

    .sb-stat-footer a {
        color: var(--sb-mauve);
        font-size: .85rem;
        font-weight: 700;
        text-decoration: none;
    }

    .sb-stat-footer a:hover {
        color: var(--sb-choc);
    }

    .sb-stat-arrow {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border: 1px solid var(--sb-line);
        border-radius: 50%;
        color: var(--sb-mauve);
        background: var(--sb-cream);
        transition: .2s ease;
    }

    .sb-stat-card:hover .sb-stat-arrow {
        transform: translateX(3px);
        border-color: var(--sb-mauve);
        color: #fff;
        background: var(--sb-mauve);
    }

    /* Panels */
    .sb-panel {
        height: 100%;
        overflow: hidden;
        border: 1px solid var(--sb-line);
        border-radius: 23px;
        background: var(--sb-paper);
        box-shadow: 0 10px 26px rgba(48,28,13,.07);
    }

    .sb-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 22px 26px 16px;
    }

    .sb-panel-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sb-panel-heading-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border-radius: 14px;
        color: var(--sb-mauve);
        background: var(--sb-blush);
        font-size: 1.15rem;
    }

    .sb-panel-head h3 {
        position: relative;
        margin: 0;
        padding-bottom: 10px;
        color: var(--sb-mauve);
        font-size: 1.55rem;
    }

    .sb-panel-head h3::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 44px;
        height: 7px;
        background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='44' height='8' viewBox='0 0 44 8'><path d='M1 4 Q6 0 11 4 T22 4 T33 4 T43 4' fill='none' stroke='%23AD8D77' stroke-width='1.6' stroke-linecap='round'/></svg>") no-repeat;
    }

    .sb-panel-subtitle {
        display: block;
        margin-top: 5px;
        color: var(--sb-muted);
        font-size: .76rem;
    }

    .sb-panel-body {
        padding: 8px 26px 26px;
    }

    /* Tabs */
    .sb-tabs {
        display: inline-flex;
        gap: 4px;
        padding: 4px;
        border: 1px solid var(--sb-line);
        border-radius: 999px;
        background: var(--sb-cream);
    }

    .sb-tabs button {
        padding: 7px 16px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: var(--sb-muted);
        font: 700 .8rem 'DM Sans', sans-serif;
        cursor: pointer;
        transition: .2s ease;
    }

    .sb-tabs button:hover {
        color: var(--sb-choc);
    }

    .sb-tabs button.active {
        background: var(--sb-mauve);
        color: #fff;
    }

    .sb-tabs button:focus-visible {
        outline: 2px solid var(--sb-choc);
        outline-offset: 2px;
    }

    /* Chart */
    .sb-chart-wrap {
        position: relative;
        width: 100%;
        min-height: 280px;
    }

    .sb-chart-wrap canvas {
        display: block;
        width: 100%;
        height: 280px;
    }

    /* Quick actions */
    .sb-action-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .sb-action {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        padding: 15px 17px;
        border-radius: 19px;
        color: var(--sb-choc);
        background: var(--tile);
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .sb-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 26px rgba(48,28,13,.16);
        color: var(--sb-choc);
    }

    .sb-action-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: rgba(255,255,255,.6);
        color: var(--sb-mauve);
        font-size: 1.15rem;
    }

    .sb-action-text {
        flex: 1;
        min-width: 0;
        line-height: 1.25;
    }

    .sb-action-text strong {
        display: block;
        color: var(--sb-choc);
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: 1.12rem;
        font-weight: 400;
    }

    .sb-action-text small {
        display: block;
        margin-top: 4px;
        color: rgba(48,28,13,.74);
        font-size: .72rem;
    }

    .sb-action-arrow {
        color: var(--sb-mauve);
        font-size: .9rem;
    }

    .sb-action.pink { --tile: var(--sb-blush); }
    .sb-action.beige { --tile: var(--sb-beige); }
    .sb-action.lilac { --tile: var(--sb-lilac); }
    .sb-action.peach { --tile: var(--sb-peach); }

    .sb-action:focus-visible {
        outline: 2px solid var(--sb-choc);
        outline-offset: 2px;
    }

    /* Table panels */
    .sb-table-panel {
        display: flex;
        flex-direction: column;
        height: 430px;
        min-height: 430px;
    }

    .sb-table-panel > .sb-panel-head {
        flex: 0 0 auto;
    }

    .sb-table-scroll {
        flex: 1 1 auto;
        min-height: 0;
        max-height: none;
        overflow-x: auto;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #b99a83 #f7f0e9;
    }

    .sb-table-scroll::-webkit-scrollbar {
        width: 7px;
        height: 7px;
    }

    .sb-table-scroll::-webkit-scrollbar-track {
        background: #f7f0e9;
    }

    .sb-table-scroll::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background: #b99a83;
    }

    .sb-table {
        width: 100%;
        min-width: 850px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .sb-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        padding: 14px 16px;
        border-bottom: 1px solid var(--sb-line);
        background: var(--sb-cream-2);
        color: var(--sb-mauve);
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sb-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--sb-line);
        background: transparent;
        color: var(--sb-text);
        font-size: .82rem;
        vertical-align: middle;
    }

    .sb-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .sb-table tbody tr:hover td {
        background: var(--sb-cream);
    }

    .sb-order-number {
        color: var(--sb-mauve);
        font-size: .81rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .sb-customer-name {
        color: var(--sb-text);
        font-size: .83rem;
        font-weight: 800;
    }

    .sb-customer-phone,
    .sb-order-time,
    .sb-payment-method {
        display: block;
        margin-top: 4px;
        color: var(--sb-muted);
        font-size: .71rem;
        white-space: nowrap;
    }

    .sb-order-date {
        font-size: .8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .sb-amount {
        color: var(--sb-mauve);
        font-size: .84rem;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Status badges */
    .sb-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: .68rem;
        font-weight: 800;
        line-height: 1.1;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .sb-badge.paid,
    .sb-badge.completed,
    .sb-badge.delivered {
        color: #347044;
        background: #e4efdf;
    }

    .sb-badge.pending,
    .sb-badge.unpaid,
    .sb-badge.partially-paid,
    .sb-badge.processing {
        color: #946018;
        background: #f8e6c7;
    }

    .sb-badge.failed,
    .sb-badge.cancelled,
    .sb-badge.rejected {
        color: #9a3a33;
        background: #f6d6d3;
    }

    .sb-badge.refunded {
        color: #704a91;
        background: #eee6f7;
    }

    .sb-badge.confirmed,
    .sb-badge.ready,
    .sb-badge.baking {
        color: #38608d;
        background: #dfe8f3;
    }

    .sb-badge.default {
        color: var(--sb-mauve);
        background: var(--sb-blush);
    }

    .sb-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 14px;
        border: 1px solid var(--sb-mauve);
        border-radius: 999px;
        color: #fff;
        background: var(--sb-mauve);
        font-size: .72rem;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .sb-view-btn:hover {
        transform: translateY(-1px);
        border-color: var(--sb-choc);
        color: #fff;
        background: var(--sb-choc);
    }

    .sb-link-all {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 17px;
        border-radius: 999px;
        color: #fff;
        background: var(--sb-mauve);
        font-size: .76rem;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
        white-space: nowrap;
    }

    .sb-link-all:hover {
        transform: translateY(-2px);
        color: #fff;
        background: var(--sb-choc);
    }

    /* Empty states */
    .sb-empty {
        padding: 36px 16px;
        text-align: center;
    }

    .sb-empty-icon {
        display: grid;
        place-items: center;
        width: 88px;
        height: 88px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: var(--sb-blush);
        color: var(--sb-mauve);
        box-shadow: 0 0 0 9px rgba(214,197,179,.45);
        font-size: 2.1rem;
    }

    .sb-empty h4 {
        margin: 0 0 7px;
        color: var(--sb-mauve);
        font-size: 1.45rem;
    }

    .sb-empty p {
        max-width: 44ch;
        margin: 0 auto;
        color: var(--sb-muted);
        font-size: .8rem;
        line-height: 1.6;
    }

    /* Responsive */
    @media (max-width: 1199.98px) {
        .sb-stat-card { padding: 19px; }
    }

    @media (max-width: 991.98px) {
        .sb { padding: 15px; }
        .sb-hero { padding: 34px 30px; }
        .sb-table-panel {
            height: 400px;
            min-height: 400px;
        }
    }

    @media (max-width: 767.98px) {
        .sb {
            padding: 10px;
            border-radius: 16px;
        }

        .sb-hero {
            align-items: flex-start;
            flex-direction: column;
            min-height: auto;
            padding: 42px 24px;
        }

        .sb-hero h2 { font-size: 2rem; }
        .sb-hero::after { display: none; }

        .sb-panel-head { padding: 18px 18px 12px; }
        .sb-panel-body { padding: 8px 18px 20px; }
        .sb-panel-head h3 { font-size: 1.3rem; }

        .sb-table-panel {
            height: 390px;
            min-height: 390px;
        }

        .sb-stat-card { padding: 17px; }
        .sb-stat-value { font-size: 2.3rem; }
    }

    @media (max-width: 575.98px) {
        .sb-panel-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .sb-link-all { align-self: flex-start; }
        .sb-tabs { width: 100%; }
        .sb-tabs button { flex: 1; padding: 7px 9px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .sb *,
        .sb *::before,
        .sb *::after {
            transition: none !important;
            animation: none !important;
        }
    }
</style>

<div class="sb">

    {{-- Welcome Banner --}}
    <section class="sb-hero">
        <div class="sb-hero-content">
            <div class="sb-eyebrow">
                <i class="bi bi-stars"></i>
                ZAPCODEX BAKERY MANAGEMENT
            </div>

            <h2>
                Welcome back,
                <span>{{ auth()->user()->name ?? 'Baker' }}!</span>
            </h2>

            <p>
                Deliciously handcrafted cakes and treats.
                Here's how {{ $dashboardScope }} is performing today.
            </p>
        </div>

        <div class="sb-hero-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('l, d F Y') }}
        </div>
    </section>

    {{-- Dashboard Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sb-stat-card" style="--stat-tint:#f3e6d8;--stat-color:#87502f;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </span>
                    <span class="sb-stat-caption">Today's Sales</span>
                </div>

                <p class="sb-stat-value">
                    &#8377;{{ number_format($todaySales, 2) }}
                </p>

                <div class="sb-stat-footer">
                    <a href="{{ route('admin.pos.sales') }}">View sales</a>
                    <a href="{{ route('admin.pos.sales') }}" aria-label="View sales">
                        <span class="sb-stat-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sb-stat-card" style="--stat-tint:#e8edf8;--stat-color:#45618f;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon">
                        <i class="bi bi-bag-check"></i>
                    </span>
                    <span class="sb-stat-caption">Today's Orders</span>
                </div>

                <p class="sb-stat-value">{{ number_format($todayOrders) }}</p>

                <div class="sb-stat-footer">
                    <a href="{{ route('admin.orders.index') }}">View orders</a>
                    <a href="{{ route('admin.orders.index') }}" aria-label="View orders">
                        <span class="sb-stat-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sb-stat-card" style="--stat-tint:#e6f0e7;--stat-color:#39734c;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon">
                        <i class="bi bi-people"></i>
                    </span>
                    <span class="sb-stat-caption">Total Customers</span>
                </div>

                <p class="sb-stat-value">{{ number_format($totalCustomers) }}</p>

                <div class="sb-stat-footer">
                    <a href="{{ route('admin.customers.index') }}">View customers</a>
                    <a href="{{ route('admin.customers.index') }}" aria-label="View customers">
                        <span class="sb-stat-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sb-stat-card" style="--stat-tint:#f8ebdb;--stat-color:#a16a28;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>
                    <span class="sb-stat-caption">Low Stock Products</span>
                </div>

                <p class="sb-stat-value">{{ number_format($lowStockProducts) }}</p>

                <div class="sb-stat-footer">
                    <a href="{{ route('admin.stock.index') }}">Check inventory</a>
                    <a href="{{ route('admin.stock.index') }}" aria-label="Check inventory">
                        <span class="sb-stat-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Sales Overview and Quick Actions --}}
    <div class="row g-3 mb-3">

        <div class="col-lg-8">
            <section class="sb-panel">
                <div class="sb-panel-head">
                    <div class="sb-panel-heading">
                        <span class="sb-panel-heading-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </span>

                        <div>
                            <h3>Sales Overview</h3>
                            <span class="sb-panel-subtitle">
                                Monitor your bakery sales performance
                            </span>
                        </div>
                    </div>

                    <div class="sb-tabs" role="tablist" aria-label="Sales period">
                        <button type="button" class="active" data-period="daily">Daily</button>
                        <button type="button" data-period="weekly">Weekly</button>
                        <button type="button" data-period="monthly">Monthly</button>
                    </div>
                </div>

                <div class="sb-panel-body">
                    <div class="sb-chart-wrap">
                        <canvas id="salesChart" aria-label="Sales overview chart"></canvas>

                        <p id="salesChartEmpty"
                           class="text-center mt-3 mb-0"
                           style="color:var(--sb-muted);display:none;">
                            No recorded sales for this period yet.
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="sb-panel">
                <div class="sb-panel-head">
                    <div class="sb-panel-heading">
                        <span class="sb-panel-heading-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </span>

                        <div>
                            <h3>Quick Actions</h3>
                            <span class="sb-panel-subtitle">
                                Your everyday shortcuts
                            </span>
                        </div>
                    </div>
                </div>

                <div class="sb-panel-body">
                    <div class="sb-action-list">

                        <a href="{{ route('admin.products.create') }}" class="sb-action pink">
                            <span class="sb-action-icon">
                                <i class="bi bi-plus-circle"></i>
                            </span>
                            <span class="sb-action-text">
                                <strong>Add New Product</strong>
                                <small>Create and manage bakery products</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                        <a href="{{ route('admin.pos.index') }}" class="sb-action beige">
                            <span class="sb-action-icon">
                                <i class="bi bi-receipt"></i>
                            </span>
                            <span class="sb-action-text">
                                <strong>Open POS Billing</strong>
                                <small>Counter sales and invoices</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                        <a href="{{ route('admin.orders.create') }}" class="sb-action lilac">
                            <span class="sb-action-icon">
                                <i class="bi bi-box-seam"></i>
                            </span>
                            <span class="sb-action-text">
                                <strong>Create New Order</strong>
                                <small>Record a customer order</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                        <a href="{{ route('admin.supplier-purchases.create') }}" class="sb-action peach">
                            <span class="sb-action-icon">
                                <i class="bi bi-cart-plus"></i>
                            </span>
                            <span class="sb-action-text">
                                <strong>Add Purchase</strong>
                                <small>Manage supplier purchases</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                    </div>
                </div>
            </section>
        </div>

    </div>

    {{-- Recent Orders --}}
    <section class="sb-panel sb-table-panel mb-3">
        <div class="sb-panel-head">
            <div class="sb-panel-heading">
                <span class="sb-panel-heading-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </span>

                <div>
                    <h3>Recent Orders</h3>
                    <span class="sb-panel-subtitle">
                        Your latest five orders across accessible branches
                    </span>
                </div>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="sb-link-all">
                View all orders <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="sb-table-scroll">
            <table class="table sb-table align-middle">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Order Date</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentOrders as $order)

                        @php
                            $paymentStatus = strtolower(
                                str_replace('_', '-', $order->payment_status ?? 'pending')
                            );

                            $orderStatus = strtolower(
                                str_replace('_', '-', $order->order_status ?? 'pending')
                            );

                            $customerName = $order->customer_name
                                ?: ($order->customer?->name ?? 'Walk-in Customer');

                            $customerPhone = $order->customer_phone
                                ?: ($order->customer?->phone ?? null);

                            $paymentMethod = $order->payment_method
                                ? str_replace('_', ' ', $order->payment_method)
                                : 'Not specified';

                            $knownStatuses = [
                                'paid', 'pending', 'unpaid', 'partially-paid',
                                'failed', 'completed', 'delivered', 'processing',
                                'cancelled', 'rejected', 'confirmed', 'ready',
                                'baking', 'refunded'
                            ];

                            $orderBadgeClass = in_array($orderStatus, $knownStatuses, true)
                                ? $orderStatus
                                : 'default';

                            $paymentBadgeClass = in_array($paymentStatus, $knownStatuses, true)
                                ? $paymentStatus
                                : 'default';
                        @endphp

                        <tr>
                            <td>
                                <span class="sb-order-number">
                                    {{ $order->order_number ?: '#'.$order->id }}
                                </span>
                            </td>

                            <td>
                                <span class="sb-customer-name">{{ $customerName }}</span>

                                @if($customerPhone)
                                    <span class="sb-customer-phone">
                                        <i class="bi bi-telephone me-1"></i>{{ $customerPhone }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="sb-order-date">
                                    {{ $order->created_at?->format('d M Y') ?? '—' }}
                                </span>
                                <span class="sb-order-time">
                                    {{ $order->created_at?->format('h:i A') ?? '' }}
                                </span>
                            </td>

                            <td>
                                <span class="sb-amount">
                                    &#8377;{{ number_format((float) $order->grand_total, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="sb-badge {{ $paymentBadgeClass }}">
                                    {{ str_replace('-', ' ', $paymentStatus) }}
                                </span>
                                <span class="sb-payment-method">
                                    {{ ucfirst($paymentMethod) }}
                                </span>
                            </td>

                            <td>
                                <span class="sb-badge {{ $orderBadgeClass }}">
                                    {{ str_replace('-', ' ', $orderStatus) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="sb-view-btn"
                                   title="View order details">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="sb-empty">
                                    <div class="sb-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>
                                    <h4>No orders yet</h4>
                                    <p>
                                        New cake and bakery orders will appear here
                                        as soon as they are placed.
                                    </p>
                                    <a href="{{ route('admin.orders.create') }}"
                                       class="sb-view-btn mt-3">
                                        <i class="bi bi-plus-circle"></i>
                                        Create First Order
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Top Selling Products --}}
    <section class="sb-panel sb-table-panel">
        <div class="sb-panel-head">
            <div class="sb-panel-heading">
                <span class="sb-panel-heading-icon">
                    <i class="bi bi-trophy"></i>
                </span>

                <div>
                    <h3>Top Selling Products</h3>
                    <span class="sb-panel-subtitle">
                        Your best-performing bakery products
                    </span>
                </div>
            </div>

            <a href="{{ route('admin.products.index') }}" class="sb-link-all">
                View all products <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="sb-table-scroll">
            <table class="table sb-table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Units Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($topSellingProducts as $product)

                        <tr>
                            <td class="fw-bold">{{ $product->product_name }}</td>
                            <td>{{ $product->category_name }}</td>
                            <td>{{ number_format((float) $product->units_sold, 3) }}</td>
                            <td class="sb-amount">
                                &#8377;{{ number_format((float) $product->total_revenue, 2) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                <div class="sb-empty">
                                    <div class="sb-empty-icon">
                                        <i class="bi bi-cake2"></i>
                                    </div>
                                    <h4>No product sales yet</h4>
                                    <p>
                                        Your best-selling cakes, pastries and breads
                                        will be ranked here.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('salesChart');

    if (!canvas) {
        return;
    }

    const chartData = @json($salesChart);
    const buttons = document.querySelectorAll('.sb-tabs button[data-period]');
    const emptyMessage = document.getElementById('salesChartEmpty');
    const context = canvas.getContext('2d');

    if (!context) {
        return;
    }

    let currentPeriod = 'daily';

    function drawSalesChart(period) {
        const data = chartData && chartData[period];

        if (!data) {
            emptyMessage.style.display = 'block';
            return;
        }

        const labels = Array.isArray(data.labels) ? data.labels : [];
        const values = Array.isArray(data.values)
            ? data.values.map(value => {
                const number = Number(value);
                return Number.isFinite(number) ? Math.max(0, number) : 0;
            })
            : [];

        const hasSales = values.some(value => value > 0);

        emptyMessage.style.display = hasSales ? 'none' : 'block';

        const width = Math.max(canvas.clientWidth || 600, 280);
        const height = 280;
        const ratio = Math.max(window.devicePixelRatio || 1, 1);

        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);

        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.clearRect(0, 0, width, height);

        const left = 65;
        const right = 18;
        const top = 18;
        const bottom = 42;

        const chartWidth = Math.max(width - left - right, 1);
        const chartHeight = height - top - bottom;

        const maxValue = Math.max(...values, 100);
        const step = maxValue / 4;

        context.font = '12px DM Sans, sans-serif';
        context.textAlign = 'right';
        context.textBaseline = 'middle';

        for (let i = 0; i <= 4; i++) {
            const y = top + chartHeight - (i / 4) * chartHeight;
            const value = step * i;

            context.beginPath();
            context.strokeStyle = '#D9C8B7';
            context.lineWidth = 1;
            context.moveTo(left, y);
            context.lineTo(width - right, y);
            context.stroke();

            context.fillStyle = '#85705F';
            context.fillText(
                value >= 1000
                    ? (value / 1000).toFixed(1) + 'k'
                    : value.toFixed(0),
                left - 10,
                y
            );
        }

        if (values.length === 0) {
            return;
        }

        const points = values.map((value, index) => ({
            x: left + (
                values.length === 1
                    ? chartWidth / 2
                    : index * chartWidth / (values.length - 1)
            ),
            y: top + chartHeight - (value / (maxValue * 1.15)) * chartHeight
        }));

        const areaGradient = context.createLinearGradient(
            0, top, 0, top + chartHeight
        );

        areaGradient.addColorStop(0, 'rgba(107,58,36,.22)');
        areaGradient.addColorStop(1, 'rgba(107,58,36,0)');

        context.beginPath();
        context.moveTo(points[0].x, top + chartHeight);

        points.forEach(point => {
            context.lineTo(point.x, point.y);
        });

        context.lineTo(
            points[points.length - 1].x,
            top + chartHeight
        );

        context.closePath();
        context.fillStyle = areaGradient;
        context.fill();

        context.beginPath();
        context.strokeStyle = '#6B3A24';
        context.lineWidth = 3;
        context.lineJoin = 'round';
        context.lineCap = 'round';

        points.forEach((point, index) => {
            if (index === 0) {
                context.moveTo(point.x, point.y);
            } else {
                context.lineTo(point.x, point.y);
            }
        });

        context.stroke();

        points.forEach(point => {
            context.beginPath();
            context.fillStyle = '#F4EDE5';
            context.arc(point.x, point.y, 6, 0, Math.PI * 2);
            context.fill();

            context.beginPath();
            context.fillStyle = '#4A2616';
            context.arc(point.x, point.y, 3.5, 0, Math.PI * 2);
            context.fill();
        });

        context.fillStyle = '#85705F';
        context.textAlign = 'center';
        context.textBaseline = 'top';

        const labelEvery = Math.max(1, Math.ceil(labels.length / 7));

        labels.forEach((label, index) => {
            if (
                (index % labelEvery === 0 || index === labels.length - 1)
                && points[index]
            ) {
                context.fillText(
                    String(label),
                    points[index].x,
                    height - 29
                );
            }
        });
    }

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            currentPeriod = this.dataset.period;

            buttons.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            drawSalesChart(currentPeriod);
        });
    });

    drawSalesChart(currentPeriod);

    let resizeFrame = null;

    window.addEventListener('resize', function () {
        if (resizeFrame) {
            cancelAnimationFrame(resizeFrame);
        }

        resizeFrame = requestAnimationFrame(function () {
            drawSalesChart(currentPeriod);
            resizeFrame = null;
        });
    });
});
</script>

@endsection
