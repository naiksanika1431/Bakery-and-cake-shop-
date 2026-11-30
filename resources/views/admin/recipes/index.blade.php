
@extends('layouts.admin.app')

@section('title', 'Recipe Management')
@section('page-heading', 'Recipe Dashboard')

@section('content')

<style>
.recipe-page {
    --rp-brown: #4A2616;
    --rp-brown-light: #75452f;
    --rp-cream: #f9efe3;
    --rp-paper: #fffaf4;
    --rp-text: #4a2f26;
    --rp-muted: #92796d;
    --rp-line: #ead8c8;
    --rp-caramel: #d9a066;
    color: var(--rp-text);
    font-family: 'DM Sans', sans-serif;
}

.recipe-page * { box-sizing: border-box; }

/* Page heading */
.recipe-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.recipe-heading h2 {
    color: var(--rp-brown);
    font-family: 'DM Serif Display', serif;
    font-size: 1.65rem;
    margin: 0 0 5px;
}

.recipe-heading p {
    color: var(--rp-muted);
    margin: 0;
    font-size: .9rem;
}

/* Hero */
.recipe-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #4A2616 0%, #75452f 65%, #956344 100%);
    color: #fffaf4;
    padding: 30px 32px;
    border-radius: 18px;
    margin-bottom: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    box-shadow: 0 8px 22px rgba(74, 38, 22, .12);
}

.recipe-hero::after {
    content: "";
    position: absolute;
    width: 230px;
    height: 230px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    right: 75px;
    top: -125px;
    box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                0 0 0 50px rgba(255,255,255,.025);
    pointer-events: none;
}

.recipe-hero-content {
    position: relative;
    z-index: 1;
}

.recipe-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #f3d7bd;
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.recipe-hero h2 {
    color: #fffaf4;
    font-family: 'DM Serif Display', serif;
    font-size: 2rem;
    margin: 0 0 8px;
}

.recipe-hero p {
    color: #f3dfd0;
    margin: 0;
    font-size: .92rem;
    max-width: 550px;
}

/* Hero actions */
.recipe-hero-actions {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    flex-shrink: 0;
}

.recipe-hero-action,
.recipe-batch-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 17px;
    border-radius: 10px;
    text-decoration: none;
    font-size: .86rem;
    font-weight: 700;
    white-space: nowrap;
    transition: .2s ease;
}

.recipe-hero-action {
    background: #fffaf4;
    color: var(--rp-brown);
}

.recipe-hero-action:hover {
    background: #f4dfca;
    color: var(--rp-brown);
    transform: translateY(-2px);
}

.recipe-batch-action {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.45);
    color: #fffaf4;
}

.recipe-batch-action:hover {
    background: rgba(255,255,255,.23);
    color: #fffaf4;
    transform: translateY(-2px);
}

/* Statistics */
.recipe-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 23px;
}

.recipe-stat {
    position: relative;
    background: var(--rp-paper);
    border: 1px solid var(--rp-line);
    border-radius: 15px;
    padding: 19px;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    transition: .2s ease;
}

.recipe-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(74,38,22,.07);
    border-color: #d8b89c;
}

.recipe-stat-icon {
    width: 47px;
    height: 47px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    background: var(--rp-cream);
    color: var(--rp-brown);
    font-size: 1.3rem;
    flex-shrink: 0;
}

.recipe-stat-info { min-width: 0; }

.recipe-stat-label {
    display: block;
    color: var(--rp-muted);
    font-size: .78rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.recipe-stat h3 {
    color: var(--rp-brown);
    font-size: 1.55rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
}

/* Main panel */
.recipe-panel {
    background: var(--rp-paper);
    border: 1px solid var(--rp-line);
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(74,38,22,.035);
}

.recipe-panel-header {
    padding: 21px 23px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid var(--rp-line);
}

.recipe-panel-header h3 {
    color: var(--rp-brown);
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0 0 5px;
}

.recipe-panel-header p {
    color: var(--rp-muted);
    font-size: .84rem;
    margin: 0;
}

.recipe-count {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 8px;
    background: var(--rp-cream);
    color: var(--rp-brown);
    font-size: .78rem;
    font-weight: 700;
    white-space: nowrap;
}

/* Filters */
.recipe-filter-area {
    padding: 17px 23px;
    border-bottom: 1px solid var(--rp-line);
}

.recipe-filter {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) 180px 160px auto;
    gap: 11px;
}

.recipe-input-wrap { position: relative; }

.recipe-input-wrap i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--rp-muted);
    pointer-events: none;
}

.recipe-filter input,
.recipe-filter select {
    width: 100%;
    height: 43px;
    border: 1px solid var(--rp-line);
    background: #fff;
    border-radius: 9px;
    padding: 9px 12px;
    color: var(--rp-text);
    font-family: inherit;
    font-size: .84rem;
    outline: none;
    transition: .2s ease;
}

.recipe-filter input { padding-left: 37px; }

.recipe-filter input:focus,
.recipe-filter select:focus {
    border-color: var(--rp-caramel);
    box-shadow: 0 0 0 3px rgba(217,160,102,.13);
}

.recipe-filter button {
    height: 43px;
    border: 0;
    border-radius: 9px;
    padding: 0 19px;
    background: var(--rp-brown);
    color: white;
    font-family: inherit;
    font-size: .84rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: .2s ease;
}

.recipe-filter button:hover { background: var(--rp-brown-light); }

/* Table */
.recipe-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.recipe-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.recipe-table thead th {
    background: #f8eee3;
    color: var(--rp-brown);
    font-size: .73rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .055em;
    padding: 14px 17px;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid var(--rp-line);
}

.recipe-table tbody td {
    padding: 16px 17px;
    border-bottom: 1px solid #f0e5da;
    font-size: .85rem;
    vertical-align: middle;
}

.recipe-table tbody tr { transition: background .15s ease; }
.recipe-table tbody tr:hover { background: #fff6ed; }
.recipe-table tbody tr:last-child td { border-bottom: 0; }

.recipe-name {
    color: var(--rp-brown);
    font-weight: 700;
    font-size: .9rem;
    margin-bottom: 4px;
}

.recipe-code {
    color: var(--rp-muted);
    font-size: .74rem;
    font-weight: 500;
}

.recipe-product {
    color: var(--rp-text);
    font-weight: 600;
}

.recipe-muted {
    color: var(--rp-muted);
    font-size: .76rem;
    margin-top: 4px;
}

.recipe-branch {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--rp-text);
    font-size: .82rem;
}

.recipe-branch i { color: var(--rp-muted); }

.recipe-cost {
    color: var(--rp-brown);
    font-weight: 700;
    white-space: nowrap;
}

.recipe-version {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 7px;
    background: #f4e9dd;
    color: var(--rp-brown);
    font-size: .76rem;
    font-weight: 700;
}

/* Status badges */
.recipe-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: .73rem;
    font-weight: 700;
    text-transform: capitalize;
    white-space: nowrap;
}

.recipe-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.recipe-status.active {
    background: #e5f2e8;
    color: #28643a;
}

.recipe-status.draft {
    background: #fff0d9;
    color: #94601d;
}

.recipe-status.inactive {
    background: #f4e5e2;
    color: #934d42;
}

/* View action */
.recipe-view-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: var(--rp-brown-light);
    text-decoration: none;
    font-size: .81rem;
    font-weight: 700;
    padding: 8px 11px;
    border: 1px solid var(--rp-line);
    border-radius: 8px;
    white-space: nowrap;
    transition: .2s ease;
}

.recipe-view-btn:hover {
    background: var(--rp-brown);
    border-color: var(--rp-brown);
    color: white;
}

/* Empty state */
.recipe-empty {
    text-align: center;
    padding: 55px 20px !important;
    color: var(--rp-muted);
}

.recipe-empty-icon {
    width: 65px;
    height: 65px;
    border-radius: 18px;
    background: var(--rp-cream);
    color: var(--rp-brown-light);
    display: grid;
    place-items: center;
    font-size: 1.8rem;
    margin: 0 auto 15px;
}

.recipe-empty strong {
    display: block;
    color: var(--rp-brown);
    font-size: 1rem;
    margin-bottom: 6px;
}

.recipe-empty p {
    font-size: .84rem;
    margin: 0 0 17px;
}

.recipe-empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--rp-brown);
    color: white;
    padding: 10px 16px;
    border-radius: 9px;
    text-decoration: none;
    font-size: .83rem;
    font-weight: 700;
}

.recipe-empty-btn:hover {
    background: var(--rp-brown-light);
    color: white;
}

/* Pagination */
.recipe-pagination {
    padding: 15px 22px;
    border-top: 1px solid var(--rp-line);
    background: #fffdf9;
}

.recipe-pagination nav { margin: 0; }

/* Responsive */
@media(max-width: 1050px) {
    .recipe-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .recipe-filter { grid-template-columns: 1fr 1fr; }

    .recipe-hero {
        align-items: flex-start;
        flex-direction: column;
    }

    .recipe-hero-actions {
        justify-content: flex-start;
    }
}

@media(max-width: 600px) {
    .recipe-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .recipe-hero { padding: 23px 20px; }

    .recipe-hero h2 { font-size: 1.65rem; }

    .recipe-hero-actions {
        width: 100%;
        flex-direction: column;
    }

    .recipe-hero-actions a { width: 100%; }

    .recipe-stats { gap: 10px; }

    .recipe-stat {
        padding: 13px 11px;
        gap: 9px;
    }

    .recipe-stat-icon {
        width: 37px;
        height: 37px;
        font-size: 1.05rem;
        border-radius: 10px;
    }

    .recipe-stat-label { font-size: .7rem; }
    .recipe-stat h3 { font-size: 1.2rem; }

    .recipe-panel-header { padding: 17px; }
    .recipe-filter-area { padding: 15px 17px; }
    .recipe-filter { grid-template-columns: 1fr; }
    .recipe-filter button { width: 100%; }
}
</style>

<div class="recipe-page">

    {{-- Page introduction --}}
    <div class="recipe-heading">
        <div>
            <h2>Recipe Management</h2>
            <p>Manage recipes, ingredients and bakery production costs.</p>
        </div>
    </div>

    {{-- Hero --}}
    <section class="recipe-hero">

        <div class="recipe-hero-content">
            <div class="recipe-hero-label">
                <i class="bi bi-stars"></i>
                Bakery Operations
            </div>

            <h2>Your Recipe Collection</h2>

            <p>
                Organize your bakery recipes, track ingredient costs and maintain
                consistent product quality across your branches.
            </p>
        </div>

        {{-- Hero actions --}}
        <div class="recipe-hero-actions">

            <a href="{{ route('admin.recipes.batch-calculator') }}"
               class="recipe-batch-action">
                <i class="bi bi-calculator"></i>
                Batch Calculator
            </a>

            <a href="{{ route('admin.recipes.create') }}"
               class="recipe-hero-action">
                <i class="bi bi-plus-lg"></i>
                Create New Recipe
            </a>

        </div>

    </section>

    {{-- Statistics --}}
    <section class="recipe-stats">

        <div class="recipe-stat">
            <div class="recipe-stat-icon">
                <i class="bi bi-journal-bookmark"></i>
            </div>
            <div class="recipe-stat-info">
                <span class="recipe-stat-label">Total Recipes</span>
                <h3>{{ number_format($stats['total']) }}</h3>
            </div>
        </div>

        <div class="recipe-stat">
            <div class="recipe-stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="recipe-stat-info">
                <span class="recipe-stat-label">Active Recipes</span>
                <h3>{{ number_format($stats['active']) }}</h3>
            </div>
        </div>

        <div class="recipe-stat">
            <div class="recipe-stat-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="recipe-stat-info">
                <span class="recipe-stat-label">Ingredients Used</span>
                <h3>{{ number_format($stats['ingredients']) }}</h3>
            </div>
        </div>

        <div class="recipe-stat">
            <div class="recipe-stat-icon">
                <i class="bi bi-currency-rupee"></i>
            </div>
            <div class="recipe-stat-info">
                <span class="recipe-stat-label">Average Recipe Cost</span>
                <h3>₹{{ number_format($stats['average_cost'], 2) }}</h3>
            </div>
        </div>

    </section>

    {{-- Recipes table --}}
    <section class="recipe-panel">

        <div class="recipe-panel-header">
            <div>
                <h3>All Recipes</h3>
                <p>View, search and manage your bakery recipes.</p>
            </div>

            <span class="recipe-count">
                <i class="bi bi-collection"></i>
                {{ number_format($recipes->total()) }} Recipes
            </span>
        </div>

        {{-- Filters --}}
        <div class="recipe-filter-area">
            <form method="GET"
                  action="{{ route('admin.recipes.index') }}"
                  class="recipe-filter">

                <div class="recipe-input-wrap">
                    <i class="bi bi-search"></i>
                    <input
                        type="search"
                        name="search"
                        placeholder="Search recipe name or code..."
                        value="{{ request('search') }}"
                    >
                </div>

                <select name="category">
                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category }}"
                            @selected(request('category') == $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="active"
                        @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="draft"
                        @selected(request('status') === 'draft')>
                        Draft
                    </option>
                    <option value="inactive"
                        @selected(request('status') === 'inactive')>
                        Inactive
                    </option>
                </select>

                <button type="submit">
                    <i class="bi bi-funnel"></i>
                    Apply Filters
                </button>

            </form>
        </div>

        {{-- Table --}}
        <div class="recipe-table-wrap">
            <table class="recipe-table">

                <thead>
                    <tr>
                        <th>Recipe Details</th>
                        <th>Finished Product</th>
                        <th>Branch</th>
                        <th>Manufacturing Cost</th>
                        <th>Version</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recipes as $recipe)

                        <tr>
                            <td>
                                <div class="recipe-name">
                                    {{ $recipe->recipe_name }}
                                </div>

                                <div class="recipe-code">
                                    {{ $recipe->recipe_code }}
                                </div>
                            </td>

                            <td>
                                <div class="recipe-product">
                                    {{ $recipe->productVariant?->product?->name ?? '—' }}
                                </div>

                                <div class="recipe-muted">
                                    {{ $recipe->productVariant?->variant_name ?? '' }}
                                </div>
                            </td>

                            <td>
                                <span class="recipe-branch">
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $recipe->branch?->branch_name ?? 'Central Recipe' }}
                                </span>
                            </td>

                            <td class="recipe-cost">
                                ₹{{ number_format((float) $recipe->manufacturing_cost, 2) }}
                            </td>

                            <td>
                                <span class="recipe-version">
                                    v{{ $recipe->version }}
                                </span>
                            </td>

                            <td>
                                <span class="recipe-status {{ $recipe->status }}">
                                    {{ $recipe->status }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.recipes.show', $recipe) }}"
                                   class="recipe-view-btn">
                                    View Details
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="recipe-empty">

                                <div class="recipe-empty-icon">
                                    <i class="bi bi-journal-plus"></i>
                                </div>

                                <strong>No Recipes Found</strong>

                                <p>
                                    No recipes match your current filters.
                                    Create a new recipe to get started.
                                </p>

                                <a href="{{ route('admin.recipes.create') }}"
                                   class="recipe-empty-btn">
                                    <i class="bi bi-plus-lg"></i>
                                    Create Your First Recipe
                                </a>

                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($recipes->hasPages())
            <div class="recipe-pagination">
                {{ $recipes->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
