@extends('layouts.admin.app')

@section('title', 'Monthly Sales Report')
@section('page-heading', 'Monthly Sales Report')

@section('content')

@include('admin.reports.partials._styles')

<div class="report-page">

    <section class="report-hero">
        <small>ZAPCODEX Bakery · Sales Analytics</small>
        <h2>Monthly Sales Report</h2>
        <p>Compare monthly revenue and order performance across the selected period.</p>
    </section>

    @php
        $filterRoute = route('admin.reports.monthly');
        $totalSalesAmount = $monthlySales->sum('total_sales');
        $totalOrderCount = $monthlySales->sum('total_orders');
    @endphp

    @include('admin.reports.partials._filters')

    <div class="report-actions report-no-print">
      <a href="{{ route('admin.reports.dashboard') }}" class="report-btn report-btn-light">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <section class="report-panel">
        <h3 class="report-section-heading">Monthly Sales Summary</h3>

        <p class="report-note">
            Period: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d M Y') }}
            to {{ \Carbon\Carbon::parse($filters['end_date'])->format('d M Y') }}
        </p>

        <div class="report-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Month</th>
                        <th>Total Orders</th>
                        <th>Total Sales</th>
                        <th class="report-no-print">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($monthlySales as $index => $sale)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $sale->month_label }}</strong></td>
                            <td>{{ number_format($sale->total_orders) }}</td>
                            <td>₹{{ number_format($sale->total_sales, 2) }}</td>
                            <td class="report-no-print">
                                <a href="{{ route('admin.reports.monthly.details', array_merge([
                                    'month' => sprintf('%04d-%02d', $sale->report_year, $sale->report_month)
                                ], request()->query())) }}"
                                   class="report-btn"
                                   style="padding:7px 13px;font-size:11px;">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="report-empty">
                                No monthly sales records found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($monthlySales->isNotEmpty())
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="2">Grand Total</td>
                            <td>{{ number_format($totalOrderCount) }}</td>
                            <td colspan="2">₹{{ number_format($totalSalesAmount, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

</div>

@endsection