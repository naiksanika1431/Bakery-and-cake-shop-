@extends('layouts.admin.app')

@section('title', 'Create Expense Category')
@section('page-heading', 'Create Expense Category')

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
    max-width: 760px;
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
textarea.expense-control { min-height: 115px; resize: vertical; }
.expense-field { margin-bottom: 19px; }
.expense-help { margin-top: 6px; color: var(--muted); font-size: .78rem; }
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
            <i class="bi bi-tags me-1"></i> Finance Management
        </div>
        <h2>Create Expense Category</h2>
        <p>Organise bakery expenses into categories for easier tracking and reporting.</p>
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
        <h4><i class="bi bi-folder-plus me-2"></i>Category Information</h4>

        <form method="POST" action="{{ route('admin.expenses.categories.store') }}">
            @csrf

            <div class="expense-field">
                <label class="expense-label" for="name">
                    Category Name <span class="text-danger">*</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       class="expense-control"
                       value="{{ old('name') }}"
                       maxlength="100"
                       placeholder="Example: Electricity, Rent, Raw Materials"
                       required>
                <div class="expense-help">Choose a clear name that can be reused when recording expenses.</div>
            </div>

            <div class="expense-field">
                <label class="expense-label" for="description">Description</label>
                <textarea name="description"
                          id="description"
                          class="expense-control"
                          placeholder="Optional details about this category">{{ old('description') }}</textarea>
            </div>

            <div class="expense-actions">
                <a href="{{ route('admin.expenses.index') }}" class="expense-btn expense-btn-light">
                    <i class="bi bi-arrow-left"></i> Back to Expenses
                </a>
                <button type="submit" class="expense-btn expense-btn-primary">
                    <i class="bi bi-check-circle"></i> Save Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
