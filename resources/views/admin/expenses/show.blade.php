@extends('layouts.admin.app')

@section('title', 'Expense Details')
@section('page-heading', 'Expense Details')

@section('content')
<style>
.expense-page {
    --brown: #4A2616;
    --brown-2: #75452f;
    --cream: #f9efe3;
    --paper: #fffdf9;
    --text: #493126;
    --muted: #927b6e;
    --line: #eadbce;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}
.expense-page * { box-sizing: border-box; }
.expense-hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    padding: 28px 30px;
    margin-bottom: 22px;
    border-radius: 18px;
    color: #fffaf4;
    background: linear-gradient(120deg, #32170e, #60351f 60%, #895b3c);
}
.expense-hero h2 {
    margin: 10px 0 6px;
    color: #fffaf4;
    font-family: 'DM Serif Display', Georgia, serif;
    font-size: 1.9rem;
    font-weight: 400;
}
.expense-hero p { margin: 0; color: #f0ddcf; }
.expense-panel {
    padding: 25px;
    margin-bottom: 20px;
    border: 1px solid var(--line);
    border-radius: 17px;
    background: var(--paper);
    box-shadow: 0 5px 18px rgba(74,38,22,.045);
}
.expense-panel h4 {
    margin: 0 0 22px;
    color: var(--brown);
    font-family: 'DM Serif Display', Georgia, serif;
    font-size: 1.35rem;
}
.expense-detail {
    height: 100%;
    padding: 13px 15px;
    border: 1px solid var(--line);
    border-radius: 11px;
    background: #fff;
}
.expense-detail-label {
    display: block;
    margin-bottom: 6px;
    color: var(--muted);
    font-size: .76rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .45px;
}
.expense-detail-value {
    color: var(--text);
    font-size: .94rem;
    font-weight: 700;
    overflow-wrap: anywhere;
}
.expense-amount {
    color: var(--brown);
    font-family: 'DM Serif Display', Georgia, serif;
    font-size: 2rem;
}
.expense-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: .78rem;
    font-weight: 800;
    text-transform: uppercase;
}
.expense-status-paid { color: #21643e; background: #e3f3e8; }
.expense-status-unpaid { color: #9b4038; background: #fbe9e6; }
.expense-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 9px 15px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: .85rem;
    font-weight: 700;
    text-decoration: none;
}
.expense-btn-primary { color: white; background: var(--brown); }
.expense-btn-primary:hover { color: white; background: #60351f; }
.expense-btn-light {
    color: var(--brown);
    border-color: var(--line);
    background: var(--cream);
}
.expense-btn-light:hover { color: var(--brown); background: #f1e2d3; }
.expense-receipt {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 15px;
    border: 1px solid var(--line);
    border-radius: 10px;
    color: var(--brown);
    background: #fff;
    font-weight: 700;
    text-decoration: none;
}
.expense-receipt:hover { color: var(--brown-2); background: var(--cream); }
@media(max-width: 767px) {
    .expense-hero, .expense-panel { padding: 20px; }
}
</style>

<div class="expense-page">
    <div class="expense-hero">
        <div>
            <div class="small text-uppercase fw-bold" style="letter-spacing:1.2px;color:#f8dfc8;">
                <i class="bi bi-receipt me-1"></i> Finance Management
            </div>
            <h2>Expense Details</h2>
            <p>Complete information for {{ $expense->expense_no }}.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.expenses.index') }}" class="expense-btn expense-btn-light">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <a href="{{ route('admin.expenses.edit', $expense->id) }}" class="expense-btn expense-btn-light">
                <i class="bi bi-pencil-square"></i> Edit Expense
            </a>
        </div>
    </div>

    <div class="expense-panel">
        <div class="row align-items-center">
            <div class="col-md-7 mb-3 mb-md-0">
                <span class="expense-detail-label">Expense Number</span>
                <div class="expense-detail-value">{{ $expense->expense_no }}</div>
                <div class="mt-3">
                    <span class="expense-status {{ $expense->payment_status === 'paid' ? 'expense-status-paid' : 'expense-status-unpaid' }}">
                        {{ ucfirst($expense->payment_status) }}
                    </span>
                </div>
            </div>
            <div class="col-md-5 text-md-end">
                <span class="expense-detail-label">Expense Amount</span>
                <div class="expense-amount">₹{{ number_format((float) $expense->amount, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="expense-panel">
        <h4><i class="bi bi-info-circle me-2"></i>General Information</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Description</span>
                    <div class="expense-detail-value">{{ $expense->description }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Category</span>
                    <div class="expense-detail-value">{{ $expense->category?->name ?? 'Uncategorized' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Branch</span>
                    <div class="expense-detail-value">{{ $expense->branch?->branch_name ?? '—' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Expense Date</span>
                    <div class="expense-detail-value">{{ $expense->expense_date?->format('d M Y') ?? '—' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Recorded By</span>
                    <div class="expense-detail-value">{{ $expense->creator?->name ?? '—' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Created On</span>
                    <div class="expense-detail-value">{{ $expense->created_at?->format('d M Y, h:i A') ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="expense-panel">
        <h4><i class="bi bi-credit-card me-2"></i>Payment Information</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Payment Status</span>
                    <div class="expense-detail-value">{{ ucfirst($expense->payment_status) }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Payment Method</span>
                    <div class="expense-detail-value">{{ $expense->payment_method ?: '—' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Payment Reference</span>
                    <div class="expense-detail-value">{{ $expense->payment_reference ?: '—' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="expense-detail">
                    <span class="expense-detail-label">Paid At</span>
                    <div class="expense-detail-value">{{ $expense->paid_at?->format('d M Y, h:i A') ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="expense-panel">
        <h4><i class="bi bi-paperclip me-2"></i>Receipt / Supporting Document</h4>

        @if ($expense->receipt_path)
            <a href="{{ asset('storage/' . $expense->receipt_path) }}"
               target="_blank"
               rel="noopener"
               class="expense-receipt">
                <i class="bi bi-file-earmark-arrow-down"></i>
                View / Open Receipt
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
        @else
            <p class="mb-0 text-muted">No receipt or supporting document has been uploaded.</p>
        @endif
    </div>

    <div class="expense-panel">
        <h4><i class="bi bi-chat-left-text me-2"></i>Additional Notes</h4>
        <p class="mb-0" style="white-space:pre-line;">{{ $expense->notes ?: 'No additional notes.' }}</p>
    </div>
</div>
@endsection
