@extends('layouts.admin.app')

@section('title', 'Recipe Details')
@section('page-heading', 'Recipe Details')

@section('content')

<style>
.recipe-detail{--brown:#4A2616;--cream:#f9efe3;--paper:#fffaf4;--text:#4a2f26;--muted:#8d7468;--line:#ead8c8;--caramel:#d9a066;color:var(--text);font-family:'DM Sans',sans-serif}
.recipe-detail *{box-sizing:border-box}
.rd-hero{background:linear-gradient(130deg,#4A2616,#75452f);color:#fffaf4;padding:25px 28px;border-radius:17px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
.rd-hero h2{color:#fffaf4;font-family:'DM Serif Display',serif;margin:0 0 6px;font-size:1.7rem}
.rd-hero p{margin:0;color:#f3dfd0}
.rd-actions{display:flex;gap:9px;flex-wrap:wrap}
.rd-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:9px;text-decoration:none;font-size:.84rem;font-weight:700;border:0;cursor:pointer}
.rd-btn-light{background:#fffaf4;color:#4A2616}
.rd-btn-outline{border:1px solid #ead8c8;color:#fffaf4;background:transparent}
.rd-panel{background:var(--paper);border:1px solid var(--line);border-radius:15px;padding:21px;margin-bottom:19px}
.rd-heading{font-size:1.12rem;color:var(--brown);font-weight:800;margin:0 0 17px}
.rd-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.rd-info{padding:13px;background:#fffdf9;border:1px solid var(--line);border-radius:10px}
.rd-info span{display:block;color:var(--muted);font-size:.77rem;font-weight:600;margin-bottom:5px}
.rd-info strong{color:var(--brown);font-size:.95rem;overflow-wrap:anywhere}
.rd-table-wrap{overflow-x:auto}
.rd-table{width:100%;border-collapse:collapse;min-width:650px}
.rd-table th{background:var(--cream);color:var(--brown);padding:12px;text-align:left;font-size:.76rem;text-transform:uppercase}
.rd-table td{padding:12px;border-bottom:1px solid var(--line);font-size:.86rem}
.rd-cost{font-weight:800;color:var(--brown);white-space:nowrap}
.rd-status{display:inline-block;padding:5px 11px;border-radius:20px;font-size:.75rem;font-weight:800;text-transform:capitalize}
.rd-status.active{background:#e5f2e8;color:#28643a}
.rd-status.draft{background:#fff0d9;color:#94601d}
.rd-status.inactive{background:#f4e5e2;color:#934d42}
.rd-step{border:1px solid var(--line);border-radius:11px;padding:15px;margin-bottom:11px;background:#fffdf9}
.rd-step:last-child{margin-bottom:0}
.rd-step h4{color:var(--brown);font-size:.98rem;margin:0 0 7px}
.rd-step p{white-space:pre-line;margin:0;color:var(--text);font-size:.88rem}
.rd-step-meta{display:flex;gap:14px;flex-wrap:wrap;color:var(--muted);font-size:.78rem;margin-top:10px}
.rd-cost-summary{max-width:520px;margin-left:auto}
.rd-cost-line{display:flex;justify-content:space-between;gap:15px;padding:9px 0;border-bottom:1px solid var(--line);font-size:.88rem}
.rd-cost-line strong{color:var(--brown)}
.rd-cost-line.total{font-size:1.08rem;font-weight:800;border-top:2px solid var(--caramel);border-bottom:0;margin-top:7px;padding-top:15px}
.rd-empty{color:var(--muted);padding:20px;text-align:center;background:#fffdf9;border-radius:10px}
.rd-description{white-space:pre-line;line-height:1.7;color:var(--text)}
@media(max-width:760px){.rd-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.rd-panel{padding:15px}}
@media(max-width:480px){.rd-grid{grid-template-columns:1fr}.rd-hero{padding:20px}}
</style>

<div class="recipe-detail">

    <section class="rd-hero">
        <div>
            <h2>{{ $recipe->recipe_name }}</h2>
            <p>{{ $recipe->recipe_code }} · Version {{ $recipe->version }}</p>
        </div>
        <div class="rd-actions">
            <a href="{{ route('admin.recipes.index') }}" class="rd-btn rd-btn-outline">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <a href="{{ route('admin.recipes.versions', $recipe) }}" class="rd-btn rd-btn-outline">
                <i class="bi bi-clock-history"></i> Version History
            </a>
            <a href="{{ route('admin.recipes.edit', $recipe) }}" class="rd-btn rd-btn-light">
                <i class="bi bi-pencil"></i> Edit Recipe
            </a>
        </div>
    </section>

    <section class="rd-panel">
        <h3 class="rd-heading">Recipe Overview</h3>

        <div class="rd-grid">
            <div class="rd-info"><span>Recipe Name</span><strong>{{ $recipe->recipe_name }}</strong></div>
            <div class="rd-info"><span>Recipe Code</span><strong>{{ $recipe->recipe_code }}</strong></div>
            <div class="rd-info"><span>Category</span><strong>{{ $recipe->category ?: '—' }}</strong></div>
            <div class="rd-info"><span>Finished Product</span><strong>{{ $recipe->productVariant?->product?->name ?? '—' }}</strong></div>
            <div class="rd-info"><span>Product Variant</span><strong>{{ $recipe->productVariant?->variant_name ?? '—' }}</strong></div>
            <div class="rd-info"><span>Recipe Scope</span><strong>{{ $recipe->branch?->branch_name ?? 'Central Recipe' }}</strong></div>
            <div class="rd-info"><span>Output Quantity</span><strong>{{ number_format((float)$recipe->output_quantity,3) }} {{ $recipe->outputUnit?->abbreviation ?? $recipe->productVariant?->unit?->abbreviation }}</strong></div>
            <div class="rd-info"><span>Batch Weight</span><strong>{{ $recipe->batch_weight ? number_format((float)$recipe->batch_weight,3) : '—' }}</strong></div>
            <div class="rd-info"><span>Expected Yield</span><strong>{{ $recipe->expected_yield ? number_format((float)$recipe->expected_yield,2) : '—' }}</strong></div>
            <div class="rd-info"><span>Version</span><strong>v{{ $recipe->version }}</strong></div>
            <div class="rd-info"><span>Status</span><strong><span class="rd-status {{ $recipe->status }}">{{ $recipe->status }}</span></strong></div>
            <div class="rd-info"><span>Last Updated</span><strong>{{ $recipe->updated_at?->format('d M Y, h:i A') }}</strong></div>
        </div>

        @if($recipe->description)
            <hr style="border-color:var(--line);margin:18px 0">
            <h4 class="rd-heading" style="margin-bottom:8px">Description</h4>
            <div class="rd-description">{{ $recipe->description }}</div>
        @endif
    </section>

    <section class="rd-panel">
        <h3 class="rd-heading">Ingredient List</h3>

        @if($recipe->ingredients->isNotEmpty())
            <div class="rd-table-wrap">
                <table class="rd-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Raw Material</th>
                            <th>Quantity</th>
                            <th>Recipe Unit</th>
                            <th>Cost / Unit</th>
                            <th>Total Cost</th>
                            <th>Branch Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recipe->ingredients as $ingredient)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $ingredient->productVariant?->product?->name ?? 'Deleted product' }}</strong>
                                    <div style="color:var(--muted);font-size:.76rem">{{ $ingredient->productVariant?->variant_name }}</div>
                                </td>
                                <td>{{ number_format((float)$ingredient->quantity,4) }}</td>
                                <td>{{ $ingredient->unit?->abbreviation ?? '—' }}</td>
                                <td class="rd-cost">
                                    @if((float)$ingredient->cost_per_unit > 0)
                                        ₹{{ number_format((float)$ingredient->cost_per_unit,4) }}
                                    @else
                                        <span style="color:#a45a35">Missing cost</span>
                                    @endif
                                </td>
                                <td class="rd-cost">₹{{ number_format((float)$ingredient->total_cost,2) }}</td>
                                <td>
                                    @if($ingredient->branchProduct)
                                        {{ number_format((float)$ingredient->branchProduct->stock_quantity,3) }}
                                    @else
                                        Central / Not linked
                                    @endif
                                </td>
                            </tr>
                            @if($ingredient->notes)
                                <tr><td colspan="7" style="color:var(--muted);font-size:.8rem">Note: {{ $ingredient->notes }}</td></tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="rd-empty">No ingredients have been added.</div>
        @endif
    </section>

    <section class="rd-panel">
        <h3 class="rd-heading">Preparation Instructions</h3>

        @forelse($recipe->steps as $step)
            <div class="rd-step">
                <h4>Step {{ $step->step_number }}: {{ $step->title ?: 'Preparation' }}</h4>
                <p>{{ $step->instruction }}</p>
                <div class="rd-step-meta">
                    @if($step->duration_minutes !== null)
                        <span><i class="bi bi-clock"></i> {{ $step->duration_minutes }} minutes</span>
                    @endif
                    @if($step->temperature !== null)
                        <span><i class="bi bi-thermometer-half"></i> {{ $step->temperature }}°{{ $step->temperature_unit }}</span>
                    @endif
                </div>
                @if($step->notes)
                    <div class="rd-step-meta">Note: {{ $step->notes }}</div>
                @endif
            </div>
        @empty
            <div class="rd-empty">No preparation steps have been added.</div>
        @endforelse
    </section>

    <section class="rd-panel">
        <h3 class="rd-heading">Recipe Cost &amp; Profitability</h3>

        <div class="rd-cost-summary">
            <div class="rd-cost-line"><span>Ingredient Cost</span><strong>₹{{ number_format((float)$recipe->ingredient_cost,2) }}</strong></div>
            <div class="rd-cost-line"><span>Labour Cost</span><strong>₹{{ number_format((float)$recipe->labour_cost,2) }}</strong></div>
            <div class="rd-cost-line"><span>Packaging Cost</span><strong>₹{{ number_format((float)$recipe->packaging_cost,2) }}</strong></div>
            <div class="rd-cost-line"><span>Other Cost</span><strong>₹{{ number_format((float)$recipe->other_cost,2) }}</strong></div>
            <div class="rd-cost-line total"><span>Manufacturing Cost</span><strong>₹{{ number_format((float)$recipe->manufacturing_cost,2) }}</strong></div>
            <div class="rd-cost-line"><span>Expected Selling Price</span><strong>₹{{ number_format((float)$recipe->expected_selling_price,2) }}</strong></div>
            <div class="rd-cost-line"><span>Expected Profit</span><strong>₹{{ number_format((float)$recipe->expected_profit,2) }}</strong></div>
            <div class="rd-cost-line"><span>Profit Margin</span><strong>{{ number_format((float)$recipe->profit_margin,2) }}%</strong></div>
        </div>
    </section>

    <div class="rd-actions mb-4">
        <a href="{{ route('admin.recipes.versions', $recipe) }}" class="rd-btn rd-btn-light" style="background:var(--cream);color:var(--brown)">
            <i class="bi bi-clock-history"></i> View Version History
        </a>
        <a href="{{ route('admin.recipes.edit', $recipe) }}" class="rd-btn rd-btn-light" style="background:var(--brown);color:white">
            <i class="bi bi-pencil"></i> Edit Recipe
        </a>
    </div>

</div>
@endsection