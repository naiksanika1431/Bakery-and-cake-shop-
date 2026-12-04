@extends('layouts.admin.app')

@section('title', 'Payment Details')
@section('page-heading', 'Employee Payment Details')

@section('content')

<style>
.payment-detail-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}
.payment-detail-page * { box-sizing: border-box; }

.payment-detail-hero {
    background: linear-gradient(130deg, #4A2616, #75452f);
    color: #fffaf4;
    padding: 25px 28px;
    border-radius: 18px;
    margin-bottom: 22px;
}
.payment-detail-hero h2 {
    color: #fffaf4;
    font-size: 1.65rem;
    margin: 0 0 6px;
}
.payment-detail-hero p {
    color: #f3dfd0;
    margin: 0;
}
.payment-detail-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 22px;
}
.payment-detail-panel h3 {
    color: var(--brown);
    font-size: 1.2rem;
    margin: 0 0 18px;
}
.payment-detail-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}
.payment-detail-item span {
    display: block;
    color: var(--muted);
    font-size: .79rem;
    margin-bottom: 5px;
}
.payment-detail-item strong {
    display: block;
    color: var(--brown);
    font-size: .96rem;
    overflow-wrap: anywhere;
}
.payment-detail-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 22px;
}
.payment-detail-stat {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 18px;
}
.payment-detail-stat span {
    color: var(--muted);
    font-size: .83rem;
    font-weight: 600;
}
.payment-detail-stat h3 {
    color: var(--brown);
    font-size: 1.55rem;
    margin: 8px 0 0;
}
.payment-detail-status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: .76rem;
    font-weight: 700;
}
.payment-detail-status.paid {
    background: #e3f3e8;
    color: #287348;
}
.payment-detail-status.pending {
    background: #fff0cf;
    color: #986316;
}
.payment-detail-table-wrap { overflow-x: auto; }
.payment-detail-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}
.payment-detail-table th {
    background: var(--cream);
    color: var(--brown);
    padding: 12px;
    text-align: left;
    font-size: .78rem;
    text-transform: uppercase;
}
.payment-detail-table td {
    padding: 13px 12px;
    border-bottom: 1px solid var(--line);
    font-size: .86rem;
}
.payment-detail-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}
.payment-detail-btn {
    display: inline-block;
    padding: 10px 16px;
    border: 1px solid var(--line);
    border-radius: 9px;
    background: white;
    color: var(--brown);
    text-decoration: none;
    font-weight: 700;
    font-size: .86rem;
}
.payment-detail-btn.primary {
    background: linear-gradient(135deg, #75452f, #4A2616);
    color: white;
    border: 0;
}
.payment-detail-btn:hover {
    opacity: .9;
    color: var(--brown);
}
.payment-detail-btn.primary:hover { color: white; }
.payment-detail-notes {
    background: var(--cream);
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 14px;
    color: var(--text);
    white-space: pre-wrap;
}
@media(max-width: 768px) {
    .payment-detail-grid,
    .payment-detail-stats { grid-template-columns: 1fr; }
    .payment-detail-panel { padding: 16px; }
}
</style>

<div class="payment-detail-page">

    <div class="payment-detail-hero">
        <h2>Payment Details</h2>
        <p>{{ $payment->payment_number }} · {{ $payment->employee?->name ?? 'Employee unavailable' }}</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="payment-detail-actions">
        <a href="{{ route('admin.employee-payments.index') }}" class="payment-detail-btn">
            ← Back to Payments
        </a>

        <a href="{{ route('admin.employee-payments.create') }}"
           class="payment-detail-btn primary">
            + Record Another Payment
        </a>
    </div>

    <div class="payment-detail-stats">
        <div class="payment-detail-stat">
            <span>Salary Amount</span>
            <h3>₹{{ number_format((float) $payment->salary_amount, 2) }}</h3>
        </div>

        <div class="payment-detail-stat">
            <span>Total Paid for This Period</span>
            <h3>₹{{ number_format($totalPaidForPeriod, 2) }}</h3>
        </div>

        <div class="payment-detail-stat">
            <span>Remaining Balance</span>
            <h3>₹{{ number_format($remainingAmount, 2) }}</h3>
        </div>
    </div>

    <div class="payment-detail-panel">
        <h3>Employee & Salary Information</h3>

        <div class="payment-detail-grid">
            <div class="payment-detail-item">
                <span>Employee Name</span>
                <strong>{{ $payment->employee?->name ?? 'Employee unavailable' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Employee Code</span>
                <strong>{{ $payment->employee?->employee_code ?? '-' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Department</span>
                <strong>{{ $payment->employee?->department ?? '-' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Designation</span>
                <strong>{{ $payment->employee?->designation ?? '-' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Branch</span>
                <strong>{{ $payment->branch?->branch_name ?? 'No branch' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Salary Period</span>
                <strong>
                    {{ $payment->period_start->format('d M Y') }}
                    to
                    {{ $payment->period_end->format('d M Y') }}
                </strong>
            </div>
        </div>
    </div>

    <div class="payment-detail-panel">
        <h3>Selected Transaction</h3>

        <div class="payment-detail-grid">
            <div class="payment-detail-item">
                <span>Payment Number</span>
                <strong>{{ $payment->payment_number }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Paid Amount</span>
                <strong>₹{{ number_format((float) $payment->paid_amount, 2) }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Payment Status</span>
                <strong>
                    <span class="payment-detail-status {{ $payment->payment_status }}">
                        {{ ucfirst($payment->payment_status) }}
                    </span>
                </strong>
            </div>

            <div class="payment-detail-item">
                <span>Payment Date</span>
                <strong>{{ $payment->payment_date?->format('d M Y') ?? 'Not paid yet' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Payment Method</span>
                <strong>
                    {{ $payment->payment_method
                        ? ucwords(str_replace('_', ' ', $payment->payment_method))
                        : '-' }}
                </strong>
            </div>

            <div class="payment-detail-item">
                <span>Reference Number</span>
                <strong>{{ $payment->reference_number ?: '-' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Recorded By</span>
                <strong>{{ $payment->creator?->name ?? '-' }}</strong>
            </div>

            <div class="payment-detail-item">
                <span>Recorded On</span>
                <strong>{{ $payment->created_at?->format('d M Y, h:i A') ?? '-' }}</strong>
            </div>
        </div>

        @if($payment->notes)
            <div class="mt-4">
                <div class="payment-detail-item mb-2">
                    <span>Payment Notes</span>
                </div>
                <div class="payment-detail-notes">{{ $payment->notes }}</div>
            </div>
        @endif
    </div>

    <div class="payment-detail-panel">
        <h3>All Transactions for This Salary Period</h3>

        <div class="payment-detail-table-wrap">
            <table class="payment-detail-table">
                <thead>
                    <tr>
                        <th>Payment Number</th>
                        <th>Payment Date</th>
                        <th>Paid Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($periodPayments->sortBy('created_at') as $transaction)
                        <tr>
                            <td><strong>{{ $transaction->payment_number }}</strong></td>
                            <td>{{ $transaction->payment_date?->format('d M Y') ?? '-' }}</td>
                            <td>₹{{ number_format((float) $transaction->paid_amount, 2) }}</td>
                            <td>
                                {{ $transaction->payment_method
                                    ? ucwords(str_replace('_', ' ', $transaction->payment_method))
                                    : '-' }}
                            </td>
                            <td>
                                <span class="payment-detail-status {{ $transaction->payment_status }}">
                                    {{ ucfirst($transaction->payment_status) }}
                                </span>
                            </td>
                            <td>{{ $transaction->creator?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection