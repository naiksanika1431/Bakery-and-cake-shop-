@extends('layouts.customer.app')

@section('title', 'Order Details | ZAPCODEX Bakery')



@section('content')
<div class="order-details-page">
    <div class="details-container">

        <a href="{{ route('customer.orders.index') }}" class="back-orders-link">
            <i class="bi bi-arrow-left"></i> Back to My Orders
        </a>

        <div class="details-heading">
            <div>
                <span class="details-eyebrow">YOUR ORDER INFORMATION</span>
                <h1>Order Details</h1>
                <p>Here is everything you need to know about your sweet order.</p>
            </div>
            <div class="details-heading-icon">
                <i class="bi bi-receipt-cutoff"></i>
            </div>
        </div>

        <section class="details-status-card">
            <div class="status-card-left">
                <span class="status-check-icon">
                    <i class="bi bi-clock-history"></i>
                </span>
                <div>
                    <span class="status-small-label">CURRENT ORDER STATUS</span>
                    <h2>{{ $order['status'] }}</h2>
                    <p>Your order is being prepared with care.</p>
                </div>
            </div>

            <div class="status-card-right">
                <span>ORDER NUMBER</span>
                <strong>{{ $order['id'] }}</strong>
                <small>Placed on {{ $order['date'] }}</small>
            </div>
        </section>

        <div class="details-main-grid">

            <div class="details-primary-column">

                <section class="details-panel">
                    <div class="panel-heading">
                        <span class="panel-heading-icon">
                            <i class="bi bi-basket2"></i>
                        </span>
                        <div>
                            <h3>Items Ordered</h3>
                            <p>Freshly selected for your celebration</p>
                        </div>
                    </div>

                    @foreach($order['items'] as $item)
                        <div class="detail-product-row">
                            <div class="product-placeholder">
                                <i class="bi bi-cake2"></i>
                            </div>

                            <div class="detail-product-info">
                                <strong>{{ $item['name'] }}</strong>
                                <small>{{ $item['description'] }}</small>
                                <span>Qty: {{ $item['quantity'] }}</span>
                            </div>

                            <strong class="detail-product-price">
                                &#8377;{{ number_format($item['price'], 2) }}
                            </strong>
                        </div>
                    @endforeach
                </section>

                <section class="details-panel">
                    <div class="panel-heading">
                        <span class="panel-heading-icon">
                            <i class="bi bi-truck"></i>
                        </span>
                        <div>
                            <h3>Delivery Information</h3>
                            <p>Where and when your order will arrive</p>
                        </div>
                    </div>

                    <div class="information-grid">
                        <div class="information-item">
                            <span>DELIVERY TYPE</span>
                            <strong>{{ $order['type'] }}</strong>
                        </div>
                        <div class="information-item">
                            <span>EXPECTED DELIVERY</span>
                            <strong>{{ $order['delivery_date'] }}</strong>
                        </div>
                        <div class="information-item">
                            <span>TIME SLOT</span>
                            <strong>{{ $order['delivery_time'] }}</strong>
                        </div>
                        <div class="information-item full-width">
                            <span>DELIVERY ADDRESS</span>
                            <strong>{{ $order['address'] }}</strong>
                        </div>
                    </div>
                </section>

                <section class="details-panel">
                    <div class="panel-heading">
                        <span class="panel-heading-icon">
                            <i class="bi bi-person"></i>
                        </span>
                        <div>
                            <h3>Customer Information</h3>
                            <p>Contact details associated with this order</p>
                        </div>
                    </div>

                    <div class="information-grid">
                        <div class="information-item">
                            <span>CUSTOMER NAME</span>
                            <strong>{{ $order['customer'] }}</strong>
                        </div>
                        <div class="information-item">
                            <span>MOBILE NUMBER</span>
                            <strong>{{ $order['phone'] }}</strong>
                        </div>
                        <div class="information-item full-width">
                            <span>EMAIL ADDRESS</span>
                            <strong>{{ $order['email'] }}</strong>
                        </div>
                    </div>
                </section>

            </div>

            <aside class="details-sidebar">

                <section class="details-panel price-panel">
                    <div class="panel-heading">
                        <span class="panel-heading-icon">
                            <i class="bi bi-wallet2"></i>
                        </span>
                        <div>
                            <h3>Payment Summary</h3>
                            <p>Your order payment details</p>
                        </div>
                    </div>

                    <div class="price-row">
                        <span>Subtotal</span>
                        <strong>&#8377;{{ number_format($order['subtotal'], 2) }}</strong>
                    </div>

                    <div class="price-row">
                        <span>Delivery Charge</span>
                        <strong>&#8377;{{ number_format($order['delivery'], 2) }}</strong>
                    </div>

                    <div class="price-row discount-row">
                        <span>Discount</span>
                        <strong>- &#8377;{{ number_format($order['discount'], 2) }}</strong>
                    </div>

                    <div class="price-row total-row">
                        <span>Order Total</span>
                        <strong>&#8377;{{ number_format($order['total'], 2) }}</strong>
                    </div>

                    <div class="payment-status">
                        <span>PAYMENT STATUS</span>
                        <strong>{{ $order['payment_status'] }}</strong>
                    </div>

                    @if(strtolower($order['payment_method'] ?? '') === 'online' && strtolower($order['payment_status'] ?? '') !== 'paid')
                        @if($razorpayEnabled && $pendingRazorpayPayment && $order['balance'] > 0 && !in_array(strtolower($order['order_status'] ?? ''), ['cancelled', 'canceled'], true))
                            <div class="alert alert-warning mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Your online payment is pending. Complete your payment securely below.
                            </div>
                            <button type="button" id="razorpay-pay-now" class="btn btn-primary w-100 mt-2">
                                <i class="bi bi-lock-fill me-1"></i> Pay Now
                            </button>
                        @else
                            <div class="alert alert-warning mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Online payment is currently unavailable. Please contact the bakery for payment assistance.
                            </div>
                        @endif
                    @endif

                    <div class="price-row">
                        <span>Amount Paid</span>
                        <strong>&#8377;{{ number_format($order['paid'], 2) }}</strong>
                    </div>

                    <div class="balance-row">
                        <span>Remaining Balance</span>
                        <strong>&#8377;{{ number_format($order['balance'], 2) }}</strong>
                    </div>

                    <div class="payment-method">
                        <i class="bi bi-credit-card"></i>
                        <span>Payment Method</span>
                        <strong>{{ $order['payment_method'] }}</strong>
                    </div>
                </section>

                <section class="track-promo-card">
                    <span class="track-promo-icon">
                        <i class="bi bi-geo-alt"></i>
                    </span>
                    <h3>Track Your Order</h3>
                    <p>Follow every step of your order journey, from preparation to delivery.</p>
                    <a href="{{ route('customer.orders.track', ['id' => $orderId]) }}" class="track-promo-button">
                        Track My Order <i class="bi bi-arrow-right"></i>
                    </a>
                </section>

                <section class="details-help-card">
                    <i class="bi bi-chat-heart"></i>
                    <h3>Need assistance?</h3>
                    <p>Have a question about your order? Our team is here to help.</p>
                    <a href="{{ route('customer.contact') }}">Contact Support</a>
                </section>

            </aside>
        </div>

        <div class="details-footer-note">
            <i class="bi bi-heart-fill"></i>
            Thank you for choosing ZAPCODEX Bakery. Every bite is made with love.
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    .order-details-page {
        background: #FCEEEB;
        min-height: 75vh;
        padding: 42px 20px 70px;
        color: #211414;
        font-family: 'DM Sans', sans-serif;
    }

    .details-container {
        max-width: 1120px;
        margin: 0 auto;
    }

    .back-orders-link {
        color: #794D4C;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 27px;
    }

    .back-orders-link:hover {
        color: #592122;
    }

    .back-orders-link i {
        margin-right: 5px;
    }

    .details-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }

    .details-eyebrow {
        color: #956b68;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .details-heading h1 {
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: clamp(34px, 5vw, 46px);
        margin: 7px 0;
    }

    .details-heading p {
        color: #806C68;
        font-size: 13px;
        margin: 0;
    }

    .details-heading-icon {
        width: 66px;
        height: 66px;
        display: grid;
        place-items: center;
        background: #FFF7F4;
        border: 1px solid #EBD5D1;
        color: #592122;
        border-radius: 50%;
        font-size: 28px;
    }

    .details-status-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 23px 26px;
        background: #592122;
        border-radius: 15px;
        color: #fff;
        margin-bottom: 25px;
    }

    .status-card-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .status-check-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: rgba(255,255,255,.13);
        border-radius: 13px;
        font-size: 23px;
    }

    .status-small-label,
    .status-card-right span {
        color: #E5C7C4;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.2px;
    }

    .status-card-left h2 {
        font-family: 'DM Serif Display', serif;
        font-size: 24px;
        margin: 3px 0;
    }

    .status-card-left p {
        color: #E8D3D0;
        font-size: 11px;
        margin: 0;
    }

    .status-card-right {
        text-align: right;
    }

    .status-card-right strong,
    .status-card-right small {
        display: block;
    }

    .status-card-right strong {
        font-size: 13px;
        margin: 5px 0;
    }

    .status-card-right small {
        color: #E8D3D0;
        font-size: 10px;
    }

    .details-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(280px, .85fr);
        gap: 22px;
        align-items: start;
    }

    .details-primary-column,
    .details-sidebar {
        display: grid;
        gap: 18px;
    }

    .details-panel {
        background: #FFFDFC;
        border: 1px solid #EBD5D1;
        border-radius: 14px;
        padding: 21px;
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px;
    }

    .panel-heading-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 11px;
        background: #F7E8E4;
        color: #592122;
        font-size: 18px;
    }

    .panel-heading h3 {
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: 19px;
        margin: 0 0 3px;
    }

    .panel-heading p {
        color: #907B77;
        font-size: 10px;
        margin: 0;
    }

    .detail-product-row {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px 0;
        border-top: 1px solid #F0E2DF;
    }

    .product-placeholder {
        width: 53px;
        height: 53px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #F7E8E4;
        color: #8B4D4D;
        font-size: 25px;
    }

    .detail-product-info {
        flex: 1;
    }

    .detail-product-info strong,
    .detail-product-info small,
    .detail-product-info span {
        display: block;
    }

    .detail-product-info strong {
        color: #392321;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .detail-product-info small,
    .detail-product-info span {
        color: #907B77;
        font-size: 10px;
    }

    .detail-product-price {
        color: #592122;
        font-size: 13px;
        white-space: nowrap;
    }

    .information-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 19px 15px;
    }

    .information-item span {
        display: block;
        color: #9A7772;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .8px;
        margin-bottom: 6px;
    }

    .information-item strong {
        display: block;
        color: #4A302E;
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .information-item.full-width {
        grid-column: 1 / -1;
    }

    .price-panel .panel-heading {
        margin-bottom: 20px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 0;
        color: #806C68;
        font-size: 11px;
    }

    .price-row strong {
        color: #4A302E;
        white-space: nowrap;
    }

    .discount-row strong {
        color: #3B8755;
    }

    .total-row {
        border-top: 1px solid #EBD5D1;
        margin-top: 5px;
        padding-top: 14px;
        color: #592122;
        font-weight: 700;
    }

    .total-row strong {
        color: #592122;
        font-size: 17px;
    }

    .payment-status {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin: 15px 0 8px;
        padding: 11px;
        background: #FFF3DF;
        border-radius: 9px;
    }

    .payment-status span {
        color: #92703C;
        font-size: 9px;
        font-weight: 700;
    }

    .payment-status strong {
        color: #98631A;
        font-size: 10px;
    }

    .balance-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 12px;
        margin-top: 7px;
        background: #F7E8E4;
        border-radius: 9px;
        color: #592122;
        font-size: 11px;
        font-weight: 700;
    }

    .balance-row strong {
        font-size: 14px;
    }

    .payment-method {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        padding-top: 15px;
        border-top: 1px solid #F0E2DF;
        color: #806C68;
        font-size: 10px;
    }

    .payment-method i {
        color: #592122;
        font-size: 16px;
    }

    .payment-method strong {
        color: #592122;
        margin-left: auto;
    }

    .track-promo-card {
        padding: 23px;
        border-radius: 14px;
        background: #F4E2DE;
        border: 1px solid #EBD5D1;
    }

    .track-promo-icon {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        background: #FFF7F4;
        border-radius: 11px;
        color: #592122;
        font-size: 20px;
        margin-bottom: 12px;
    }

    .track-promo-card h3,
    .details-help-card h3 {
        color: #592122;
        font-family: 'DM Serif Display', serif;
        font-size: 20px;
        margin-bottom: 7px;
    }

    .track-promo-card p,
    .details-help-card p {
        color: #806C68;
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 16px;
    }

    .track-promo-button {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        background: #592122;
        color: #fff;
        text-decoration: none;
        border-radius: 25px;
        padding: 11px;
        font-size: 11px;
        font-weight: 700;
    }

    .track-promo-button:hover {
        background: #421719;
        color: #fff;
    }

    .details-help-card {
        padding: 20px;
        background: #FFFDFC;
        border: 1px solid #EBD5D1;
        border-radius: 14px;
    }

    .details-help-card > i {
        display: block;
        color: #8C4B4C;
        font-size: 23px;
        margin-bottom: 9px;
    }

    .details-help-card h3 {
        font-size: 18px;
    }

    .details-help-card a {
        color: #592122;
        font-size: 11px;
        font-weight: 700;
        text-decoration: underline;
    }

    .details-footer-note {
        text-align: center;
        margin-top: 30px;
        color: #987D78;
        font-size: 11px;
    }

    .details-footer-note i {
        color: #A75D61;
        margin-right: 5px;
    }

    @media(max-width: 800px) {
        .details-main-grid {
            grid-template-columns: 1fr;
        }

        .details-sidebar {
            grid-template-columns: 1fr 1fr;
            align-items: start;
        }

        .price-panel {
            grid-column: 1 / -1;
        }
    }

    @media(max-width: 550px) {
        .order-details-page {
            padding: 30px 13px 50px;
        }

        .details-heading-icon {
            width: 51px;
            height: 51px;
            font-size: 22px;
        }

        .details-status-card {
            align-items: flex-start;
            flex-direction: column;
            padding: 19px;
        }

        .status-card-right {
            text-align: left;
            padding-left: 63px;
        }

        .details-sidebar {
            grid-template-columns: 1fr;
        }

        .price-panel {
            grid-column: auto;
        }

        .details-panel {
            padding: 17px;
        }

        .information-grid {
            gap: 16px 10px;
        }

        .information-item strong {
            font-size: 11px;
        }
    }
</style>
@endpush


@push('scripts')
@if(isset($razorpayEnabled) && $razorpayEnabled && isset($pendingRazorpayPayment) && $pendingRazorpayPayment)
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payButton = document.getElementById('razorpay-pay-now');

    if (!payButton) {
        return;
    }

    payButton.addEventListener('click', async function () {
        if (typeof Razorpay === 'undefined') {
            alert('Payment service could not be loaded. Please refresh and try again.');
            return;
        }

        const originalText = payButton.innerHTML;
        payButton.disabled = true;
        payButton.innerHTML = 'Please wait...';

        try {
            const createResponse = await fetch(
                @json(route('customer.payment.razorpay.create', ['order' => $orderId])),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                }
            );

            const createData = await createResponse.json();

            if (!createResponse.ok) {
                throw new Error(createData.message || 'Unable to start payment.');
            }

            const options = {
                key: createData.key,
                amount: createData.amount,
                currency: createData.currency,
                name: 'ZAPCODEX Bakery & Cake Shop',
                description: 'Payment for order ' + createData.order_number,
                order_id: createData.razorpay_order_id,
                handler: async function (response) {
                    try {
                        const verifyResponse = await fetch(
                            @json(route('customer.payment.razorpay.verify')),
                            {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    razorpay_order_id: response.razorpay_order_id,
                                    razorpay_payment_id: response.razorpay_payment_id,
                                    razorpay_signature: response.razorpay_signature
                                })
                            }
                        );

                        const verifyData = await verifyResponse.json();

                        if (!verifyResponse.ok || !verifyData.success) {
                            throw new Error(verifyData.message || 'Payment verification failed.');
                        }

                        window.location.href = verifyData.redirect_url;
                    } catch (error) {
                        alert(error.message || 'Payment verification failed. Please contact the bakery if money was deducted.');
                        payButton.disabled = false;
                        payButton.innerHTML = originalText;
                    }
                },
                modal: {
                    ondismiss: function () {
                        payButton.disabled = false;
                        payButton.innerHTML = originalText;
                    }
                },
                theme: {
                    color: '#592122'
                }
            };

            const razorpayCheckout = new Razorpay(options);

            razorpayCheckout.on('payment.failed', function (response) {
                alert(
                    response.error.description ||
                    'Payment failed. Please try again.'
                );
                payButton.disabled = false;
                payButton.innerHTML = originalText;
            });

            razorpayCheckout.open();

        } catch (error) {
            alert(error.message || 'Unable to start payment. Please try again.');
            payButton.disabled = false;
            payButton.innerHTML = originalText;
        }
    });
});
</script>
@endif
@endpush