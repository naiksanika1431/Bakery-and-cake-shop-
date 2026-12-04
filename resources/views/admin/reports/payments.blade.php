@extends('layouts.admin.app')

@section('content')
<div class="container-fluid report-page">

    @include('admin.reports.partials._styles')

    <section class="report-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>Payment Report</h2>
                <p class="mb-0">Collected payments, pending amounts and refunds</p>
            </div>
            <div class="d-flex gap-2 report-no-print">
                <button type="button" class="btn btn-light" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
                <a href="{{ route('admin.reports.dashboard', request()->query()) }}"
                   class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Reports Dashboard
                </a>
            </div>
        </div>
    </section>

    @include('admin.reports.partials._filters', [
        'filterRoute' => route('admin.reports.payments'),
        'filters' => $filters,
        'branches' => $branches
    ])

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Net Collected</div>
                    <h3 class="mt-2 mb-0 text-success">
                        ₹{{ number_format($totalCollected, 2) }}
                    </h3>
                    <small class="text-muted">Successful paid transactions after refunds</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Refunds</div>
                    <h3 class="mt-2 mb-0 text-danger">
                        ₹{{ number_format($totalRefunds, 2) }}
                    </h3>
                    <small class="text-muted">Refund amount recorded against paid transactions</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Pending Payments</div>
                    <h3 class="mt-2 mb-0 text-warning">
                        ₹{{ number_format($totalPending, 2) }}
                    </h3>
                    <small class="text-muted">Not yet collected; based on order date</small>
                </div>
            </div>
        </div>
    </div>

    <section class="report-panel mb-4">
        <h5 class="mb-3">Payment Method Summary</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Payment Method</th>
                        <th class="text-end">Paid Transactions</th>
                        <th class="text-end">Gross Collected</th>
                        <th class="text-end">Refunds</th>
                        <th class="text-end">Net Collected</th>
                        <th class="text-end">Pending Transactions</th>
                        <th class="text-end">Pending Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentSummary as $summary)
                        <tr>
                            <td>{{ ucfirst(str_replace('_', ' ', $summary->payment_method)) }}</td>
                            <td class="text-end">{{ $summary->paid_count }}</td>
                            <td class="text-end">₹{{ number_format($summary->gross_collected, 2) }}</td>
                            <td class="text-end">₹{{ number_format($summary->refund_amount, 2) }}</td>
                            <td class="text-end fw-semibold">₹{{ number_format($summary->net_collected, 2) }}</td>
                            <td class="text-end">{{ $summary->pending_count }}</td>
                            <td class="text-end">₹{{ number_format($summary->pending_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No payment records found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($paymentSummary->isNotEmpty())
                    <tfoot>
                        <tr class="fw-bold">
                            <td>Total</td>
                            <td class="text-end">{{ $paidPayments->count() }}</td>
                            <td class="text-end">₹{{ number_format($paidPayments->sum('amount'), 2) }}</td>
                            <td class="text-end">₹{{ number_format($totalRefunds, 2) }}</td>
                            <td class="text-end">₹{{ number_format($totalCollected, 2) }}</td>
                            <td class="text-end">{{ $pendingPayments->count() }}</td>
                            <td class="text-end">₹{{ number_format($totalPending, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

    <section class="report-panel mb-4">
        <h5 class="mb-3">Collected Payment Transactions</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Paid Date</th>
                        <th>Order Number</th>
                        <th>Branch</th>
                        <th>Method</th>
                        <th>Reference / Gateway ID</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Refund</th>
                        <th class="text-end">Net Collected</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paidPayments as $payment)
                        <tr>
                            <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, h:i A') : '—' }}</td>
                            <td>{{ $payment->order_number }}</td>
                            <td>{{ $payment->branch_name ?? '—' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '—')) }}</td>
                            <td>
                                {{ $payment->payment_reference ?: ($payment->gateway_transaction_id ?: ($payment->payment_gateway ?: '—')) }}
                            </td>
                            <td class="text-end">₹{{ number_format($payment->amount, 2) }}</td>
                            <td class="text-end">₹{{ number_format($payment->refund_amount, 2) }}</td>
                            <td class="text-end fw-semibold">₹{{ number_format($payment->net_collected, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                No collected payments found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="report-panel">
        <h5 class="mb-3">Pending Payment Transactions</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order Date</th>
                        <th>Order Number</th>
                        <th>Branch</th>
                        <th>Payment Method</th>
                        <th>Reference / Gateway ID</th>
                        <th class="text-end">Pending Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPayments as $payment)
                        <tr>
                            <td>{{ $payment->order_placed_at ? \Carbon\Carbon::parse($payment->order_placed_at)->format('d M Y, h:i A') : '—' }}</td>
                            <td>{{ $payment->order_number }}</td>
                            <td>{{ $payment->branch_name ?? '—' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '—')) }}</td>
                            <td>
                                {{ $payment->payment_reference ?: ($payment->gateway_transaction_id ?: ($payment->payment_gateway ?: '—')) }}
                            </td>
                            <td class="text-end fw-semibold">₹{{ number_format($payment->amount, 2) }}</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No pending payments found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
