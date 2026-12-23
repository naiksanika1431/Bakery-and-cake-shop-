@php
    $adminUser = auth('web')->user();
    $adminBranch = $adminUser?->branch;
    $adminDisplayName = $adminBranch?->owner_name ?: ($adminUser?->name ?: 'Admin');
    $adminRoleName = 'Admin';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('admin.partials.favicon')

    <title>@yield('title', 'Branch Admin Dashboard') | {{ $adminBranch?->branch_name ?? 'ZAPCODEX Bakery' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sb-cream: #f9efe3;
            --sb-cream-2: #f6ebdd;
            --sb-paper: #fffaf4;
            --sb-brown: #4A2616;
            --sb-brown-2: #3a1d11;
            --sb-choc: #5a3427;
            --sb-caramel: #d9a066;
            --sb-blush: #f4cdd2;
            --sb-peach: #f6c9b9;
            --sb-line: #ead8c8;
            --sb-text: #4a2f26;
            --sb-muted: #8d7468;
            --sb-radius: 14px;
        }

        body.sb-body {
            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--sb-text);
            background:
                radial-gradient(900px 400px at 100% -10%, rgba(246, 201, 185, .45), transparent 60%),
                radial-gradient(700px 400px at 0% 110%, rgba(244, 205, 210, .35), transparent 60%),
                var(--sb-cream-2) !important;
        }

        body.sb-body h1,
        body.sb-body h2,
        body.sb-body h3,
        body.sb-body h4,
        body.sb-body h5 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-weight: 400;
        }

        /* ================= SIDEBAR PRELOAD ================= */

        body.sb-preload .sb-sidebar *,
        body.sb-preload .sb-sidebar *::before,
        body.sb-preload .sb-sidebar *::after {
            transition: none !important;
            animation: none !important;
        }

        /* ================= SIDEBAR ================= */

        .app-sidebar.sb-sidebar {
            background:
                radial-gradient(rgba(255, 255, 255, .05) 1px, transparent 1.5px) 0 0 / 8px 8px,
                linear-gradient(180deg, var(--sb-brown) 0%, var(--sb-brown-2) 100%) !important;
            border-right: 0;
            box-shadow: 6px 0 30px rgba(67, 34, 25, .28) !important;
        }

        .sb-sidebar .sidebar-brand {
            height: auto;
            padding: 22px 20px 18px;
            border-bottom: 1px dashed rgba(255, 255, 255, .25) !important;
        }

        .sb-sidebar .brand-link {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            padding: 0;
        }

        .sb-brand-mark {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--sb-blush), var(--sb-peach));
            color: var(--sb-brown);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, .12);
        }

        .sb-brand-name {
            display: block;
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 1.55rem;
            line-height: 1;
            color: #fff;
            letter-spacing: .5px;
        }

        .sb-brand-sub {
            display: block;
            margin-top: 4px;
            font-family: 'DM Serif Display', Georgia, serif;
            font-style: italic;
            font-size: .95rem;
            color: var(--sb-peach);
        }

        .sb-sidebar .sidebar-wrapper {
            padding: 6px 12px 28px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, .3) transparent;
        }

        .sb-sidebar .nav-header {
            text-transform: none;
            font-family: 'DM Serif Display', Georgia, serif;
            font-style: italic;
            font-size: 1.02rem;
            color: var(--sb-peach) !important;
            padding: 20px 12px 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sb-sidebar .nav-header::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(246, 201, 185, .5), transparent);
        }

        .sb-sidebar .sidebar-menu .nav-link {
            position: relative;
            font-family: 'DM Sans', sans-serif;
            font-size: .94rem;
            color: rgba(255, 255, 255, .86) !important;
            border-radius: var(--sb-radius);
            padding: 10px 14px;
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .sb-sidebar .sidebar-menu .nav-link p {
            margin: 0;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sb-sidebar .sidebar-menu .nav-link .nav-icon {
            color: var(--sb-blush);
            font-size: 1.05rem;
            width: 1.6rem;
            transition: color .2s ease;
        }

        .sb-sidebar .sidebar-menu .nav-link:hover {
            background: rgba(255, 255, 255, .13) !important;
            color: #fff !important;
            transform: translateX(3px);
        }

        .sb-sidebar .sidebar-menu .nav-link:focus-visible {
            outline: 2px solid var(--sb-peach);
            outline-offset: 2px;
        }

        .sb-sidebar .sidebar-menu .nav-link.active {
            background: var(--sb-cream) !important;
            color: var(--sb-choc) !important;
            font-weight: 600;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .25);
            transform: none;
        }

        .sb-sidebar .sidebar-menu .nav-link.active::before {
            content: "";
            position: absolute;
            left: -12px;
            top: 20%;
            bottom: 20%;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: var(--sb-caramel);
        }

        .sb-sidebar .sidebar-menu .nav-link.active .nav-icon {
            color: var(--sb-brown);
        }

        /* ================= SUBMENUS ================= */

        .sb-sidebar .nav-treeview {
            margin: 3px 0 8px 18px;
            padding: 5px 0 5px 10px;
            border-left: 1px dashed rgba(255, 255, 255, .25);
        }

        .sb-sidebar .nav-treeview > .nav-item > .nav-link {
            font-size: .87rem;
            padding: 9px 12px;
            border-radius: 10px;
        }

        .sb-sidebar .nav-treeview > .nav-item > .nav-link .nav-icon {
            font-size: .45rem;
            width: 1.2rem;
        }

        .sb-sidebar .nav-treeview > .nav-item > .nav-link.active {
            background: rgba(249, 239, 227, .16) !important;
            color: var(--sb-peach) !important;
            box-shadow: none;
        }

        .sb-sidebar .nav-treeview > .nav-item > .nav-link.active::before {
            display: none;
        }

        .sb-sidebar .nav-treeview > .nav-item > .nav-link.active .nav-icon {
            color: var(--sb-caramel);
        }

        .sb-sidebar .nav-arrow {
            font-size: .8rem;
            transition: transform .2s ease;
        }

        .sb-sidebar .menu-open > .nav-link .nav-arrow {
            transform: rotate(90deg);
        }

        /* Coupon menu special styling */

        .sb-coupon-menu > .nav-link .nav-icon {
            color: var(--sb-caramel) !important;
        }

        .sb-coupon-menu.menu-open > .nav-link {
            background: rgba(255, 255, 255, .09);
        }

        .sb-coupon-menu.menu-open > .nav-link.active {
            background: var(--sb-cream) !important;
        }

        /* ================= TOP NAVBAR ================= */

        .app-header.sb-header {
            background: rgba(249, 239, 227, .88) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--sb-line);
            box-shadow: 0 4px 22px rgba(90, 52, 39, .07);
        }

        .sb-header .nav-link {
            color: var(--sb-choc);
            transition: color .2s ease;
        }

        .sb-header .nav-link:hover {
            color: var(--sb-brown);
        }

        .sb-header .sb-panel-title {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 1.35rem;
            padding-left: 14px;
            margin-left: 4px;
            border-left: 3px solid var(--sb-caramel);
            line-height: 1.1;
        }

        .sb-icon-btn {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid !important;
            place-items: center;
            border: 1px solid var(--sb-line);
            background: var(--sb-paper);
            font-size: 1.05rem;
            padding: 0 !important;
            transition: all .2s ease;
        }

        .sb-icon-btn:hover {
            background: var(--sb-brown);
            border-color: var(--sb-brown);
            color: #fff !important;
        }

        .sb-dot {
            position: absolute;
            top: 9px;
            right: 10px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #d9534f;
            border: 2px solid var(--sb-paper);
        }

        .sb-profile {
            display: flex !important;
            align-items: center;
            gap: 10px;
            padding: 5px 16px 5px 6px !important;
            border: 1px solid var(--sb-line);
            border-radius: 999px;
            background: var(--sb-paper);
            margin-left: 6px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .sb-profile:hover {
            border-color: var(--sb-caramel);
            box-shadow: 0 4px 14px rgba(90, 52, 39, .12);
        }

        .sb-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--sb-choc), var(--sb-brown));
            color: var(--sb-peach);
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 1.1rem;
        }

        .sb-profile-name {
            font-weight: 600;
            font-size: .92rem;
            line-height: 1.1;
        }

        .sb-profile-name small {
            display: block;
            color: var(--sb-muted);
            font-size: .72rem;
            font-weight: 400;
        }

        .sb-logout {
            border-color: #c9524a;
            color: #c9524a;
            font-weight: 500;
            transition: all .2s ease;
        }

        .sb-logout:hover {
            background: #c9524a;
            color: #fff;
        }

        /* ================= MAIN CONTENT ================= */

        .app-main {
            background: transparent;
        }

        .app-content-header {
            padding: 26px 0 8px;
        }

        .sb-page-title {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 2.4rem;
            margin: 0;
            color: var(--sb-choc);
            display: inline-block;
            position: relative;
            padding-bottom: 14px;
        }

        .sb-page-title::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 56px;
            height: 8px;
            background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='56' height='8' viewBox='0 0 56 8'><path d='M1 4 Q7 0 14 4 T28 4 T42 4 T55 4' fill='none' stroke='%23d9a066' stroke-width='1.8' stroke-linecap='round'/></svg>") no-repeat;
        }

        .app-content .card {
            border: 1px solid var(--sb-line);
            border-radius: 18px;
            background: var(--sb-paper);
            box-shadow: 0 10px 28px rgba(90, 52, 39, .07);
        }

        .app-content .card-header {
            background: transparent;
            border-bottom: 1px dashed var(--sb-line);
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 1.15rem;
        }

        .app-content .table thead th {
            color: var(--sb-muted);
            font-weight: 600;
            font-size: .82rem;
            border-bottom: 1px solid var(--sb-line);
        }

        .app-content .btn-primary {
            background: var(--sb-brown);
            border-color: var(--sb-brown);
            border-radius: 12px;
        }

        .app-content .btn-primary:hover {
            background: var(--sb-choc);
            border-color: var(--sb-choc);
        }

        /* ================= FOOTER ================= */

        .app-footer.sb-footer {
            position: relative;
            background:
                radial-gradient(rgba(255, 255, 255, .06) 1px, transparent 1.5px) 0 0 / 8px 8px,
                linear-gradient(135deg, var(--sb-brown-2), var(--sb-brown)) !important;
            color: rgba(255, 255, 255, .85);
            border-top: 0;
            padding: 34px 24px 18px;
            font-size: .9rem;
            clip-path: polygon(0 18%, 5% 6%, 11% 20%, 18% 4%, 26% 18%, 34% 2%, 42% 16%, 50% 5%, 58% 20%, 66% 4%, 74% 18%, 82% 3%, 90% 17%, 96% 6%, 100% 16%, 100% 100%, 0 100%);
        }

        .sb-footer strong {
            color: #fff;
            font-weight: 600;
        }

        @media (max-width: 575.98px) {
            .sb-page-title {
                font-size: 1.9rem;
            }

            .sb-profile {
                padding-right: 6px !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sb-sidebar .sidebar-menu .nav-link,
            .sb-sidebar .nav-arrow,
            .sb-icon-btn {
                transition: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary sb-body sb-preload">

<div class="app-wrapper">

    <!-- ================= TOP NAVBAR ================= -->

    <nav class="app-header navbar navbar-expand sb-header">
        <div class="container-fluid">

            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button"
                       aria-label="Toggle sidebar">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <span class="nav-link sb-panel-title">Branch Admin Panel</span>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item dropdown" id="adminNotificationDropdown">

    <a href="#"
       class="nav-link sb-icon-btn dropdown-toggle"
       data-bs-toggle="dropdown"
       aria-expanded="false"
       aria-label="Notifications">

        <i class="bi bi-bell"></i>

        <span id="adminNotificationBadge"
              class="badge rounded-pill bg-danger d-none"
              style="position:absolute;top:0;right:0;font-size:10px;">
            0
        </span>

    </a>

    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0"
         style="width:360px;max-width:90vw;">

        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <strong style="color:#4a2616;">Notifications</strong>
            <span id="adminNotificationHeaderCount" class="small text-muted">0 unread</span>
        </div>

        <div id="adminNotificationList"
             style="max-height:360px;overflow-y:auto;">
            <div class="text-center text-muted py-4">
                Loading notifications...
            </div>
        </div>

        <div class="p-2 text-center border-top">
            <a href="{{ route('admin.notifications.index') }}"
               class="small text-decoration-none"
               style="color:#4a2616;">
                View All Notifications
            </a>
        </div>

    </div>

</li>

                <li class="nav-item">
                    <a href="{{ route('admin.profile.edit') }}" class="nav-link sb-profile">
                        <span class="sb-avatar">
    {{ strtoupper(substr($adminDisplayName, 0, 1)) }}
</span>

<span class="sb-profile-name d-none d-sm-block">
    {{ $adminDisplayName }}
    <small>{{ $adminRoleName }}</small>
</span>
                    </a>
                </li>

                <li class="nav-item ms-2">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf

                        <button type="submit" class="btn btn-outline-danger sb-logout rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Logout
                        </button>
                    </form>
                </li>

            </ul>
        </div>
    </nav>

    <!-- ================= SIDEBAR ================= -->

    <aside class="app-sidebar sb-sidebar shadow" data-bs-theme="dark">

        <!-- Brand -->

        <div class="sidebar-brand">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">

        @if($adminBranch?->logo)
            <img
                src="{{ asset('storage/' . $adminBranch->logo) }}"
                alt="{{ $adminBranch->branch_name }} Logo"
                style="width:48px;height:48px;object-fit:cover;border-radius:50%;flex-shrink:0;box-shadow:0 0 0 4px rgba(255,255,255,.12);"
            >
        @else
            <span class="sb-brand-mark">
                <i class="bi bi-cake2"></i>
            </span>
        @endif

        <span>
            <span class="sb-brand-name">
                {{ $adminBranch?->branch_name ?? 'ZAPCODEX' }}
            </span>
            <span class="sb-brand-sub">Bakery &amp; Cake Shop</span>
        </span>

    </a>
</div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu"
                    data-accordion="false">

                    <!-- 1. DASHBOARD -->

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>

                        </a>
                    </li>

                    <!-- 2. SALES MANAGEMENT -->

                    <li class="nav-header">Sales management</li>

                    <!-- POS -->

                    <li class="nav-item">
                        <a href="{{ route('admin.pos.index') }}"
                           class="nav-link {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-receipt"></i>
                            <p>POS Billing</p>

                        </a>
                    </li>

                    <!-- Orders -->

                    <li class="nav-item">
                        <a href="{{ route('admin.orders.index') }}"
                           class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-cart-check"></i>
                            <p>Orders</p>

                        </a>
                    </li>

                    <!-- Custom Cake Orders -->

                    <li class="nav-item">
                        <a href="{{ url('/admin/custom-cake-orders') }}"
                           class="nav-link {{ request()->is('admin/custom-cake-orders*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-cake2"></i>
                            <p>Custom Cake Orders</p>

                        </a>
                    </li>

                    <!-- Customers -->

                    <li class="nav-item {{ request()->routeIs('admin.customers.*', 'admin.customer-ledger.*', 'admin.customer-payments.*') ? 'menu-open' : '' }}">

                        <a href="#"
                           class="nav-link {{ request()->routeIs('admin.customers.*', 'admin.customer-ledger.*', 'admin.customer-payments.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-people"></i>

                            <p>
                                Customers
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>

                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('admin.customers.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle-fill"></i>
                                    <p>Customer List</p>

                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.customer-ledger.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.customer-ledger.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle-fill"></i>
                                    <p>Customer Ledger</p>

                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.customer-payments.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.customer-payments.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle-fill"></i>
                                    <p>Customer Payments</p>

                                </a>
                            </li>

                        </ul>
                    </li>
<!-- COUPONS MANAGEMENT -->

<li class="nav-header">Marketing &amp; Promotions</li>

<li class="nav-item">
    <a href="{{ url('/admin/coupons') }}"
       class="nav-link {{ request()->is('admin/coupons*') || request()->is('admin/coupon-usages*') || request()->is('admin/coupon-reports*') ? 'active' : '' }}">

        <i class="nav-icon bi bi-ticket-perforated"></i>

        <p>Coupons </p>

    </a>
</li>


                    <!-- 3. PRODUCT MANAGEMENT -->

                    <li class="nav-header">Product management</li>

                    <li class="nav-item">
                        <a href="{{ route('admin.categories.index') }}"
                           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-tags"></i>
                            <p>Categories</p>

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.products.index') }}"
                           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Products</p>

                        </a>
                    </li>

                    <!-- 4. INVENTORY -->

                    <li class="nav-header">Inventory</li>

                    <li class="nav-item {{ request()->routeIs('admin.stock.*') ? 'menu-open' : '' }}">

                        <a href="#"
                           class="nav-link {{ request()->routeIs('admin.stock.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-boxes"></i>

                            <p>
                                Inventory / Stock
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>

                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('admin.stock.raw-materials') }}"
                                   class="nav-link {{ request()->routeIs('admin.stock.raw-materials') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle-fill"></i>
                                    <p>Raw Materials</p>

                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.stock.finished-goods') }}"
                                   class="nav-link {{ request()->routeIs('admin.stock.finished-goods') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle-fill"></i>
                                    <p>Finished Goods</p>

                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.stock.ledger') }}"
                                   class="nav-link {{ request()->routeIs('admin.stock.ledger') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle-fill"></i>
                                    <p>Stock Operations</p>

                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.stock.wastage') }}"
                                   class="nav-link {{ request()->routeIs('admin.stock.wastage*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-trash3"></i>
                                    <p>Wastage Management</p>

                                </a>
                            </li>

                        </ul>
                    </li>

                    <!-- 5. PURCHASE MANAGEMENT -->

                    <li class="nav-header">Purchase management</li>

                    <li class="nav-item">
                        <a href="{{ route('admin.suppliers.index') }}"
                           class="nav-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-truck"></i>
                            <p>Suppliers</p>

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.supplier-purchases.index') }}"
                           class="nav-link {{ request()->routeIs('admin.supplier-purchases.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-bag-plus"></i>
                            <p>Purchases</p>

                        </a>
                    </li>

                    <!-- 6. PRODUCTION & RECIPES -->

                    <li class="nav-header">Production &amp; recipes</li>

                    <li class="nav-item">
                        <a href="{{ route('admin.recipes.index') }}"
                           class="nav-link {{ request()->routeIs('admin.recipes.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-journal-richtext"></i>
                            <p>Recipe Management</p>

                        </a>
                    </li>

                    <!-- 7. STAFF & FINANCE -->

                    <li class="nav-header">Staff &amp; finance</li>

                    <li class="nav-item {{ request()->routeIs('admin.employees.*', 'admin.employee-payments.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.employees.*', 'admin.employee-payments.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p>
                                Employees
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.employees.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>All Employees</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.employee-payments.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.employee-payments.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-cash-stack"></i>
                                    <p>Employee Payments</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
    <a href="{{ route('admin.expenses.index') }}"
       class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
        <i class="nav-icon bi bi-cash-stack"></i>
        <p>Expenses</p>
    </a>
</li>

                    <!-- 8. REPORTS & INTEGRATIONS -->

                    <li class="nav-header">Reports &amp; integrations</li>

                    <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-graph-up"></i>
                            <p>
                                Sales Reports
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.reports.dashboard') }}"
                                   class="nav-link {{ request()->routeIs('admin.reports.dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Reports Dashboard</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.reports.payments') }}"
                                   class="nav-link {{ request()->routeIs('admin.reports.payments') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-credit-card"></i>
                                    <p>Payment Report</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.reports.transactions') }}"
                                   class="nav-link {{ request()->routeIs('admin.reports.transactions') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-receipt"></i>
                                    <p>Sales Transactions</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.reports.profit-loss') }}"
                                   class="nav-link {{ request()->routeIs('admin.reports.profit-loss') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-graph-up-arrow"></i>
                                    <p>Profit &amp; Loss</p>
                                </a>
                            </li>
                        </ul>
                    </li>
<!-- Duplicate Recipes menu removed -->

                    <!-- 9. SETTINGS -->

                    <li class="nav-header">Settings</li>

@if(auth('web')->check() && auth('web')->user()->hasPermission('branches.manage'))
    <li class="nav-item">
        <a href="{{ route('admin.delivery-areas.index') }}"
           class="nav-link {{ request()->routeIs('admin.delivery-areas.*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-geo-alt"></i>
            <p>Delivery Areas</p>
        </a>
    </li>
     <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'menu-open' : '' }}">

    <a href="#"
       class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">

        <i class="nav-icon bi bi-gear"></i>

        <p>
            Settings
            <i class="nav-arrow bi bi-chevron-right"></i>
        </p>

    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="{{ route('admin.settings.company-branch') }}"
               class="nav-link {{ request()->routeIs('admin.settings.company-branch') ? 'active' : '' }}">
                <i class="nav-icon bi bi-circle-fill"></i>
                <p>Company & Branch Settings</p>
            </a>
        </li>


        <li class="nav-item">
            <a href="{{ route('admin.settings.security-access') }}"
               class="nav-link {{ request()->routeIs('admin.settings.security-access') ? 'active' : '' }}">
                <i class="nav-icon bi bi-circle-fill"></i>
                <p>Security </p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.settings.backup-recovery') }}"
               class="nav-link {{ request()->routeIs('admin.settings.backup-recovery') ? 'active' : '' }}">
                <i class="nav-icon bi bi-circle-fill"></i>
                <p>Backup & Recovery</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.settings.activity-logs') }}"
               class="nav-link {{ request()->routeIs('admin.settings.activity-logs') ? 'active' : '' }}">
                <i class="nav-icon bi bi-circle-fill"></i>
                <p>Activity Log</p>
            </a>
        </li>

    </ul>

</li>

@endif

                </ul>
            </nav>
        </div>
    </aside>

    <!-- ================= MAIN CONTENT ================= -->

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="sb-page-title">
                    @yield('page-heading', 'Dashboard')
                </h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>

    </main>

    <!-- ================= FOOTER ================= -->

    <footer class="app-footer sb-footer">

        <strong>
            Copyright &copy; {{ date('Y') }} ZAPCODEX Bakery &amp; Cake Shop.
        </strong>

        All rights reserved.

    </footer>

</div>

<!-- ================= STABLE SIDEBAR SCROLL ================= -->

<script>
(function () {

    var KEY = 'zapcodex:sidebar-scroll';

    var wrapper = document.querySelector('.sb-sidebar .sidebar-wrapper');

    if (!wrapper) return;

    var ready = false;

    function scroller() {
        return wrapper.querySelector('[data-overlayscrollbars-viewport]') || wrapper;
    }

    function read() {
        try {
            var v = sessionStorage.getItem(KEY);
            return v === null ? null : parseInt(v, 10);
        } catch (e) {
            return null;
        }
    }

    function write() {
        if (!ready) return;

        try {
            sessionStorage.setItem(KEY, String(scroller().scrollTop));
        } catch (e) {}
    }

    function restore() {

        var s = scroller();

        var saved = read();

        if (saved !== null && !isNaN(saved)) {
            s.scrollTop = saved;
            return;
        }

        var active = wrapper.querySelector('.nav-link.active');

        if (active) {

            var top = active.getBoundingClientRect().top
                - s.getBoundingClientRect().top
                + s.scrollTop;

            s.scrollTop = Math.max(0, top - s.clientHeight / 2);
        }
    }

    // Restore immediately

    restore();

    // Restore after AdminLTE initialization

    window.addEventListener('load', function () {

        restore();

        setTimeout(restore, 80);

        setTimeout(restore, 250);

        setTimeout(function () {

            ready = true;

            document.body.classList.remove('sb-preload');

        }, 350);

    });

    // Save sidebar scroll position

    wrapper.addEventListener('scroll', write, true);

    wrapper.addEventListener('click', function (e) {

        if (e.target.closest('a.nav-link')) {
            write();
        }

    });

    window.addEventListener('pagehide', write);

})();
</script>

<script>
(function () {
    const dropdown = document.getElementById('adminNotificationDropdown');

    if (!dropdown) return;

    const badge = document.getElementById('adminNotificationBadge');
    const headerCount = document.getElementById('adminNotificationHeaderCount');
    const list = document.getElementById('adminNotificationList');

    const countUrl = @json(route('admin.notifications.unread-count'));
    const dropdownUrl = @json(route('admin.notifications.dropdown'));

    let knownNotificationIds = null;
    let audioContext = null;

    function unlockNotificationAudio() {
        try {
            if (!audioContext) {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;

                if (!AudioContextClass) return;

                audioContext = new AudioContextClass();
            }

            if (audioContext.state === 'suspended') {
                audioContext.resume();
            }
        } catch (error) {
            console.warn('Notification audio unavailable:', error);
        }
    }

    document.addEventListener('pointerdown', unlockNotificationAudio, { once: true });
    document.addEventListener('keydown', unlockNotificationAudio, { once: true });

    function playNotificationSound() {
        if (!audioContext || audioContext.state !== 'running') return;

        try {
            const now = audioContext.currentTime;

            function playTone(frequency, startTime) {
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();

                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(frequency, startTime);

                gain.gain.setValueAtTime(0.0001, startTime);
                gain.gain.exponentialRampToValueAtTime(0.15, startTime + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, startTime + 0.18);

                oscillator.connect(gain);
                gain.connect(audioContext.destination);

                oscillator.start(startTime);
                oscillator.stop(startTime + 0.2);
            }

            playTone(880, now);
            playTone(1175, now + 0.2);

        } catch (error) {
            console.warn('Notification sound error:', error);
        }
    }

    function showNotificationPopup(notification) {
        let container = document.getElementById('adminLiveNotificationToasts');

        if (!container) {
            container = document.createElement('div');
            container.id = 'adminLiveNotificationToasts';
            container.style.cssText = 'position:fixed;top:85px;right:24px;width:360px;max-width:calc(100vw - 32px);z-index:99999;display:flex;flex-direction:column;gap:12px;';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.style.cssText = 'display:flex;align-items:flex-start;gap:12px;background:#fffaf4;border:1px solid #e6cdb5;border-left:5px solid #4a2616;border-radius:12px;padding:16px;box-shadow:0 8px 28px rgba(0,0,0,.18);animation:zapNotificationSlide .3s ease;';

        const link = document.createElement('a');
        link.href = notification.url || @json(route('admin.notifications.index'));
        link.style.cssText = 'display:flex;gap:12px;flex:1;min-width:0;text-decoration:none;color:#4a2616;';

        const icon = document.createElement('span');
        icon.textContent = '🔔';
        icon.style.cssText = 'font-size:24px;';

        const details = document.createElement('div');
        details.style.cssText = 'flex:1;min-width:0;';

        const title = document.createElement('div');
        title.textContent = notification.title || 'New Notification';
        title.style.cssText = 'font-weight:700;font-size:14px;margin-bottom:5px;color:#4a2616;';

        const message = document.createElement('div');
        message.textContent = notification.message || 'You have received a new notification.';
        message.style.cssText = 'font-size:13px;color:#6b625c;overflow-wrap:anywhere;';

        const time = document.createElement('div');
        time.textContent = 'Just now';
        time.style.cssText = 'font-size:11px;color:#9a8170;margin-top:7px;';

        details.appendChild(title);
        details.appendChild(message);
        details.appendChild(time);

        link.appendChild(icon);
        link.appendChild(details);

        const close = document.createElement('button');
        close.type = 'button';
        close.textContent = '×';
        close.setAttribute('aria-label', 'Close notification');
        close.style.cssText = 'border:0;background:transparent;color:#806b5d;font-size:22px;cursor:pointer;padding:0 3px;line-height:1;';

        close.addEventListener('click', function () {
            toast.remove();
        });

        toast.appendChild(link);
        toast.appendChild(close);
        container.appendChild(toast);

        const timer = setTimeout(function () {
            toast.remove();
        }, 6000);

        close.addEventListener('click', function () {
            clearTimeout(timer);
        });
    }

    async function loadNotificationCount() {
        try {
            const response = await fetch(countUrl, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });

            if (!response.ok) return;

            const result = await response.json();
            const count = Number(result.count || 0);

            badge.textContent = count > 99 ? '99+' : count;
            badge.classList.toggle('d-none', count === 0);
            headerCount.textContent = count + ' unread';

        } catch (error) {
            console.error('Notification count error:', error);
        }
    }

    async function loadNotifications() {
        try {
            const response = await fetch(dropdownUrl, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Unable to load notifications.');
            }

            const result = await response.json();
            const notifications = result.notifications || [];

            const currentIds = notifications.map(function (notification) {
                return String(notification.id);
            });

            if (knownNotificationIds === null) {
                knownNotificationIds = new Set(currentIds);
            } else {
                const newNotifications = notifications.filter(function (notification) {
                    return !knownNotificationIds.has(String(notification.id));
                });

                if (newNotifications.length > 0) {
                    playNotificationSound();

                    newNotifications.forEach(function (notification) {
                        showNotificationPopup(notification);
                    });
                }

                currentIds.forEach(function (id) {
                    knownNotificationIds.add(id);
                });
            }

            list.innerHTML = '';

            if (notifications.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'text-center text-muted py-4';
                empty.textContent = 'No notifications yet.';
                list.appendChild(empty);
                return;
            }

            notifications.forEach(function (notification) {
                const item = document.createElement('a');
                item.href = notification.url || @json(route('admin.notifications.index'));
                item.className = 'dropdown-item text-wrap py-3 border-bottom';

                if (!notification.read_at) {
                    item.style.background = '#f9efe3';
                }

                const title = document.createElement('div');
                title.className = 'fw-bold mb-1';
                title.style.color = '#4a2616';
                title.textContent = notification.title;

                const message = document.createElement('div');
                message.className = 'small text-muted';
                message.textContent = notification.message;

                const date = document.createElement('div');
                date.className = 'small text-secondary mt-1';
                date.textContent = notification.created_at;

                item.appendChild(title);
                item.appendChild(message);
                item.appendChild(date);
                list.appendChild(item);
            });

        } catch (error) {
            const failed = document.createElement('div');
            failed.className = 'text-center text-danger py-4';
            failed.textContent = 'Could not load notifications.';
            list.appendChild(failed);
            console.error(error);
        }
    }

    dropdown.addEventListener('show.bs.dropdown', function () {
        loadNotifications();
        loadNotificationCount();
    });

    loadNotificationCount();
    loadNotifications();

    setInterval(function () {
        loadNotificationCount();
        loadNotifications();
    }, 20000);

})();
</script>
@stack('scripts')

<style id="zapNotificationPopupStyles">
@keyframes zapNotificationSlide {
    from { opacity: 0; transform: translateX(30px); }
    to { opacity: 1; transform: translateX(0); }
}
</style>
</body>
</html>









