@extends('layouts.super-admin.app')

@section('title', 'Branch Dashboard')
@section('page-heading', 'Branch Dashboard')

@section('content')

<style>
.bd{color:#301c0d;font-family:'DM Sans',sans-serif}
.bd-hero{background:linear-gradient(120deg,#3D2115,#805139);color:white;padding:24px;border-radius:15px;margin-bottom:18px}
.bd-hero h2{font:27px 'DM Serif Display',serif;margin:0 0 5px}
.bd-hero p{color:#ead8c9;margin:0;font-size:13px}
.bd-card,.bd-panel{background:#fff;border:1px solid #eadfd3;border-radius:14px;padding:18px;height:100%}
.bd-label{font-size:11px;color:#958477;font-weight:700;text-transform:uppercase}
.bd-value{font-size:25px;font-weight:800;margin-top:8px}
.bd-note{font-size:11px;color:#958477}
.bd-panel h5{font-size:15px;font-weight:800;margin-bottom:18px}
.bd-bar-bg{height:8px;background:#f2eae2;border-radius:20px;overflow:hidden}
.bd-bar{height:100%;background:linear-gradient(90deg,#6b3a24,#c58b62);border-radius:20px}
.bd-activity{padding:12px 0;border-bottom:1px solid #f3ece5;font-size:12px}
.bd-activity:last-child{border:0}
.bd-muted{font-size:11px;color:#958477}
.bd-status{font-size:10px;padding:4px 8px;border-radius:20px;font-weight:800}
.bd-active{background:#e5f5e9;color:#28733d}
.bd-inactive{background:#fce9e5;color:#a53d2c}
.bd-empty{text-align:center;padding:20px;color:#958477;font-size:12px}
@media(max-width:767px){.bd-value{font-size:21px}.bd-hero h2{font-size:23px}}
</style>

<div class="bd">

    <div class="bd-hero">
        <h2>Branch Overview</h2>
        <p>Monitor branches, revenue and business performance.</p>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="bd-card">
                <div class="bd-label">Total Branches</div>
                <div class="bd-value">{{ number_format($totalBranches) }}</div>
                <div class="bd-note">Registered branches</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="bd-card">
                <div class="bd-label">Active Branches</div>
                <div class="bd-value">{{ number_format($activeBranches) }}</div>
                <div class="bd-note">Operational branches</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="bd-card">
                <div class="bd-label">Inactive Branches</div>
                <div class="bd-value">{{ number_format($inactiveBranches) }}</div>
                <div class="bd-note">Inactive branches</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="bd-card">
                <div class="bd-label">Today's Sales</div>
                <div class="bd-value">₹{{ number_format((float)$todaySales, 2) }}</div>
                <div class="bd-note">Paid payments today</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-4">
            <div class="bd-panel d-flex flex-column justify-content-center">
                <div class="bd-label">This Month's Sales</div>
                <div class="bd-value">₹{{ number_format((float)$monthlySales, 2) }}</div>
                <div class="bd-note">Total paid revenue this month</div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="bd-panel">
                <h5>Last 7 Days Sales</h5>
                @php $maxDaily = max(1, (float)max($salesData ?: [0])); @endphp
                <div class="d-flex align-items-end gap-3" style="height:110px">
                    @foreach($salesData as $i => $amount)
                        <div class="flex-fill text-center">
                            <div class="bd-muted">{{ number_format($amount, 0) }}</div>
                            <div style="height:65px;display:flex;align-items:end">
                                <div class="bd-bar" style="width:100%;height:{{ max(4,($amount/$maxDaily)*100) }}%"></div>
                            </div>
                            <div class="bd-muted mt-2">{{ $salesLabels[$i] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="bd-panel">
                <h5>Branch Sales Performance</h5>
                @php $maxBranch = max(1,(float)$branchSales->max('total_sales')); @endphp

                @forelse($branchSales as $branch)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <strong style="font-size:13px">{{ $branch->branch_name }}</strong>
                                <div class="mt-1">
                                    <span class="bd-status {{ $branch->is_active ? 'bd-active' : 'bd-inactive' }}">
                                        {{ $branch->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                    </span>
                                </div>
                            </div>
                            <strong style="font-size:13px">₹{{ number_format((float)$branch->total_sales,2) }}</strong>
                        </div>
                        <div class="bd-bar-bg">
                            <div class="bd-bar" style="width:{{ ((float)$branch->total_sales/$maxBranch)*100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="bd-empty">No branches available.</div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="bd-panel">
                <h5>Recent Activities</h5>
                @forelse($recentActivities as $activity)
                    <div class="bd-activity">
                        <strong>{{ $activity->description ?: $activity->action }}</strong>
                        <div class="bd-muted mt-1">
                            {{ $activity->branch?->branch_name ?? 'Company-wide' }}
                            · {{ $activity->user?->name ?? 'System' }}
                        </div>
                        <div class="bd-muted mt-1">
                            {{ $activity->created_at?->format('d M Y, h:i A') }}
                        </div>
                    </div>
                @empty
                    <div class="bd-empty">No recent activities found.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
