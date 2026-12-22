@extends('layouts.admin.app')

@section('title', 'Daily Sales Report')
@section('page-heading', 'Daily Sales Report')

@section('content')

@include('admin.reports.partials._styles')

<div class="report-page">

    <section class="report-hero">
        <small>ZAPCODEX Bakery · Sales Analytics</small>
        <h2>Daily Sales Report</h2>
        <p>Review daily sales performance and order volume for the selected period.</p>
    </section>

    @php
        $filterRoute = route('admin.reports.daily');
        $totalSalesAmount = $dailySales->sum('total_sales');
        $totalOrderCount = $dailySales->sum('total_orders');
    @endphp

    @include('admin.reports.partials._filters')

    <div class="report-actions report-no-print">
        

        <a href="{{ route('admin.reports.dashboard') }}" class="report-btn report-btn-light">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <section class="report-panel">
        <h3 class="report-section-heading">Daily Sales Summary</h3>

        <p class="report-note">
            Period: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d M Y') }}
            to {{ \Carbon\Carbon::parse($filters['end_date'])->format('d M Y') }}
        </p>

        <div class="report-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Sales Date</th>
                        <th>Total Orders</th>
                        <th>Total Sales</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($dailySales as $index => $sale)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($sale->report_date)->format('d M Y') }}
                            </td>
                            <td>{{ number_format($sale->total_orders) }}</td>
                            <td>₹{{ number_format($sale->total_sales, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.reports.daily.details', array_merge(['date' => \Carbon\Carbon::parse($sale->report_date)->format('Y-m-d')], request()->query())) }}"
                                   class="report-btn report-btn-light">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="report-empty">
                                No sales records found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($dailySales->isNotEmpty())
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="2">Grand Total</td>
                            <td>{{ number_format($totalOrderCount) }}</td>
                            <td>₹{{ number_format($totalSalesAmount, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

</div>

@endsection