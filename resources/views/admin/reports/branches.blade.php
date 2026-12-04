@extends('layouts.admin.app')

@section('title', 'Branch-wise Sales Report')
@section('page-heading', 'Branch-wise Sales Report')

@section('content')

@include('admin.reports.partials._styles')

<div class="report-page">

    <section class="report-hero">
        <small>ZAPCODEX Bakery · Branch Analytics</small>
        <h2>Branch-wise Sales Report</h2>
        <p>Compare sales performance and order volume across bakery branches.</p>
    </section>

    @php
        $filterRoute = route('admin.reports.branches');
        $totalSalesAmount = $branchSales->sum('total_sales');
        $totalOrderCount = $branchSales->sum('total_orders');
    @endphp

    @include('admin.reports.partials._filters')

    <div class="report-actions report-no-print">
        <button type="button" class="report-btn" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Report
        </button>

        <a href="{{ route('admin.reports.dashboard') }}" class="report-btn report-btn-light">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    <section class="report-panel">
        <h3 class="report-section-heading">Branch Sales Summary</h3>

        <p class="report-note">
            Period: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d M Y') }}
            to {{ \Carbon\Carbon::parse($filters['end_date'])->format('d M Y') }}
        </p>

        <div class="report-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Branch</th>
                        <th>Total Orders</th>
                        <th>Total Sales</th>
                        <th>Average Order Value</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branchSales as $index => $branch)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $branch->branch_name }}</strong></td>
                            <td>{{ number_format($branch->total_orders) }}</td>
                            <td>₹{{ number_format($branch->total_sales, 2) }}</td>
                            <td>
                                ₹{{ number_format(
                                    $branch->total_orders > 0
                                        ? $branch->total_sales / $branch->total_orders
                                        : 0,
                                    2
                                ) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="report-empty">
                                No branch sales records found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($branchSales->isNotEmpty())
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="2">Grand Total</td>
                            <td>{{ number_format($totalOrderCount) }}</td>
                            <td>₹{{ number_format($totalSalesAmount, 2) }}</td>
                            <td>
                                ₹{{ number_format(
                                    $totalOrderCount > 0
                                        ? $totalSalesAmount / $totalOrderCount
                                        : 0,
                                    2
                                ) }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

</div>

@endsection