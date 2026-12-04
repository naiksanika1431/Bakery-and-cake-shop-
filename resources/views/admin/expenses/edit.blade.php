@extends('layouts.admin.app')

@section('title', 'Edit Expense')
@section('page-heading', 'Edit Expense')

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
.expense-label {
    display: block;
    margin-bottom: 7px;
    color: var(--text);
    font-size: .84rem;
    font-weight: 700;
}
.expense-control {
    width: 100%;
    min-height: 44px;
    padding: 10px 12px;
    border: 1px solid var(--line);
    border-radius: 9px;
    color: var(--text);
    background: #fff;
    outline: none;
}
.expense-control:focus {
    border-color: var(--brown-2);
    box-shadow: 0 0 0 3px rgba(117,69,47,.10);
}
textarea.expense-control { min-height: 105px; resize: vertical; }
.expense-field { margin-bottom: 19px; }
.expense-help { margin-top: 6px; color: var(--muted); font-size: .76rem; }
.expense-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 17px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: .86rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}
.expense-btn-primary { color: white; background: var(--brown); }
.expense-btn-primary:hover { color: white; background: #60351f; }
.expense-btn-light {
    color: var(--brown);
    border-color: var(--line);
    background: var(--cream);
}
.expense-btn-light:hover { color: var(--brown); background: #f1e2d3; }
.expense-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid var(--line);
}
@media(max-width: 767px) {
    .expense-hero, .expense-panel { padding: 20px; }
}
</style>

<div class="expense-page">
    <div class="expense-hero">
        <div class="small text-uppercase fw-bold" style="letter-spacing:1.2px;color:#f8dfc8;">
            <i class="bi bi-pencil-square me-1"></i> Finance Management
        </div>
        <h2>Edit Expense</h2>
        <p>Update the recorded expense details and supporting document.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="expense-panel">
        <h4>
            <i class="bi bi-receipt me-2"></i>
            {{ $expense->expense_no }}
        </h4>

        <form method="POST"
              action="{{ route('admin.expenses.update', $expense->id) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="branch_id">Branch <span class="text-danger">*</span></label>
                    <select name="branch_id" id="branch_id" class="expense-control" required>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}"
                                @selected(old('branch_id', $expense->branch_id) == $branch->id)>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="expense_category_id">Expense Category <span class="text-danger">*</span></label>
                    <select name="expense_category_id" id="expense_category_id" class="expense-control" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('expense_category_id', $expense->expense_category_id) == $category->id)>
                                {{ $category->name }}{{ $category->status ? '' : ' (Inactive)' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="expense_date">Expense Date <span class="text-danger">*</span></label>
                    <input type="date"
                           name="expense_date"
                           id="expense_date"
                           class="expense-control"
                           value="{{ old('expense_date', $expense->expense_date?->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="amount">Amount (₹) <span class="text-danger">*</span></label>
                    <input type="number"
                           name="amount"
                           id="amount"
                           class="expense-control"
                           value="{{ old('amount', $expense->amount) }}"
                           min="0.01"
                           max="9999999999.99"
                           step="0.01"
                           required>
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="description">Expense Description <span class="text-danger">*</span></label>
                    <input type="text"
                           name="description"
                           id="description"
                           class="expense-control"
                           value="{{ old('description', $expense->description) }}"
                           maxlength="255"
                           required>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label">Payment Status</label>
                    <input type="text"
                           class="expense-control"
                           value="{{ ucfirst($expense->payment_status) }}"
                           disabled>
                    <div class="expense-help">
                        Change payment status from the expense list using the Paid / Unpaid action.
                    </div>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="payment_method">Payment Method</label>
                    <select name="payment_method" id="payment_method" class="expense-control">
                        <option value="">Select payment method</option>
                        @foreach (['Cash', 'UPI', 'Bank Transfer', 'Card', 'Cheque', 'Other'] as $method)
                            <option value="{{ $method }}"
                                @selected(old('payment_method', $expense->payment_method) === $method)>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="payment_reference">Payment Reference</label>
                    <input type="text"
                           name="payment_reference"
                           id="payment_reference"
                           class="expense-control"
                           value="{{ old('payment_reference', $expense->payment_reference) }}"
                           maxlength="255">
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="receipt">Replace Receipt / Supporting Document</label>

                    @if ($expense->receipt_path)
                        <div class="expense-help mb-2">
                            Existing receipt:
                            <a href="{{ asset('storage/' . $expense->receipt_path) }}" target="_blank" rel="noopener">
                                View current receipt <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    @else
                        <div class="expense-help mb-2">No receipt uploaded for this expense.</div>
                    @endif

                    <input type="file"
                           name="receipt"
                           id="receipt"
                           class="expense-control"
                           accept=".jpg,.jpeg,.png,.pdf">
                    <div class="expense-help">Leave empty to keep the existing receipt. JPG, JPEG, PNG or PDF; maximum 5 MB.</div>
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="notes">Additional Notes</label>
                    <textarea name="notes"
                              id="notes"
                              class="expense-control">{{ old('notes', $expense->notes) }}</textarea>
                </div>
            </div>

            <div class="expense-actions">
                <a href="{{ route('admin.expenses.index') }}" class="expense-btn expense-btn-light">
                    <i class="bi bi-arrow-left"></i> Back to Expenses
                </a>
                <button type="submit" class="expense-btn expense-btn-primary">
                    <i class="bi bi-check-circle"></i> Update Expense
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
