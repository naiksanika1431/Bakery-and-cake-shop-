@extends('layouts.customer.app')

@section('title', 'Secure Checkout | ZAPCODEX Bakery')

@php
    $deliveryAreasForJs = $deliveryAreas->map(function ($area) {
        return [
            'pincode' => (string) $area->pincode,
            'delivery_charge' => (float) $area->delivery_charge,
            'minimum_order_amount' => (float) $area->minimum_order_amount,
        ];
    })->values()->all();
@endphp

@section('content')

<style>
    .zb-checkout {
        --wine: #642333;
        --wine-dark: #3D1420;
        --rose: #A45D69;
        --cream: #FFF9F5;
        --blush: #F8EAE6;
        --ink: #35252A;
        --muted: #8C777B;
        --line: #EDE0DD;
        --white: #FFFFFF;
        background: #FBF6F2;
        color: var(--ink);
        min-height: 75vh;
        padding: 48px 0 80px;
        font-family: 'Jost', sans-serif;
    }

    .zb-checkout * {
        box-sizing: border-box;
    }

    .zb-checkout h1,
    .zb-checkout h2,
    .zb-checkout h3 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        color: var(--wine-dark);
    }

    .zb-checkout .checkout-header {
        text-align: center;
        margin-bottom: 38px;
    }

    .zb-checkout .checkout-eyebrow {
        display: inline-block;
        color: var(--rose);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .28em;
        text-transform: uppercase;
    }

    .zb-checkout .checkout-title {
        margin: 10px 0;
        font-size: clamp(2.6rem, 5vw, 4.2rem);
        line-height: 1;
        font-weight: 600;
    }

    .zb-checkout .checkout-subtitle {
        color: var(--muted);
        font-size: .96rem;
        max-width: 550px;
        margin: 12px auto 0;
    }

    .zb-checkout .checkout-branch {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-top: 20px;
        padding: 11px 19px;
        border: 1px solid var(--line);
        border-radius: 40px;
        background: var(--white);
        color: var(--wine);
        font-size: .85rem;
        font-weight: 700;
    }

    .zb-checkout .checkout-progress {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        margin: 0 auto 35px;
        color: var(--muted);
        font-size: .78rem;
        font-weight: 700;
    }

    .zb-checkout .progress-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #D9C6C7;
    }

    .zb-checkout .progress-dot.active {
        background: var(--wine);
        box-shadow: 0 0 0 4px var(--blush);
    }

    .zb-checkout .checkout-panel {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 21px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 9px 30px rgba(65, 26, 37, .045);
        transition: box-shadow .25s ease, transform .25s ease;
    }

    .zb-checkout .checkout-panel:hover {
        box-shadow: 0 13px 35px rgba(65, 26, 37, .075);
    }

    .zb-checkout .checkout-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 17px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--line);
    }

    .zb-checkout .checkout-heading-left {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .zb-checkout .checkout-heading-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: var(--blush);
        color: var(--wine);
        font-size: 1.1rem;
    }

    .zb-checkout .checkout-panel-heading h2 {
        margin: 0;
        font-size: 1.65rem;
        font-weight: 700;
    }

    .zb-checkout .checkout-step {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--cream);
        border: 1px solid var(--line);
        color: var(--wine);
        font-size: .77rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .zb-checkout .checkout-label {
        display: block;
        margin-bottom: 8px;
        color: var(--wine-dark);
        font-size: .83rem;
        font-weight: 800;
    }

    .zb-checkout .checkout-control {
        display: block;
        width: 100%;
        min-height: 49px;
        padding: 12px 15px;
        border: 1px solid var(--line);
        border-radius: 11px;
        background: #FFFEFD;
        color: var(--ink);
        outline: none;
        font: inherit;
        font-size: .92rem;
        transition: border-color .2s, box-shadow .2s;
    }

    .zb-checkout .checkout-control:focus {
        border-color: var(--rose);
        box-shadow: 0 0 0 4px rgba(164, 93, 105, .10);
    }

    .zb-checkout .checkout-control::placeholder {
        color: #B9A5A6;
    }

    .zb-checkout textarea.checkout-control {
        resize: vertical;
        min-height: 90px;
    }

    .zb-checkout .checkout-info {
        padding: 13px 15px;
        border-radius: 11px;
        background: var(--cream);
        border: 1px solid #F2E7E1;
        color: var(--muted);
        font-size: .83rem;
        line-height: 1.65;
    }

    .zb-checkout .checkout-mode {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .zb-checkout .checkout-mode-option {
        position: relative;
        display: block;
        padding: 19px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #FFFEFD;
        cursor: pointer;
        transition: .2s ease;
    }

    .zb-checkout .checkout-mode-option:hover {
        border-color: var(--rose);
    }

    .zb-checkout .checkout-mode-option:has(input:checked) {
        border-color: var(--wine);
        background: #FFF7F4;
        box-shadow: 0 0 0 2px rgba(100, 35, 51, .07);
    }

    .zb-checkout .checkout-mode-option input {
        accent-color: var(--wine);
        margin-right: 7px;
    }

    .zb-checkout .checkout-mode-option strong {
        color: var(--wine-dark);
        font-size: .94rem;
    }

    .zb-checkout .checkout-mode-option small {
        display: block;
        margin: 9px 0 0 24px;
        color: var(--muted);
        line-height: 1.5;
    }

    .zb-checkout .checkout-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid var(--line);
    }

    .zb-checkout .checkout-item:last-child {
        border-bottom: 0;
    }

    .zb-checkout .checkout-item-name {
        color: var(--wine-dark);
        font-size: .91rem;
        font-weight: 800;
    }

    .zb-checkout .checkout-item-meta {
        color: var(--muted);
        font-size: .8rem;
        margin-top: 5px;
    }

    .zb-checkout .checkout-item-price {
        white-space: nowrap;
        color: var(--wine-dark);
        font-size: .9rem;
        font-weight: 800;
    }

    .zb-checkout .checkout-total-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        color: var(--muted);
        font-size: .88rem;
    }

    .zb-checkout .checkout-total-row strong {
        color: var(--wine-dark);
        font-weight: 800;
    }

    .zb-checkout .checkout-grand-total {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        align-items: center;
        margin-top: 12px;
        padding-top: 18px;
        border-top: 1px solid var(--line);
        color: var(--wine-dark);
        font-size: 1.05rem;
        font-weight: 900;
    }

    .zb-checkout .checkout-grand-total strong {
        color: var(--wine);
        font-size: 1.4rem;
    }

    .zb-checkout .checkout-summary-note {
        margin-top: 17px;
        padding: 14px;
        border-radius: 12px;
        background: var(--cream);
        color: var(--muted);
        font-size: .79rem;
        line-height: 1.7;
    }

    .zb-checkout .checkout-payment-option {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        margin-bottom: 12px;
        border: 1px solid var(--line);
        border-radius: 13px;
        background: #FFFEFD;
        cursor: pointer;
        transition: .2s ease;
    }

    .zb-checkout .checkout-payment-option:has(input:checked) {
        border-color: var(--wine);
        background: #FFF7F4;
        box-shadow: 0 0 0 2px rgba(100, 35, 51, .06);
    }

    .zb-checkout .checkout-payment-option input {
        accent-color: var(--wine);
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .zb-checkout .payment-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--blush);
        color: var(--wine);
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .zb-checkout .payment-text strong {
        display: block;
        color: var(--wine-dark);
        font-size: .91rem;
    }

    .zb-checkout .payment-text small {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: .78rem;
        line-height: 1.5;
    }

    .zb-checkout .checkout-payment-notice {
        padding: 14px 16px;
        border: 1px dashed #E5D4D1;
        border-radius: 12px;
        background: var(--cream);
        color: var(--muted);
        font-size: .81rem;
        line-height: 1.65;
    }

    .zb-checkout .pincode-input-wrap {
        position: relative;
    }

    .zb-checkout .pincode-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--wine);
        pointer-events: none;
    }

    .zb-checkout .pincode-input {
        padding-left: 43px;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: .1em;
    }

    .zb-checkout .pincode-hint {
        margin-top: 7px;
        color: var(--muted);
        font-size: .78rem;
    }

    .zb-checkout .pincode-status {
        display: none;
        align-items: flex-start;
        gap: 9px;
        padding: 12px 14px;
        margin-top: 11px;
        border-radius: 11px;
        font-size: .82rem;
        line-height: 1.5;
    }

    .zb-checkout .pincode-status.success {
        display: flex;
        background: #EAF7EF;
        color: #246B40;
        border: 1px solid #C8E8D2;
    }

    .zb-checkout .pincode-status.error {
        display: flex;
        background: #FFF0EF;
        color: #A52D2D;
        border: 1px solid #F2D0CD;
    }

    .zb-checkout .pincode-status.warning {
        display: flex;
        background: #FFF8E8;
        color: #8A641A;
        border: 1px solid #F1E0B6;
    }

    .zb-checkout .checkout-submit {
        width: 100%;
        min-height: 54px;
        margin-top: 22px;
        border: 0;
        border-radius: 12px;
        background: var(--wine);
        color: white;
        font-family: inherit;
        font-size: .95rem;
        font-weight: 800;
        letter-spacing: .03em;
        box-shadow: 0 8px 18px rgba(100, 35, 51, .17);
        transition: .2s ease;
    }

    .zb-checkout .checkout-submit:hover {
        background: var(--wine-dark);
        transform: translateY(-2px);
        box-shadow: 0 11px 22px rgba(100, 35, 51, .23);
    }

    .zb-checkout .checkout-back {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        color: var(--wine);
        font-size: .86rem;
        font-weight: 800;
    }

    .zb-checkout .checkout-back:hover {
        color: var(--rose);
    }

    .zb-checkout .checkout-secure {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        margin-top: 15px;
        color: var(--muted);
        font-size: .75rem;
    }

    @media (min-width: 992px) {
        .zb-checkout .checkout-sticky {
            position: sticky;
            top: 25px;
        }
    }

    @media (max-width: 767px) {
        .zb-checkout {
            padding: 32px 0 50px;
        }

        .zb-checkout .checkout-panel {
            padding: 19px;
            border-radius: 17px;
        }

        .zb-checkout .checkout-title {
            font-size: 2.8rem;
        }

        .zb-checkout .checkout-mode {
            grid-template-columns: 1fr;
        }

        .zb-checkout .checkout-panel-heading h2 {
            font-size: 1.45rem;
        }
    }
</style>

<div class="zb-checkout">
    <div class="container">

        {{-- HEADER --}}
        <div class="checkout-header">
            <span class="checkout-eyebrow">A little closer to happiness</span>

            <h1 class="checkout-title">Secure Checkout</h1>

            <p class="checkout-subtitle">
                Your favourite bakery treats are almost yours.
                Confirm your details and complete your order.
            </p>

            <div class="checkout-branch">
                <i class="bi bi-shop"></i>
                <span>{{ $selectedBranch->branch_name }}</span>

                @if($selectedBranch->city)
                    <span>&#183; {{ $selectedBranch->city }}</span>
                @endif
            </div>
        </div>

        <div class="checkout-progress">
            <span class="progress-dot active"></span>
            <span>YOUR DETAILS</span>
            <span>&mdash;</span>
            <span class="progress-dot active"></span>
            <span>PAYMENT</span>
            <span>&mdash;</span>
            <span class="progress-dot active"></span>
            <span>CONFIRM</span>
        </div>

        {{-- ALERTS --}}
        @if(session('error'))
            <div class="alert alert-danger rounded-3">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <strong>Please check the following details:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('customer.checkout.store') }}">
            @csrf

            <div class="row g-4">

                {{-- LEFT COLUMN --}}
                <div class="col-lg-7">

                    {{-- 01 CUSTOMER DETAILS --}}
                    <div class="checkout-panel">
                        <div class="checkout-panel-heading">
                            <div class="checkout-heading-left">
                                <div class="checkout-heading-icon">
                                    <i class="bi bi-person"></i>
                                </div>
                                <h2>Contact Information</h2>
                            </div>
                            <span class="checkout-step">01</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="checkout-label">Customer Name</label>
                                <input type="text"
                                       class="checkout-control"
                                       value="{{ $customer->name }}"
                                       readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="checkout-label">Email Address</label>
                                <input type="email"
                                       class="checkout-control"
                                       value="{{ $customer->email }}"
                                       readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="checkout-label">Mobile Number</label>
                                <input type="text"
                                       class="checkout-control"
                                       value="{{ $customer->phone }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="checkout-info mt-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Your contact information is taken from your customer account.
                        </div>
                    </div>

                    {{-- 02 DELIVERY PREFERENCE --}}
                    <div class="checkout-panel">
                        <div class="checkout-panel-heading">
                            <div class="checkout-heading-left">
                                <div class="checkout-heading-icon">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <h2>Delivery Preference</h2>
                            </div>
                            <span class="checkout-step">02</span>
                        </div>

                        <div class="checkout-mode">
                            <label class="checkout-mode-option">
                                <input type="radio"
                                       name="order_type"
                                       value="delivery"
                                       {{ old('order_type', 'delivery') === 'delivery' ? 'checked' : '' }}>

                                <strong>
                                    <i class="bi bi-truck me-1"></i>
                                    Home Delivery
                                </strong>

                                <small>
                                    Freshly prepared treats delivered to your doorstep.
                                </small>
                            </label>

                            <label class="checkout-mode-option">
                                <input type="radio"
                                       name="order_type"
                                       value="pickup"
                                       {{ old('order_type') === 'pickup' ? 'checked' : '' }}>

                                <strong>
                                    <i class="bi bi-shop me-1"></i>
                                    Store Pickup
                                </strong>

                                <small>
                                    Collect your order directly from our branch.
                                </small>
                            </label>
                        </div>

                        {{-- DELIVERY ADDRESS --}}
                        <div id="deliveryFields" class="mt-4">
                            <h3 class="fs-4 mb-3">Delivery Address</h3>

                            <div class="mb-3">
                                <label class="checkout-label" for="delivery_address">
                                    Full Address
                                </label>

                                <textarea id="delivery_address"
                                          name="delivery_address"
                                          class="checkout-control"
                                          rows="3"
                                          placeholder="House number, street, area...">{{ old('delivery_address', $customerProfile?->address) }}</textarea>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="checkout-label" for="delivery_city">
                                        City
                                    </label>

                                    <input id="delivery_city"
                                           name="delivery_city"
                                           class="checkout-control"
                                           type="text"
                                           value="{{ old('delivery_city', $customerProfile?->city) }}"
                                           placeholder="Enter your city">
                                </div>

                                <div class="col-md-6">
                                    <label class="checkout-label" for="delivery_state">
                                        State
                                    </label>

                                    <input id="delivery_state"
                                           name="delivery_state"
                                           class="checkout-control"
                                           type="text"
                                           value="{{ old('delivery_state', $customerProfile?->state) }}"
                                           placeholder="Enter your state">
                                </div>

                                <div class="col-md-6">
                                    <label class="checkout-label" for="delivery_pincode">
                                        Delivery Pincode
                                    </label>

                                    <div class="pincode-input-wrap">
                                        <i class="bi bi-geo-alt pincode-icon"></i>

                                        <input id="delivery_pincode"
                                               name="delivery_pincode"
                                               type="text"
                                               class="checkout-control pincode-input"
                                               placeholder="Enter 6-digit pincode"
                                               value="{{ old('delivery_pincode', $customerProfile?->pincode) }}"
                                               inputmode="numeric"
                                               autocomplete="postal-code"
                                               maxlength="6"
                                               pattern="[0-9]{6}"
                                               aria-describedby="pincodeHint pincodeStatus">
                                    </div>

                                    <div id="pincodeHint" class="pincode-hint">
                                        <i class="bi bi-shield-check me-1"></i>
                                        Enter your pincode to check delivery availability.
                                    </div>

                                    <div id="pincodeStatus"
                                         class="pincode-status"
                                         role="status"
                                         aria-live="polite">
                                    </div>
                                </div>
                            </div>

                            <div class="checkout-info mt-3">
                                <i class="bi bi-geo-alt me-1"></i>
                                Delivery is available only in service pincodes configured
                                by the selected branch.
                            </div>
                        </div>

                        {{-- PICKUP DETAILS --}}
                        <div id="pickupFields" class="mt-4" hidden>
                            <div class="checkout-info">
                                <i class="bi bi-shop me-1"></i>
                                Your order will be collected from
                                <strong>{{ $selectedBranch->branch_name }}</strong>.

                                @if($selectedBranch->address)
                                    <br>{{ $selectedBranch->address }}
                                @endif

                                @if($selectedBranch->city)
                                    , {{ $selectedBranch->city }}
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- 03 SCHEDULE --}}
                    <div class="checkout-panel">
                        <div class="checkout-panel-heading">
                            <div class="checkout-heading-left">
                                <div class="checkout-heading-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <h2>Schedule Your Order</h2>
                            </div>
                            <span class="checkout-step">03</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="checkout-label" for="scheduled_date">
                                    Preferred Date
                                </label>

                                <input type="date"
                                       id="scheduled_date"
                                       name="scheduled_date"
                                       class="checkout-control"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('scheduled_date') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="checkout-label" for="scheduled_time">
                                    Preferred Time
                                </label>

                                <input type="time"
                                       id="scheduled_time"
                                       name="scheduled_time"
                                       class="checkout-control"
                                       value="{{ old('scheduled_time') }}">
                            </div>
                        </div>

                        <div class="checkout-info mt-3">
                            <i class="bi bi-calendar-check me-1"></i>
                            Your requested date and time will be subject to branch confirmation.
                        </div>
                    </div>

                    {{-- 04 COUPON --}}
                    <div class="checkout-panel">
                        <div class="checkout-panel-heading">
                            <div class="checkout-heading-left">
                                <div class="checkout-heading-icon">
                                    <i class="bi bi-ticket-perforated"></i>
                                </div>
                                <h2>Coupon & Discount</h2>
                            </div>
                            <span class="checkout-step">04</span>
                        </div>

                        <label class="checkout-label" for="coupon_code">
                            Coupon Code
                        </label>

                        <input type="text"
                               id="coupon_code"
                               name="coupon_code"
                               class="checkout-control"
                               placeholder="Enter your coupon code"
                               value="{{ old('coupon_code') }}"
                               style="text-transform:uppercase">

                        <div class="checkout-info mt-3">
                            <i class="bi bi-tag me-1"></i>
                            Coupon eligibility and discount will be verified before
                            your order is placed.
                        </div>
                    </div>

                    {{-- 05 PAYMENT --}}
                    <div class="checkout-panel">
                        <div class="checkout-panel-heading">
                            <div class="checkout-heading-left">
                                <div class="checkout-heading-icon">
                                    <i class="bi bi-credit-card"></i>
                                </div>
                                <h2>Payment Method</h2>
                            </div>
                            <span class="checkout-step">05</span>
                        </div>

                        @if(config('services.cod.enabled'))
                            <label class="checkout-payment-option">
                                <input type="radio"
                                       name="payment_method"
                                       value="cod"
                                       {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                       required>

                                <span class="payment-icon">
                                    <i class="bi bi-cash-coin"></i>
                                </span>

                                <span class="payment-text">
                                    <strong>Cash on Delivery</strong>
                                    <small>Pay when your order is delivered or collected.</small>
                                </span>
                            </label>
                        @endif

                        <label class="checkout-payment-option">
                            <input type="radio"
                                   name="payment_method"
                                   value="online"
                                   {{ old('payment_method') === 'online' ? 'checked' : '' }}
                                   required>

                            <span class="payment-icon">
                                <i class="bi bi-wallet2"></i>
                            </span>

                            <span class="payment-text">
                                <strong>Pay Online</strong>
                                <small>Online payment processing will be available soon. Your order can still be placed.</small>
                            </span>
                        </label>

                        @if(!config('services.cod.enabled'))
                            <div class="alert alert-warning mt-3 mb-3">
                                Cash on Delivery is currently unavailable.
                            </div>
                        @endif

                        <div class="checkout-payment-notice">
                            <i class="bi bi-shield-lock me-1"></i>
                            Your order will remain unpaid until payment is verified
                            or cash is collected by authorized staff. Selecting Pay Online
                            does not process a payment at this time.
                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN: ORDER SUMMARY --}}
                <div class="col-lg-5">
                    <div class="checkout-sticky">

                        <div class="checkout-panel">
                            <div class="checkout-panel-heading">
                                <div class="checkout-heading-left">
                                    <div class="checkout-heading-icon">
                                        <i class="bi bi-bag-check"></i>
                                    </div>
                                    <h2>Order Summary</h2>
                                </div>
                                <span class="checkout-step">06</span>
                            </div>

                            {{-- PRODUCTS --}}
                            <div class="mb-3">
                                @foreach($checkoutItems as $item)
                                    <div class="checkout-item">
                                        <div>
                                            <div class="checkout-item-name">
                                                {{ $item['product_name'] }}
                                            </div>

                                            <div class="checkout-item-meta">
                                                Qty:
                                                {{ rtrim(rtrim(number_format($item['quantity'], 3), '0'), '.') }}
                                                &times;
                                                &#8377;{{ number_format($item['unit_price'], 2) }}
                                            </div>
                                        </div>

                                        <div class="checkout-item-price">
                                            &#8377;{{ number_format($item['line_total'], 2) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- PRICE BREAKDOWN --}}
                            <div class="checkout-total-row">
                                <span>Product Subtotal</span>
                                <strong>&#8377;{{ number_format($subtotal, 2) }}</strong>
                            </div>

                            <div class="checkout-total-row">
                                <span>GST</span>
                                <strong>&#8377;{{ number_format($taxAmount, 2) }}</strong>
                            </div>

                            <div class="checkout-total-row">
                                <span>Coupon Discount</span>
                                <strong id="couponDiscount">&#8377;0.00</strong>
                            </div>

                            <div class="checkout-total-row">
                                <span>Delivery Charge</span>
                                <strong id="deliveryCharge">Enter pincode</strong>
                            </div>

                            <div class="checkout-grand-total">
                                <span>Estimated Total</span>
                                <strong id="grandTotal">
                                    &#8377;{{ number_format($grandTotal, 2) }}
                                </strong>
                            </div>

                            <div class="checkout-summary-note">
                                <i class="bi bi-info-circle me-1"></i>
                                Delivery below &#8377;100 is charged at &#8377;50.
                                At &#8377;100 or above, the configured pincode delivery
                                charge applies. Store pickup has no delivery charge.
                                The threshold uses subtotal + GST - coupon discount.
                                Pincode minimum order requirements use product subtotal.
                            </div>

                            <button type="submit" class="checkout-submit">
                                Place Order
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>

                            <a href="{{ route('customer.cart.index') }}"
                               class="checkout-back">
                                <i class="bi bi-arrow-left"></i>
                                Back to Shopping Cart
                            </a>

                            <div class="checkout-secure">
                                <i class="bi bi-shield-check"></i>
                                Secure order submission
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const deliveryRadio = document.querySelector(
        'input[name="order_type"][value="delivery"]'
    );

    const pickupRadio = document.querySelector(
        'input[name="order_type"][value="pickup"]'
    );

    const deliveryFields = document.getElementById('deliveryFields');
    const pickupFields = document.getElementById('pickupFields');

    const pincodeInput = document.getElementById('delivery_pincode');
    const pincodeStatus = document.getElementById('pincodeStatus');

    const deliveryChargeElement = document.getElementById('deliveryCharge');
    const grandTotalElement = document.getElementById('grandTotal');

    const subtotal = Number(@json($subtotal));
    const taxAmount = Number(@json($taxAmount));

    const deliveryAreas = @json($deliveryAreasForJs);

    function formatRupees(amount) {
        return '\u20B9' + Number(amount).toFixed(2);
    }

    function findDeliveryArea(pincode) {
        return deliveryAreas.find(function (area) {
            return area.pincode === pincode;
        });
    }

    function showPincodeStatus(type, message) {
        pincodeStatus.className = 'pincode-status ' + type;

        let icon = 'bi-info-circle';

        if (type === 'success') {
            icon = 'bi-check-circle-fill';
        } else if (type === 'error') {
            icon = 'bi-x-circle-fill';
        } else if (type === 'warning') {
            icon = 'bi-exclamation-triangle-fill';
        }

        pincodeStatus.innerHTML =
            '<i class="bi ' + icon + '"></i><span>' + message + '</span>';
    }

    function clearPincodeStatus() {
        pincodeStatus.className = 'pincode-status';
        pincodeStatus.innerHTML = '';
    }

    function updateDeliveryMode() {

        const isDelivery = deliveryRadio.checked;

        deliveryFields.hidden = !isDelivery;
        pickupFields.hidden = isDelivery;

        if (isDelivery) {
            updateDeliveryCharge();
        } else {
            deliveryChargeElement.textContent = formatRupees(0);
            grandTotalElement.textContent = formatRupees(subtotal + taxAmount);
            clearPincodeStatus();
        }
    }

    function updateDeliveryCharge() {

        if (pickupRadio.checked) {
            deliveryChargeElement.textContent = formatRupees(0);
            grandTotalElement.textContent = formatRupees(subtotal + taxAmount);
            return;
        }

        const pincode = pincodeInput.value.trim();

        if (!/^[0-9]{6}$/.test(pincode)) {

            deliveryChargeElement.textContent = 'Enter pincode';
            grandTotalElement.textContent = formatRupees(subtotal + taxAmount);

            if (pincode.length > 0) {
                showPincodeStatus(
                    'warning',
                    'Please enter a valid 6-digit pincode.'
                );
            } else {
                clearPincodeStatus();
            }

            return;
        }

        const area = findDeliveryArea(pincode);

        if (!area) {

            deliveryChargeElement.textContent = 'Not available';
            grandTotalElement.textContent = formatRupees(subtotal + taxAmount);

            showPincodeStatus(
                'error',
                'Home delivery is not available for this pincode from the selected branch. You can try Store Pickup.'
            );

            return;
        }

        if (subtotal < area.minimum_order_amount) {

            deliveryChargeElement.textContent = 'Not eligible';
            grandTotalElement.textContent = formatRupees(subtotal + taxAmount);

            showPincodeStatus(
                'error',
                'This pincode requires a minimum product subtotal of ' +
                formatRupees(area.minimum_order_amount) +
                '. Your current product subtotal is ' +
                formatRupees(subtotal) + '.'
            );

            return;
        }

        const couponDiscount = 0;

        const thresholdAmount = subtotal + taxAmount - couponDiscount;

        const deliveryCharge = thresholdAmount < 100
            ? 50
            : area.delivery_charge;

        const total = subtotal + taxAmount - couponDiscount + deliveryCharge;

        deliveryChargeElement.textContent = formatRupees(deliveryCharge);
        grandTotalElement.textContent = formatRupees(total);

        showPincodeStatus(
            'success',
            'Great! Delivery is available for ' + pincode +
            '. Delivery charge: ' + formatRupees(deliveryCharge) + '.'
        );
    }

    if (!deliveryRadio || !pickupRadio || !pincodeInput) {
        return;
    }

    pincodeInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        updateDeliveryCharge();
    });

    deliveryRadio.addEventListener('change', updateDeliveryMode);
    pickupRadio.addEventListener('change', updateDeliveryMode);

    updateDeliveryMode();

});
</script>

@endsection
