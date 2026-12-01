@extends('layouts.customer.app')

@section('title', 'Track My Order | ZAPCODEX Bakery')



@section('content')
<div class="track-order-page">
    <div class="track-container">

        <a href="{{ route('customer.orders.index') }}" class="track-back-link">
            <i class="bi bi-arrow-left"></i> Back to My Orders
        </a>

        <div class="track-heading">
            <div>
                <span class="track-eyebrow">A LITTLE SOMETHING SWEET IS ON ITS WAY</span>
                <h1>Track Your Order</h1>
                <p>Follow your order journey, one delicious step at a time.</p>
            </div>

            <div class="track-heading-icon">
                <i class="bi bi-box-heart"></i>
            </div>
        </div>

        <section class="track-status-banner">
            <div class="track-status-main">
                <span class="track-status-icon">
                    <i class="bi bi-cake2"></i>
                </span>

                <div>
                    <span class="track-status-label">CURRENT STATUS</span>
                    <h2>{{ $order['status'] }}</h2>
                    <p>{{ $order['status_message'] }}</p>
                </div>
            </div>

            <div class="track-order-number">
                <span>ORDER NUMBER</span>
                <strong>{{ $order['id'] }}</strong>
                <small>Placed {{ $order['date'] }}</small>
            </div>
        </section>

        <div class="track-content-grid">

            @include('customer.orders.partials.timeline')

            <aside class="track-sidebar">

                <section class="track-info-card delivery-card">
                    <div class="track-card-heading">
                        <span><i class="bi bi-truck"></i></span>
                        <h3>Expected Delivery</h3>
                    </div>

                    <div class="expected-date">
                        <span>DELIVERY DATE</span>
                        <strong>{{ $order['delivery_date'] }}</strong>
                    </div>

                    <div class="expected-time">
                        <i class="bi bi-clock"></i>
                        <span>{{ $order['delivery_time'] }}</span>
                    </div>

                    <div class="delivery-divider"></div>

                    <span class="delivery-detail-label">DELIVERY TYPE</span>
                    <strong class="delivery-detail-value">{{ $order['delivery_type'] }}</strong>

                    <span class="delivery-detail-label address-label">DELIVERY ADDRESS</span>
                    <p class="delivery-address">
                        <i class="bi bi-geo-alt"></i>
                        {{ $order['address'] }}
                    </p>
                </section>

                <section class="track-info-card order-info-card">
                    <div class="track-card-heading">
                        <span><i class="bi bi-basket2"></i></span>
                        <h3>Order Information</h3>
                    </div>

                    <span class="delivery-detail-label">CUSTOMER</span>
                    <strong class="delivery-detail-value">{{ $order['customer'] }}</strong>

                    <span class="delivery-detail-label address-label">ORDER ITEMS</span>
                    <p class="order-items-text">{{ $order['items'] }}</p>

                    <span class="delivery-detail-label address-label">ORDER ID</span>
                    <strong class="delivery-detail-value">{{ $order['id'] }}</strong>
                </section>

                <section class="track-notification-card">
                    <span class="notification-main-icon">
                        <i class="bi bi-bell-heart"></i>
                    </span>

                    <h3>Stay in the Loop</h3>
                    <p>Get important updates about your order through our website and WhatsApp.</p>

                    <div class="notification-channel">
                        <span><i class="bi bi-globe"></i> Website Updates</span>
                        <span class="channel-enabled">
                            <i class="bi bi-check-circle-fill"></i> Enabled
                        </span>
                    </div>

                    <div class="notification-channel">
                        <span><i class="bi bi-whatsapp"></i> WhatsApp Updates</span>
                        <span class="channel-enabled">
                            <i class="bi bi-check-circle-fill"></i> Preferred
                        </span>
                    </div>

                    <small>Notification preferences are for display only in this design preview.</small>
                </section>

                <section class="track-help-card">
                    <i class="bi bi-chat-heart"></i>
                    <h3>Need a little help?</h3>
                    <p>Contact our team if you have questions about your order.</p>
                    <a href="{{ route('customer.contact') }}">
                        Contact Support <i class="bi bi-arrow-up-right"></i>
                    </a>
                </section>

            </aside>
        </div>

        <div class="track-footer-message">
            <i class="bi bi-heart-fill"></i>
            Freshly baked, carefully packed and delivered with love.
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    .track-order-page {
        background: #FCEEEB;
        min-height: 75vh;
        padding: 42px 20px 70px;
        color: #211414;
        font-family: 'DM Sans', sans-serif;
    }

    .track-container {
        max-width: 1120px;
        margin: 0 auto;
    }

    .track-back-link {
        display: inline-block;
        color: #794D4C;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 26px;
    }

    .track-back-link:hover {
        color: #592122;
    }

    .track-back-link i {
        margin-right: 5px;
    }

    .track-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .track-eyebrow {
        color: #956b68;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.7px;
    }

    .track-heading h1 {
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: clamp(34px, 5vw, 46px);
        margin: 7px 0;
    }

    .track-heading p {
        color: #806C68;
        font-size: 13px;
        margin: 0;
    }

    .track-heading-icon {
        width: 66px;
        height: 66px;
        display: grid;
        place-items: center;
        background: #FFF7F4;
        border: 1px solid #EBD5D1;
        border-radius: 50%;
        color: #592122;
        font-size: 28px;
    }

    .track-status-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: #592122;
        color: #fff;
        border-radius: 15px;
        padding: 23px 26px;
        margin-bottom: 24px;
    }

    .track-status-main {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .track-status-icon {
        width: 49px;
        height: 49px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: rgba(255,255,255,.13);
        border-radius: 13px;
        font-size: 23px;
    }

    .track-status-label,
    .track-order-number span {
        color: #E5C7C4;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.2px;
    }

    .track-status-main h2 {
        font-family: 'DM Serif Display', serif;
        font-size: 24px;
        margin: 3px 0;
    }

    .track-status-main p {
        color: #E8D3D0;
        font-size: 11px;
        margin: 0;
    }

    .track-order-number {
        text-align: right;
    }

    .track-order-number strong,
    .track-order-number small {
        display: block;
    }

    .track-order-number strong {
        font-size: 13px;
        margin: 5px 0;
    }

    .track-order-number small {
        color: #E8D3D0;
        font-size: 10px;
    }

    .track-content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(280px, .85fr);
        gap: 22px;
        align-items: start;
    }

    .track-timeline-panel,
    .track-info-card {
        background: #FFFDFC;
        border: 1px solid #EBD5D1;
        border-radius: 15px;
    }

    .track-timeline-panel {
        padding: 25px 26px;
    }

    .track-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 30px;
    }

    .track-panel-heading h2 {
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: 23px;
        margin: 0 0 5px;
    }

    .track-panel-heading p {
        color: #907B77;
        font-size: 11px;
        margin: 0;
    }

    .live-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #347448;
        background: #E5F3E8;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .live-indicator span {
        width: 7px;
        height: 7px;
        background: #41935A;
        border-radius: 50%;
    }

    .vertical-timeline {
        padding: 0 0 4px;
    }

    .timeline-step {
        display: flex;
        gap: 17px;
        min-height: 111px;
    }

    .timeline-marker-column {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 40px;
        flex-shrink: 0;
    }

    .timeline-marker {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        font-size: 17px;
        z-index: 1;
    }

    .timeline-connector {
        width: 2px;
        flex: 1;
        min-height: 58px;
        background: #E8D9D5;
    }

    .timeline-step.completed .timeline-marker {
        background: #E4F1E6;
        color: #347448;
        border: 1px solid #C9E4CE;
    }

    .timeline-step.completed .timeline-connector {
        background: #A9D3B1;
    }

    .timeline-step.current .timeline-marker {
        background: #592122;
        color: #fff;
        box-shadow: 0 0 0 5px #F2E2DF;
    }

    .timeline-step.current .timeline-connector {
        background: #E8D9D5;
    }

    .timeline-step.upcoming .timeline-marker {
        background: #F4ECE9;
        color: #A58B85;
        border: 1px solid #E7DAD6;
    }

    .timeline-content {
        flex: 1;
        padding: 5px 0 24px;
        min-width: 0;
    }

    .timeline-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .timeline-content h3 {
        color: #592122;
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .timeline-content p {
        color: #806C68;
        font-size: 11px;
        line-height: 1.6;
        margin: 7px 0;
    }

    .timeline-state {
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .completed-label {
        color: #347448;
    }

    .current-label {
        color: #98631A;
        background: #FFF0D8;
        border-radius: 20px;
        padding: 5px 9px;
    }

    .upcoming-label {
        color: #A58B85;
    }

    .timeline-date {
        display: inline-block;
        color: #A0847F;
        font-size: 10px;
    }

    .timeline-date i {
        margin-right: 4px;
    }

    .timeline-note {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        background: #F8EFEC;
        border-radius: 10px;
        padding: 13px;
        color: #806C68;
        font-size: 10px;
        line-height: 1.6;
        margin-top: 5px;
    }

    .timeline-note i {
        color: #8C4B4C;
        font-size: 14px;
        flex-shrink: 0;
    }

    .track-sidebar {
        display: grid;
        gap: 17px;
    }

    .track-info-card {
        padding: 21px;
    }

    .track-card-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 19px;
    }

    .track-card-heading > span {
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        background: #F7E8E4;
        color: #592122;
        border-radius: 10px;
        font-size: 17px;
    }

    .track-card-heading h3 {
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: 19px;
        margin: 0;
    }

    .expected-date > span,
    .delivery-detail-label {
        display: block;
        color: #9A7772;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .8px;
        margin-bottom: 6px;
    }

    .expected-date strong {
        display: block;
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: 21px;
    }

    .expected-time {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 10px;
        color: #806C68;
        font-size: 11px;
    }

    .expected-time i {
        color: #8C4B4C;
    }

    .delivery-divider {
        height: 1px;
        background: #F0E2DF;
        margin: 17px 0;
    }

    .delivery-detail-value {
        display: block;
        color: #4A302E;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 14px;
    }

    .address-label {
        margin-top: 13px;
    }

    .delivery-address,
    .order-items-text {
        color: #806C68;
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    .delivery-address i {
        color: #8C4B4C;
        margin-right: 4px;
    }

    .track-notification-card {
        background: #F4E2DE;
        border: 1px solid #EBD5D1;
        border-radius: 15px;
        padding: 21px;
    }

    .notification-main-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        background: #FFF7F4;
        border-radius: 11px;
        color: #592122;
        font-size: 19px;
        margin-bottom: 11px;
    }

    .track-notification-card h3,
    .track-help-card h3 {
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: 20px;
        margin: 0 0 7px;
    }

    .track-notification-card > p,
    .track-help-card p {
        color: #806C68;
        font-size: 10px;
        line-height: 1.7;
        margin-bottom: 14px;
    }

    .notification-channel {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        padding: 11px 0;
        border-top: 1px solid #E7D0CB;
        font-size: 10px;
    }

    .notification-channel > span:first-child {
        color: #684442;
        font-weight: 600;
    }

    .notification-channel i {
        margin-right: 4px;
    }

    .channel-enabled {
        color: #347448;
        font-weight: 700;
        white-space: nowrap;
    }

    .track-notification-card > small {
        display: block;
        color: #987D78;
        font-size: 9px;
        line-height: 1.6;
        margin-top: 10px;
    }

    .track-help-card {
        background: #FFFDFC;
        border: 1px solid #EBD5D1;
        border-radius: 15px;
        padding: 20px;
    }

    .track-help-card > i {
        color: #8C4B4C;
        font-size: 23px;
        margin-bottom: 9px;
        display: block;
    }

    .track-help-card h3 {
        font-size: 18px;
    }

    .track-help-card a {
        color: #592122;
        font-size: 11px;
        font-weight: 700;
        text-decoration: underline;
    }

    .track-footer-message {
        text-align: center;
        color: #987D78;
        font-size: 11px;
        margin-top: 30px;
    }

    .track-footer-message i {
        color: #A75D61;
        margin-right: 5px;
    }

    @media(max-width: 800px) {
        .track-content-grid {
            grid-template-columns: 1fr;
        }

        .track-sidebar {
            grid-template-columns: 1fr 1fr;
            align-items: start;
        }
    }

    @media(max-width: 550px) {
        .track-order-page {
            padding: 30px 13px 50px;
        }

        .track-heading-icon {
            width: 51px;
            height: 51px;
            font-size: 22px;
        }

        .track-status-banner {
            align-items: flex-start;
            flex-direction: column;
            padding: 19px;
        }

        .track-order-number {
            text-align: left;
            padding-left: 64px;
        }

        .track-sidebar {
            grid-template-columns: 1fr;
        }

        .track-timeline-panel {
            padding: 19px 15px;
        }

        .track-panel-heading h2 {
            font-size: 20px;
        }

        .timeline-step {
            gap: 11px;
        }

        .timeline-title-row {
            align-items: flex-start;
            flex-direction: column;
            gap: 5px;
        }

        .timeline-content h3 {
            font-size: 13px;
        }
    }
</style>
@endpush

