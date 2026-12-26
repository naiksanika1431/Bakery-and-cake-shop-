@extends('layouts.super-admin.app')

@section('title', 'Branch Performance')
@section('page-heading', 'Branch Performance')

@section('content')

<style>
.bp {
    color: #301c0d;
    font-family: 'DM Sans', sans-serif;
}

.bp-hero {
    background: linear-gradient(120deg, #30180f, #805139);
    color: #fff;
    padding: 27px;
    border-radius: 17px;
    margin-bottom: 22px;
    position: relative;
    overflow: hidden;
}

.bp-hero h2 {
    font: 29px 'DM Serif Display', serif;
    margin-bottom: 7px;
}

.bp-hero p {
    color: #ead8c9;
    margin: 0;
    font-size: 13px;
}

.bp-hero-icon {
    position: absolute;
    right: 30px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 75px;
    color: rgba(255,255,255,.12);
}

.bp-filter,
.bp-card,
.bp-panel {
    background: #fff;
    border: 1px solid #eadfd3;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(48,28,13,.035);
}

.bp-filter {
    padding: 19px;
    margin-bottom: 21px;
}

.bp-filter label {
    font-size: 11px;
    font-weight: 800;
    color: #806b5b;
    margin-bottom: 7px;
}

.bp-filter .form-control,
.bp-filter .form-select {
    border: 1px solid #e7d9cb;
    border-radius: 9px;
    font-size: 13px;
    min-height: 40px;
}

.bp-btn {
    background: #6b3a24;
    color: #fff;
    border: 0;
    border-radius: 9px;
    padding: 10px 17px;
    font-size: 12px;
    font-weight: 800;
}

.bp-btn:hover {
    background: #301c0d;
    color: #fff;
}

.bp-card {
    padding: 19px;
    height: 100%;
    transition: .2s ease;
}

.bp-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(48,28,13,.09);
}

.bp-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.bp-label {
    font-size: 10px;
    font-weight: 800;
    color: #958477;
    text-transform: uppercase;
    letter-spacing: .7px;
}

.bp-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    background: #f5ece4;
    color: #6b3a24;
}

.bp-value {
    font-size: 25px;
    font-weight: 800;
    color: #301c0d;
    margin-top: 13px;
    overflow-wrap: anywhere;
}

.bp-note {
    font-size: 11px;
    color: #958477;
    margin-top: 5px;
}

.bp-panel {
    padding: 21px;
    height: 100%;
}

.bp-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 10px;
}

.bp-panel-heading h5 {
    font-size: 15px;
    font-weight: 800;
    margin: 0;
    color: #301c0d;
}

.bp-tag {
    display: inline-block;
    padding: 6px 10px;
    background: #f5ece4;
    border-radius: 20px;
    color: #76533f;
    font-size: 10px;
    font-weight: 800;
}

.bp-chart-area {
    position: relative;
    width: 100%;
    height: 300px;
}

.bp-chart-area.pie {
    height: 300px;
    max-width: 420px;
    margin: auto;
}

.bp-table {
    font-size: 12px;
    vertical-align: middle;
}

.bp-table thead th {
    background: #f8f2ec;
    color: #76533f;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .4px;
    border-bottom: 1px solid #eadfd3;
    padding: 13px;
    white-space: nowrap;
}

.bp-table tbody td {
    padding: 14px 13px;
    border-color: #f1e9e1;
}

.bp-bar-bg {
    height: 8px;
    background: #f2eae2;
    border-radius: 20px;
    overflow: hidden;
}

.bp-bar {
    height: 100%;
    background: linear-gradient(90deg, #6b3a24, #c58b62);
    border-radius: 20px;
}

.bp-empty {
    text-align: center;
    padding: 25px;
    color: #958477;
    font-size: 12px;
}

.bp-insight {
    background: #fbf6f0;
    border: 1px solid #eadfd3;
    padding: 15px;
    border-radius: 11px;
    margin-top: 17px;
    font-size: 12px;
    color: #76533f;
}

@media(max-width:767px) {
    .bp-hero h2 {
        font-size: 23px;
    }

    .bp-hero-icon {
        font-size: 50px;
        right: 15px;
    }

    .bp-value {
        font-size: 20px;
    }

    .bp-panel {
        padding: 15px;
    }

    .bp-chart-area {
        height: 250px;
    }
}
</style>

<div class="bp">

    {{-- PAGE HEADER --}}
    <div class="bp-hero">
        <div class="position-relative" style="z-index:1">
            <h2>Branch Performance</h2>
            <p>Monitor sales growth, collections and branch-wise business performance.</p>
        </div>
        <div class="bp-hero-icon">
            <i class="bi bi-graph-up-arrow"></i>
        </div>
    </div>

    {{-- FILTER --}}
    <form method="GET"
          action="{{ route('super-admin.branches.performance') }}"
          class="bp-filter">

        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label>SELECT BRANCH</label>
                <select name="branch_id" class="form-select">
                    <option value="">All Branches</option>

                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}"
                            @selected((string)$selectedBranchId === (string)$branch->id)>
                            {{ $branch->branch_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label>FROM DATE</label>
                <input type="date"
                       name="from_date"
                       class="form-control"
                       value="{{ $fromDate }}">
            </div>

            <div class="col-md-3">
                <label>TO DATE</label>
                <input type="date"
                       name="to_date"
                       class="form-control"
                       value="{{ $toDate }}">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="bp-btn flex-fill">
                    <i class="bi bi-funnel me-1"></i> Apply Filter
                </button>

                <a href="{{ route('super-admin.branches.performance') }}"
                   class="btn btn-light border flex-fill"
                   style="font-size:12px;border-radius:9px">
                    Reset
                </a>
            </div>

        </div>
    </form>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="bp-card">
                <div class="bp-card-top">
                    <div class="bp-label">Total Sales</div>
                    <div class="bp-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                </div>

                <div class="bp-value">
                    ₹{{ number_format((float)$totalSales, 2) }}
                </div>

                <div class="bp-note">Successful paid payments</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="bp-card">
                <div class="bp-card-top">
                    <div class="bp-label">Net Collections</div>
                    <div class="bp-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>

                <div class="bp-value">
                    ₹{{ number_format((float)$netSales, 2) }}
                </div>

                <div class="bp-note">Sales after recorded refunds</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="bp-card">
                <div class="bp-card-top">
                    <div class="bp-label">Total Orders</div>
                    <div class="bp-icon">
                        <i class="bi bi-bag-check"></i>
                    </div>
                </div>

                <div class="bp-value">
                    {{ number_format($totalOrders) }}
                </div>

                <div class="bp-note">Orders created in selected period</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="bp-card">
                <div class="bp-card-top">
                    <div class="bp-label">Operating Expenses</div>
                    <div class="bp-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>

                <div class="bp-value">
                    ₹{{ number_format((float)$totalExpenses, 2) }}
                </div>

                <div class="bp-note">
                    Paid: ₹{{ number_format((float)$paidExpenses, 2) }}
                    <br>
                    Unpaid: ₹{{ number_format((float)$unpaidExpenses, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- DAILY SALES TREND --}}
    <div class="bp-panel mb-4">

        <div class="bp-panel-heading">
            <div>
                <h5>Daily Sales Trend</h5>
                <div class="bp-note">Daily collection movement during selected period</div>
            </div>

            <span class="bp-tag">
                <i class="bi bi-activity me-1"></i> Sales Trend
            </span>
        </div>

        <div class="bp-chart-area">
            <canvas id="dailySalesChart"></canvas>
        </div>

    </div>

    {{-- SALES OVERVIEW + PIE CHART --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-7">
            <div class="bp-panel">

                <div class="bp-panel-heading">
                    <div>
                        <h5>Branch Sales Overview</h5>
                        <div class="bp-note">Compare total sales across branches</div>
                    </div>

                    <span class="bp-tag">Comparison</span>
                </div>

                <div class="bp-chart-area">
                    <canvas id="salesOverviewChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-lg-5">
            <div class="bp-panel">

                <div class="bp-panel-heading">
                    <div>
                        <h5>Sales Distribution</h5>
                        <div class="bp-note">Branch contribution to total sales</div>
                    </div>

                    <span class="bp-tag">Percentage</span>
                </div>

                <div class="bp-chart-area pie">
                    <canvas id="salesPieChart"></canvas>
                </div>

            </div>
        </div>

    </div>

    {{-- BRANCH PERFORMANCE TABLE --}}
    <div class="bp-panel mb-4">

        <div class="bp-panel-heading">
            <div>
                <h5>Branch-wise Performance</h5>
                <div class="bp-note">Detailed branch sales and order comparison</div>
            </div>

            <span class="bp-tag">
                {{ $branchPerformance->count() }} Branches
            </span>
        </div>

        <div class="table-responsive">
            <table class="table bp-table mb-0">

                <thead>
                    <tr>
                        <th>Branch Name</th>
                        <th>Branch Code</th>
                        <th class="text-end">Total Orders</th>
                        <th class="text-end">Total Sales</th>
                        <th style="width:22%">Sales Comparison</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $maxBranchSales = max(
                            1,
                            (float) $branchPerformance->max('total_sales')
                        );
                    @endphp

                    @forelse($branchPerformance as $branch)

                        <tr>
                            <td class="fw-bold">
                                <i class="bi bi-shop me-2" style="color:#9b7154"></i>
                                {{ $branch->branch_name }}
                            </td>

                            <td>
                                <span class="bp-tag">
                                    {{ $branch->branch_code }}
                                </span>
                            </td>

                            <td class="text-end">
                                {{ number_format($branch->total_orders) }}
                            </td>

                            <td class="text-end fw-bold">
                                ₹{{ number_format($branch->total_sales, 2) }}
                            </td>

                            <td>
                                <div class="bp-bar-bg">
                                    <div class="bp-bar"
                                         style="width:{{ min(100, ($branch->total_sales / $maxBranchSales) * 100) }}%">
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="bp-empty">
                                No branch performance data found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

    {{-- ADDITIONAL BUSINESS METRICS --}}
    <div class="bp-panel">

        <div class="bp-panel-heading">
            <div>
                <h5>Additional Business Metrics</h5>
                <div class="bp-note">Other financial and operational indicators</div>
            </div>

            <span class="bp-tag">Selected Period</span>
        </div>

        <div class="row g-3">

            <div class="col-md-3 col-6">
                <div class="bp-label">Total Refunds</div>
                <div class="fw-bold mt-2">
                    ₹{{ number_format((float)$totalRefunds, 2) }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="bp-label">Average Order Value</div>
                <div class="fw-bold mt-2">
                    ₹{{ number_format((float)$averageOrderValue, 2) }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="bp-label">Total Discounts</div>
                <div class="fw-bold mt-2">
                    ₹{{ number_format((float)$totalDiscounts, 2) }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="bp-label">Tax Amount</div>
                <div class="fw-bold mt-2">
                    ₹{{ number_format((float)$totalTax, 2) }}
                </div>
            </div>

            <div class="col-12">
                <div class="bp-insight">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Profitability reporting:</strong>
                    Historical product cost is not currently stored in order items.
                    Therefore, reliable Cost of Goods Sold, Gross Profit and Operating
                    Profit are not calculated.
                </div>
            </div>

        </div>
    </div>

</div>

{{-- CHARTS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chartFont = {
        family: 'DM Sans',
        size: 11
    };

    const brown = '#6b3a24';
    const cream = '#c58b62';

    const dailyLabels = @json(collect($dailySales)->pluck('label')->values());
    const dailyValues = @json(collect($dailySales)->pluck('sales')->values());

    const branchLabels = @json($branchPerformance->pluck('branch_name')->values());
    const branchValues = @json($branchPerformance->pluck('total_sales')->values());

    const branchColors = [
        '#6b3a24',
        '#c58b62',
        '#d9a77e',
        '#9b7154',
        '#b88b69',
        '#e5c5a7',
        '#805139',
        '#d7b69a'
    ];

    // DAILY SALES TREND
    const dailyCanvas = document.getElementById('dailySalesChart');

    if (dailyCanvas) {
        new Chart(dailyCanvas, {
            type: 'line',

            data: {
                labels: dailyLabels,

                datasets: [{
                    label: 'Daily Sales',
                    data: dailyValues,

                    borderColor: brown,
                    backgroundColor: 'rgba(107,58,36,0.12)',

                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,

                    pointBackgroundColor: cream,
                    pointBorderColor: brown,
                    pointRadius: 4,
                    pointHoverRadius: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Sales: ₹' +
                                    Number(context.raw).toLocaleString('en-IN');
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            font: chartFont,
                            callback: function(value) {
                                return '₹' + Number(value).toLocaleString('en-IN');
                            }
                        },

                        grid: {
                            color: '#f1e9e1'
                        }
                    },

                    x: {
                        ticks: {
                            font: chartFont,
                            maxTicksLimit: 12
                        },

                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // BRANCH SALES OVERVIEW
    const overviewCanvas = document.getElementById('salesOverviewChart');

    if (overviewCanvas) {
        new Chart(overviewCanvas, {
            type: 'bar',

            data: {
                labels: branchLabels,

                datasets: [{
                    label: 'Branch Sales',
                    data: branchValues,

                    backgroundColor: branchColors,
                    borderRadius: 7,
                    maxBarThickness: 48
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Sales: ₹' +
                                    Number(context.raw).toLocaleString('en-IN');
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            font: chartFont,
                            callback: function(value) {
                                return '₹' + Number(value).toLocaleString('en-IN');
                            }
                        },

                        grid: {
                            color: '#f1e9e1'
                        }
                    },

                    x: {
                        ticks: {
                            font: chartFont
                        },

                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // BRANCH SALES DISTRIBUTION PIE CHART
    const pieCanvas = document.getElementById('salesPieChart');

    if (pieCanvas) {
        new Chart(pieCanvas, {
            type: 'doughnut',

            data: {
                labels: branchLabels,

                datasets: [{
                    data: branchValues,

                    backgroundColor: branchColors,
                    borderColor: '#ffffff',
                    borderWidth: 3,

                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: '62%',

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 16,
                            font: chartFont
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ₹' +
                                    Number(context.raw).toLocaleString('en-IN');
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

@endsection
