@php
    $websiteBranch = $customerSelectedBranch ?? collect($customerBranches ?? [])->first();
    $websiteCompanyId = $websiteBranch?->company_id;

    $websiteSetting = $websiteCompanyId
        ? \App\Models\WebsiteSetting::where('company_id', $websiteCompanyId)->first()
        : null;

    $websiteName = $websiteSetting?->website_name ?: 'ZAPCODEX Bakery & Cake Shop';
    $websiteTitle = $websiteSetting?->website_title ?: $websiteName;
    $websiteTagline = $websiteSetting?->tagline ?: 'Patisserie & Café';
    $websiteDescription = $websiteSetting?->meta_description
        ?: ($websiteSetting?->description ?: 'Discover freshly baked cakes, pastries, desserts and more.');
    $websiteAddress = implode(', ', array_filter([
        $websiteSetting?->address,
        $websiteSetting?->city,
        $websiteSetting?->state,
        $websiteSetting?->postal_code,
        $websiteSetting?->country,
    ]));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Home') | {{ $websiteTitle }}</title>
<meta name="theme-color" content="{{ $websiteSetting?->primary_color ?: '#451619' }}">
@if($websiteSetting?->favicon)
    <link rel="icon" type="image/png" href="{{ asset('storage/'.$websiteSetting->favicon) }}?v={{ $websiteSetting->updated_at?->timestamp }}">
@endif
<meta name="description" content="{{ $websiteDescription }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
:root{
  --pink-bg:{{ $websiteSetting?->background_color ?: '#FDF5F3' }};--pink-light:{{ $websiteSetting?->secondary_color ?: '#FCEFE9' }};--pink-soft:#F8E3DF;--pink-card:#FFFBFA;
  --pink-border:#EDD8D4;--pink-shadow:#E5C0BA;
  --wine:{{ $websiteSetting?->primary_color ?: '#672528' }};--wine-dark:{{ $websiteSetting?->primary_color ?: '#451619' }};--wine-light:#8A3B3E;
  --gold:#E8BD7A;--gold-dark:#C99A55;--ink:#271518;--muted:#7D6764;--white:#fff;
  --font-heading:'Fraunces',Georgia,serif;--font-body:'DM Sans',system-ui,sans-serif;--font-elegant:'Fraunces',Georgia,serif;
  --ease:cubic-bezier(.22,.61,.36,1);
  --shadow-sm:0 4px 14px rgba(69,22,25,.08);--shadow-md:0 14px 34px rgba(69,22,25,.12);
  --radius:16px;
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:150px}
body{margin:0;overflow-x:hidden;background:var(--pink-bg);color:var(--ink);font-family:var(--font-body);line-height:1.6;-webkit-font-smoothing:antialiased}
a{text-decoration:none;transition:color .2s var(--ease),background .2s var(--ease)}
img{max-width:100%}
h1,h2,h3,h4,h5,h6{font-family:var(--font-heading);font-weight:500;color:var(--ink);letter-spacing:-.01em}
:focus-visible{outline:2px solid var(--wine);outline-offset:3px}
main{min-height:55vh}
.wrap{max-width:1320px;padding-left:20px;padding-right:20px}

/* Top strip */
.top-strip{background:linear-gradient(90deg,var(--wine-dark),var(--wine));color:#fbe9e6;font-size:.8rem;padding:9px 0;letter-spacing:.02em}
.top-strip .container{display:flex;justify-content:space-between;align-items:center;gap:12px}
.top-strip i{color:var(--gold);margin-right:7px}

/* Navbar */
.customer-navbar{position:sticky;top:0;z-index:1050;padding:0;background:rgba(255,251,250,.94);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid var(--pink-border);transition:box-shadow .3s}
.customer-navbar.is-scrolled{box-shadow:0 10px 28px rgba(69,22,25,.12)}
.customer-navbar>.container{flex-direction:column;align-items:stretch}
.customer-nav-top{display:flex;align-items:center;gap:20px;padding:14px 0}
.customer-brand{display:flex;align-items:center;gap:12px;flex-shrink:0}
.brand-flower,.sb-avatar,.feature-icon{display:grid;place-items:center;flex-shrink:0;border-radius:50%}
.brand-flower{width:48px;height:48px;background:linear-gradient(145deg,var(--wine-light),var(--wine-dark));color:var(--gold);font-size:1.35rem;box-shadow:0 0 0 3px var(--pink-card),0 0 0 4px var(--gold)}
.brand-name{display:block;font:700 1.6rem/1 var(--font-heading);color:var(--wine-dark);letter-spacing:.06em}
.brand-tagline{display:block;margin-top:5px;font:italic 500 .82rem var(--font-heading);color:var(--wine-light)}

.customer-actions{display:flex;align-items:center;gap:12px;flex:1;justify-content:flex-end;min-width:0}
.sb-branch-select{width:170px;height:44px;border-radius:30px;border:1px solid var(--pink-border);background-color:var(--pink-bg);color:var(--wine);font-size:.82rem;font-weight:600;cursor:pointer}
.sb-branch-select:focus{border-color:var(--wine);box-shadow:0 0 0 3px rgba(103,37,40,.1)}

/* Live search */
.customer-live-search{position:relative;flex:1;max-width:380px;min-width:0}
.customer-search-form{display:flex;align-items:center;gap:9px;height:44px;padding:0 5px 0 16px;background:#fff;border:1px solid var(--pink-border);border-radius:30px;color:var(--muted);transition:border-color .2s,box-shadow .2s}
.customer-search-form:focus-within{border-color:var(--wine);box-shadow:0 0 0 3px rgba(103,37,40,.1)}
.customer-search-form input{flex:1;min-width:0;border:0;outline:0;background:none;font-size:.88rem;color:var(--ink)}
.customer-search-form button{width:34px;height:34px;border:0;border-radius:50%;background:var(--wine);color:#fff;transition:background .2s,transform .2s}
.customer-search-form button:hover{background:var(--wine-dark);transform:translateX(2px)}
.customer-search-suggestions{position:absolute;top:calc(100% + 10px);right:0;width:max(100%,360px);max-height:420px;overflow-y:auto;padding:8px;background:#fff;border:1px solid var(--pink-border);border-radius:18px;box-shadow:0 20px 44px rgba(69,22,25,.18);z-index:2000}
.customer-search-suggestions[hidden]{display:none}
.customer-search-item{display:flex;align-items:center;gap:12px;padding:9px;border-radius:12px;color:var(--wine)}
.customer-search-item:hover,.customer-search-item.is-active{background:var(--pink-bg)}
.customer-search-item img{width:50px;height:50px;object-fit:cover;border-radius:11px}
.customer-search-item-info{flex:1;min-width:0}
.customer-search-item-name{display:block;font-size:.86rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.customer-search-item-category{display:block;font-size:.72rem;color:var(--muted)}
.customer-search-item-price{font-size:.84rem;font-weight:700;color:var(--wine-dark)}
.customer-search-item mark{padding:0 2px;border-radius:3px;background:#f7d8c9}
.customer-search-all{display:block;margin-top:6px;padding:11px;text-align:center;border-radius:12px;background:var(--wine);color:#fff;font-size:.82rem;font-weight:700}
.customer-search-all:hover{color:#fff;background:var(--wine-dark)}
.customer-search-message{padding:18px;text-align:center;font-size:.82rem;color:var(--muted)}

/* Icons, user */
.sb-icon-link{position:relative;display:grid;place-items:center;width:44px;height:44px;border-radius:50%;color:var(--ink);font-size:1.2rem;border:1px solid var(--pink-border);background:#fff}
.sb-icon-link:hover{background:var(--pink-soft);color:var(--wine)}
.sb-cart-badge{position:absolute;top:-4px;right:-4px;min-width:20px;padding:0 5px;border-radius:20px;background:var(--wine);color:#fff;font:700 .65rem/20px var(--font-body);text-align:center;border:2px solid #fff}
.sb-cart-badge.is-empty{display:none}
.sb-login-link{display:flex;align-items:center;gap:8px;padding:6px 12px 6px 6px;border:1px solid var(--pink-border);border-radius:30px;background:#fff;color:var(--ink);font-size:.86rem;font-weight:700}
.sb-login-link:hover{background:var(--pink-soft);color:var(--wine)}
a.sb-login-link{padding:10px 16px}
.sb-avatar{width:32px;height:32px;background:var(--wine);color:#fff;text-transform:uppercase;font-size:.85rem}
.customer-user-dropdown .dropdown-menu{min-width:220px;padding:8px;margin-top:10px!important;border:1px solid var(--pink-border);border-radius:14px;box-shadow:var(--shadow-md)}
.customer-user-dropdown .dropdown-item{display:flex;align-items:center;padding:10px 12px;border-radius:9px;font-weight:600;font-size:.86rem}
.customer-user-dropdown .dropdown-item:hover,.customer-user-dropdown .dropdown-item.active{background:var(--pink-soft);color:var(--wine)}
.customer-user-dropdown .dropdown-item i{margin-right:10px}

/* Buttons */
.btn-order-online,.sb-primary-btn,.sb-outline-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 24px;border:1px solid var(--wine);border-radius:40px;background:var(--wine);color:#fff;font-size:.86rem;font-weight:700;transition:all .25s var(--ease)}
.btn-order-online:hover,.sb-primary-btn:hover{background:var(--wine-dark);color:#fff;transform:translateY(-2px);box-shadow:var(--shadow-sm)}
.sb-outline-btn{background:transparent;color:var(--wine)}
.sb-outline-btn:hover{background:var(--wine);color:#fff}
.customer-navbar .navbar-toggler{padding:9px 16px;border:1px solid var(--pink-border);border-radius:30px;color:var(--wine);font-size:.85rem;font-weight:700;background:#fff}
.customer-navbar .navbar-toggler:focus{box-shadow:0 0 0 3px rgba(103,37,40,.12)}

/* Main links */
.customer-main-links{justify-content:center;gap:34px;width:100%}
.customer-main-links .nav-link{position:relative;padding:13px 2px;border-bottom:3px solid transparent;color:var(--ink);font-size:.9rem;font-weight:600;letter-spacing:.02em}
.customer-main-links .nav-link:hover,.customer-main-links .nav-link.active{color:var(--wine);border-bottom-color:var(--gold)}

/* Shared components */
.sb-section-label{display:block;margin-bottom:8px;color:var(--wine);font-weight:700;font-size:.8rem;letter-spacing:.14em;text-transform:uppercase}
.sb-section-heading{font-size:clamp(2rem,4vw,3.3rem);line-height:1.1}
.sb-section-heading em,.sb-elegant-text{font-family:var(--font-elegant);font-style:italic;color:var(--wine)}
.sb-soft-card{overflow:hidden;background:var(--pink-card);border:1px solid var(--pink-border);border-radius:20px;transition:box-shadow .25s,transform .25s}
.sb-soft-card:hover{transform:translateY(-4px);box-shadow:0 16px 34px rgba(69,22,25,.11)}
main .form-control,main .form-select{min-height:46px;border-color:var(--pink-border);border-radius:11px;background-color:var(--pink-card)}
main .form-control:focus,main .form-select:focus{border-color:var(--wine);box-shadow:0 0 0 3px rgba(103,37,40,.1)}

/* Feature strip */
.feature-strip{margin-top:64px}
.feature-grid{display:grid;grid-template-columns:repeat(4,1fr);background:var(--pink-card);border:1px solid var(--pink-border);border-radius:24px;padding:10px;box-shadow:var(--shadow-sm)}
.feature-item{display:flex;align-items:center;gap:14px;padding:18px 20px}
.feature-item+.feature-item{border-left:1px dashed var(--pink-shadow)}
.feature-icon{width:52px;height:52px;background:var(--pink-soft);color:var(--wine);font-size:1.35rem;transition:all .3s var(--ease)}
.feature-item:hover .feature-icon{background:var(--wine);color:var(--gold);transform:rotate(-8deg) scale(1.05)}
.feature-item h6{margin:0;font-size:1.02rem}
.feature-item p{margin:0;font-size:.8rem;color:var(--muted)}

/* Footer */
.customer-footer{position:relative;margin-top:80px;padding:68px 0 24px;background:linear-gradient(180deg,var(--wine-dark),#37110f);color:#e9d3d1;font-size:.9rem}
.customer-footer::before{content:"";position:absolute;left:0;right:0;top:-13px;height:14px;background:radial-gradient(circle at 14px 14px,var(--wine-dark) 13px,transparent 14px) repeat-x;background-size:28px 14px}
.customer-footer h5{position:relative;margin-bottom:22px;padding-bottom:12px;color:#fff;font-size:1.2rem}
.customer-footer h5::after{content:"";position:absolute;left:0;bottom:0;width:34px;height:2px;background:var(--gold)}
.customer-footer a{color:#e9d3d1}.customer-footer a:hover{color:var(--gold)}
.customer-footer .sb-footer-brand{display:block;margin-bottom:14px;color:#fff;font:700 2.1rem var(--font-heading);letter-spacing:.06em}
.customer-footer p{color:#d9bfbc}
.sb-footer-links{list-style:none;padding:0;margin:0}
.sb-footer-links li{margin-bottom:12px}
.sb-footer-links a{display:inline-block;transition:transform .2s,color .2s}
.sb-footer-links a:hover{transform:translateX(5px)}
.sb-footer-contact p{display:flex;gap:12px;align-items:flex-start;margin-bottom:14px}
.sb-footer-contact i{color:var(--gold);margin-top:3px}
.sb-social{display:flex;gap:10px;margin-top:22px}
.sb-social a{display:grid;place-items:center;width:42px;height:42px;border:1px solid rgba(255,255,255,.25);border-radius:50%;transition:all .25s var(--ease)}
.sb-social a:hover{background:var(--gold);border-color:var(--gold);color:var(--wine-dark);transform:translateY(-3px)}
.sb-copyright{margin:40px 0 0;padding-top:22px;border-top:1px solid rgba(255,255,255,.15);text-align:center;font-size:.8rem;color:#c9aeab}
.back-to-top{position:fixed;right:22px;bottom:22px;z-index:1040;width:46px;height:46px;border:0;border-radius:50%;background:var(--wine);color:#fff;box-shadow:var(--shadow-md);opacity:0;visibility:hidden;transform:translateY(10px);transition:.3s}
.back-to-top:hover{background:var(--wine-dark)}
.back-to-top.show{opacity:1;visibility:visible;transform:none}

/* Responsive */
@media(min-width:1200px){
  .customer-navbar .navbar-collapse{flex-basis:auto;border-top:1px solid var(--pink-border)}
  .navbar-toggler{display:none}
}
@media(max-width:1199.98px){
  .customer-nav-top{flex-wrap:wrap;gap:14px}
  .customer-brand{order:1}
  .navbar-toggler{order:2;margin-left:auto}
  .customer-actions{order:3;flex:0 0 100%;flex-wrap:wrap;justify-content:flex-start}
  .customer-live-search{flex:1;min-width:230px;max-width:none}
  .customer-main-links{gap:0;padding-bottom:10px}
  .customer-main-links .nav-link{border-bottom:1px solid var(--pink-soft);padding:13px 4px}
}
@media(max-width:991px){
  .feature-grid{grid-template-columns:1fr 1fr}
  .feature-item+.feature-item{border-left:0}
}
@media(max-width:575px){
  .wrap{padding-left:16px;padding-right:16px}
  .top-strip .container{justify-content:center;text-align:center}
  .top-strip .strip-right{display:none}
  .customer-live-search{flex-basis:100%;order:-1}
  .customer-search-suggestions{width:100%}
  .customer-actions form:first-child{flex:1}
  .sb-branch-select{width:100%}
  .feature-grid{grid-template-columns:1fr}
  .brand-name{font-size:1.35rem}
}
@media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important}}
@media print{.top-strip,.customer-navbar,.feature-strip,.customer-footer,.back-to-top{display:none!important}}
</style>
@stack('styles')
</head>
<body>

<div class="top-strip">
    <div class="container wrap">
        <span><i class="bi bi-stars"></i>Freshly baked every day
            @if(!empty($customerSelectedBranch))
                at <strong>{{ $customerSelectedBranch->branch_name }}</strong>
            @endif
        </span>
        <span class="strip-right"><i class="bi bi-gift"></i>Custom cakes for every celebration</span>
    </div>
</div>

<nav class="navbar navbar-expand-xl customer-navbar" id="customerNavbarWrap">
    <div class="container wrap">
        <div class="customer-nav-top">
            <a class="customer-brand" href="{{ route('customer.home') }}">
                @if($websiteSetting?->logo)
    <img src="{{ asset('storage/'.$websiteSetting->logo) }}"
         alt="{{ $websiteName }}"
         class="brand-logo"
         style="width:48px;height:48px;object-fit:cover;border-radius:50%;border:3px solid var(--gold);box-shadow:0 0 0 3px var(--pink-card);">
@else
    <span class="brand-flower"><i class="bi bi-flower1"></i></span>
@endif
<span>
    <span class="brand-name">{{ $websiteName }}</span>
    <span class="brand-tagline">{{ $websiteTagline }}</span>
</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNavbar" aria-controls="customerNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i> Menu
            </button>

            <div class="customer-actions">
                <form method="POST" action="{{ route('customer.branch.select') }}">
                    @csrf
                    <select name="branch_id" class="form-select sb-branch-select" onchange="this.form.submit()" aria-label="Choose your bakery branch" required>
                        <option value="">Choose Branch</option>
                        @foreach($customerBranches as $branch)
                            <option value="{{ $branch->id }}" {{ optional($customerSelectedBranch)->id == $branch->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                        @endforeach
                    </select>
                </form>

                <div class="customer-live-search" id="customerLiveSearch">
                    <form method="GET" action="{{ route('customer.products') }}" class="customer-search-form">
                        <i class="bi bi-search"></i>
                        <input type="search" name="search" id="customerProductSearch" placeholder="Search cakes, pastries..." value="{{ request('search') }}" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="customerSearchSuggestions" aria-label="Search bakery products">
                        <button type="submit" aria-label="Submit search"><i class="bi bi-arrow-right"></i></button>
                    </form>
                    <div id="customerSearchSuggestions" class="customer-search-suggestions" role="listbox" hidden></div>
                </div>

                @php
                    $headerCartCount = 0;
                    if (Auth::guard('customer')->check() && session('customer_branch_id')) {
                        $headerCartCount = \App\Models\CartItem::whereHas('cart', function ($query) {
                            $query->where('customer_account_id', Auth::guard('customer')->id())
                                  ->where('branch_id', session('customer_branch_id'))
                                  ->where('status', 'active');
                        })->sum('quantity');
                    }
                @endphp
                <a href="{{ route('customer.cart.index') }}" class="sb-icon-link" aria-label="Shopping cart">
                    <i class="bi bi-bag"></i>
                    <span class="sb-cart-badge {{ (float) $headerCartCount <= 0 ? 'is-empty' : '' }}">{{ number_format((float) $headerCartCount, 0) }}</span>
                </a>

                @auth('customer')
                    <div class="dropdown customer-user-dropdown">
                        <button class="sb-login-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="sb-avatar">{{ mb_substr(Auth::guard('customer')->user()->name, 0, 1) }}</span>
                            <span>{{ Auth::guard('customer')->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('customer.account') }}"><i class="bi bi-person"></i>My Account</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('customer.orders.index') ? 'active' : '' }}" href="{{ route('customer.orders.index') }}"><i class="bi bi-receipt"></i>My Orders</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('customer.orders.track*') ? 'active' : '' }}" href="{{ route('customer.orders.track.latest') }}"><i class="bi bi-truck"></i>Track Order</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('customer.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('customer.login') }}" class="sb-login-link"><i class="bi bi-person"></i>Login</a>
                    <a href="{{ route('customer.register') }}" class="btn-order-online">Register</a>
                @endauth
            </div>
        </div>

        <div class="collapse navbar-collapse" id="customerNavbar">
            <ul class="navbar-nav customer-main-links">
                <li><a class="nav-link {{ request()->routeIs('customer.home') ? 'active' : '' }}" href="{{ route('customer.home') }}">Home</a></li>
                <li><a class="nav-link {{ request()->routeIs('customer.categories') ? 'active' : '' }}" href="{{ route('customer.categories') }}">Categories</a></li>
                <li><a class="nav-link {{ request()->routeIs('customer.products') ? 'active' : '' }}" href="{{ route('customer.products') }}">Our Products</a></li>
                @auth('customer')
                    <li><a class="nav-link {{ request()->is('custom-cake-booking*') ? 'active' : '' }}" href="{{ url('/custom-cake-booking') }}">Custom Cake Booking</a></li>
                @endauth
                <li><a class="nav-link {{ request()->routeIs('customer.about') ? 'active' : '' }}" href="{{ route('customer.about') }}">About Us</a></li>
                <li><a class="nav-link {{ request()->routeIs('customer.contact') ? 'active' : '' }}" href="{{ route('customer.contact') }}">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>@yield('content')</main>

<section class="feature-strip">
    <div class="container wrap">
        <div class="feature-grid">
            @foreach([['basket2','Freshly Baked','Made fresh every single day'],['cake2','Custom Cakes','Designed for your celebration'],['truck','Quick Delivery','Straight from our oven to you'],['heart','Made With Love','Quality ingredients, always']] as [$icon, $heading, $text])
                <div class="feature-item">
                    <span class="feature-icon"><i class="bi bi-{{ $icon }}"></i></span>
                    <div><h6>{{ $heading }}</h6><p>{{ $text }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<footer class="customer-footer">
    <div class="container wrap">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('customer.home') }}" class="sb-footer-brand">{{ $websiteSetting?->website_name ?: 'ZAPCODEX' }}</a>
                <p>{{ $websiteSetting?->description ?: 'A little sweetness makes every moment special. Discover freshly baked cakes, delicate pastries and delightful desserts made with love.' }}</p>
                <div class="sb-social">
                    <a href="{{ $websiteSetting?->instagram_url ?: '#' }}" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="{{ $websiteSetting?->facebook_url ?: '#' }}" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Pinterest"><i class="bi bi-pinterest"></i></a>
                    <a href="{{ $websiteSetting?->youtube_url ?: '#' }}" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h5>Explore</h5>
                <ul class="sb-footer-links">
                    <li><a href="{{ route('customer.home') }}">Home</a></li>
                    <li><a href="{{ route('customer.categories') }}">Categories</a></li>
                    <li><a href="{{ route('customer.products') }}">Our Products</a></li>
                    <li><a href="{{ route('customer.about') }}">About Us</a></li>
                    <li><a href="{{ route('customer.contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-6">
                <h5>Customer Care</h5>
                <ul class="sb-footer-links">
                    <li><a href="{{ route('customer.account') }}">My Account</a></li>
                    <li><a href="{{ Auth::guard('customer')->check() ? route('customer.orders.track.latest') : route('customer.login') }}">Track My Order</a></li>
                    <li><a href="{{ route('customer.cart.index') }}">Shopping Cart</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms &amp; Conditions</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 sb-footer-contact">
                <h5>Visit Our Bakery</h5>
                @if($websiteAddress)<p><i class="bi bi-geo-alt"></i><span>{{ $websiteAddress }}</span></p>@endif
                @if($websiteSetting?->contact_phone)<p><i class="bi bi-telephone"></i><span>{{ $websiteSetting->contact_phone }}</span></p>@endif
                @if($websiteSetting?->contact_email)<p><i class="bi bi-envelope"></i><span>{{ $websiteSetting->contact_email }}</span></p>@endif
                <p><i class="bi bi-clock"></i><span>Freshly baked happiness, every day.</span></p>
            </div>
        </div>
        <p class="sb-copyright">Copyright &copy; {{ date('Y') }} {{ $websiteName }}. All rights reserved.</p>
    </div>
</footer>

<button type="button" class="back-to-top" id="backToTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('customerNavbarWrap');
    const top = document.getElementById('backToTop');
    const onScroll = () => {
        navbar.classList.toggle('is-scrolled', window.scrollY > 30);
        top.classList.toggle('show', window.scrollY > 400);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    top.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    const input = document.getElementById('customerProductSearch');
    const box = document.getElementById('customerSearchSuggestions');
    const searchUrl = @json(route('customer.products.search'));
    const productsUrl = @json(route('customer.products'));
    const fallback = 'https://placehold.co/100x100/FCEEEB/592122?text=Bakery';
    let timer, controller, active = -1;

    const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;' }[c]));
    const mark = (text, term) => esc(text).replace(new RegExp('(' + esc(term).replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'ig'), '<mark>$1</mark>');
    const toggle = open => {
        box.hidden = !open;
        input.setAttribute('aria-expanded', open);
        if (!open) active = -1;
    };
    const message = text => {
        box.innerHTML = '<div class="customer-search-message">' + esc(text) + '</div>';
        toggle(true);
    };
    const render = (products, term) => {
        if (!products.length) return message('No products found. Try another search.');
        box.innerHTML = products.map(p => `
            <a class="customer-search-item" role="option" href="${esc(productsUrl + '?search=' + encodeURIComponent(p.name) + '#product-' + encodeURIComponent(p.id))}">
                <img src="${esc(p.image || fallback)}" alt="${esc(p.name)}" onerror="this.onerror=null;this.src='${fallback}'">
                <span class="customer-search-item-info">
                    <span class="customer-search-item-name">${mark(p.name, term)}</span>
                    <span class="customer-search-item-category">${esc(p.category)}</span>
                </span>
                <span class="customer-search-item-price">₹${esc(p.price)}</span>
            </a>`).join('') +
            `<a class="customer-search-all" href="${esc(productsUrl + '?search=' + encodeURIComponent(term))}">View all results</a>`;
        active = -1;
        toggle(true);
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        controller?.abort();
        const term = input.value.trim();
        if (term.length < 2) { box.innerHTML = ''; return toggle(false); }
        timer = setTimeout(async () => {
            message('Searching products...');
            controller = new AbortController();
            try {
                const res = await fetch(searchUrl + '?search=' + encodeURIComponent(term), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controller.signal
                });
                if (!res.ok) throw new Error('Search failed');
                const products = await res.json();
                if (input.value.trim() === term) render(products, term);
            } catch (e) {
                if (e.name !== 'AbortError') message('Unable to search right now. Please try again.');
            }
        }, 300);
    });

    input.addEventListener('keydown', e => {
        if (box.hidden) return;
        if (e.key === 'Escape') return toggle(false);
        const items = box.querySelectorAll('.customer-search-item');
        if (!items.length) return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            active = e.key === 'ArrowDown' ? (active + 1) % items.length : (active <= 0 ? items.length : active) - 1;
            items.forEach((el, i) => {
                el.classList.toggle('is-active', i === active);
                el.setAttribute('aria-selected', i === active);
            });
            items[active].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && items[active]) {
            e.preventDefault();
            window.location.href = items[active].href;
        }
    });

    input.form.addEventListener('submit', e => {
        if (input.value.trim().length < 2) {
            e.preventDefault();
            input.focus();
            message('Please enter at least 2 characters.');
        }
    });
    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2 && box.innerHTML) toggle(true);
    });
    document.addEventListener('click', e => {
        if (!e.target.closest('#customerLiveSearch')) toggle(false);
    });
});
</script>
@stack('scripts')
</body>
</html>