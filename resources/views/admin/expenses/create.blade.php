@extends('layouts.admin.app')

@section('title', 'Create Expense')
@section('page-heading', 'Create Expense')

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
.expense-alert {
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 9px;
}
.expense-alert ul { margin: 7px 0 0; padding-left: 20px; }
@media(max-width: 767px) {
    .expense-hero, .expense-panel { padding: 20px; }
}
</style>

<div class="expense-page">
    <div class="expense-hero">
        <div class="small text-uppercase fw-bold" style="letter-spacing:1.2px;color:#f8dfc8;">
            <i class="bi bi-cash-stack me-1"></i> Finance Management
        </div>
        <h2>Record a New Expense</h2>
        <p>Add a business expense, select its category and branch, and record its payment details.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger expense-alert">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="expense-panel">
        <h4><i class="bi bi-receipt me-2"></i>Expense Information</h4>

        <form method="POST"
              action="{{ route('admin.expenses.store') }}"
              enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="branch_id">Branch <span class="text-danger">*</span></label>
                    <select name="branch_id" id="branch_id" class="expense-control" required>
                        <option value="">Select branch</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>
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
                            <option value="{{ $category->id }}" @selected(old('expense_category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <div class="expense-help text-danger">
                            No active categories found. <a href="{{ route('admin.expenses.categories.create') }}">Create a category</a> first.
                        </div>
                    @endif
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="expense_date">Expense Date <span class="text-danger">*</span></label>
                    <input type="date"
                           name="expense_date"
                           id="expense_date"
                           class="expense-control"
                           value="{{ old('expense_date', now()->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="amount">Amount (₹) <span class="text-danger">*</span></label>
                    <input type="number"
                           name="amount"
                           id="amount"
                           class="expense-control"
                           value="{{ old('amount') }}"
                           min="0.01"
                           max="9999999999.99"
                           step="0.01"
                           placeholder="Enter expense amount"
                           required>
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="description">Expense Description <span class="text-danger">*</span></label>
                    <input type="text"
                           name="description"
                           id="description"
                           class="expense-control"
                           value="{{ old('description') }}"
                           maxlength="255"
                           placeholder="Example: Electricity bill for December"
                           required>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="payment_status">Payment Status <span class="text-danger">*</span></label>
                    <select name="payment_status" id="payment_status" class="expense-control" required>
                        <option value="unpaid" @selected(old('payment_status', 'unpaid') === 'unpaid')>Unpaid</option>
                        <option value="paid" @selected(old('payment_status') === 'paid')>Paid</option>
                    </select>
                </div>

                <div class="col-md-6 expense-field">
                    <label class="expense-label" for="payment_method">Payment Method</label>
                    <select name="payment_method" id="payment_method" class="expense-control">
                        <option value="">Select payment method</option>
                        @foreach (['Cash', 'UPI', 'Bank Transfer', 'Card', 'Cheque', 'Other'] as $method)
                            <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="payment_reference">Payment Reference</label>
                    <input type="text"
                           name="payment_reference"
                           id="payment_reference"
                           class="expense-control"
                           value="{{ old('payment_reference') }}"
                           maxlength="255"
                           placeholder="Transaction ID, cheque number, etc.">
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="receipt">Receipt / Supporting Document</label>
                    <input type="file"
                           name="receipt"
                           id="receipt"
                           class="expense-control"
                           accept=".jpg,.jpeg,.png,.pdf">
                    <div class="expense-help">Accepted formats: JPG, JPEG, PNG and PDF. Maximum size: 5 MB.</div>
                </div>

                <div class="col-12 expense-field">
                    <label class="expense-label" for="notes">Additional Notes</label>
                    <textarea name="notes"
                              id="notes"
                              class="expense-control"
                              placeholder="Optional notes about this expense">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="expense-actions">
                <a href="{{ route('admin.expenses.index') }}" class="expense-btn expense-btn-light">
                    <i class="bi bi-arrow-left"></i> Back to Expenses
                </a>
                <button type="submit" class="expense-btn expense-btn-primary">
                    <i class="bi bi-check-circle"></i> Save Expense
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
