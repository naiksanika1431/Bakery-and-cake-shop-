@extends('layouts.super-admin.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;600;700;800&display=swap');

.bk{--ink:#301c0d;--berry:#6B3A24;--rose:#EADFD3;--line:#D9C8B7;--muted:#85705F;
    font-family:'DM Sans',sans-serif;color:var(--ink);background:#EADFD3;padding:20px;border-radius:26px}
.bk h2,.bk h3,.bk .num{font-family:'DM Serif Display',Georgia,serif}
.bk h2,.bk .num{font-weight:400!important}
.bk a{text-decoration:none}
.bk a:focus-visible{outline:3px solid var(--berry);outline-offset:2px}

/* ================= HERO (poster style) ================= */
.bk-hero{position:relative;overflow:hidden;min-height:310px;margin-bottom:20px;border-radius:24px;
    background:#FBF6F0;box-shadow:0 14px 32px -14px rgba(48,28,13,.35);isolation:isolate}
.bk-waves{position:absolute;inset:0;width:100%;height:100%;z-index:0;pointer-events:none}
.bk-hero-text{position:relative;z-index:2;width:48%;padding:22px 0 28px 36px;color:#FFF8EF}
.bk-brand{font-weight:600;font-size:.9rem;color:#DFAE82;margin-bottom:14px}
.bk-hero h2{margin:0;font-size:clamp(2.1rem,4.4vw,3.8rem);line-height:.98;color:#FFF8EF;overflow-wrap:anywhere}
.bk-hero h2 span{display:block}
.bk-tag{margin:16px 0 8px;font-size:clamp(1.2rem,2.1vw,1.75rem);font-weight:600;line-height:1.15}
.bk-sub{margin:0;font-size:.92rem;color:#F1E2D3}

.bk-hero-media{position:absolute;z-index:1;right:6%;bottom:18px;width:40%;max-width:290px;height:276px}
.bk-hero-media img{position:absolute;z-index:2;left:50%;bottom:28px;height:232px;max-width:88%;object-fit:contain;
    transform:translateX(-50%);filter:drop-shadow(0 12px 10px rgba(48,28,13,.28))}
.bk-plate{position:absolute;left:0;right:0;bottom:0;height:52px;border-radius:50%;
    background:#EFE7DD;box-shadow:0 14px 0 #DDD0C2,0 24px 22px rgba(48,28,13,.2)}
.bk-doodle{position:absolute;inset:0;width:100%;height:100%;z-index:1}

@media(max-width:767px){
    .bk{padding:12px}
    .bk-hero{display:flex;flex-direction:column;border-radius:20px;background:#391C14}
    .bk-waves{display:none}
    .bk-hero-text{width:100%;padding:20px 22px}
    .bk-hero-media{position:relative;right:auto;bottom:auto;width:100%;max-width:none;height:250px;
        background:#FBF6F0;border-radius:50% 50% 0 0 / 40px 40px 0 0}
    .bk-hero-media img{height:200px;bottom:30px}
    .bk-plate{left:12%;right:12%;bottom:28px;height:46px}
}

/* ================= STATS & CARDS ================= */
.bk-stat{display:block;position:relative;overflow:hidden;height:100%;padding:22px;border-radius:22px;
    color:var(--ink);background:linear-gradient(160deg,#FFFCF8,#F4EDE5);border:1px solid var(--line);transition:border-color .2s}
.bk-stat:hover{color:var(--ink);border-color:var(--berry)}
.bk-stat .big{position:absolute;right:16px;top:14px;font-size:2rem;color:var(--berry)}
.bk-stat .num{font-size:2.6rem;line-height:1.1}
.bk-stat .lbl{font-weight:800;margin-bottom:14px}
.bk-stat small{font-weight:700;color:var(--berry)}

.bk-card{height:100%;background:linear-gradient(160deg,#FFFCF8,#F4EDE5);border:1px solid var(--line);border-radius:22px;padding:22px;
    box-shadow:0 6px 22px rgba(107,58,36,.06)}
.bk-card h3{font-size:1.2rem;margin:0 0 16px}
.bk-empty{text-align:center;color:var(--muted);padding:34px 12px}
.bk-empty i{display:block;font-size:2.6rem;color:var(--berry);margin-bottom:10px}

.bk-actions{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.bk-actions a{text-align:center;padding:20px 8px;border-radius:18px;background:var(--rose);color:var(--ink);font-weight:800;font-size:.9rem}
.bk-actions i{display:block;font-size:1.7rem;color:var(--berry);margin-bottom:6px}
.bk-actions a:hover{background:var(--berry);color:#fff}
.bk-actions a:hover i{color:#fff}

.bk-row{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px dashed var(--line)}
.bk-table th{background:var(--rose);color:var(--ink);border:0;padding:13px 16px;white-space:nowrap}
.bk-table td{padding:14px 16px}

@media(prefers-reduced-motion:reduce){.bk-stat{transition:none}}
</style>

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

<div class="bk">

    <div class="bk-hero">
        <svg class="bk-waves" viewBox="0 0 1000 420" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#391C14" d="M0 0H600C630 110 560 220 480 250S420 400 290 405S120 375 0 390Z"/>
            <path fill="#DFAE82" d="M760 0H1000V170C930 165 900 100 850 80S775 60 760 0Z"/>
            <path fill="#DFAE82" d="M0 375C90 370 140 405 240 408S350 410 390 420H0Z"/>
            <path fill="#7A472C" d="M0 402C70 390 120 415 210 412S390 395 450 420H0Z"/>
        </svg>

        <div class="bk-hero-text">
            <div class="bk-brand"></div>
            <h2>
                <span>{{ $greeting }},</span>
                <span>{{ auth()->user()->name ?? 'Super Admin' }}</span>
            </h2>
            <p class="bk-tag">Freshly baked happiness</p>
            <p class="bk-sub">{{ now()->format('l, d F Y') }}<br> </p>
        </div>

        <div class="bk-hero-media">
            <svg class="bk-doodle" viewBox="0 0 360 370" fill="none" stroke="#4A2A1C" stroke-width="1.2" aria-hidden="true">
                <path d="M90 225C20 200-5 300 90 320M90 240C40 225 25 290 90 305M90 255C62 248 52 280 90 290"/>
                <path d="M255 85C350 60 370 190 285 265M258 100C330 85 345 180 280 240M262 115C310 108 320 170 275 215"/>
                <path d="M270 55l6-18M283 62l14-13"/>
            </svg>
            <span class="bk-plate" aria-hidden="true"></span>
            <img src="{{ asset('storage/images/hero-cupcake.png') }}" alt="Chocolate cupcake with ganache drip">
        </div>
    </div>

    <div class="row g-3 mb-3">
        @foreach ([
            ['Total Branches', $totalBranches ?? 0, 'bi-shop', 'Manage branches'],
            ['Total Users', $totalUsers ?? 0, 'bi-people', 'Manage users'],
            ['Cakes & Products', $totalProducts ?? 0, 'bi-cake2', 'Manage products'],
            ['Total Orders', $totalOrders ?? 0, 'bi-bag-check', 'View orders'],
        ] as [$label, $value, $icon, $link])
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="#" class="bk-stat">
                    <i class="bi {{ $icon }} big"></i>
                    <div class="num">{{ number_format($value) }}</div>
                    <div class="lbl">{{ $label }}</div>
                    <small>{{ $link }} <i class="bi bi-arrow-right"></i></small>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="bk-card">
                <h3>Sales Overview</h3>
                @if (!empty($salesData))
                    <div style="position:relative;height:280px"><canvas id="salesChart"></canvas></div>
                @else
                    <div class="bk-empty"><i class="bi bi-graph-up-arrow"></i>Your sales chart will appear here once orders come in.</div>
                @endif
            </div>
        </div>
        <div class="col-lg-4">
            <div class="bk-card">
                <h3>Quick Actions</h3>
                <div class="bk-actions">
                    <a href="#"><i class="bi bi-shop"></i>Add branch</a>
                    <a href="#"><i class="bi bi-person-plus"></i>Add user</a>
                    <a href="#"><i class="bi bi-cake2"></i>Add product</a>
                    <a href="#"><i class="bi bi-bar-chart"></i>Reports</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="bk-card">
                <h3>Best-selling cakes</h3>
                @forelse ($topProducts ?? [] as $product)
                    <div class="bk-row"><strong>{{ $product->name }}</strong><span>{{ $product->sold }} sold</span></div>
                @empty
                    <div class="bk-empty"><i class="bi bi-award"></i>Your top cakes will show here after the first sales.</div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="bk-card">
                <h3>Upcoming cake deliveries</h3>
                @forelse ($upcomingDeliveries ?? [] as $delivery)
                    <div class="bk-row"><strong>{{ $delivery->customer->name ?? '-' }}</strong><span>{{ \Carbon\Carbon::parse($delivery->delivery_date)->format('d M, h:i A') }}</span></div>
                @empty
                    <div class="bk-empty"><i class="bi bi-truck"></i>No deliveries scheduled.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bk-card">
        <h3>Recent Orders</h3>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bk-table">
                <thead>
                    <tr><th>Order ID</th><th>Customer</th><th>Branch</th><th>Order Date</th><th>Amount</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders ?? [] as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->customer->name ?? '-' }}</td>
                            <td>{{ $order->branch->name ?? '-' }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>₹{{ number_format($order->amount, 2) }}</td>
                            <td>
                                <span class="badge rounded-pill {{ ['delivered' => 'text-bg-success', 'cancelled' => 'text-bg-danger', 'pending' => 'text-bg-warning'][$order->status] ?? 'text-bg-secondary' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="bk-empty"><i class="bi bi-inbox"></i>No orders yet. New orders will show up here.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@if (!empty($salesData))
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: @json($salesLabels ?? []),
        datasets: [{
            label: 'Sales (₹)',
            data: @json($salesData),
            borderColor: '#6B3A24',
            backgroundColor: 'rgba(107,58,36,.12)',
            fill: true,
            tension: .4
        }]
    },
    options: { maintainAspectRatio: false, plugins: { legend: { display: false } } }
});
</script>
@endif

@endsection