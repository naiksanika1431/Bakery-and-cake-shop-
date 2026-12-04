@extends('layouts.customer.app')

@section('title', 'My Shopping Cart | ZAPCODEX Bakery')

@section('content')

<style>
    .zb-cart {
        --wine: #6A1B2B;
        --wine-dark: #4A1120;
        --ink: #3B1119;
        --muted: #8A5E63;
        --cream: #FFF6F1;
        --blush: #FBE7E1;
        --line: rgba(106,27,43,.13);
        padding: 55px 0 75px;
        background: linear-gradient(145deg, #FFF6F1, #FBE7E1);
        color: var(--ink);
        min-height: 65vh;
        font-family: 'Jost', sans-serif;
    }

    .zb-cart h1, .zb-cart h2, .zb-cart h3 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        color: var(--wine-dark);
    }

    .zb-cart a { text-decoration: none; }

    .cart-eyebrow {
        color: var(--wine);
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .3em;
        text-transform: uppercase;
    }

    .cart-title {
        margin: 8px 0;
        font-size: clamp(2.7rem, 5vw, 4rem);
        font-weight: 600;
        line-height: 1;
    }

    .cart-subtitle {
        color: var(--muted);
        font-size: .96rem;
    }

    .cart-branch {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-top: 18px;
        padding: 10px 17px;
        border: 1px solid var(--line);
        border-radius: 30px;
        background: rgba(255,255,255,.55);
        color: var(--wine);
        font-size: .84rem;
        font-weight: 600;
    }

    .cart-panel {
        padding: 25px;
        border: 1px solid var(--line);
        border-radius: 22px;
        background: rgba(255,255,255,.75);
        box-shadow: 0 12px 35px rgba(74,17,32,.055);
    }

    .cart-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
        padding-bottom: 17px;
        border-bottom: 1px solid var(--line);
    }

    .cart-panel-heading h2 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 600;
    }

    .cart-count {
        padding: 7px 13px;
        border-radius: 30px;
        background: var(--blush);
        color: var(--wine);
        font-size: .78rem;
        font-weight: 700;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 105px minmax(0, 1fr) auto;
        gap: 19px;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid var(--line);
    }

    .cart-item:last-child { border-bottom: 0; }

    .cart-product-image,
    .cart-product-placeholder {
        width: 105px;
        height: 105px;
        border-radius: 16px;
        background: var(--blush);
    }

    .cart-product-image { object-fit: cover; }

    .cart-product-placeholder {
        display: grid;
        place-items: center;
        color: var(--wine);
        font-size: 2rem;
    }

    .cart-product-name {
        margin: 0 0 5px;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--wine-dark);
    }

    .cart-product-meta {
        margin: 0 0 7px;
        color: var(--muted);
        font-size: .83rem;
    }

    .cart-unit-price {
        color: var(--wine);
        font-size: .91rem;
        font-weight: 700;
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 12px;
    }

    .cart-quantity-form {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .cart-quantity-input {
        width: 68px;
        min-height: 36px;
        padding: 5px 8px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: #fff;
        color: var(--ink);
        text-align: center;
    }

    .cart-small-btn {
        min-height: 36px;
        padding: 6px 12px;
        border: 1px solid var(--wine);
        border-radius: 20px;
        background: transparent;
        color: var(--wine);
        font-size: .76rem;
        font-weight: 700;
    }

    .cart-small-btn:hover {
        background: var(--wine);
        color: #fff;
    }

    .cart-remove-btn {
        padding: 5px 2px;
        border: 0;
        background: transparent;
        color: #A34D59;
        font-size: .8rem;
        font-weight: 600;
    }

    .cart-remove-btn:hover { color: var(--wine-dark); }

    .cart-line-total {
        min-width: 100px;
        text-align: right;
        color: var(--wine-dark);
        font-size: 1.02rem;
        font-weight: 700;
    }

    .cart-summary {
        position: sticky;
        top: 25px;
        padding: 25px;
        border: 1px solid var(--line);
        border-radius: 22px;
        background: #fffaf7;
        box-shadow: 0 12px 35px rgba(74,17,32,.06);
    }

    .cart-summary h2 {
        margin: 0 0 20px;
        font-size: 1.8rem;
        font-weight: 600;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        color: var(--muted);
        font-size: .9rem;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid var(--line);
        color: var(--wine-dark);
        font-size: 1.05rem;
        font-weight: 800;
    }

    .cart-checkout-btn,
    .cart-continue-btn {
        display: flex;
        width: 100%;
        min-height: 49px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin-top: 17px;
        padding: 12px 18px;
        border: 1px solid var(--wine);
        border-radius: 30px;
        background: var(--wine);
        color: #fff;
        font-size: .88rem;
        font-weight: 700;
        transition: .2s ease;
    }

    .cart-checkout-btn:hover {
        background: var(--wine-dark);
        border-color: var(--wine-dark);
        color: #fff;
    }

    .cart-continue-btn {
        margin-top: 11px;
        background: transparent;
        color: var(--wine);
    }

    .cart-continue-btn:hover {
        background: var(--wine);
        color: #fff;
    }

    .cart-checkout-note {
        margin-top: 15px;
        color: var(--muted);
        font-size: .76rem;
        line-height: 1.6;
        text-align: center;
    }

    .cart-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .cart-empty-icon {
        display: grid;
        width: 95px;
        height: 95px;
        margin: 0 auto 20px;
        place-items: center;
        border-radius: 50%;
        background: var(--blush);
        color: var(--wine);
        font-size: 2.5rem;
    }

    .cart-empty h2 {
        margin-bottom: 8px;
        font-size: 2.3rem;
        font-weight: 600;
    }

    .cart-empty p {
        margin-bottom: 22px;
        color: var(--muted);
    }

    .cart-alert {
        padding: 13px 17px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: rgba(255,255,255,.8);
        color: var(--wine-dark);
        font-size: .88rem;
    }

    @media(max-width: 767px) {
        .zb-cart { padding: 38px 0 55px; }
        .cart-panel { padding: 17px; }

        .cart-item {
            grid-template-columns: 78px minmax(0,1fr);
            gap: 13px;
        }

        .cart-product-image,
        .cart-product-placeholder {
            width: 78px;
            height: 78px;
        }

        .cart-product-name { font-size: 1.3rem; }

        .cart-line-total {
            grid-column: 2;
            text-align: left;
        }

        .cart-summary { position: static; }
    }

    @media(max-width: 420px) {
        .cart-item-actions,
        .cart-quantity-form { flex-wrap: wrap; }
    }
</style>

<section class="zb-cart">
    <div class="container">

        <div class="mb-4">
            <span class="cart-eyebrow">
                <i class="bi bi-bag-heart"></i> YOUR BAKERY SELECTION
            </span>

            <h1 class="cart-title">My Shopping Cart</h1>

            <p class="cart-subtitle">
                A little sweetness is waiting for you.
            </p>

            @if($selectedBranch)
                <div class="cart-branch">
                    <i class="bi bi-shop"></i>
                    Selected branch: {{ $selectedBranch->branch_name }}
                </div>
            @endif
        </div>

        @if(session('success'))
            <div class="cart-alert mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="cart-alert mb-3">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="cart-alert mb-3">
                <strong>Please check your cart:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!$selectedBranch)

            <div class="cart-panel cart-empty">
                <div class="cart-empty-icon">
                    <i class="bi bi-shop"></i>
                </div>

                <h2>Choose Your Bakery Branch</h2>

                <p>
                    Please select an active branch before viewing your
                    branch-specific shopping cart.
                </p>

                <a href="{{ route('customer.products') }}"
                   class="cart-continue-btn"
                   style="max-width:230px;margin:0 auto;">
                    Explore Products
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        @elseif(!$cart || $cart->items->isEmpty())

            <div class="cart-panel cart-empty">
                <div class="cart-empty-icon">
                    <i class="bi bi-bag-heart"></i>
                </div>

                <h2>Your Cart is Waiting</h2>

                <p>
                    You haven't added any delicious treats yet.
                    Let's find something special!
                </p>

                <a href="{{ route('customer.products') }}"
                   class="cart-continue-btn"
                   style="max-width:230px;margin:0 auto;">
                    <i class="bi bi-cake2"></i>
                    Explore Our Products
                </a>
            </div>

        @else

            <div class="row g-4">

                <div class="col-lg-8">
                    <div class="cart-panel">

                        <div class="cart-panel-heading">
                            <h2>Your Selection</h2>
                            <span class="cart-count">
                                {{ $cartItemCount }} items
                            </span>
                        </div>

                        @foreach($cart->items as $item)
                            @php
                                $product = $item->productVariant?->product;
                                $image = $product?->image;

                                $lineTotal = $cartLineTotals[$item->id]['line_total']
                                    ?? ((float) $item->unit_price * (float) $item->quantity);
                            @endphp

                            <div class="cart-item">

                                <div>
                                    @if($image)
                                        <img
                                            src="{{ asset('storage/' . $image) }}"
                                            alt="{{ $product?->name ?? 'Bakery product' }}"
                                            class="cart-product-image"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">

                                        <div class="cart-product-placeholder" style="display:none;">
                                            <i class="bi bi-cake2"></i>
                                        </div>
                                    @else
                                        <div class="cart-product-placeholder">
                                            <i class="bi bi-cake2"></i>
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="cart-product-name">
                                        {{ $product?->name ?? 'Bakery Product' }}
                                    </h3>

                                    <div class="cart-unit-price">
                                        &#8377;{{ number_format((float) $item->unit_price, 2) }} each
                                    </div>

                                    <div class="cart-unit-price">
                                        GST ({{ number_format($cartLineTotals[$item->id]['tax_rate'] ?? 0, 2) }}%):
                                        &#8377;{{ number_format($cartLineTotals[$item->id]['tax_amount'] ?? 0, 2) }}
                                    </div>

                                    <div class="cart-item-actions">

                                        <form action="{{ route('customer.cart.update', $item->id) }}"
                                              method="POST"
                                              class="cart-quantity-form">
                                            @csrf
                                            @method('PATCH')

                                            <label for="quantity-{{ $item->id }}"
                                                   class="visually-hidden">
                                                Quantity
                                            </label>

                                            <input
                                                type="number"
                                                id="quantity-{{ $item->id }}"
                                                name="quantity"
                                                class="cart-quantity-input"
                                                value="{{ $item->quantity }}"
                                                min="0.001"
                                                max="99"
                                                step="0.001"
                                                required>

                                            <button type="submit" class="cart-small-btn">
                                                Update
                                            </button>
                                        </form>

                                        <form action="{{ route('customer.cart.remove', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Remove this product from your cart?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="cart-remove-btn">
                                                <i class="bi bi-trash3"></i>
                                                Remove
                                            </button>
                                        </form>

                                    </div>
                                </div>

                                <div class="cart-line-total">
                                    &#8377;{{ number_format($lineTotal, 2) }}
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="col-lg-4">
                    <aside class="cart-summary">

                        <h2>Order Summary</h2>

                        <div class="summary-row">
                            <span>Items</span>
                            <strong>{{ $cartItemCount }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong>&#8377;{{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>GST</span>
                            <strong>&#8377;{{ number_format($taxAmount, 2) }}</strong>
                        </div>

                        <div class="summary-total">
                            <span>Estimated Total</span>
                            <span>&#8377;{{ number_format($grandTotal, 2) }}</span>
                        </div>

                        <a href="{{ route('customer.checkout.index') }}"
                           class="cart-checkout-btn">
                            Proceed to Checkout
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ route('customer.products') }}"
                           class="cart-continue-btn">
                            <i class="bi bi-arrow-left"></i>
                            Continue Shopping
                        </a>

                        <p class="cart-checkout-note">
                            Delivery charges, applicable taxes and final
                            order details will be confirmed during checkout.
                        </p>

                    </aside>
                </div>

            </div>

        @endif

    </div>
</section>

@endsection