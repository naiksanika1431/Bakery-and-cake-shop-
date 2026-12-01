@extends('layouts.customer.app')

@section('title', 'My Orders | ZAPCODEX Bakery')



@section('content')

<div class="my-orders-page">

    <div class="orders-container">

        {{-- PAGE HERO --}}
        <section class="orders-hero">

            <div class="hero-content">
                <div class="hero-eyebrow">
                    <i class="bi bi-stars"></i>
                    YOUR PERSONAL BAKERY DASHBOARD
                </div>

                <h1>My <span>Orders</span></h1>

                <p>
                    Every celebration has a sweet story.
                    Discover your orders and follow every delicious moment.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('customer.home') }}" class="hero-shop-btn">
                        <i class="bi bi-bag-heart"></i>
                        Explore Our Bakery
                    </a>

                    <span class="hero-note">
                        <i class="bi bi-heart-fill"></i>
                        Made with love, always.
                    </span>
                </div>
            </div>

            <div class="hero-decoration">
                <div class="hero-circle">
                    <i class="bi bi-cake2"></i>
                </div>
                <span class="decoration-star star-one">✦</span>
                <span class="decoration-star star-two">✧</span>
                <span class="decoration-star star-three">✦</span>
            </div>

        </section>


        {{-- SUMMARY CARDS --}}
        <section class="orders-overview">

            <div class="overview-card">
                <div class="overview-icon icon-total">
                    <i class="bi bi-bag-heart"></i>
                </div>

                <div class="overview-info">
                    <span>Total Orders</span>
                    <h2>{{ $totalOrders }}</h2>
                    <small>Your complete order history</small>
                </div>

                <i class="bi bi-arrow-up-right overview-arrow"></i>
            </div>

            <div class="overview-card">
                <div class="overview-icon icon-active">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div class="overview-info">
                    <span>Active Orders</span>
                    <h2>{{ $activeOrders }}</h2>
                    <small>Currently being processed</small>
                </div>

                <i class="bi bi-arrow-up-right overview-arrow"></i>
            </div>

            <div class="overview-card">
                <div class="overview-icon icon-completed">
                    <i class="bi bi-check2-circle"></i>
                </div>

                <div class="overview-info">
                    <span>Completed Orders</span>
                    <h2>{{ $completedOrders }}</h2>
                    <small>Successfully fulfilled</small>
                </div>

                <i class="bi bi-arrow-up-right overview-arrow"></i>
            </div>

            <div class="overview-card">
                <div class="overview-icon icon-spent">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div class="overview-info">
                    <span>Total Spent</span>
                    <h2>₹{{ number_format($totalSpent, 0) }}</h2>
                    <small>On completed orders</small>
                </div>

                <i class="bi bi-arrow-up-right overview-arrow"></i>
            </div>

        </section>


        {{-- ORDER HISTORY HEADER --}}
        <section class="history-section">

            <div class="history-heading">
                <div>
                    <span class="section-eyebrow">YOUR PURCHASES</span>
                    <h2>Order History</h2>
                    <p>All your sweet moments, beautifully organised.</p>
                </div>

                <div class="history-count">
                    <i class="bi bi-receipt"></i>
                    {{ $totalOrders }} Orders
                </div>
            </div>


            {{-- FILTERS --}}
            <div class="filter-toolbar">

                <div class="filter-buttons" role="group" aria-label="Filter orders">

                    <button type="button"
                            class="order-filter active"
                            data-filter="all">
                        All Orders
                        <span>{{ $totalOrders }}</span>
                    </button>

                    <button type="button"
                            class="order-filter"
                            data-filter="active">
                        Active
                        <span>{{ $activeOrders }}</span>
                    </button>

                    <button type="button"
                            class="order-filter"
                            data-filter="completed">
                        Completed
                        <span>{{ $completedOrders }}</span>
                    </button>

                    <button type="button"
                            class="order-filter"
                            data-filter="cancelled">
                        Cancelled
                        <span>{{ $cancelledOrders }}</span>
                    </button>

                </div>

                <div class="filter-caption">
                    <i class="bi bi-funnel"></i>
                    Filter your orders
                </div>

            </div>


            {{-- ORDERS --}}
            <div class="orders-list">

                @foreach($sampleOrders as $order)

                    <article class="order-card"
                             data-status="{{ $order['status'] }}">

                        {{-- ORDER TOP --}}
                        <div class="order-top">

                            <div class="order-product-heading">

                                <div class="product-placeholder">
                                    <i class="bi {{ $order['icon'] }}"></i>
                                    <span class="product-sparkle">✦</span>
                                </div>

                                <div class="order-identification">

                                    <span class="order-id-label">
                                        ORDER REFERENCE
                                    </span>

                                    <h3>{{ $order['reference'] }}</h3>

                                    <div class="order-date">
                                        <i class="bi bi-calendar3"></i>
                                        Placed on {{ $order['date'] }}
                                    </div>

                                </div>

                            </div>

                            <span class="status-badge status-{{ $order['status'] }}">
                                <span class="status-dot"></span>
                                {{ $order['status_label'] }}
                            </span>

                        </div>


                        {{-- PRODUCT DETAILS --}}
                        <div class="order-details-grid">

                            <div class="order-product-details">

                                <span class="detail-heading">YOUR ORDER</span>

                                <h4>{{ $order['items'] }}</h4>

                                <p>{{ $order['description'] }}</p>

                                <div class="product-meta">

                                    <span>
                                        <i class="bi bi-box-seam"></i>
                                        {{ $order['quantity'] }} item(s)
                                    </span>

                                    <span>
                                        <i class="bi bi-truck"></i>
                                        {{ $order['type'] }}
                                    </span>

                                </div>

                            </div>

                            <div class="order-price-details">

                                <span class="detail-heading">ORDER TOTAL</span>

                                <strong>
                                    ₹{{ number_format($order['amount'], 2) }}
                                </strong>

                                <small>Including applicable charges</small>

                            </div>

                        </div>


                        {{-- PROGRESS --}}
                        @if($order['status'] !== 'cancelled')

                            <div class="order-progress-section">

                                <div class="progress-topline">

                                    <div>
                                        <span class="detail-heading">
                                            ORDER JOURNEY
                                        </span>

                                        <p>{{ $order['message'] }}</p>
                                    </div>

                                    <strong>{{ $order['progress'] }}%</strong>

                                </div>

                                <div class="progress-track">
                                    <div class="progress-fill progress-{{ $order['status'] }}"
                                         style="width: {{ $order['progress'] }}%">
                                    </div>
                                </div>

                                <div class="progress-labels">
                                    <span>Confirmed</span>
                                    <span>Preparation</span>
                                    <span>{{ $order['status'] === 'completed' ? 'Delivered' : 'Completion' }}</span>
                                </div>

                                <div class="delivery-info">
                                    <i class="bi bi-calendar-heart"></i>

                                    <span>
                                        {{ $order['status'] === 'completed' ? 'Delivered on' : 'Expected delivery' }}
                                        <strong>{{ $order['delivery'] }}</strong>
                                    </span>
                                </div>

                            </div>

                        @else

                            <div class="cancelled-notice">
                                <i class="bi bi-info-circle-fill"></i>
                                <span>{{ $order['message'] }}</span>
                            </div>

                        @endif


                        {{-- FOOTER ACTIONS --}}
                        <div class="order-footer">

                            <span class="order-footer-brand">
                                <i class="bi bi-heart-fill"></i>
                                Baked with love by ZAPCODEX
                            </span>

                            <div class="order-buttons">

                                @if($order['status'] !== 'cancelled')

                                    <a href="{{ route('customer.orders.track', ['id' => $order['id']]) }}"
                                       class="track-order-btn">
                                        <i class="bi bi-geo-alt"></i>
                                        Track Order
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                @endif

                                <a href="{{ route('customer.orders.show', ['id' => $order['id']]) }}"
                                   class="details-order-btn">
                                    View Details
                                    <i class="bi bi-chevron-right"></i>
                                </a>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>


            {{-- EMPTY STATE --}}
            <div class="orders-empty-state"
                 id="ordersEmptyState"
                 style="{{ $sampleOrders->isEmpty() ? 'display: block;' : 'display: none;' }}">

                <div class="empty-icon">
                    <i class="bi bi-bag-heart"></i>
                </div>

                <h3>Nothing sweet here yet!</h3>

                <p>
                    There are no orders in this category.
                    Explore our bakery and find something special.
                </p>

                <a href="{{ route('customer.home') }}">
                    Explore Bakery
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </section>


        {{-- CUSTOMER SUPPORT --}}
        <section class="orders-support">

            <div class="support-icon">
                <i class="bi bi-chat-heart"></i>
            </div>

            <div class="support-content">
                <span>WE ARE HERE FOR YOU</span>
                <h3>Need a little assistance?</h3>
                <p>
                    Questions about your order? Our team is always happy to help.
                </p>
            </div>

            <a href="{{ route('customer.contact') }}"
               class="support-button">
                Contact Our Team
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </section>


        <div class="orders-bottom-note">
            <i class="bi bi-stars"></i>
            Thank you for making ZAPCODEX Bakery part of your celebrations.
        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

    /* =====================================
       ZAPCODEX PREMIUM MY ORDERS
    ===================================== */

    .my-orders-page {
        --wine: #592122;
        --wine-dark: #411719;
        --wine-soft: #8C4B4C;
        --cream: #FCEEEB;
        --surface: #FFFCFA;
        --muted: #927B77;
        --border: #EBD8D3;

        background: var(--cream);
        min-height: 80vh;
        padding: 45px 20px 70px;
        color: #30201F;
        font-family: 'DM Sans', sans-serif;
    }

    .orders-container {
        max-width: 1120px;
        margin: auto;
    }

    /* HERO */

    .orders-hero {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        overflow: hidden;
        min-height: 260px;
        padding: 42px 48px;
        margin-bottom: 25px;
        border-radius: 24px;
        color: #fff;
        background: linear-gradient(120deg, #421719, #713B3D 70%, #8B5553);
        box-shadow: 0 14px 35px rgba(89, 33, 34, .13);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 610px;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #F0D4CD;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 13px;
    }

    .orders-hero h1 {
        font-family: 'DM Serif Display', serif;
        font-size: clamp(38px, 5vw, 55px);
        line-height: 1.1;
        margin: 0 0 12px;
        color: #fff;
    }

    .orders-hero h1 span {
        color: #F4CFC4;
        font-style: italic;
    }

    .orders-hero p {
        color: #F1DEDA;
        font-size: 13px;
        line-height: 1.8;
        max-width: 470px;
        margin-bottom: 21px;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
    }

    .hero-shop-btn {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 19px;
        border-radius: 30px;
        background: #FFF7F3;
        color: var(--wine);
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .25s ease;
    }

    .hero-shop-btn:hover {
        transform: translateY(-3px);
        color: var(--wine);
        background: #F5DCD5;
    }

    .hero-note {
        color: #E8CBC5;
        font-size: 11px;
    }

    .hero-note i {
        color: #F4C5BC;
        margin-right: 5px;
    }

    .hero-decoration {
        position: absolute;
        right: 65px;
        top: 50%;
        transform: translateY(-50%);
        width: 190px;
        height: 190px;
        display: grid;
        place-items: center;
    }

    .hero-circle {
        width: 145px;
        height: 145px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        box-shadow: 0 0 0 18px rgba(255,255,255,.035);
    }

    .hero-circle i {
        font-size: 76px;
        color: #F4D5CD;
    }

    .decoration-star {
        position: absolute;
        color: #F5D5CA;
    }

    .star-one {
        top: 10px;
        right: 30px;
        font-size: 26px;
    }

    .star-two {
        bottom: 13px;
        left: 10px;
        font-size: 35px;
    }

    .star-three {
        top: 55px;
        left: 0;
        font-size: 17px;
    }


    /* SUMMARY */

    .orders-overview {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 43px;
    }

    .overview-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 19px 15px;
        border-radius: 16px;
        border: 1px solid var(--border);
        background: var(--surface);
        box-shadow: 0 5px 18px rgba(89, 33, 34, .035);
        transition: .25s ease;
    }

    .overview-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(89, 33, 34, .08);
    }

    .overview-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        font-size: 20px;
    }

    .icon-total {
        color: #774247;
        background: #F5E2E2;
    }

    .icon-active {
        color: #A36B27;
        background: #FFF0D8;
    }

    .icon-completed {
        color: #38764D;
        background: #E5F3E8;
    }

    .icon-spent {
        color: #65528E;
        background: #EEE9F8;
    }

    .overview-info {
        min-width: 0;
    }

    .overview-info span {
        display: block;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    .overview-info h2 {
        margin: 3px 0;
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 25px;
        line-height: 1.2;
    }

    .overview-info small {
        color: #A08B85;
        font-size: 9px;
    }

    .overview-arrow {
        position: absolute;
        top: 13px;
        right: 13px;
        color: #C8A9A3;
        font-size: 13px;
    }


    /* HISTORY */

    .history-section {
        margin-bottom: 30px;
    }

    .history-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 21px;
    }

    .section-eyebrow {
        color: #A07772;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .history-heading h2 {
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 32px;
        margin: 5px 0;
    }

    .history-heading p {
        color: var(--muted);
        font-size: 12px;
        margin: 0;
    }

    .history-count {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: 30px;
        color: var(--wine);
        background: var(--surface);
        font-size: 11px;
        font-weight: 700;
    }


    /* FILTERS */

    .filter-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 19px;
    }

    .filter-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .order-filter {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border: 1px solid #E4CECA;
        border-radius: 30px;
        background: #FFF9F6;
        color: #755451;
        font-size: 11px;
        font-weight: 700;
        transition: .2s ease;
    }

    .order-filter span {
        min-width: 19px;
        height: 19px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #F0E2DF;
        color: #755451;
        font-size: 9px;
    }

    .order-filter:hover,
    .order-filter.active {
        background: var(--wine);
        color: #fff;
        border-color: var(--wine);
    }

    .order-filter.active span,
    .order-filter:hover span {
        background: rgba(255,255,255,.18);
        color: #fff;
    }

    .filter-caption {
        color: #A48A84;
        font-size: 10px;
    }

    .filter-caption i {
        margin-right: 5px;
    }


    /* ORDER CARD */

    .order-card {
        padding: 23px 25px 0;
        margin-bottom: 16px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: var(--surface);
        box-shadow: 0 5px 20px rgba(89, 33, 34, .035);
        transition: .25s ease;
    }

    .order-card:hover {
        border-color: #D7B9B3;
        box-shadow: 0 12px 30px rgba(89, 33, 34, .075);
        transform: translateY(-2px);
    }

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .order-product-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .product-placeholder {
        position: relative;
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 15px;
        background: linear-gradient(145deg, #F8E8E3, #EED5D0);
        color: var(--wine);
        font-size: 26px;
    }

    .product-sparkle {
        position: absolute;
        top: 5px;
        right: 7px;
        color: #B77D65;
        font-size: 10px;
    }

    .order-id-label,
    .detail-heading {
        display: block;
        color: #A1847E;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.4px;
    }

    .order-identification h3 {
        color: var(--wine);
        font-size: 13px;
        font-weight: 800;
        margin: 4px 0;
    }

    .order-date {
        color: #98827C;
        font-size: 10px;
    }

    .order-date i {
        margin-right: 4px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-processing {
        background: #FFF0D8;
        color: #9B671E;
    }

    .status-completed {
        background: #E6F3E8;
        color: #34754B;
    }

    .status-cancelled {
        background: #FBE6E5;
        color: #A34141;
    }


    /* ORDER DETAILS */

    .order-details-grid {
        display: flex;
        justify-content: space-between;
        gap: 25px;
        padding: 23px 0;
        margin-top: 19px;
        border-top: 1px solid #F0E3DF;
        border-bottom: 1px solid #F0E3DF;
    }

    .order-product-details h4 {
        color: #402A28;
        font-size: 14px;
        font-weight: 800;
        margin: 8px 0 5px;
    }

    .order-product-details p {
        color: #97817C;
        font-size: 10px;
        margin-bottom: 10px;
    }

    .product-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .product-meta span {
        color: #896F69;
        font-size: 10px;
    }

    .product-meta i {
        margin-right: 4px;
        color: #A16B6A;
    }

    .order-price-details {
        min-width: 150px;
        text-align: right;
    }

    .order-price-details strong {
        display: block;
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 25px;
        margin: 6px 0 3px;
    }

    .order-price-details small {
        color: #A28A84;
        font-size: 9px;
    }


    /* PROGRESS */

    .order-progress-section {
        padding: 19px 0 17px;
    }

    .progress-topline {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 11px;
    }

    .progress-topline p {
        color: #8F7772;
        font-size: 10px;
        margin: 5px 0 0;
    }

    .progress-topline > strong {
        color: var(--wine);
        font-size: 13px;
    }

    .progress-track {
        height: 8px;
        overflow: hidden;
        border-radius: 20px;
        background: #F0E2DF;
    }

    .progress-fill {
        height: 100%;
        border-radius: 20px;
        background: linear-gradient(90deg, #9A5B5B, #C78D80);
        transition: width .5s ease;
    }

    .progress-completed {
        background: linear-gradient(90deg, #4E9565, #8BC69A);
    }

    .progress-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 7px;
        color: #A18B85;
        font-size: 9px;
    }

    .delivery-info {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 11px;
        margin-top: 13px;
        border-radius: 9px;
        background: #F9F0EC;
        color: #876A65;
        font-size: 10px;
    }

    .delivery-info i {
        color: var(--wine);
        font-size: 14px;
    }

    .delivery-info strong {
        color: var(--wine);
        margin-left: 3px;
    }

    .cancelled-notice {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 17px 0;
        color: #A34141;
        font-size: 11px;
    }


    /* FOOTER */

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        padding: 15px 0;
        border-top: 1px solid #F0E3DF;
    }

    .order-footer-brand {
        color: #A1847E;
        font-size: 10px;
    }

    .order-footer-brand i {
        color: #AD6266;
        margin-right: 5px;
    }

    .order-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .track-order-btn,
    .details-order-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 14px;
        border-radius: 30px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        transition: .2s ease;
    }

    .track-order-btn {
        border: 1px solid #DCC3BE;
        background: #FFF9F6;
        color: var(--wine);
    }

    .track-order-btn:hover {
        background: #F4E3DF;
        color: var(--wine);
    }

    .details-order-btn {
        border: 1px solid var(--wine);
        background: var(--wine);
        color: #fff;
    }

    .details-order-btn:hover {
        background: var(--wine-dark);
        border-color: var(--wine-dark);
        color: #fff;
        transform: translateY(-2px);
    }


    /* EMPTY STATE */

    .orders-empty-state {
        text-align: center;
        padding: 50px 20px;
        border: 1px dashed #D7BBB5;
        border-radius: 18px;
        background: #FFF9F6;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #F3E3DF;
        color: var(--wine);
        font-size: 27px;
    }

    .orders-empty-state h3 {
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 25px;
    }

    .orders-empty-state p {
        color: #927B77;
        font-size: 11px;
    }

    .orders-empty-state a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 17px;
        margin-top: 8px;
        border-radius: 30px;
        background: var(--wine);
        color: #fff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
    }


    /* SUPPORT */

    .orders-support {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 23px 25px;
        margin-top: 30px;
        border-radius: 18px;
        background: linear-gradient(110deg, #4A1C1F, #713A3C);
        color: #fff;
        box-shadow: 0 9px 25px rgba(89, 33, 34, .12);
    }

    .support-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: rgba(255,255,255,.13);
        color: #F6D9D1;
        font-size: 22px;
    }

    .support-content span {
        color: #E2BFB7;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .support-content h3 {
        color: #fff;
        font-family: 'DM Serif Display', serif;
        font-size: 21px;
        margin: 3px 0;
    }

    .support-content p {
        color: #E7D2CD;
        font-size: 10px;
        margin: 0;
    }

    .support-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;
        flex-shrink: 0;
        padding: 11px 15px;
        border-radius: 30px;
        background: #FFF7F3;
        color: var(--wine);
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        transition: .2s ease;
    }

    .support-button:hover {
        color: var(--wine);
        background: #F1DCD5;
        transform: translateY(-2px);
    }

    .orders-bottom-note {
        text-align: center;
        color: #A18781;
        font-size: 10px;
        margin-top: 25px;
    }

    .orders-bottom-note i {
        color: #A96868;
        margin-right: 5px;
    }


    /* RESPONSIVE */

    @media(max-width: 900px) {

        .orders-overview {
            grid-template-columns: repeat(2, 1fr);
        }

        .hero-decoration {
            right: 20px;
            opacity: .7;
        }

    }

    @media(max-width: 650px) {

        .my-orders-page {
            padding: 25px 13px 45px;
        }

        .orders-hero {
            min-height: 250px;
            padding: 30px 23px;
            border-radius: 19px;
        }

        .orders-hero p {
            max-width: 100%;
            font-size: 11px;
        }

        .hero-decoration {
            right: -75px;
            opacity: .2;
        }

        .orders-overview {
            gap: 9px;
            margin-bottom: 33px;
        }

        .overview-card {
            padding: 14px 10px;
            gap: 9px;
        }

        .overview-icon {
            width: 37px;
            height: 37px;
            font-size: 17px;
        }

        .overview-info h2 {
            font-size: 21px;
        }

        .overview-info small {
            font-size: 8px;
        }

        .history-heading h2 {
            font-size: 27px;
        }

        .history-count {
            padding: 8px 10px;
            font-size: 9px;
        }

        .filter-caption {
            display: none;
        }

        .order-filter {
            padding: 8px 11px;
            font-size: 10px;
        }

        .order-card {
            padding: 17px 15px 0;
            border-radius: 15px;
        }

        .order-top {
            align-items: flex-start;
        }

        .product-placeholder {
            width: 45px;
            height: 45px;
            font-size: 22px;
        }

        .order-identification h3 {
            font-size: 11px;
        }

        .status-badge {
            padding: 7px 9px;
            font-size: 9px;
        }

        .order-details-grid {
            gap: 12px;
        }

        .order-product-details h4 {
            font-size: 12px;
        }

        .order-product-details p {
            font-size: 9px;
        }

        .order-price-details {
            min-width: 100px;
        }

        .order-price-details strong {
            font-size: 19px;
        }

        .order-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .order-buttons {
            width: 100%;
        }

        .track-order-btn,
        .details-order-btn {
            flex: 1;
            padding: 10px 8px;
            font-size: 9px;
        }

        .orders-support {
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 18px;
        }

        .support-content {
            flex: 1;
        }

        .support-content h3 {
            font-size: 18px;
        }

        .support-button {
            margin-left: 65px;
        }

    }

    @media(max-width: 390px) {

        .orders-overview {
            grid-template-columns: 1fr;
        }

        .history-count {
            display: none;
        }

        .order-date {
            font-size: 9px;
        }

        .status-badge {
            font-size: 8px;
            gap: 4px;
        }

    }

</style>

@endpush


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.order-filter');
    const orderCards = document.querySelectorAll('.order-card');
    const emptyState = document.getElementById('ordersEmptyState');

    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const filter = this.dataset.filter;
            let visibleCount = 0;

            filterButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            orderCards.forEach(function (card) {

                const status = card.dataset.status;

                const isActive = [
                    'processing',
                    'confirmed',
                    'ready',
                    'pending'
                ].includes(status);

                const shouldShow =
                    filter === 'all' ||
                    (filter === 'active' && isActive) ||
                    status === filter;

                card.style.display = shouldShow ? '' : 'none';

                if (shouldShow) {
                    visibleCount++;
                }

            });

            if (emptyState) {
                emptyState.style.display =
                    visibleCount === 0 ? 'block' : 'none';
            }

        });

    });

});

</script>

@endpush

