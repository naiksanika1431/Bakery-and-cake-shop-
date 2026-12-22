
@extends('layouts.customer.app')

@section('title', 'Our Products | ZAPCODEX Bakery')

@section('content')

{{-- ==========================================
     ZAPCODEX PREMIUM PRODUCT STOREFRONT
========================================== --}}

<div class="bakery-products-page">

    {{-- CART AND VALIDATION NOTIFICATIONS --}}
    <div class="container" style="padding-top: 15px;">

        @if(session('success'))
            <div style="padding:14px 18px; margin-bottom:12px; background:#e8f5e9; color:#245b32; border:1px solid #b7dfbd; border-radius:10px;">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="padding:14px 18px; margin-bottom:12px; background:#fff0f0; color:#9b2525; border:1px solid #efc0c0; border-radius:10px;">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div style="padding:14px 18px; margin-bottom:12px; background:#fff0f0; color:#9b2525; border:1px solid #efc0c0; border-radius:10px;">
                <strong><i class="bi bi-exclamation-triangle-fill"></i> Unable to add product:</strong>
                <ul style="margin:8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    {{-- HERO BANNER --}}
    <section class="products-hero">
        <div class="products-hero-overlay"></div>

        <div class="container products-hero-content">
            <div class="hero-text">
                <span class="hero-eyebrow">
                    <i class="bi bi-stars"></i>
                    FRESH FROM OUR BAKERY
                </span>

                <h1>
                    A Little Piece of
                    <span>Happiness</span>
                </h1>

                <p>
                    Discover handcrafted cakes, delightful pastries
                    and freshly baked treats made with love.
                </p>

                <a href="#all-products" class="hero-explore-btn">
                    Explore Our Collection
                    <i class="bi bi-arrow-down"></i>
                </a>

                <div class="hero-trust-note">
                    <i class="bi bi-heart-fill"></i>
                    Freshly made. Beautifully served. Always special.
                </div>
            </div>

            <div class="hero-decoration">
                <div class="hero-decoration-circle">
                    <i class="bi bi-cake2"></i>
                </div>
                <span class="hero-star star-one">✦</span>
                <span class="hero-star star-two">✧</span>
                <span class="hero-star star-three">✦</span>
            </div>
        </div>
    </section>


    {{-- STORE FEATURES --}}
    <section class="container">
        <div class="store-features">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="bi bi-cake2"></i>
                </div>
                <div>
                    <strong>Freshly Prepared</strong>
                    <span>Made with care</span>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="bi bi-heart"></i>
                </div>
                <div>
                    <strong>Made With Love</strong>
                    <span>Every bite matters</span>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <strong>Local Bakery</strong>
                    <span>Your preferred branch</span>
                </div>
            </div>
        </div>
    </section>


    {{-- PRODUCTS SECTION --}}
    <section class="products-main-section" id="all-products">
        <div class="container">

            {{-- SECTION HEADING --}}
            <div class="products-heading">
                <div>
                    <span class="section-eyebrow">
                        OUR BAKERY COLLECTION
                    </span>

                    <h2>Something Delicious <span>For Everyone</span></h2>

                    <p>
                        Explore our selection of freshly prepared bakery favourites.
                    </p>
                </div>

                {{-- SORTING --}}
                @if($selectedBranch)
                    <form method="GET"
                          action="{{ route('customer.products') }}"
                          class="product-sort-form">

                        @if(request('category'))
                            <input type="hidden"
                                   name="category"
                                   value="{{ request('category') }}">
                        @endif

                        <label for="productSort">
                            <i class="bi bi-sort-down"></i>
                            Sort by
                        </label>

                        <select name="sort"
                                id="productSort"
                                class="form-select"
                                onchange="this.form.submit()">

                            <option value="featured"
                                {{ request('sort', 'featured') == 'featured' ? 'selected' : '' }}>
                                Featured
                            </option>

                            <option value="price_low"
                                {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                Price: Low to High
                            </option>

                            <option value="price_high"
                                {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                Price: High to Low
                            </option>

                            <option value="name"
                                {{ request('sort') == 'name' ? 'selected' : '' }}>
                                Name: A to Z
                            </option>

                        </select>
                    </form>
                @endif
            </div>


            {{-- BRANCH SELECTION --}}
            @if(!$selectedBranch)

                <div class="branch-empty-state">
                    <div class="branch-empty-icon">
                        <i class="bi bi-shop"></i>
                    </div>

                    <span class="section-eyebrow">ONE MORE STEP</span>

                    <h3>Choose Your Bakery Branch</h3>

                    <p>
                        Select your preferred branch from the navigation bar
                        to explore its available products and prices.
                    </p>
                </div>

            @else

                {{-- SELECTED BRANCH --}}
                <div class="selected-branch-bar">
                    <div class="branch-information">
                        <span class="branch-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </span>

                        <div>
                            <small>YOU ARE SHOPPING FROM</small>
                            <strong>{{ $selectedBranch->branch_name }}</strong>
                        </div>
                    </div>

                    <span class="branch-status">
                        <span></span>
                        Branch selected
                    </span>
                </div>


                {{-- CATEGORY FILTERS --}}
                <div class="category-section">

                    <div class="category-heading">
                        <div>
                            <h3>Explore Categories</h3>
                            <p>Find something that makes your day sweeter.</p>
                        </div>

                        <i class="bi bi-grid"></i>
                    </div>

                    <div class="category-filter-list">

                        <a href="{{ route('customer.products', [
                            'sort' => request('sort', 'featured')
                        ]) }}"
                           class="category-filter {{ !request('category') ? 'active' : '' }}">

                            <i class="bi bi-grid-fill"></i>
                            All Products
                        </a>

                        @foreach($categories as $category)

                            <a href="{{ route('customer.products', [
                                'category' => $category->id,
                                'sort' => request('sort', 'featured')
                            ]) }}"
                               class="category-filter {{ request('category') == $category->id ? 'active' : '' }}">

                                <i class="bi bi-tag"></i>
                                {{ $category->name }}
                            </a>

                        @endforeach

                    </div>
                </div>


                {{-- PRODUCT GRID --}}
                @php
                    $visibleProductCount = 0;
                @endphp

                <div class="products-grid">

                    @foreach($products as $product)

                        @php
                            $variant = $product->productVariants->first();

                            $branchProduct = $variant
                                ? $variant->branchProducts->first()
                                : null;
                        @endphp

                        @if($variant && $branchProduct)

                            @php
                                $visibleProductCount++;
                            @endphp

                            <article class="product-card" id="product-{{ $product->id }}">

                                {{-- PRODUCT IMAGE --}}
                                <div class="product-image-wrapper">

                                    @if($product->image)

                                        <img src="{{ $product->image }}"
                                             alt="{{ $product->name }}"
                                             class="product-image"
                                             loading="lazy">

                                    @else

                                        <div class="product-image-placeholder">
                                            <i class="bi bi-cake2"></i>
                                            <span>Made with love</span>
                                        </div>

                                    @endif

                                    <span class="product-category-label">
                                        {{ $product->category->name ?? 'Bakery Favourite' }}
                                    </span>

                                    <div class="product-image-decoration">
                                        <i class="bi bi-stars"></i>
                                    </div>

                                </div>


                                {{-- PRODUCT INFORMATION --}}
                                <div class="product-card-body">

                                    <div class="product-category-text">
                                        {{ $product->category->name ?? 'BAKERY COLLECTION' }}
                                    </div>

                                    <h3 class="product-name">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="product-description">
                                        {{ $product->description ?: 'Freshly prepared with carefully selected quality ingredients.' }}
                                    </p>
{{-- PRICE AND ACTION --}}
                                    <div class="product-card-footer">

                                        <div class="product-price">
                                            <small>PRICE</small>

                                            <strong>
                                                ₹{{ number_format((float) $branchProduct->selling_price, 2) }}
                                            </strong>
                                        </div>

                                        <form action="{{ route('customer.cart.add') }}"
                                              method="POST"
                                              class="add-to-cart-form">

                                            @csrf

                                            <input type="hidden"
                                                   name="product_variant_id"
                                                   value="{{ $variant->id }}">

                                            <input type="hidden"
                                                   name="branch_product_id"
                                                   value="{{ $branchProduct->id }}">
                                            <input type="hidden"
                                                   name="quantity"
                                                   value="1"><button type="submit"
                                                    class="product-add-button"
                                                    title="Add {{ $product->name }} to cart">

                                                <i class="bi bi-cart-plus"></i>
                                                <span>Add</span>

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </article>

                        @endif

                    @endforeach

                </div>


                {{-- EMPTY PRODUCTS STATE --}}
                @if($visibleProductCount === 0)

                    <div class="products-empty-state">

                        <div class="empty-product-icon">
                            <i class="bi bi-basket"></i>
                        </div>

                        <span class="section-eyebrow">
                            FRESH TREATS COMING SOON
                        </span>

                        <h3>No Products Available</h3>

                        <p>
                            There are currently no online products available
                            for this branch or selected category.
                            Please check back soon.
                        </p>

                        @if(request('category'))

                            <a href="{{ route('customer.products') }}"
                               class="empty-state-button">

                                <i class="bi bi-grid"></i>
                                View All Products

                            </a>

                        @endif

                    </div>

                @endif

            @endif

        </div>
    </section>


    {{-- BOTTOM PROMOTIONAL SECTION --}}
    <section class="container">
        <div class="products-promo">

            <div class="promo-icon">
                <i class="bi bi-balloon-heart"></i>
            </div>

            <div class="promo-content">
                <span>MAKE EVERY MOMENT SPECIAL</span>

                <h3>Every celebration deserves something sweet.</h3>

                <p>
                    Discover delightful bakery creations for your
                    special occasions and everyday happiness.
                </p>
            </div>

            <div class="promo-decoration">
                <i class="bi bi-stars"></i>
            </div>

        </div>
    </section>

</div>

@endsection


@push('styles')

<style>

    /* ==========================================
       GLOBAL PRODUCT PAGE
    ========================================== */

    .bakery-products-page {
        --wine: #592122;
        --wine-dark: #401719;
        --wine-light: #87484A;
        --cream: #FCEEEB;
        --surface: #FFFCFA;
        --border: #EBD8D3;
        --muted: #947B76;

        background: var(--cream);
        color: #332321;
        font-family: 'DM Sans', sans-serif;
        padding-bottom: 65px;
    }

    .bakery-products-page * {
        box-sizing: border-box;
    }


    /* ==========================================
       HERO
    ========================================== */

    .products-hero {
        position: relative;
        overflow: hidden;
        min-height: 350px;
        display: flex;
        align-items: center;
        background:
            radial-gradient(circle at 85% 30%, rgba(255,255,255,.12), transparent 25%),
            linear-gradient(120deg, #401719, #713B3D 65%, #98605B);
        color: #fff;
    }

    .products-hero-overlay {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
        background-size: 25px 25px;
        opacity: .25;
    }

    .products-hero-content {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 350px;
        padding-top: 40px;
        padding-bottom: 40px;
    }

    .hero-text {
        max-width: 650px;
        position: relative;
        z-index: 2;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #F4D0C8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 17px;
    }

    .hero-eyebrow i {
        font-size: 15px;
    }

    .products-hero h1 {
        max-width: 620px;
        color: #fff;
        font-family: 'DM Serif Display', serif;
        font-size: clamp(38px, 5vw, 62px);
        line-height: 1.12;
        margin: 0 0 15px;
    }

    .products-hero h1 span {
        display: block;
        color: #F3C9BD;
        font-style: italic;
    }

    .products-hero p {
        max-width: 480px;
        color: #EBD8D3;
        font-size: 13px;
        line-height: 1.9;
        margin-bottom: 22px;
    }

    .hero-explore-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 21px;
        border-radius: 30px;
        background: #FFF8F4;
        color: var(--wine);
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        transition: .25s ease;
    }

    .hero-explore-btn:hover {
        color: var(--wine);
        background: #F3DCD5;
        transform: translateY(-3px);
    }

    .hero-trust-note {
        color: #E8C9C2;
        font-size: 10px;
        margin-top: 20px;
    }

    .hero-trust-note i {
        color: #F2BDB5;
        margin-right: 5px;
    }

    .hero-decoration {
        position: relative;
        width: 235px;
        height: 235px;
        margin-right: 55px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
    }

    .hero-decoration-circle {
        width: 180px;
        height: 180px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.35);
        background: rgba(255,255,255,.10);
        box-shadow:
            0 0 0 18px rgba(255,255,255,.035),
            0 0 0 38px rgba(255,255,255,.025);
    }

    .hero-decoration-circle i {
        color: #F4D5CD;
        font-size: 95px;
    }

    .hero-star {
        position: absolute;
        color: #F5D5CA;
    }

    .star-one {
        top: 12px;
        right: 10px;
        font-size: 34px;
    }

    .star-two {
        bottom: 12px;
        left: 10px;
        font-size: 39px;
    }

    .star-three {
        top: 75px;
        left: 0;
        font-size: 20px;
    }


    /* ==========================================
       STORE FEATURES
    ========================================== */

    .store-features {
        position: relative;
        z-index: 3;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        padding: 22px;
        margin-top: -28px;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: var(--surface);
        box-shadow: 0 10px 30px rgba(89,33,34,.07);
    }

    .feature-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .feature-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: #F6E5E1;
        color: var(--wine);
        font-size: 20px;
    }

    .feature-item strong {
        display: block;
        color: var(--wine);
        font-size: 11px;
        font-weight: 800;
    }

    .feature-item span {
        display: block;
        color: var(--muted);
        font-size: 10px;
        margin-top: 3px;
    }


    /* ==========================================
       PRODUCTS SECTION
    ========================================== */

    .products-main-section {
        padding: 65px 0 35px;
    }

    .products-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 28px;
    }

    .section-eyebrow {
        color: #A16C68;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .products-heading h2 {
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: clamp(27px, 4vw, 37px);
        margin: 7px 0;
    }

    .products-heading h2 span {
        color: #A36D68;
        font-style: italic;
    }

    .products-heading p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .product-sort-form {
        min-width: 190px;
    }

    .product-sort-form label {
        display: block;
        color: #80645F;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .product-sort-form label i {
        margin-right: 5px;
    }

    .product-sort-form .form-select {
        min-width: 190px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background-color: var(--surface);
        color: var(--wine);
        font-size: 11px;
        padding: 11px 35px 11px 13px;
        box-shadow: none;
    }

    .product-sort-form .form-select:focus {
        border-color: var(--wine-light);
        box-shadow: 0 0 0 3px rgba(89,33,34,.08);
    }


    /* ==========================================
       BRANCH INFORMATION
    ========================================== */

    .selected-branch-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 17px;
        margin-bottom: 32px;
        border: 1px solid #E8D3CD;
        border-radius: 13px;
        background: #FFF9F6;
    }

    .branch-information {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .branch-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #F1DFDB;
        color: var(--wine);
    }

    .branch-information small {
        display: block;
        color: #A18A83;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .branch-information strong {
        display: block;
        color: var(--wine);
        font-size: 12px;
        margin-top: 3px;
    }

    .branch-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #477A54;
        font-size: 9px;
        font-weight: 800;
    }

    .branch-status span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #5C9C6B;
    }


    /* ==========================================
       CATEGORY FILTERS
    ========================================== */

    .category-section {
        margin-bottom: 32px;
    }

    .category-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .category-heading h3 {
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 21px;
        margin: 0 0 4px;
    }

    .category-heading p {
        color: var(--muted);
        font-size: 10px;
        margin: 0;
    }

    .category-heading > i {
        color: #B58A82;
        font-size: 23px;
    }

    .category-filter-list {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .category-filter {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border: 1px solid #E7D4CE;
        border-radius: 30px;
        background: #FFF9F6;
        color: #775653;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
        transition: .2s ease;
    }

    .category-filter:hover,
    .category-filter.active {
        border-color: var(--wine);
        background: var(--wine);
        color: #fff;
        transform: translateY(-2px);
    }


    /* ==========================================
       PRODUCT GRID
    ========================================== */

    .products-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 23px;
    }

    .product-card {
        min-width: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        border: 1px solid #EBDAD5;
        border-radius: 17px;
        background: var(--surface);
        box-shadow: 0 5px 20px rgba(89,33,34,.035);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .product-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 16px 35px rgba(89,33,34,.12);
        border-color: #D7B6AE;
    }

    .product-image-wrapper {
        position: relative;
        height: 205px;
        overflow: hidden;
        background: #F2E1DC;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.07);
    }

    .product-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: linear-gradient(145deg, #F6E7E2, #EAD1CA);
        color: var(--wine);
    }

    .product-image-placeholder i {
        font-size: 55px;
    }

    .product-image-placeholder span {
        font-family: 'DM Serif Display', serif;
        font-size: 13px;
        font-style: italic;
    }

    .product-category-label {
        position: absolute;
        top: 12px;
        left: 12px;
        max-width: calc(100% - 45px);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        padding: 7px 10px;
        border-radius: 20px;
        background: rgba(255,252,250,.93);
        color: var(--wine);
        font-size: 8px;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(0,0,0,.06);
    }

    .product-image-decoration {
        position: absolute;
        right: 13px;
        top: 13px;
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: rgba(255,252,250,.92);
        color: #A36A64;
        font-size: 13px;
    }


    /* ==========================================
       PRODUCT BODY
    ========================================== */

    .product-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 17px;
    }

    .product-category-text {
        color: #A16C68;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1.3px;
        margin-bottom: 7px;
        text-transform: uppercase;
    }

    .product-name {
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 19px;
        line-height: 1.3;
        margin: 0 0 8px;
        overflow-wrap: anywhere;
    }

    .product-description {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        min-height: 34px;
        color: #927D77;
        font-size: 10px;
        line-height: 1.7;
        margin-bottom: 13px;
    }

    .product-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 13px;
        margin-top: auto;
        border-top: 1px solid #F0E3DF;
        flex-wrap: wrap;
    }

    .add-to-cart-form {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }

    .product-quantity-input {
        width: 62px;
        min-width: 0;
        height: 36px;
        padding: 5px 4px;
        border: 1px solid #EBD8D3;
        border-radius: 8px;
        background: #fff;
        color: var(--wine);
        text-align: center;
        font-size: 11px;
        font-weight: 600;
        outline: none;
    }

    .product-quantity-input:focus {
        border-color: var(--wine);
        box-shadow: 0 0 0 2px rgba(74, 38, 22, .08);
    }

    .product-price small {
        display: block;
        color: #A58B84;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 3px;
    }

    .product-price strong {
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 22px;
        white-space: nowrap;
    }

    .product-add-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 12px;
        border: 1px solid var(--wine);
        border-radius: 9px;
        background: var(--wine);
        color: #fff;
        font-size: 9px;
        font-weight: 800;
        opacity: 1;
        cursor: pointer;
        transition: all .25s ease;
    }

    .product-add-button:hover {
        background: transparent;
        color: var(--wine);
        transform: translateY(-2px);
    }

    .product-add-button:disabled {
        opacity: .5;
        cursor: not-allowed;
        pointer-events: none;
    }


    /* ==========================================
       EMPTY STATES
    ========================================== */

    .branch-empty-state,
    .products-empty-state {
        text-align: center;
        padding: 55px 20px;
        border: 1px dashed #D9BDB6;
        border-radius: 18px;
        background: #FFF9F6;
    }

    .branch-empty-icon,
    .empty-product-icon {
        width: 75px;
        height: 75px;
        display: grid;
        place-items: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #F2E1DC;
        color: var(--wine);
        font-size: 32px;
    }

    .branch-empty-state h3,
    .products-empty-state h3 {
        color: var(--wine);
        font-family: 'DM Serif Display', serif;
        font-size: 26px;
        margin: 9px 0;
    }

    .branch-empty-state p,
    .products-empty-state p {
        max-width: 460px;
        margin: 0 auto;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .empty-state-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        padding: 11px 18px;
        border-radius: 30px;
        background: var(--wine);
        color: #fff;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
    }

    .empty-state-button:hover {
        color: #fff;
        background: var(--wine-dark);
    }


    /* ==========================================
       PROMOTIONAL BANNER
    ========================================== */

    .products-promo {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 28px 32px;
        margin-top: 30px;
        border-radius: 19px;
        background: linear-gradient(110deg, #461A1D, #753E40);
        box-shadow: 0 10px 25px rgba(89,33,34,.10);
        color: #fff;
    }

    .promo-icon {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: rgba(255,255,255,.13);
        color: #F4D0C8;
        font-size: 27px;
    }

    .promo-content {
        position: relative;
        z-index: 2;
    }

    .promo-content > span {
        color: #E4BFB6;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1.7px;
    }

    .promo-content h3 {
        color: #fff;
        font-family: 'DM Serif Display', serif;
        font-size: 23px;
        margin: 5px 0;
    }

    .promo-content p {
        color: #E8D1CB;
        font-size: 10px;
        margin: 0;
    }

    .promo-decoration {
        position: absolute;
        right: 35px;
        color: rgba(255,255,255,.09);
        font-size: 90px;
    }


    /* ==========================================
       RESPONSIVE DESIGN
    ========================================== */

    @media(max-width: 1100px) {

        .products-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .hero-decoration {
            margin-right: 10px;
        }

    }

    @media(max-width: 767px) {

        .products-hero,
        .products-hero-content {
            min-height: 320px;
        }

        .hero-decoration {
            position: absolute;
            right: -80px;
            opacity: .22;
        }

        .products-hero h1 {
            font-size: 43px;
        }

        .store-features {
            gap: 10px;
            padding: 16px 10px;
        }

        .feature-item {
            justify-content: flex-start;
            gap: 7px;
        }

        .feature-icon {
            width: 35px;
            height: 35px;
            font-size: 16px;
        }

        .feature-item strong {
            font-size: 9px;
        }

        .feature-item span {
            font-size: 8px;
        }

        .products-main-section {
            padding-top: 48px;
        }

        .products-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .product-sort-form,
        .product-sort-form .form-select {
            width: 100%;
        }

        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .product-image-wrapper {
            height: 165px;
        }

        .product-card-body {
            padding: 12px;
        }

        .product-name {
            font-size: 16px;
        }

        .product-price strong {
            font-size: 18px;
        }

        .product-add-button {
            padding: 8px 9px;
        }

        .products-promo {
            padding: 22px 18px;
            gap: 13px;
        }

        .promo-icon {
            width: 45px;
            height: 45px;
            font-size: 21px;
        }

        .promo-content h3 {
            font-size: 19px;
        }

    }

    @media(max-width: 420px) {

        .products-hero h1 {
            font-size: 37px;
        }

        .hero-trust-note {
            font-size: 9px;
        }

        .store-features {
            grid-template-columns: 1fr;
            gap: 13px;
            padding: 17px;
        }

        .feature-item {
            justify-content: flex-start;
        }

        .product-image-wrapper {
            height: 140px;
        }

        .product-category-label {
            font-size: 7px;
        }

        .product-card-body {
            padding: 10px;
        }

        .product-name {
            font-size: 14px;
        }

        .product-description {
            font-size: 9px;
        }

        .product-price strong {
            font-size: 16px;
        }

        .product-add-button {
            gap: 4px;
            padding: 7px;
            font-size: 8px;
        }

        .selected-branch-bar {
            align-items: flex-start;
            flex-direction: column;
        }

        .promo-decoration {
            right: 5px;
            font-size: 65px;
        }

    }

</style>

@endpush

