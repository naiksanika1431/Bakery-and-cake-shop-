
@extends('layouts.admin.app')

@section('title', 'Recipe Batch Calculator')
@section('page-heading', 'Batch Calculator')

@section('content')

<style>
.batch-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    --caramel: #d9a066;
    color: var(--text);
}

/* Top navigation */
.bc-topbar {
    display: flex;
    align-items: center;
    margin-bottom: 18px;
}

.bc-back {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 10px 16px;
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 10px;
    color: var(--brown);
    font-size: .86rem;
    font-weight: 800;
    text-decoration: none;
    transition: all .2s ease;
}

.bc-back:hover {
    background: var(--cream);
    color: var(--brown-light);
    transform: translateX(-3px);
}

/* Hero */
.bc-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    background: linear-gradient(125deg, #4A2616, #75452f);
    color: #fffaf4;
    padding: 30px;
    border-radius: 18px;
    margin-bottom: 22px;
    box-shadow: 0 8px 22px rgba(74,38,22,.12);
}

.bc-hero::after {
    content: '';
    position: absolute;
    width: 230px;
    height: 230px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    right: -55px;
    top: -110px;
    box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                0 0 0 50px rgba(255,255,255,.025);
}

.bc-hero-content {
    position: relative;
    z-index: 1;
}

.bc-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 11px;
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    color: #f7dfc9;
    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.bc-hero h2 {
    color: #fffaf4;
    margin: 0 0 8px;
    font-family: 'DM Serif Display', serif;
    font-size: 2rem;
}

.bc-hero p {
    color: #f3dfd0;
    margin: 0;
    max-width: 580px;
    font-size: .9rem;
    line-height: 1.6;
}

.bc-hero-icon {
    position: relative;
    z-index: 1;
    width: 76px;
    height: 76px;
    min-width: 76px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.18);
    font-size: 2rem;
    color: #fff0df;
}

/* Panels */
.bc-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 23px;
    margin-bottom: 20px;
    box-shadow: 0 4px 14px rgba(74,38,22,.035);
}

.bc-panel-heading {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 20px;
}

.bc-heading-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: var(--cream);
    color: var(--brown);
    font-size: 1.1rem;
}

.bc-heading {
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--brown);
    margin: 0 0 4px;
}

.bc-subheading {
    font-size: .8rem;
    color: var(--muted);
    margin: 0;
}

/* Form */
.bc-form {
    display: grid;
    grid-template-columns: 2fr 1fr auto;
    gap: 15px;
    align-items: end;
}

.bc-field label {
    display: block;
    font-size: .79rem;
    font-weight: 800;
    color: var(--brown);
    margin-bottom: 8px;
}

.bc-field input,
.bc-field select {
    width: 100%;
    min-height: 46px;
    padding: 11px 13px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fffdf9;
    color: var(--text);
    outline: none;
    font-size: .87rem;
    transition: all .2s ease;
}

.bc-field input:focus,
.bc-field select:focus {
    border-color: var(--caramel);
    box-shadow: 0 0 0 3px rgba(217,160,102,.17);
}

.bc-btn {
    min-height: 44px;
    border: 0;
    border-radius: 10px;
    padding: 11px 18px;
    background: var(--brown);
    color: white;
    font-weight: 800;
    font-size: .84rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    justify-content: center;
    transition: all .2s ease;
}

.bc-btn:hover {
    background: var(--brown-light);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(74,38,22,.15);
}

.bc-btn-light {
    background: var(--cream);
    color: var(--brown);
    border: 1px solid var(--line);
}

.bc-btn-light:hover {
    background: #f0dfcc;
    color: var(--brown);
}

/* Summary cards */
.bc-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 14px;
    margin-bottom: 23px;
}

.bc-stat {
    position: relative;
    overflow: hidden;
    padding: 19px;
    border: 1px solid var(--line);
    border-radius: 13px;
    background: #fffdf9;
}

.bc-stat::after {
    content: '';
    position: absolute;
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: var(--cream);
    right: -20px;
    bottom: -25px;
}

.bc-stat-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--muted);
    font-size: .77rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.bc-stat-label i {
    color: var(--brown-light);
    font-size: 1rem;
}

.bc-stat strong {
    display: block;
    font-size: 1.45rem;
    color: var(--brown);
    font-weight: 900;
    position: relative;
    z-index: 1;
}

/* Table */
.bc-table-wrap {
    overflow-x: auto;
    border: 1px solid var(--line);
    border-radius: 12px;
}

.bc-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}

.bc-table th {
    background: var(--cream);
    color: var(--brown);
    padding: 14px 13px;
    text-align: left;
    font-size: .72rem;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: .45px;
    white-space: nowrap;
}

.bc-table td {
    padding: 14px 13px;
    border-bottom: 1px solid #f0e5da;
    font-size: .83rem;
    vertical-align: middle;
}

.bc-table tbody tr:last-child td {
    border-bottom: 0;
}

.bc-table tbody tr:hover {
    background: #fff8ef;
}

.bc-number {
    color: var(--muted);
    font-weight: 800;
}

.bc-product-name {
    color: var(--brown);
    font-weight: 800;
}

.bc-product-variant {
    font-size: .74rem;
    color: var(--muted);
    margin-top: 3px;
}

.bc-stock-value {
    font-weight: 800;
    color: var(--text);
}

.bc-stock-needed {
    font-size: .73rem;
    color: var(--muted);
    margin-top: 4px;
}

.bc-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 30px;
    padding: 6px 11px;
    font-size: .72rem;
    font-weight: 900;
    white-space: nowrap;
}

.bc-good {
    background: #e5f2e8;
    color: #28643a;
}

.bc-low {
    background: #f8e6e1;
    color: #a34232;
}

.bc-unknown {
    background: #fff0d9;
    color: #94601d;
}

.bc-note {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    background: #fff3df;
    border: 1px solid #efd5aa;
    padding: 14px 16px;
    border-radius: 11px;
    color: #79531e;
    font-size: .82rem;
    line-height: 1.6;
    margin-top: 18px;
}

.bc-note i {
    font-size: 1.1rem;
    margin-top: 1px;
}

/* Empty state */
.bc-empty {
    text-align: center;
    padding: 35px 15px;
    color: var(--muted);
}

.bc-empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    background: var(--cream);
    color: var(--brown);
    font-size: 1.8rem;
}

.bc-empty h5 {
    color: var(--brown);
    font-weight: 800;
    margin-bottom: 7px;
}

.bc-empty p {
    font-size: .84rem;
    margin: 0;
}

/* Responsive */
@media(max-width:850px) {
    .bc-form {
        grid-template-columns: 1fr 1fr;
    }

    .bc-form .bc-btn {
        grid-column: 1 / -1;
    }
}

@media(max-width:600px) {
    .bc-hero {
        padding: 23px 19px;
    }

    .bc-hero h2 {
        font-size: 1.55rem;
    }

    .bc-hero-icon {
        width: 55px;
        height: 55px;
        min-width: 55px;
        font-size: 1.5rem;
    }

    .bc-panel {
        padding: 17px;
    }

    .bc-form,
    .bc-summary {
        grid-template-columns: 1fr;
    }

    .bc-form .bc-btn {
        grid-column: auto;
        width: 100%;
    }

    .bc-stat strong {
        font-size: 1.3rem;
    }
}
</style>

<div class="batch-page">

    {{-- Back button at top-left --}}
    <div class="bc-topbar">
        <a href="{{ route('admin.recipes.index') }}" class="bc-back">
            <i class="bi bi-arrow-left"></i>
            Back to Recipes
        </a>
    </div>

    {{-- Hero --}}
    <section class="bc-hero">
        <div class="bc-hero-content">
            <span class="bc-hero-tag">
                <i class="bi bi-stars"></i>
                Production Planning
            </span>
            <h2>Production Batch Calculator</h2>
            <p>
                Calculate the exact ingredient quantities required for your production batch
                and verify available branch inventory before starting production.
            </p>
        </div>

        <div class="bc-hero-icon">
            <i class="bi bi-calculator"></i>
        </div>
    </section>

    {{-- Recipe selection --}}
    <section class="bc-panel">
        <div class="bc-panel-heading">
            <div class="bc-heading-icon">
                <i class="bi bi-sliders"></i>
            </div>
            <div>
                <h3 class="bc-heading">Configure Your Batch</h3>
                <p class="bc-subheading">Choose an active recipe and specify the production multiplier.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.recipes.batch-calculator') }}" class="bc-form">
            <div class="bc-field">
                <label for="recipe_id">Select Active Recipe</label>
                <select name="recipe_id" id="recipe_id" required>
                    <option value="">Choose a recipe</option>
                    @foreach($recipes as $recipeOption)
                        <option value="{{ $recipeOption->id }}"
                            {{ (string)request('recipe_id') === (string)$recipeOption->id ? 'selected' : '' }}>
                            {{ $recipeOption->recipe_name }} ({{ $recipeOption->recipe_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="bc-field">
                <label for="multiplier">Batch Multiplier</label>
                <input
                    type="number"
                    name="multiplier"
                    id="multiplier"
                    min="0.001"
                    step="0.001"
                    value="{{ old('multiplier', $multiplier ?? 1) }}"
                    required
                >
            </div>

            <button type="submit" class="bc-btn">
                <i class="bi bi-calculator"></i>
                Calculate Requirements
            </button>
        </form>
    </section>

    @if($selectedRecipe)
        <section class="bc-panel">

            <div class="bc-panel-heading">
                <div class="bc-heading-icon">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div>
                    <h3 class="bc-heading">Batch Calculation</h3>
                    <p class="bc-subheading">
                        Ingredient requirements for {{ $selectedRecipe->recipe_name }}
                    </p>
                </div>
            </div>

            {{-- Batch summary --}}
            <div class="bc-summary">
                <div class="bc-stat">
                    <div class="bc-stat-label">
                        <i class="bi bi-box-seam"></i>
                        Recipe Output Per Batch
                    </div>
                    <strong>
                        {{ number_format((float)$selectedRecipe->output_quantity,3) }}
                        {{ $selectedRecipe->outputUnit?->abbreviation ?? $selectedRecipe->productVariant?->unit?->abbreviation ?? '' }}
                    </strong>
                </div>

                <div class="bc-stat">
                    <div class="bc-stat-label">
                        <i class="bi bi-layers"></i>
                        Production Multiplier
                    </div>
                    <strong>{{ number_format((float)$multiplier,3) }}×</strong>
                </div>

                <div class="bc-stat">
                    <div class="bc-stat-label">
                        <i class="bi bi-graph-up-arrow"></i>
                        Total Expected Output
                    </div>
                    <strong>
                        {{ number_format((float)$selectedRecipe->output_quantity * (float)$multiplier,3) }}
                        {{ $selectedRecipe->outputUnit?->abbreviation ?? $selectedRecipe->productVariant?->unit?->abbreviation ?? '' }}
                    </strong>
                </div>
            </div>

            {{-- Ingredient requirements --}}
            <div class="bc-table-wrap">
                <table class="bc-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ingredient</th>
                            <th>Per Batch</th>
                            <th>Required Quantity</th>
                            <th>Available Stock</th>
                            <th>Stock Check</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($batchIngredients as $row)
                            @php
                                $ingredient = $row['ingredient'];
                                $required = (float)$row['required_quantity'];
                                $conversion = (float)$ingredient->conversion_factor;
                                $stockRequired = $required * $conversion;
                                $stock = $row['available_stock'];
                                $sufficient = $row['sufficient_stock'];
                                $stockUnit = $ingredient->productVariant?->unit?->abbreviation ?? '';
                            @endphp

                            <tr>
                                <td class="bc-number">{{ $loop->iteration }}</td>

                                <td>
                                    <div class="bc-product-name">
                                        {{ $ingredient->productVariant?->product?->name ?? 'Unknown ingredient' }}
                                    </div>
                                    <div class="bc-product-variant">
                                        {{ $ingredient->productVariant?->variant_name }}
                                    </div>
                                </td>

                                <td>
                                    {{ number_format((float)$ingredient->quantity,4) }}
                                    {{ $ingredient->unit?->abbreviation }}
                                </td>

                                <td>
                                    <strong style="color:var(--brown)">
                                        {{ number_format($required,4) }}
                                        {{ $ingredient->unit?->abbreviation }}
                                    </strong>
                                </td>

                                <td>
                                    @if($stock !== null)
                                        <div class="bc-stock-value">
                                            {{ number_format((float)$stock,3) }} {{ $stockUnit }}
                                        </div>
                                        <div class="bc-stock-needed">
                                            Needed: {{ number_format($stockRequired,3) }} {{ $stockUnit }}
                                        </div>
                                    @else
                                        <span style="color:var(--muted)">Not linked to branch stock</span>
                                    @endif
                                </td>

                                <td>
                                    @if($sufficient === true)
                                        <span class="bc-status bc-good">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Sufficient
                                        </span>
                                    @elseif($sufficient === false)
                                        <span class="bc-status bc-low">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            Insufficient
                                        </span>
                                    @else
                                        <span class="bc-status bc-unknown">
                                            <i class="bi bi-question-circle"></i>
                                            Stock unavailable
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="bc-empty">
                                    No ingredients found for this recipe.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Inventory protection note --}}
            <div class="bc-note">
                <i class="bi bi-shield-check"></i>
                <div>
                    <strong>Inventory protection</strong><br>
                    This calculator only estimates ingredient requirements. It does not reserve
                    or deduct stock. Inventory changes happen only when actual production is
                    recorded through the Production module.
                </div>
            </div>
        </section>

    @else
        <section class="bc-panel">
            <div class="bc-empty">
                <div class="bc-empty-icon">
                    <i class="bi bi-calculator"></i>
                </div>
                <h5>Ready to calculate?</h5>
                <p>
                    Select an active recipe and enter the batch multiplier to view
                    ingredient requirements and stock availability.
                </p>
            </div>
        </section>
    @endif

    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
        <a href="{{ route('admin.recipes.create') }}" class="bc-btn">
            <i class="bi bi-plus-circle"></i>
            Create New Recipe
        </a>
    </div>

</div>
@endsection
