@extends('layouts.admin.app')

@section('title', 'Expense Management')
@section('page-heading', 'Expense Management')

@section('content')

<style>
.expense-page {
    --brown: #4A2616;
    --brown-dark: #32170e;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffdf9;
    --text: #493126;
    --muted: #927b6e;
    --line: #eadbce;
    --green: #287348;
    --red: #995044;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}
.expense-page * { box-sizing: border-box; }

/* HERO */
.expense-hero {
    position: relative;
    overflow: hidden;
    padding: 34px;
    margin-bottom: 24px;
    border-radius: 20px;
    color: #fffaf4;
    background: linear-gradient(115deg, #32170e 0%, #60351f 58%, #956342 100%);
    box-shadow: 0 12px 30px rgba(74,38,22,.13);
}
.expense-hero::before {
    content: "";
    position: absolute;
    width: 270px;
    height: 270px;
    right: 50px;
    top: -155px;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 50%;
}
.expense-hero::after {
    content: "₹";
    position: absolute;
    right: 38px;
    bottom: -75px;
    color: rgba(255,255,255,.055);
    font-family: Georgia, serif;
    font-size: 230px;
    line-height: 1;
    pointer-events: none;
}
.expense-hero-content { position: relative; z-index: 1; }
.expense-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 30px;
    color: #f8dfc8;
    background: rgba(255,255,255,.09);
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}
.expense-hero h2 {
    margin: 17px 0 8px;
    color: #fffaf4;
    font-family: 'DM Serif Display', Georgia, serif;
    font-size: 2.1rem;
    font-weight: 400;
}
.expense-hero p {
    max-width: 620px;
    margin: 0 0 23px;
    color: #f0ddcf;
    font-size: .92rem;
    line-height: 1.7;
}
.expense-hero-actions { display: flex; flex-wrap: wrap; gap: 11px; }

/* BUTTONS */
.expense-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 38px;
    padding: 9px 14px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-family: inherit;
    font-size: .79rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: all .18s ease;
}
.expense-btn:hover { transform: translateY(-2px); }
.expense-btn-primary {
    color: #fff !important;
    background: linear-gradient(135deg, #85563b, #4A2616);
    box-shadow: 0 4px 12px rgba(74,38,22,.13);
}
.expense-btn-primary:hover {
    color: #fff !important;
    box-shadow: 0 7px 16px rgba(74,38,22,.2);
}
.expense-btn-light {
    color: #65412d;
    border-color: var(--line);
    background: #fffaf5;
}
.expense-btn-light:hover {
    color: var(--brown);
    border-color: #d8bda7;
    background: #f7eee4;
}
.expense-btn-danger {
    color: #995044;
    border-color: #f0d8d3;
    background: #fff3f0;
}
.expense-btn-danger:hover {
    color: #853d32;
    background: #fbe2dd;
}
.expense-btn-small {
    min-height: 31px;
    padding: 6px 9px;
    font-size: .71rem;
}

/* SUMMARY CARDS */
.expense-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}
.expense-stat {
    position: relative;
    min-width: 0;
    overflow: hidden;
    padding: 20px;
    border: 1px solid var(--line);
    border-radius: 15px;
    background: var(--paper);
    box-shadow: 0 4px 16px rgba(74,38,22,.035);
    transition: transform .18s, box-shadow .18s;
}
.expense-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(74,38,22,.075);
}
.expense-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.expense-stat-label {
    color: var(--muted);
    font-size: .78rem;
    font-weight: 700;
}
.expense-stat-icon {
    display: grid;
    place-items: center;
    width: 41px;
    height: 41px;
    flex-shrink: 0;
    border-radius: 12px;
    color: var(--brown);
    background: var(--cream);
    font-size: 1.08rem;
}
.expense-stat h3 {
    margin: 14px 0 4px;
    color: var(--brown);
    font-size: clamp(1.15rem, 2vw, 1.55rem);
    font-weight: 800;
    overflow-wrap: anywhere;
}
.expense-stat small { color: var(--muted); font-size: .73rem; }

/* PANELS */
.expense-panel {
    margin-bottom: 23px;
    padding: 24px;
    border: 1px solid var(--line);
    border-radius: 17px;
    background: var(--paper);
    box-shadow: 0 5px 18px rgba(74,38,22,.035);
}
.expense-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 21px;
}
.expense-panel-title { display: flex; align-items: center; gap: 12px; }
.expense-panel-icon {
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 12px;
    color: var(--brown);
    background: var(--cream);
    font-size: 1.1rem;
}
.expense-panel-header h3 {
    margin: 0 0 4px;
    color: var(--brown);
    font-family: 'DM Serif Display', Georgia, serif;
    font-size: 1.4rem;
    font-weight: 400;
}
.expense-panel-header p { margin: 0; color: var(--muted); font-size: .79rem; }

/* FILTERS */
.expense-filter-box {
    padding: 17px;
    margin-bottom: 20px;
    border: 1px solid #eee1d5;
    border-radius: 13px;
    background: #fcf8f3;
}
.expense-filter-heading {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 13px;
    color: var(--brown);
    font-size: .79rem;
    font-weight: 800;
}
.expense-search-row {
    display: grid;
    grid-template-columns: minmax(220px, 2fr) minmax(150px, 1fr) minmax(140px, 1fr) auto auto;
    gap: 10px;
    align-items: center;
}
.expense-input-wrap { position: relative; min-width: 0; }
.expense-input-wrap > i {
    position: absolute;
    top: 50%;
    left: 13px;
    z-index: 1;
    color: #a48b7b;
    font-size: .9rem;
    transform: translateY(-50%);
    pointer-events: none;
}
.expense-input-wrap input,
.expense-input-wrap select {
    width: 100%;
    min-width: 0;
    min-height: 43px;
    padding: 10px 12px 10px 36px;
    border: 1px solid #e7d8ca;
    border-radius: 9px;
    outline: none;
    color: var(--text);
    background: #fff;
    font-family: inherit;
    font-size: .78rem;
    transition: border-color .18s, box-shadow .18s;
}
.expense-input-wrap input:focus,
.expense-input-wrap select:focus,
.expense-date-row input:focus {
    border-color: #9b7155;
    box-shadow: 0 0 0 3px rgba(117,69,47,.09);
}
.expense-input-wrap input::placeholder { color: #ad9a8e; }
.expense-date-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 11px;
}
.expense-date-label {
    display: block;
    margin-bottom: 5px;
    color: #806757;
    font-size: .7rem;
    font-weight: 700;
}
.expense-date-row input {
    width: 100%;
    min-height: 39px;
    padding: 8px 10px;
    border: 1px solid #e7d8ca;
    border-radius: 8px;
    outline: none;
    color: var(--text);
    background: white;
    font-family: inherit;
    font-size: .77rem;
}
.expense-search-btn,
.expense-reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 43px;
    padding: 10px 15px;
    border-radius: 9px;
    font-family: inherit;
    font-size: .77rem;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
    transition: all .18s;
}
.expense-search-btn {
    border: 0;
    color: white;
    background: var(--brown);
    cursor: pointer;
}
.expense-search-btn:hover { background: #633a25; }
.expense-reset-btn {
    border: 1px solid #e7d8ca;
    color: var(--brown);
    background: white;
}
.expense-reset-btn:hover { background: #f5eadf; }

/* TABLE */
.expense-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--line);
    border-radius: 12px;
}
.expense-table {
    width: 100%;
    min-width: 1120px;
    border-collapse: separate;
    border-spacing: 0;
}
.expense-table th {
    padding: 14px 12px;
    border-bottom: 1px solid var(--line);
    color: #68442f;
    background: #f6ecdf;
    text-align: left;
    font-size: .69rem;
    font-weight: 800;
    letter-spacing: .45px;
    text-transform: uppercase;
    white-space: nowrap;
}
.expense-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #f1e7df;
    color: var(--text);
    font-size: .79rem;
    vertical-align: middle;
}
.expense-table tbody tr:last-child td { border-bottom: 0; }
.expense-table tbody tr:hover { background: #fff8f0; }
.expense-number { color: var(--brown); font-size: .77rem; font-weight: 800; white-space: nowrap; }
.expense-description strong {
    display: block;
    max-width: 250px;
    color: var(--brown);
    font-size: .81rem;
    font-weight: 700;
}
.expense-description small {
    display: block;
    margin-top: 4px;
    color: var(--muted);
    font-size: .7rem;
}
.expense-category-tag {
    display: inline-block;
    padding: 5px 9px;
    border: 1px solid #eadbca;
    border-radius: 7px;
    color: #65412d;
    background: #f7eee4;
    font-size: .7rem;
    font-weight: 700;
}
.expense-amount { color: var(--brown); font-weight: 800; white-space: nowrap; }
.expense-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: .69rem;
    font-weight: 800;
    white-space: nowrap;
}
.expense-status.paid { color: #287348; background: #e6f4e9; }
.expense-status.unpaid { color: #995044; background: #fff0ed; }
.expense-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}
.expense-actions form,
.expense-category-actions form { margin: 0; }
.expense-empty {
    padding: 40px 20px !important;
    color: var(--muted) !important;
    text-align: center;
}
.expense-empty strong {
    display: block;
    margin-bottom: 7px;
    color: var(--brown);
    font-size: .98rem;
}
.expense-pagination { margin-top: 19px; }

/* CATEGORY */
.expense-category-list { display: grid; gap: 10px; }
.expense-category-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 15px;
    border: 1px solid var(--line);
    border-radius: 11px;
    background: white;
    transition: border-color .18s, background .18s;
}
.expense-category-row:hover { border-color: #d8bda7; background: #fffaf5; }
.expense-category-info { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
.expense-category-info strong { color: var(--brown); font-size: .85rem; }
.expense-category-info small { color: var(--muted); font-size: .74rem; }
.expense-category-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; }
.expense-category-status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: .68rem;
    font-weight: 800;
}
.expense-category-status.active { color: #287348; background: #e6f4e9; }
.expense-category-status.inactive { color: #995044; background: #fff0ed; }

/* MODAL */
.expense-category-modal .modal-content {
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 15px;
}
.expense-category-modal .modal-header { color: white; background: var(--brown); }
.expense-category-modal .modal-title { font-family: 'DM Serif Display', Georgia, serif; }
.expense-category-modal .modal-body { padding: 22px; }
.expense-category-modal label {
    display: block;
    margin-bottom: 6px;
    color: var(--brown);
    font-size: .8rem;
    font-weight: 700;
}
.expense-category-modal .form-control,
.expense-category-modal .form-select { border-color: var(--line); border-radius: 9px; font-size: .84rem; }
.expense-category-modal .modal-footer { border-top-color: var(--line); background: #fffaf5; }
.expense-alert { margin-bottom: 18px; padding: 13px 16px; border-radius: 10px; font-size: .84rem; }

/* RESPONSIVE */
@media (max-width: 1200px) {
    .expense-search-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .expense-search-row .expense-input-wrap:first-child { grid-column: 1 / -1; }
    .expense-search-row .expense-search-btn,
    .expense-search-row .expense-reset-btn { width: 100%; }
}
@media (max-width: 900px) {
    .expense-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
    .expense-hero { padding: 24px 20px; }
    .expense-hero h2 { font-size: 1.65rem; }
    .expense-hero::after { right: 5px; font-size: 150px; }
    .expense-panel { padding: 16px; }
    .expense-search-row { grid-template-columns: 1fr; }
    .expense-search-row .expense-input-wrap:first-child { grid-column: auto; }
    .expense-date-row { grid-template-columns: 1fr; }
    .expense-stats { gap: 10px; }
    .expense-stat { padding: 14px; }
    .expense-stat h3 { font-size: 1.1rem; }
    .expense-stat-icon { width: 34px; height: 34px; }
    .expense-category-row { align-items: flex-start; }
    .expense-category-actions { width: 100%; }
}
</style>

<div class="expense-page">

    {{-- HERO --}}
    <section class="expense-hero">
        <div class="expense-hero-content">

            <span class="expense-eyebrow">
                <i class="bi bi-graph-up-arrow"></i>
                Finance &amp; Operations
            </span>

            <h2>Expense Management</h2>

            <p>
                Manage your bakery's daily spending with ease.
                Record expenses, organise categories and monitor payment activity
                from one central dashboard.
            </p>

            <div class="expense-hero-actions">

                <a href="{{ route('admin.expenses.create') }}"
                   target="_blank"
                   rel="noopener"
                   class="expense-btn expense-btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    Add New Expense
                </a>

                <a href="{{ route('admin.expenses.categories.create') }}"
                   target="_blank"
                   rel="noopener"
                   class="expense-btn expense-btn-light">
                    <i class="bi bi-tags"></i>
                    Create Category
                </a>

            </div>
        </div>
    </section>

    {{-- SUMMARY CARDS --}}
    <section class="expense-stats">

        <div class="expense-stat">
            <div class="expense-stat-top">
                <span class="expense-stat-label">Total Expenses</span>
                <span class="expense-stat-icon"><i class="bi bi-wallet2"></i></span>
            </div>
            <h3>₹{{ number_format((float) $totalExpenses, 2) }}</h3>
            <small>{{ $expenseCount }} expense record(s)</small>
        </div>

        <div class="expense-stat">
            <div class="expense-stat-top">
                <span class="expense-stat-label">Paid Expenses</span>
                <span class="expense-stat-icon"><i class="bi bi-check-circle"></i></span>
            </div>
            <h3>₹{{ number_format((float) $paidExpenses, 2) }}</h3>
            <small>Successfully paid expenses</small>
        </div>

        <div class="expense-stat">
            <div class="expense-stat-top">
                <span class="expense-stat-label">Unpaid Expenses</span>
                <span class="expense-stat-icon"><i class="bi bi-clock-history"></i></span>
            </div>
            <h3>₹{{ number_format((float) $unpaidExpenses, 2) }}</h3>
            <small>Payments awaiting settlement</small>
        </div>

        <div class="expense-stat">
            <div class="expense-stat-top">
                <span class="expense-stat-label">This Month</span>
                <span class="expense-stat-icon"><i class="bi bi-calendar2-month"></i></span>
            </div>
            <h3>₹{{ number_format((float) $thisMonthExpenses, 2) }}</h3>
            <small>Expenses recorded this month</small>
        </div>

    </section>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success expense-alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger expense-alert">
            <i class="bi bi-exclamation-circle-fill me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger expense-alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ALL EXPENSES --}}
    <section class="expense-panel">

        <div class="expense-panel-header">
            <div class="expense-panel-title">
                <span class="expense-panel-icon"><i class="bi bi-receipt"></i></span>
                <div>
                    <h3>All Expenses</h3>
                    <p>Review, search, filter and manage your expense records.</p>
                </div>
            </div>

            <a href="{{ route('admin.expenses.export', request()->query()) }}"
               class="expense-btn expense-btn-light">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                Export CSV
            </a>
        </div>

        {{-- SEARCH AND FILTERS --}}
        <div class="expense-filter-box">

            <div class="expense-filter-heading">
                <i class="bi bi-funnel"></i>
                Search &amp; Filter Expenses
            </div>

            <form method="GET" action="{{ route('admin.expenses.index') }}">

                <div class="expense-search-row">

                    <div class="expense-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               placeholder="Search expense number, description or category..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="expense-input-wrap">
                        <i class="bi bi-tags"></i>
                        <select name="expense_category_id">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('expense_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="expense-input-wrap">
                        <i class="bi bi-credit-card"></i>
                        <select name="payment_status">
                            <option value="">All Payments</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>
                                Paid
                            </option>
                            <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>
                                Unpaid
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="expense-search-btn">
                        <i class="bi bi-search"></i>
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.expenses.index') }}" class="expense-reset-btn">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>

                </div>

                <div class="expense-date-row">
                    <div>
                        <label class="expense-date-label" for="expense-start-date">From Date</label>
                        <input type="date"
                               id="expense-start-date"
                               name="start_date"
                               value="{{ request('start_date') }}">
                    </div>

                    <div>
                        <label class="expense-date-label" for="expense-end-date">To Date</label>
                        <input type="date"
                               id="expense-end-date"
                               name="end_date"
                               value="{{ request('end_date') }}">
                    </div>
                </div>

            </form>
        </div>

        {{-- EXPENSE TABLE --}}
        <div class="expense-table-wrap">

            <table class="expense-table">
                <thead>
                    <tr>
                        <th>Expense No.</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Branch</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Receipt</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($expenses as $expense)
                        <tr>

                            <td>
                                <span class="expense-number">{{ $expense->expense_no }}</span>
                            </td>

                            <td>{{ $expense->expense_date?->format('d M Y') ?? '—' }}</td>

                            <td>
                                <div class="expense-description">
                                    <strong>{{ $expense->description }}</strong>
                                    @if($expense->payment_reference)
                                        <small>Ref: {{ $expense->payment_reference }}</small>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="expense-category-tag">
                                    {{ $expense->category?->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            <td>{{ $expense->branch?->branch_name ?? '—' }}</td>

                            <td>
                                <span class="expense-amount">
                                    ₹{{ number_format((float) $expense->amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="expense-status {{ $expense->payment_status }}">
                                    <i class="bi {{ $expense->payment_status === 'paid' ? 'bi-check-circle-fill' : 'bi-clock-fill' }}"></i>
                                    {{ ucfirst($expense->payment_status) }}
                                </span>

                                @if($expense->payment_method)
                                    <small style="display:block;color:#927b6e;margin-top:5px;">
                                        {{ ucwords(str_replace('_', ' ', $expense->payment_method)) }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                @if($expense->receipt_path)
                                    <a href="{{ asset('storage/' . $expense->receipt_path) }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="expense-btn expense-btn-light expense-btn-small">
                                        <i class="bi bi-paperclip"></i>
                                        Receipt
                                    </a>
                                @else
                                    <span style="color:#927b6e;font-size:.74rem;">No receipt</span>
                                @endif
                            </td>

                            <td>
                                <div class="expense-actions">

                                    <a href="{{ route('admin.expenses.show', $expense->id) }}"
                                       class="expense-btn expense-btn-light expense-btn-small">
                                        <i class="bi bi-eye"></i>
                                        View
                                    </a>

                                    <a href="{{ route('admin.expenses.edit', $expense->id) }}"
                                       class="expense-btn expense-btn-light expense-btn-small">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.expenses.status', $expense->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="payment_status"
                                               value="{{ $expense->payment_status === 'paid' ? 'unpaid' : 'paid' }}">

                                        <button type="submit"
                                                class="expense-btn expense-btn-small {{ $expense->payment_status === 'paid' ? 'expense-btn-danger' : 'expense-btn-primary' }}"
                                                onclick="return confirm('Change this expense payment status?');">
                                            <i class="bi {{ $expense->payment_status === 'paid' ? 'bi-arrow-counterclockwise' : 'bi-check2-circle' }}"></i>
                                            {{ $expense->payment_status === 'paid' ? 'Mark Unpaid' : 'Mark Paid' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.expenses.destroy', $expense->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this expense?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="expense-btn expense-btn-danger expense-btn-small">
                                            <i class="bi bi-trash3"></i>
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="expense-empty">
                                <strong>
                                    <i class="bi bi-receipt-cutoff"></i>
                                    No Expenses Found
                                </strong>
                                Try changing your filters or create your first expense.
                                <div style="margin-top:14px;">
                                    <a href="{{ route('admin.expenses.create') }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="expense-btn expense-btn-primary">
                                        <i class="bi bi-plus-circle"></i>
                                        Add First Expense
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="expense-pagination">
            {{ $expenses->withQueryString()->links() }}
        </div>

    </section>

    {{-- EXPENSE CATEGORIES --}}
    <section class="expense-panel">

        <div class="expense-panel-header">

            <div class="expense-panel-title">
                <span class="expense-panel-icon"><i class="bi bi-tags"></i></span>
                <div>
                    <h3>Expense Categories</h3>
                    <p>Manage and organise your company's expense categories.</p>
                </div>
            </div>

            <a href="{{ route('admin.expenses.categories.create') }}"
               target="_blank"
               rel="noopener"
               class="expense-btn expense-btn-primary">
                <i class="bi bi-plus-circle"></i>
                Add Category
            </a>

        </div>

        <div class="expense-category-list">

            @forelse($categories as $category)

                <div class="expense-category-row">

                    <div class="expense-category-info">
                        <strong>{{ $category->name }}</strong>
                        <small>{{ $category->description ?: 'No description provided' }}</small>
                    </div>

                    <div class="expense-category-actions">

                        <span class="expense-category-status {{ $category->status ? 'active' : 'inactive' }}">
                            {{ $category->status ? 'Active' : 'Inactive' }}
                        </span>

                        <button type="button"
                                class="expense-btn expense-btn-light expense-btn-small"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal-{{ $category->id }}">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <form method="POST"
                              action="{{ route('admin.expenses.categories.destroy', $category->id) }}"
                              onsubmit="return confirm('Delete this category? Categories linked to expenses cannot be deleted.');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="expense-btn expense-btn-danger expense-btn-small">
                                <i class="bi bi-trash3"></i>
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

                {{-- EDIT CATEGORY MODAL --}}
                <div class="modal fade expense-category-modal"
                     id="editCategoryModal-{{ $category->id }}"
                     tabindex="-1"
                     aria-labelledby="editCategoryLabel-{{ $category->id }}"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form method="POST"
                                  action="{{ route('admin.expenses.categories.update', $category->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="modal-header">
                                    <h5 class="modal-title" id="editCategoryLabel-{{ $category->id }}">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        Edit Expense Category
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label for="category-name-{{ $category->id }}">
                                            Category Name <span class="text-danger">*</span>
                                        </label>

                                        <input type="text"
                                               class="form-control"
                                               id="category-name-{{ $category->id }}"
                                               name="name"
                                               value="{{ $category->name }}"
                                               maxlength="100"
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="category-description-{{ $category->id }}">
                                            Description
                                        </label>

                                        <textarea class="form-control"
                                                  id="category-description-{{ $category->id }}"
                                                  name="description"
                                                  rows="3">{{ $category->description }}</textarea>
                                    </div>

                                    <div>
                                        <label for="category-status-{{ $category->id }}">Status</label>

                                        <select class="form-select"
                                                id="category-status-{{ $category->id }}"
                                                name="status"
                                                required>
                                            <option value="1" {{ $category->status ? 'selected' : '' }}>
                                                Active
                                            </option>
                                            <option value="0" {{ ! $category->status ? 'selected' : '' }}>
                                                Inactive
                                            </option>
                                        </select>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button"
                                            class="expense-btn expense-btn-light"
                                            data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit" class="expense-btn expense-btn-primary">
                                        <i class="bi bi-check2-circle"></i>
                                        Save Changes
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

            @empty

                <div class="expense-empty">
                    <strong>No Expense Categories Found</strong>
                    Create your first expense category to organise your spending.
                    <div style="margin-top:14px;">
                        <a href="{{ route('admin.expenses.categories.create') }}"
                           target="_blank"
                           rel="noopener"
                           class="expense-btn expense-btn-primary">
                            <i class="bi bi-plus-circle"></i>
                            Create First Category
                        </a>
                    </div>
                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
