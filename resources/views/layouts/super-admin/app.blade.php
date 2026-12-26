
@php
    $adminUser = auth()->user();
    $adminDisplayName = $adminUser?->name ?: 'Super Admin';

    $branchRoutes = [
        'dashboard' => 'super-admin.branches.dashboard',
        'index' => 'super-admin.branches.index',
        'create' => 'super-admin.branches.create',
        'performance' => 'super-admin.branches.performance',
    ];

    $branchMenuActive = request()->routeIs('super-admin.branches.*');
$websiteMenuActive = request()->routeIs('super-admin.website-profile.*');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @includeIf('admin.partials.favicon')

    <title>@yield('title', 'Super Admin Dashboard') | ZAPCODEX Bakery</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sb-cream:#FBF6F0;
            --sb-rose:#EADFD3;
            --sb-paper:#FFFCF8;
            --sb-paper-2:#F4EDE5;
            --sb-brown:#391C14;
            --sb-brown-2:#301C0D;
            --sb-choc:#6B3A24;
            --sb-mid:#7A472C;
            --sb-caramel:#DFAE82;
            --sb-light:#F1E2D3;
            --sb-line:#D9C8B7;
            --sb-text:#301C0D;
            --sb-muted:#75604F;
            --sb-radius:18px;
            --sb-btn:#9B2F4F;
            --sb-btn-dark:#7E213D;
        }

        body.sb-body {
            font-family:'DM Sans',system-ui,sans-serif;
            color:var(--sb-text);
            background:var(--sb-rose)!important;
        }

        body.sb-body h1,
        body.sb-body h2,
        body.sb-body h3,
        body.sb-body h4,
        body.sb-body h5 {
            font-family:'DM Serif Display',Georgia,serif;
            font-weight:400;
        }

        body.sb-preload .sb-sidebar *,
        body.sb-preload .sb-sidebar *::before,
        body.sb-preload .sb-sidebar *::after {
            transition:none!important;
            animation:none!important;
        }

        /* Sidebar */
        .app-sidebar.sb-sidebar {
            background:linear-gradient(180deg,var(--sb-brown) 0%,var(--sb-brown-2) 100%)!important;
            border-right:0;
            box-shadow:6px 0 30px rgba(48,28,13,.28)!important;
        }

        .sb-sidebar .sidebar-brand {
            height:auto;
            padding:22px 20px 18px;
            border-bottom:1px dashed rgba(223,174,130,.4)!important;
        }

        .sb-sidebar .brand-link {
            display:flex;
            align-items:center;
            gap:14px;
            padding:0;
            text-decoration:none;
        }

        .sb-brand-mark {
            display:grid;
            place-items:center;
            flex-shrink:0;
            width:48px;
            height:48px;
            border-radius:50%;
            font-size:1.4rem;
            color:var(--sb-brown);
            background:var(--sb-caramel);
            box-shadow:0 0 0 4px rgba(223,174,130,.2);
        }

        .sb-brand-name {
            display:block;
            font-family:'DM Serif Display',Georgia,serif;
            font-size:1.55rem;
            line-height:1;
            color:#FFF8EF;
            letter-spacing:.5px;
        }

        .sb-brand-sub {
            display:block;
            margin-top:4px;
            font-family:'DM Serif Display',Georgia,serif;
            font-style:italic;
            font-size:.95rem;
            color:var(--sb-caramel);
        }

        .sb-sidebar .sidebar-wrapper {
            padding:6px 12px 28px;
            scrollbar-width:thin;
            scrollbar-color:var(--sb-mid) transparent;
        }

        .sb-sidebar .nav-header {
            display:flex;
            align-items:center;
            gap:10px;
            padding:20px 12px 8px;
            text-transform:none;
            font-family:'DM Serif Display',Georgia,serif;
            font-style:italic;
            font-size:1.02rem;
            color:var(--sb-caramel)!important;
        }

        .sb-sidebar .nav-header::after {
            content:"";
            flex:1;
            height:1px;
            background:linear-gradient(90deg,rgba(223,174,130,.5),transparent);
        }

        .sb-sidebar .sidebar-menu .nav-link {
            position:relative;
            display:flex;
            align-items:center;
            margin-bottom:3px;
            padding:10px 14px;
            border-radius:var(--sb-radius);
            font-size:.94rem;
            color:var(--sb-light)!important;
            transition:background .2s ease,color .2s ease,transform .2s ease;
        }

        .sb-sidebar .sidebar-menu .nav-link p {
            margin:0;
            flex:1;
        }

        .sb-sidebar .sidebar-menu .nav-icon {
            width:1.6rem;
            font-size:1.05rem;
            color:var(--sb-caramel);
            transition:color .2s ease;
        }

        .sb-sidebar .sidebar-menu .nav-link:hover {
            background:var(--sb-mid)!important;
            color:#FFF8EF!important;
            transform:translateX(3px);
        }

        .sb-sidebar .sidebar-menu .nav-link:hover .nav-icon {
            color:#FFF8EF;
        }

        .sb-sidebar .sidebar-menu .nav-link.active {
            background:var(--sb-cream)!important;
            color:var(--sb-choc)!important;
            font-weight:700;
            box-shadow:0 8px 18px rgba(0,0,0,.25);
            transform:none;
        }

        .sb-sidebar .sidebar-menu .nav-link.active .nav-icon {
            color:var(--sb-choc);
        }

        .sb-sidebar .sidebar-menu .nav-link.active::before {
            content:"";
            position:absolute;
            left:-12px;
            top:20%;
            bottom:20%;
            width:4px;
            border-radius:0 4px 4px 0;
            background:var(--sb-caramel);
        }

        /* Branch Management dropdown */
        .sb-sidebar .branch-parent {
            cursor:pointer;
        }

        .sb-sidebar .branch-parent .branch-arrow {
            margin-left:auto;
            font-size:.75rem;
            transition:transform .2s ease;
        }

        .sb-sidebar .branch-parent[aria-expanded="true"] .branch-arrow {
            transform:rotate(90deg);
        }

        .sb-sidebar .nav-treeview {
            padding-left:12px;
            margin:3px 0 8px;
        }

        .sb-sidebar .nav-treeview .nav-link {
            padding:9px 12px;
            margin-bottom:3px;
            font-size:.87rem;
            border-radius:12px;
            color:#EADFD3!important;
        }

        .sb-sidebar .nav-treeview .nav-icon {
            font-size:.85rem;
            width:1.5rem;
        }

        .sb-sidebar .nav-treeview .nav-link.active {
            background:rgba(223,174,130,.2)!important;
            color:#FFF8EF!important;
            box-shadow:none;
        }

        .sb-sidebar .nav-treeview .nav-link.active .nav-icon {
            color:var(--sb-caramel);
        }

        .sb-sidebar .nav-treeview .nav-link.active::before {
            display:none;
        }

        /* Navbar */
        .app-header.sb-header {
            background:rgba(251,246,240,.92)!important;
            backdrop-filter:blur(12px);
            -webkit-backdrop-filter:blur(12px);
            border-bottom:1px solid var(--sb-line);
            box-shadow:0 4px 22px rgba(107,58,36,.08);
        }

        .sb-header .nav-link {
            color:var(--sb-choc);
            transition:color .2s ease;
        }

        .sb-header .nav-link:hover {
            color:var(--sb-brown);
        }

        .sb-header .sb-panel-title {
            margin-left:4px;
            padding-left:14px;
            line-height:1.1;
            font-size:1.35rem;
            color:var(--sb-text);
            font-family:'DM Serif Display',Georgia,serif;
            border-left:3px solid var(--sb-caramel);
        }

        .sb-icon-btn {
            position:relative;
            display:grid!important;
            place-items:center;
            width:42px;
            height:42px;
            padding:0!important;
            border-radius:50%;
            border:1px solid var(--sb-line);
            background:var(--sb-paper);
            font-size:1.05rem;
            transition:all .2s ease;
        }

        .sb-icon-btn:hover {
            background:var(--sb-btn);
            border-color:var(--sb-btn);
            color:#fff!important;
            transform:translateY(-1px);
        }

        .sb-profile {
            display:flex!important;
            align-items:center;
            gap:10px;
            margin-left:6px;
            padding:5px 16px 5px 6px!important;
            border:1px solid var(--sb-line);
            border-radius:999px;
            background:var(--sb-paper);
            transition:border-color .2s ease,box-shadow .2s ease;
        }

        .sb-profile:hover {
            border-color:var(--sb-choc);
            box-shadow:0 4px 14px rgba(107,58,36,.12);
        }

        .sb-avatar {
            display:grid;
            place-items:center;
            width:34px;
            height:34px;
            border-radius:50%;
            background:var(--sb-brown);
            color:var(--sb-caramel);
            font-family:'DM Serif Display',Georgia,serif;
            font-size:1.1rem;
        }

        .sb-profile-name {
            font-weight:700;
            font-size:.92rem;
            line-height:1.1;
        }

        .sb-profile-name small {
            display:block;
            color:var(--sb-muted);
            font-size:.72rem;
            font-weight:400;
        }

        /* Buttons */
        .sb-logout,
        .app-content .btn-primary {
            border:1px solid var(--sb-btn-dark);
            color:#fff;
            font-weight:600;
            letter-spacing:.2px;
            background:linear-gradient(180deg,var(--sb-btn),#8C2846);
            box-shadow:inset 0 1px 0 rgba(255,255,255,.18),0 4px 12px rgba(155,47,79,.28);
            transition:background .2s ease,box-shadow .2s ease,transform .2s ease;
        }

        .sb-logout {
            padding-top:9px;
            padding-bottom:9px;
        }

        .sb-logout:hover,
        .sb-logout:focus-visible,
        .app-content .btn-primary:hover,
        .app-content .btn-primary:focus-visible {
            color:#fff;
            border-color:var(--sb-btn-dark);
            background:var(--sb-btn-dark);
            box-shadow:0 7px 18px rgba(155,47,79,.36);
            transform:translateY(-1px);
        }

        .sb-logout:active,
        .app-content .btn-primary:active {
            color:#fff!important;
            background:#66192F!important;
            border-color:#66192F!important;
            box-shadow:none;
            transform:translateY(0);
        }

        /* Main content */
        .app-main {
            background:transparent;
        }

        .app-content-header {
            padding:26px 0 8px;
        }

        .sb-page-title {
            position:relative;
            display:inline-block;
            margin:0;
            padding-bottom:14px;
            font-size:2.4rem;
            color:var(--sb-text);
        }

        .sb-page-title::after {
            content:"";
            position:absolute;
            left:0;
            bottom:0;
            width:56px;
            height:8px;
            background:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='56' height='8' viewBox='0 0 56 8'><path d='M1 4 Q7 0 14 4 T28 4 T42 4 T55 4' fill='none' stroke='%236B3A24' stroke-width='1.8' stroke-linecap='round'/></svg>") no-repeat;
        }

        .app-content .card {
            border:1px solid var(--sb-line);
            border-radius:22px;
            box-shadow:0 6px 22px rgba(107,58,36,.06);
            background:linear-gradient(160deg,var(--sb-paper),var(--sb-paper-2));
        }

        .app-content .card-header {
            background:transparent;
            border-bottom:1px dashed var(--sb-line);
            font-family:'DM Serif Display',Georgia,serif;
            font-size:1.2rem;
        }

        .app-content .table thead th {
            background:var(--sb-rose);
            color:var(--sb-text);
            font-weight:700;
            font-size:.85rem;
            border-bottom:0;
        }

        .app-content .btn-primary {
            border-radius:12px;
        }

        /* Footer */
        .app-footer.sb-footer {
            position:relative;
            padding:34px 24px 18px;
            border-top:0;
            font-size:.9rem;
            color:var(--sb-light);
            background:linear-gradient(135deg,var(--sb-brown-2),var(--sb-brown))!important;
            clip-path:polygon(0 18%,5% 6%,11% 20%,18% 4%,26% 18%,34% 2%,42% 16%,50% 5%,58% 20%,66% 4%,74% 18%,82% 3%,90% 17%,96% 6%,100% 16%,100% 100%,0 100%);
        }

        .sb-footer strong {
            color:var(--sb-caramel);
            font-weight:600;
        }

        @media(max-width:575.98px) {
            .sb-page-title {
                font-size:1.9rem;
            }

            .sb-profile {
                padding-right:6px!important;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            .sb-sidebar .sidebar-menu .nav-link,
            .sb-icon-btn,
            .sb-logout,
            .app-content .btn-primary {
                transition:none;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary sb-body sb-preload">

<div class="app-wrapper">

    <!-- Navbar -->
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
                    <span class="nav-link sb-panel-title">Super Admin Panel</span>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a href="#" class="nav-link sb-icon-btn" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link sb-profile">
                        <span class="sb-avatar">
                            {{ strtoupper(mb_substr($adminDisplayName, 0, 1)) }}
                        </span>

                        <span class="sb-profile-name d-none d-sm-block">
                            {{ $adminDisplayName }}
                            <small>Super Admin</small>
                        </span>
                    </a>
                </li>

                @if(\Illuminate\Support\Facades\Route::has('super-admin.logout'))
                    <li class="nav-item ms-2">
                        <form method="POST" action="{{ route('super-admin.logout') }}">
                            @csrf
                            <button type="submit" class="btn sb-logout rounded-pill px-3">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @endif

            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar sb-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="{{ route('super-admin.dashboard') }}" class="brand-link">

                <span class="sb-brand-mark">
                    <i class="bi bi-cake2"></i>
                </span>

                <span>
                    <span class="sb-brand-name">ZAPCODEX</span>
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

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="{{ route('super-admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>

                        </a>
                    </li>

                    <li class="nav-header">Management</li>

                    <!-- Branch Management -->
                    <li class="nav-item {{ $branchMenuActive ? 'menu-open' : '' }}">

                        <a href="#"
                           class="nav-link branch-parent {{ $branchMenuActive ? 'active' : '' }}"
                           data-lte-toggle="treeview"
                           aria-expanded="{{ $branchMenuActive ? 'true' : 'false' }}">

                            <i class="nav-icon bi bi-shop"></i>
                            <p>Branch Management</p>
                            <i class="bi bi-chevron-right branch-arrow"></i>

                        </a>

                        <ul class="nav nav-treeview">

                            <!-- 1. Branch Dashboard -->
                            <li class="nav-item">
                                <a href="{{ \Illuminate\Support\Facades\Route::has($branchRoutes['dashboard']) ? route($branchRoutes['dashboard']) : '#' }}"
                                   class="nav-link {{ request()->routeIs($branchRoutes['dashboard']) ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Branch Dashboard</p>

                                </a>
                            </li>

                            <!-- 2. Branch List -->
                            <li class="nav-item">
                                <a href="{{ \Illuminate\Support\Facades\Route::has($branchRoutes['index']) ? route($branchRoutes['index']) : '#' }}"
                                   class="nav-link {{ request()->routeIs($branchRoutes['index']) ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-list-ul"></i>
                                    <p>Branch List</p>

                                </a>
                            </li>
                          <!-- 3. Branch Performance -->
                            <li class="nav-item">
                                <a href="{{ \Illuminate\Support\Facades\Route::has($branchRoutes['performance']) ? route($branchRoutes['performance']) : '#' }}"
                                   class="nav-link {{ request()->routeIs($branchRoutes['performance']) ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-graph-up-arrow"></i>
                                    <p>Branch Performance</p>

                                </a>
                            </li>

                        </ul>
                    </li>

                    <!-- User Management -->
                    <li class="nav-item">
                        <a href="{{ route('super-admin.users.index') }}"
                           class="nav-link {{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>User Management</p>
                        </a>
                    </li>

                    <!-- Website Management -->
                    <li class="nav-item {{ $websiteMenuActive ? 'menu-open' : '' }}">

                        <a href="#"
                           class="nav-link branch-parent {{ $websiteMenuActive ? 'active' : '' }}"
                           data-lte-toggle="treeview"
                           aria-expanded="{{ $websiteMenuActive ? 'true' : 'false' }}">

                            <i class="nav-icon bi bi-globe"></i>
                            <p>Website Management</p>
                            <i class="bi bi-chevron-right branch-arrow"></i>

                        </a>

                        <ul class="nav nav-treeview">

                            <!-- Website Profile -->
                            <li class="nav-item">
                                <a href="{{ route('super-admin.website-profile.index') }}"
   class="nav-link {{ request()->routeIs('super-admin.website-profile.*') ? 'active' : '' }}">
    <i class="nav-icon bi bi-person-vcard"></i>
    <p>Website Profile</p>
</a>
                            </li>

                            <!-- Website Users -->
                            <li class="nav-item">
                                <a href="{{ route('super-admin.website-users.index') }}"
                                   class="nav-link {{ request()->routeIs('super-admin.website-users.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Website Users</p>
                                </a>
                            </li>

                            <!-- Website Orders -->
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon bi bi-cart3"></i>
                                    <p>Website Orders</p>
                                </a>
                            </li>

                            <!-- Website Revenue -->
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon bi bi-currency-rupee"></i>
                                    <p>Website Revenue</p>
                                </a>
                            </li>

                        </ul>
                    </li>
                    <!-- Product Management -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Product Management</p>
                        </a>
                    </li>

                    <!-- Reports -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-graph-up"></i>
                            <p>Reports</p>
                        </a>
                    </li>

                    <li class="nav-header">System</li>

                    <!-- Settings -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-gear"></i>
                            <p>Settings</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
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

    <!-- Footer -->
    <footer class="app-footer sb-footer">
        <strong>
            Copyright &copy; {{ date('Y') }} ZAPCODEX Bakery &amp; Cake Shop.
        </strong>
        All rights reserved.
    </footer>

</div>

<script>
window.addEventListener('load', function () {
    setTimeout(function () {
        document.body.classList.remove('sb-preload');
    }, 350);
});
</script>

@stack('scripts')

</body>
</html>
