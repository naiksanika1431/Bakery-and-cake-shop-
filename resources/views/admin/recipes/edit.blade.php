@extends('layouts.admin.app')

@section('title', 'Edit Recipe')
@section('page-heading', 'Edit Recipe')

@section('content')
<style>
.recipe-form-page{--brown:#4A2616;--cream:#f9efe3;--paper:#fffaf4;--text:#4a2f26;--muted:#8d7468;--line:#ead8c8;--caramel:#d9a066;color:var(--text);font-family:'DM Sans',sans-serif}
.recipe-form-page *{box-sizing:border-box}
.rf-hero{background:linear-gradient(130deg,#4A2616,#75452f);color:white;padding:25px 28px;border-radius:17px;margin-bottom:20px}
.rf-hero h2{color:#fffaf4;margin:0 0 6px;font-size:1.7rem;font-family:'DM Serif Display',serif}
.rf-hero p{color:#f3dfd0;margin:0}
.rf-section{background:var(--paper);border:1px solid var(--line);border-radius:15px;padding:22px;margin-bottom:19px}
.rf-section-head{display:flex;align-items:center;gap:12px;margin-bottom:20px}
.rf-section-icon{width:42px;height:42px;border-radius:12px;background:var(--cream);color:var(--brown);display:grid;place-items:center;font-size:1.2rem;flex-shrink:0}
.rf-section-head h3{font-size:1.12rem;color:var(--brown);margin:0}
.rf-section-head p{font-size:.81rem;color:var(--muted);margin:3px 0 0}
.rf-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.rf-field{min-width:0}.rf-field.full{grid-column:1/-1}
.rf-field label{display:block;font-size:.83rem;font-weight:700;color:var(--brown);margin-bottom:7px}
.rf-field label .optional{font-weight:400;color:var(--muted)}
.rf-field input,.rf-field select,.rf-field textarea{width:100%;border:1px solid var(--line);border-radius:9px;padding:10px 12px;background:#fff;color:var(--text);outline:none;font:inherit;font-size:.88rem}
.rf-field textarea{min-height:85px;resize:vertical}
.rf-field input:focus,.rf-field select:focus,.rf-field textarea:focus{border-color:var(--caramel);box-shadow:0 0 0 3px rgba(217,160,102,.13)}
.rf-hint{font-size:.76rem;color:var(--muted);margin-top:5px}
.rf-btn{border:0;border-radius:9px;padding:10px 15px;font-weight:700;cursor:pointer;font:inherit;font-size:.84rem}
.rf-btn-primary{background:linear-gradient(135deg,#75452f,#4A2616);color:white}
.rf-btn-light{background:var(--cream);color:var(--brown);border:1px solid var(--line)}
.rf-btn-danger{background:#f8e9e5;color:#984c3f}
.rf-add-row{display:flex;justify-content:flex-end;margin:14px 0}
.rf-table-wrap{overflow-x:auto}
.rf-table{width:100%;min-width:850px;border-collapse:collapse}
.rf-table th{background:var(--cream);color:var(--brown);font-size:.75rem;text-transform:uppercase;padding:12px;text-align:left}
.rf-table td{padding:10px;border-bottom:1px solid var(--line);vertical-align:middle}
.rf-table input,.rf-table select{width:100%;min-width:90px;border:1px solid var(--line);border-radius:7px;padding:8px;font:inherit;font-size:.82rem;background:white;color:var(--text)}
.rf-table .ingredient-select{min-width:210px}.rf-table .unit-select{min-width:100px}
.rf-line-cost{font-weight:700;color:var(--brown);white-space:nowrap}
.rf-stock{font-size:.72rem;color:var(--muted);margin-top:4px}
.rf-step-card{border:1px solid var(--line);border-radius:11px;padding:15px;margin-bottom:12px;background:#fffdf9}
.rf-step-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.rf-step-top strong{color:var(--brown)}
.rf-cost-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.rf-cost-item{background:#fffdf9;border:1px solid var(--line);border-radius:11px;padding:14px}
.rf-cost-item span{display:block;color:var(--muted);font-size:.78rem;font-weight:600}
.rf-cost-item strong{display:block;color:var(--brown);font-size:1.25rem;margin-top:5px}
.rf-cost-total{background:var(--cream);border:1px solid var(--caramel);border-radius:12px;padding:17px;margin-top:14px}
.rf-cost-total .total-line{display:flex;justify-content:space-between;gap:12px;padding:5px 0}
.rf-cost-total .grand{border-top:1px solid var(--line);margin-top:8px;padding-top:12px;font-size:1.08rem;font-weight:800;color:var(--brown)}
.rf-alert{background:#fff4df;border:1px solid #efd39e;color:#80591d;border-radius:9px;padding:11px 13px;font-size:.82rem;margin-top:12px}
.rf-actions{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.rf-actions-right{display:flex;gap:9px;flex-wrap:wrap}
.rf-current-image{max-width:150px;max-height:120px;object-fit:cover;border-radius:10px;border:1px solid var(--line);margin-bottom:10px}
@media(max-width:700px){.rf-grid{grid-template-columns:1fr}.rf-field.full{grid-column:auto}.rf-section{padding:15px}.rf-hero{padding:21px}.rf-cost-grid{grid-template-columns:1fr 1fr}}
</style>

<div class="recipe-form-page">
    <div class="rf-hero">
        <h2>Edit Recipe</h2>
        <p>Update recipe details, ingredients, preparation steps and costing.</p>
        <p class="mt-2 small">Recipe Code: {{ $recipe->recipe_code }} · Version {{ $recipe->version }}</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.recipes.update', $recipe) }}" enctype="multipart/form-data" id="recipeForm">
        @csrf
        @method('PUT')

        <section class="rf-section">
            <div class="rf-section-head">
                <div class="rf-section-icon"><i class="bi bi-info-circle"></i></div>
                <div><h3>1. Basic Information</h3><p>Update the main details of your recipe.</p></div>
            </div>
            <div class="rf-grid">
                <div class="rf-field">
                    <label>Recipe Name *</label>
                    <input type="text" name="recipe_name" value="{{ old('recipe_name', $recipe->recipe_name) }}" required maxlength="150">
                </div>
                <div class="rf-field">
                    <label>Recipe Category <span class="optional">(Optional)</span></label>
                    <input type="text" name="category" value="{{ old('category', $recipe->category) }}">
                </div>
                <div class="rf-field">
                    <label>Finished Product / Variant *</label>
                    <select name="product_variant_id" required>
                        <option value="">Select finished product</option>
                        @foreach($outputVariants as $variant)
                            <option value="{{ $variant->id }}" @selected(old('product_variant_id', $recipe->product_variant_id) == $variant->id)>
                                {{ $variant->product->name }} — {{ $variant->variant_name }} ({{ $variant->unit?->abbreviation }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="rf-field">
                    <label>Recipe Image <span class="optional">(Optional, max 5 MB)</span></label>
                    @if($recipe->image)
                        <div>
                            <img class="rf-current-image" src="{{ asset('storage/' . $recipe->image) }}" alt="Current recipe image">
                            <div class="rf-hint mb-2">Current image. Upload a new image only if you want to replace it.</div>
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="rf-field full">
                    <label>Description <span class="optional">(Optional)</span></label>
                    <textarea name="description">{{ old('description', $recipe->description) }}</textarea>
                </div>
            </div>
        </section>

        <section class="rf-section">
            <div class="rf-section-head">
                <div class="rf-section-icon"><i class="bi bi-basket2"></i></div>
                <div><h3>2. Ingredient Management</h3><p>Update raw materials and quantities required for one batch.</p></div>
            </div>
            <div class="rf-table-wrap">
                <table class="rf-table">
                    <thead><tr>
                        <th style="width:27%">Raw Material *</th>
                        <th style="width:13%">Quantity *</th>
                        <th style="width:15%">Recipe Unit *</th>
                        <th style="width:17%">Available Stock</th>
                        <th style="width:15%">Ingredient Cost</th>
                        <th style="width:13%">Action</th>
                    </tr></thead>
                    <tbody id="ingredientRows"></tbody>
                </table>
            </div>
            <div class="rf-add-row">
                <button type="button" class="rf-btn rf-btn-light" id="addIngredient"><i class="bi bi-plus-circle"></i> Add Ingredient</button>
            </div>
            <div class="rf-alert">
                Ingredient costs are estimates based on inventory variant cost prices. Missing costs will be flagged. Saving a recipe does not deduct stock.
            </div>
        </section>

        <section class="rf-section">
            <div class="rf-section-head">
                <div class="rf-section-icon"><i class="bi bi-box-seam"></i></div>
                <div><h3>3. Output &amp; Yield</h3><p>Define how much finished product this recipe produces.</p></div>
            </div>
            <div class="rf-grid">
                <div class="rf-field">
                    <label>Output Quantity *</label>
                    <input type="number" name="output_quantity" value="{{ old('output_quantity', $recipe->output_quantity) }}" min="0.001" step="0.001" required>
                </div>
                <div class="rf-field">
                    <label>Output Unit</label>
                    <select name="output_unit_id">
                        <option value="">Use finished product unit</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('output_unit_id', $recipe->output_unit_id) == $unit->id)>
                                {{ $unit->name }} ({{ $unit->abbreviation }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="rf-field">
                    <label>Batch Weight <span class="optional">(Optional)</span></label>
                    <input type="number" name="batch_weight" value="{{ old('batch_weight', $recipe->batch_weight) }}" min="0.001" step="0.001">
                </div>
                <div class="rf-field">
                    <label>Expected Yield <span class="optional">(Optional)</span></label>
                    <input type="number" name="expected_yield" value="{{ old('expected_yield', $recipe->expected_yield) }}" min="0.001" step="0.01">
                </div>
            </div>
        </section>

        <section class="rf-section">
            <div class="rf-section-head">
                <div class="rf-section-icon"><i class="bi bi-list-ol"></i></div>
                <div><h3>4. Preparation Instructions</h3><p>Update preparation steps in the correct order. Instructions are optional.</p></div>
            </div>
            <div id="stepRows"></div>
            <button type="button" class="rf-btn rf-btn-light" id="addStep"><i class="bi bi-plus-circle"></i> Add Preparation Step</button>
        </section>

        <section class="rf-section">
            <div class="rf-section-head">
                <div class="rf-section-icon"><i class="bi bi-calculator"></i></div>
                <div><h3>5. Cost Calculation</h3><p>Review estimated manufacturing cost and expected profit.</p></div>
            </div>
            <div class="rf-grid mb-3">
                <div class="rf-field">
                    <label>Labour Cost (₹)</label>
                    <input type="number" name="labour_cost" id="labourCost" value="{{ old('labour_cost', $recipe->labour_cost) }}" min="0" step="0.01">
                </div>
                <div class="rf-field">
                    <label>Packaging Cost (₹)</label>
                    <input type="number" name="packaging_cost" id="packagingCost" value="{{ old('packaging_cost', $recipe->packaging_cost) }}" min="0" step="0.01">
                </div>
                <div class="rf-field">
                    <label>Other Cost (₹)</label>
                    <input type="number" name="other_cost" id="otherCost" value="{{ old('other_cost', $recipe->other_cost) }}" min="0" step="0.01">
                </div>
                <div class="rf-field">
                    <label>Expected Selling Price (₹)</label>
                    <input type="number" name="expected_selling_price" id="sellingPrice" value="{{ old('expected_selling_price', $recipe->expected_selling_price) }}" min="0" step="0.01">
                </div>
            </div>
            <div class="rf-cost-grid">
                <div class="rf-cost-item"><span>Ingredient Cost</span><strong id="ingredientCostDisplay">₹0.00</strong></div>
                <div class="rf-cost-item"><span>Additional Costs</span><strong id="additionalCostDisplay">₹0.00</strong></div>
            </div>
            <div class="rf-cost-total">
                <div class="total-line"><span>Ingredient Cost</span><strong id="summaryIngredient">₹0.00</strong></div>
                <div class="total-line"><span>Labour + Packaging + Other</span><strong id="summaryAdditional">₹0.00</strong></div>
                <div class="total-line grand"><span>Manufacturing Cost</span><strong id="manufacturingCost">₹0.00</strong></div>
                <div class="total-line"><span>Expected Selling Price</span><strong id="summarySelling">₹0.00</strong></div>
                <div class="total-line"><span>Expected Profit</span><strong id="expectedProfit">₹0.00</strong></div>
                <div class="total-line"><span>Profit Margin</span><strong id="profitMargin">0.00%</strong></div>
            </div>
            <div class="rf-hint mt-3">The server recalculates ingredient costs before saving.</div>
        </section>

        <section class="rf-section">
            <div class="rf-section-head">
                <div class="rf-section-icon"><i class="bi bi-sliders"></i></div>
                <div><h3>6. Recipe Settings</h3><p>Choose branch scope and current status.</p></div>
            </div>
            <div class="rf-grid">
                <div class="rf-field">
                    <label>Branch Assignment</label>
                    <select name="branch_id">
                        <option value="">Central Recipe (All Branches)</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $recipe->branch_id) == $branch->id)>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="rf-hint">A branch-specific recipe requires inventory records for its selected raw materials.</div>
                </div>
                <div class="rf-field">
                    <label>Recipe Status *</label>
                    <select name="status" required>
                        <option value="draft" @selected(old('status', $recipe->status) === 'draft')>Draft</option>
                        <option value="active" @selected(old('status', $recipe->status) === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $recipe->status) === 'inactive')>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="rf-field mt-3">
                <label>Version Change Summary <span class="optional">(Optional)</span></label>
                <input type="text" name="change_summary" value="{{ old('change_summary') }}" maxlength="500" placeholder="Describe what changed in this recipe version">
            </div>
        </section>

        <div class="rf-actions mb-4">
            <a href="{{ route('admin.recipes.show', $recipe) }}" class="rf-btn rf-btn-light text-decoration-none">Cancel</a>
            <div class="rf-actions-right">
                <button type="submit" class="rf-btn rf-btn-primary"><i class="bi bi-check2-circle"></i> Update Recipe</button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ingredientData = @json($ingredientVariants->map(function ($variant) {
        return [
            'id' => $variant->id,
            'name' => $variant->product->name . ' — ' . $variant->variant_name,
            'unit_id' => $variant->unit_id,
            'unit_name' => $variant->unit?->name,
            'unit_abbreviation' => $variant->unit?->abbreviation,
            'cost_price' => (float) $variant->cost_price,
            'stocks' => $variant->branchProducts->mapWithKeys(function ($stock) {
                return [$stock->branch_id => (float) $stock->stock_quantity];
            }),
        ];
    })->values());

    const units = @json($units->map(function ($unit) {
        return ['id' => $unit->id, 'name' => $unit->name, 'abbreviation' => $unit->abbreviation];
    })->values());

    const savedIngredients = @json(old('ingredients', $recipe->ingredients->map(function ($ingredient) {
        return [
            'product_variant_id' => $ingredient->product_variant_id,
            'quantity' => $ingredient->quantity,
            'unit_id' => $ingredient->unit_id,
            'notes' => $ingredient->notes,
        ];
    })->values()->all()));

    const savedSteps = @json(old('steps', $recipe->steps->map(function ($step) {
        return [
            'title' => $step->title,
            'duration_minutes' => $step->duration_minutes,
            'temperature' => $step->temperature,
            'temperature_unit' => $step->temperature_unit,
            'instruction' => $step->instruction,
            'notes' => $step->notes,
        ];
    })->values()->all()));

    const rows = document.getElementById('ingredientRows');
    const steps = document.getElementById('stepRows');

    function money(value) {
        return '₹' + Number(value || 0).toFixed(2);
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
        })[char]);
    }

    function normalise(value) {
        const aliases = {
            kilogram:'kg',kilograms:'kg',kgs:'kg',
            gram:'g',grams:'g',gm:'g',gms:'g',
            milligram:'mg',milligrams:'mg',
            litre:'l',litres:'l',liter:'l',liters:'l',
            millilitre:'ml',millilitres:'ml',milliliter:'ml',milliliters:'ml',
            piece:'pcs',pieces:'pcs',pc:'pcs'
        };
        value = String(value || '').trim().toLowerCase();
        return aliases[value] || value;
    }

    function conversionFactor(recipeUnit, stockUnit) {
        const from = normalise(recipeUnit);
        const to = normalise(stockUnit);
        if (from === to) return 1;
        const groups = {
            mass:{kg:1000,g:1,mg:0.001},
            volume:{l:1000,ml:1}
        };
        for (const group of Object.values(groups)) {
            if (group[from] !== undefined && group[to] !== undefined) {
                return group[from] / group[to];
            }
        }
        return null;
    }

    function updateIngredientRow(tr) {
        const variantId = Number(tr.querySelector('.ingredient-select').value);
        const unitId = Number(tr.querySelector('.unit-select').value);
        const quantity = Number(tr.querySelector('.ingredient-quantity').value || 0);
        const item = ingredientData.find(value => value.id === variantId);
        const stockCell = tr.querySelector('.rf-stock');

        if (!item) {
            stockCell.textContent = 'Select material';
            tr.querySelector('.rf-line-cost').textContent = money(0);
            calculateCosts();
            return;
        }

        if (!unitId) tr.querySelector('.unit-select').value = item.unit_id;

        const actualUnit = units.find(value => value.id === Number(tr.querySelector('.unit-select').value));
        const factor = actualUnit ? conversionFactor(actualUnit.abbreviation, item.unit_abbreviation) : null;
        const branchId = document.querySelector('[name="branch_id"]').value;
        const stock = branchId ? item.stocks[branchId] : null;

        if (branchId && stock === undefined) {
            stockCell.textContent = 'No branch inventory record';
        } else if (branchId) {
            stockCell.textContent = Number(stock).toFixed(3) + ' ' + item.unit_abbreviation;
        } else {
            stockCell.textContent = 'Central recipe';
        }

        if (factor === null) {
            stockCell.textContent += ' · Incompatible unit';
            tr.querySelector('.rf-line-cost').textContent = 'Invalid unit';
        } else if (item.cost_price <= 0) {
            tr.querySelector('.rf-line-cost').textContent = 'Cost missing';
        } else {
            tr.querySelector('.rf-line-cost').textContent = money(quantity * factor * item.cost_price);
        }
        calculateCosts();
    }

    function addIngredient(data = {}) {
        const index = rows.children.length;
        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td><select class="ingredient-select" name="ingredients[${index}][product_variant_id]" required>
                <option value="">Select raw material</option>
                ${ingredientData.map(item => `<option value="${item.id}">${escapeHtml(item.name)}</option>`).join('')}
            </select></td>
            <td><input type="number" name="ingredients[${index}][quantity]" class="ingredient-quantity" min="0.0001" step="0.0001" placeholder="0.0000" required></td>
            <td><select class="unit-select" name="ingredients[${index}][unit_id]" required>
                <option value="">Select unit</option>
                ${units.map(unit => `<option value="${unit.id}">${escapeHtml(unit.name)} (${escapeHtml(unit.abbreviation)})</option>`).join('')}
            </select></td>
            <td><div class="rf-stock">Select material</div></td>
            <td class="rf-line-cost">₹0.00</td>
            <td><input type="text" name="ingredients[${index}][notes]" placeholder="Notes" class="mb-2">
                <button type="button" class="rf-btn rf-btn-danger remove-ingredient"><i class="bi bi-trash"></i></button></td>
        `;

        rows.appendChild(tr);
        tr.querySelector('.ingredient-select').value = data.product_variant_id || '';
        tr.querySelector('.ingredient-quantity').value = data.quantity ?? '';
        tr.querySelector('.unit-select').value = data.unit_id || '';
        tr.querySelector('[name$="[notes]"]').value = data.notes || '';

        tr.querySelector('.ingredient-select').addEventListener('change', () => updateIngredientRow(tr));
        tr.querySelector('.unit-select').addEventListener('change', () => updateIngredientRow(tr));
        tr.querySelector('.ingredient-quantity').addEventListener('input', () => updateIngredientRow(tr));
        tr.querySelector('.remove-ingredient').addEventListener('click', () => {
            tr.remove();
            reindexIngredients();
            calculateCosts();
        });
        updateIngredientRow(tr);
    }

    function reindexIngredients() {
        [...rows.children].forEach((tr, index) => {
            tr.querySelectorAll('[name]').forEach(field => {
                field.name = field.name.replace(/ingredients\[\d+\]/, `ingredients[${index}]`);
            });
        });
    }

    function calculateCosts() {
        let ingredientTotal = 0;
        [...rows.children].forEach(tr => {
            const variant = ingredientData.find(item => item.id === Number(tr.querySelector('.ingredient-select').value));
            const unit = units.find(item => item.id === Number(tr.querySelector('.unit-select').value));
            const quantity = Number(tr.querySelector('.ingredient-quantity').value || 0);
            if (!variant || !unit || variant.cost_price <= 0) return;
            const factor = conversionFactor(unit.abbreviation, variant.unit_abbreviation);
            if (factor !== null) ingredientTotal += quantity * factor * variant.cost_price;
        });

        const labour = Number(document.getElementById('labourCost').value || 0);
        const packaging = Number(document.getElementById('packagingCost').value || 0);
        const other = Number(document.getElementById('otherCost').value || 0);
        const selling = Number(document.getElementById('sellingPrice').value || 0);
        const additional = labour + packaging + other;
        const manufacturing = ingredientTotal + additional;
        const profit = selling - manufacturing;
        const margin = selling > 0 ? profit / selling * 100 : 0;

        document.getElementById('ingredientCostDisplay').textContent = money(ingredientTotal);
        document.getElementById('additionalCostDisplay').textContent = money(additional);
        document.getElementById('summaryIngredient').textContent = money(ingredientTotal);
        document.getElementById('summaryAdditional').textContent = money(additional);
        document.getElementById('manufacturingCost').textContent = money(manufacturing);
        document.getElementById('summarySelling').textContent = money(selling);
        document.getElementById('expectedProfit').textContent = money(profit);
        document.getElementById('profitMargin').textContent = margin.toFixed(2) + '%';
    }

    function addStep(data = {}) {
        const index = steps.children.length;
        const card = document.createElement('div');
        card.className = 'rf-step-card';
        card.innerHTML = `
            <div class="rf-step-top"><strong>Preparation Step ${index + 1}</strong>
                <button type="button" class="rf-btn rf-btn-danger remove-step"><i class="bi bi-trash"></i> Remove</button></div>
            <div class="rf-grid">
                <div class="rf-field"><label>Step Title</label><input name="steps[${index}][title]" placeholder="e.g. Prepare the batter"></div>
                <div class="rf-field"><label>Duration (minutes)</label><input type="number" name="steps[${index}][duration_minutes]" min="0" step="1"></div>
                <div class="rf-field"><label>Temperature</label><input type="number" name="steps[${index}][temperature]" step="0.01"></div>
                <div class="rf-field"><label>Temperature Unit</label><select name="steps[${index}][temperature_unit]">
                    <option value="C">Celsius (°C)</option><option value="F">Fahrenheit (°F)</option></select></div>
                <div class="rf-field full"><label>Instructions</label><textarea name="steps[${index}][instruction]" placeholder="Describe this preparation step..."></textarea></div>
                <div class="rf-field full"><label>Notes</label><input name="steps[${index}][notes]" placeholder="Optional notes"></div>
            </div>`;

        steps.appendChild(card);
        card.querySelector('[name$="[title]"]').value = data.title || '';
        card.querySelector('[name$="[duration_minutes]"]').value = data.duration_minutes ?? '';
        card.querySelector('[name$="[temperature]"]').value = data.temperature ?? '';
        card.querySelector('[name$="[temperature_unit]"]').value = data.temperature_unit || 'C';
        card.querySelector('[name$="[instruction]"]').value = data.instruction || '';
        card.querySelector('[name$="[notes]"]').value = data.notes || '';

        card.querySelector('.remove-step').addEventListener('click', () => {
            card.remove();
            reindexSteps();
        });
    }

    function reindexSteps() {
        [...steps.children].forEach((card, index) => {
            card.querySelector('strong').textContent = `Preparation Step ${index + 1}`;
            card.querySelectorAll('[name]').forEach(field => {
                field.name = field.name.replace(/steps\[\d+\]/, `steps[${index}]`);
            });
        });
    }

    document.getElementById('addIngredient').addEventListener('click', () => addIngredient());
    document.getElementById('addStep').addEventListener('click', () => addStep());

    ['labourCost','packagingCost','otherCost','sellingPrice'].forEach(id => {
        document.getElementById(id).addEventListener('input', calculateCosts);
    });

    document.querySelector('[name="branch_id"]').addEventListener('change', () => {
        [...rows.children].forEach(updateIngredientRow);
    });

    if (Array.isArray(savedIngredients) && savedIngredients.length) {
        savedIngredients.forEach(item => addIngredient(item));
    } else {
        addIngredient();
    }

    if (Array.isArray(savedSteps) && savedSteps.length) {
        savedSteps.forEach(item => addStep(item));
    }

    calculateCosts();
});
</script>
@endsection