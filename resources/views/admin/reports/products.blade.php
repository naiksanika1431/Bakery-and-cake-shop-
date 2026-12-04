@extends('layouts.admin.app')

@section('title', 'Product-wise Sales Report')
@section('page-heading', 'Product-wise Sales Report')

@section('content')

@include('admin.reports.partials._styles')

<div class="report-page">

    <section class="report-hero">
        <small>ZAPCODEX Bakery · Product Analytics</small>
        <h2>Product-wise Sales Report</h2>
        <p>Identify best-selling products using quantity sold, order count and sales value.</p>
    </section>

    @php
        $filterRoute = route('admin.reports.products');
        $totalSalesAmount = $productSales->sum('total_sales');
        $totalQuantity = $productSales->sum('total_quantity');
        $totalOrders = $productSales->sum('total_orders');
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
        <h3 class="report-section-heading">Product Sales Summary</h3>

        <p class="report-note">
            Period: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d M Y') }}
            to {{ \Carbon\Carbon::parse($filters['end_date'])->format('d M Y') }}
        </p>

        <div class="report-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Variant ID</th>
                        <th>Quantity Sold</th>
                        <th>Orders</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($productSales as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $product->product_name }}</strong></td>
                            <td>{{ $product->product_sku ?: '—' }}</td>
                            <td>{{ $product->product_variant_id ?: 'Custom / N.A.' }}</td>
                            <td>{{ number_format($product->total_quantity, 3) }}</td>
                            <td>{{ number_format($product->total_orders) }}</td>
                            <td>₹{{ number_format($product->total_sales, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="report-empty">
                                No product sales records found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($productSales->isNotEmpty())
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="4">Grand Total</td>
                            <td>{{ number_format($totalQuantity, 3) }}</td>
                            <td>{{ number_format($totalOrders) }}</td>
                            <td>₹{{ number_format($totalSalesAmount, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

</div>

@endsection