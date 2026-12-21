<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Company;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeStep;
use App\Models\RecipeVersion;
use App\Models\Unit;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RecipeController extends Controller
{
    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function recipeQuery(Company $company)
    {
        return Recipe::where('company_id', $company->id);
    }

    public function index(Request $request)
    {
        $company = $this->activeCompany();

        $query = $this->recipeQuery($company)
            ->with(['productVariant.product', 'productVariant.unit', 'branch'])
            ->withCount('ingredients');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('recipe_name', 'like', "%{$search}%")
                    ->orWhere('recipe_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $recipes = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => $this->recipeQuery($company)->count(),
            'active' => $this->recipeQuery($company)->where('status', 'active')->count(),
            'ingredients' => RecipeIngredient::whereHas('recipe', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })->distinct('product_variant_id')->count('product_variant_id'),
            'average_cost' => (float) ($this->recipeQuery($company)->where('status', 'active')->avg('manufacturing_cost') ?? 0),
        ];

        $categories = $this->recipeQuery($company)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.recipes.index', compact('recipes', 'stats', 'categories'));
    }

    public function create()
    {
        $company = $this->activeCompany();

        $branches = Branch::where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        $outputVariants = ProductVariant::with(['product', 'unit'])
            ->whereHas('product', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                    ->where('product_type', 'finished_good')
                    ->where('status', 'active');
            })
            ->orderBy('variant_name')
            ->get();

        $ingredientVariants = ProductVariant::with(['product', 'unit', 'branchProducts'])
            ->whereHas('product', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                    ->where('product_type', 'raw_material')
                    ->where('status', 'active');
            })
            ->orderBy('variant_name')
            ->get();

        $units = Unit::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        return view('admin.recipes.create', compact(
            'branches',
            'outputVariants',
            'ingredientVariants',
            'units'
        ));
    }

    public function store(Request $request)
    {
        $company = $this->activeCompany();
        $data = $this->validateRecipe($request, $company);

        $recipe = DB::transaction(function () use ($request, $company, $data) {
            $outputVariant = $this->findOutputVariant($data['product_variant_id'], $company);

            $recipe = Recipe::create([
                'company_id' => $company->id,
                'branch_id' => $data['branch_id'] ?? null,
                'product_variant_id' => $outputVariant->id,
                'recipe_code' => $this->generateRecipeCode($company),
                'recipe_name' => $data['recipe_name'],
                'category' => $data['category'] ?? null,
                'description' => $data['description'] ?? null,
                'output_quantity' => $data['output_quantity'] ?? 1,
                'output_unit_id' => $data['output_unit_id'] ?? $outputVariant->unit_id,
                'batch_weight' => $data['batch_weight'] ?? null,
                'expected_yield' => $data['expected_yield'] ?? null,
                'labour_cost' => $data['labour_cost'] ?? 0,
                'packaging_cost' => $data['packaging_cost'] ?? 0,
                'other_cost' => $data['other_cost'] ?? 0,
                'expected_selling_price' => $data['expected_selling_price'] ?? 0,
                'status' => $data['status'] ?? 'draft',
                'is_active' => ($data['status'] ?? 'draft') === 'active',
                'version' => 1,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            if ($request->hasFile('image')) {
                $recipe->image = $request->file('image')->store('recipes', 'public');
                $recipe->save();
            }

            $this->syncIngredients($recipe, $data['ingredients'], $company);
            $this->syncSteps($recipe, $data['steps'] ?? []);
            $this->recalculateCosts($recipe);
            $this->recordVersion($recipe, 'Initial recipe creation');

            return $recipe;
        });

        app(ActivityLogService::class)->log(
            'created',
            'Recipes',
            "Recipe '{$recipe->recipe_name}' ({$recipe->recipe_code}) was created.",
            $recipe,
            [
                'recipe_name' => $recipe->recipe_name,
                'recipe_code' => $recipe->recipe_code,
                'category' => $recipe->category,
                'status' => $recipe->status,
                'version' => $recipe->version,
            ],
            $recipe->branch_id ? (int) $recipe->branch_id : null,
            (int) $company->id
        );

        return redirect()
            ->route('admin.recipes.show', $recipe)
            ->with('success', 'Recipe created successfully. Inventory stock was not changed.');
    }

    public function show(Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);

        $recipe->load([
            'productVariant.product',
            'productVariant.unit',
            'outputUnit',
            'branch',
            'ingredients.productVariant.product',
            'ingredients.productVariant.unit',
            'ingredients.unit',
            'ingredients.branchProduct',
            'steps',
            'versions.creator',
        ]);

        return view('admin.recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);

        $company = $this->activeCompany();

        $recipe->load(['ingredients.productVariant.product', 'ingredients.productVariant.unit', 'ingredients.unit', 'ingredients.branchProduct', 'steps', 'productVariant.product', 'productVariant.unit', 'branch', 'outputUnit']);

        $branches = Branch::where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        $outputVariants = ProductVariant::with(['product', 'unit'])
            ->whereHas('product', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                    ->where('product_type', 'finished_good')
                    ->where('status', 'active');
            })
            ->orderBy('variant_name')
            ->get();

        $ingredientVariants = ProductVariant::with(['product', 'unit', 'branchProducts'])
            ->whereHas('product', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                    ->where('product_type', 'raw_material')
                    ->where('status', 'active');
            })
            ->orderBy('variant_name')
            ->get();

        $units = Unit::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        return view('admin.recipes.edit', compact(
            'recipe',
            'branches',
            'outputVariants',
            'ingredientVariants',
            'units'
        ));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);

        $company = $this->activeCompany();
        $data = $this->validateRecipe($request, $company);

        DB::transaction(function () use ($request, $recipe, $company, $data) {
            $outputVariant = $this->findOutputVariant($data['product_variant_id'], $company);

            $nextVersion = $recipe->version + 1;

            $recipe->update([
                'branch_id' => $data['branch_id'] ?? null,
                'product_variant_id' => $outputVariant->id,
                'recipe_name' => $data['recipe_name'],
                'category' => $data['category'] ?? null,
                'description' => $data['description'] ?? null,
                'output_quantity' => $data['output_quantity'] ?? 1,
                'output_unit_id' => $data['output_unit_id'] ?? $outputVariant->unit_id,
                'batch_weight' => $data['batch_weight'] ?? null,
                'expected_yield' => $data['expected_yield'] ?? null,
                'labour_cost' => $data['labour_cost'] ?? 0,
                'packaging_cost' => $data['packaging_cost'] ?? 0,
                'other_cost' => $data['other_cost'] ?? 0,
                'expected_selling_price' => $data['expected_selling_price'] ?? 0,
                'status' => $data['status'] ?? 'draft',
                'is_active' => ($data['status'] ?? 'draft') === 'active',
                'version' => $nextVersion,
                'updated_by' => Auth::id(),
            ]);

            if ($request->hasFile('image')) {
                if ($recipe->image) {
                    Storage::disk('public')->delete($recipe->image);
                }

                $recipe->image = $request->file('image')->store('recipes', 'public');
                $recipe->save();
            }

            $this->syncIngredients($recipe, $data['ingredients'], $company);
            $this->syncSteps($recipe, $data['steps'] ?? []);
            $this->recalculateCosts($recipe);
            $this->recordVersion($recipe, $data['change_summary'] ?? 'Recipe updated');
        });

        app(ActivityLogService::class)->log(
            'updated',
            'Recipes',
            "Recipe '{$recipe->recipe_name}' ({$recipe->recipe_code}) was updated.",
            $recipe,
            [
                'recipe_name' => $recipe->recipe_name,
                'recipe_code' => $recipe->recipe_code,
                'category' => $recipe->category,
                'status' => $recipe->status,
                'version' => $recipe->version,
            ],
            $recipe->branch_id ? (int) $recipe->branch_id : null,
            (int) $company->id
        );

        return redirect()
            ->route('admin.recipes.show', $recipe)
            ->with('success', 'Recipe updated. A new version was saved; inventory stock was not changed.');
    }

    public function destroy(Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);

        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }

        $recipeName = $recipe->recipe_name;
        $recipeCode = $recipe->recipe_code;
        $recipeBranchId = $recipe->branch_id;
        $recipeCompanyId = $recipe->company_id;
        $recipeVersion = $recipe->version;

        $recipe->delete();

        app(ActivityLogService::class)->log(
            'deleted',
            'Recipes',
            "Recipe '{$recipeName}' ({$recipeCode}) was deleted.",
            null,
            [
                'recipe_name' => $recipeName,
                'recipe_code' => $recipeCode,
                'version' => $recipeVersion,
            ],
            $recipeBranchId ? (int) $recipeBranchId : null,
            (int) $recipeCompanyId
        );

        return redirect()
            ->route('admin.recipes.index')
            ->with('success', 'Recipe deleted successfully.');
    }

    public function versionHistory(Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);

        $versions = $recipe->versions()->with('creator')->paginate(15);

        return view('admin.recipes.versions', compact('recipe', 'versions'));
    }

    public function batchCalculator(Request $request)
    {
        $company = $this->activeCompany();

        $recipes = $this->recipeQuery($company)
            ->where('status', 'active')
            ->with(['productVariant.product', 'ingredients.productVariant.product', 'ingredients.unit'])
            ->orderBy('recipe_name')
            ->get();

        $selectedRecipe = null;
        $multiplier = max(0.001, (float) $request->input('multiplier', 1));
        $batchIngredients = [];

        if ($request->filled('recipe_id')) {
            $selectedRecipe = $this->recipeQuery($company)
                ->where('status', 'active')
                ->with(['ingredients.productVariant.product', 'ingredients.productVariant.unit', 'ingredients.unit', 'ingredients.branchProduct'])
                ->findOrFail($request->recipe_id);

            foreach ($selectedRecipe->ingredients as $ingredient) {
                $required = (float) $ingredient->quantity * $multiplier;
                $stock = $ingredient->branchProduct
                    ? (float) $ingredient->branchProduct->stock_quantity
                    : null;

                $batchIngredients[] = [
                    'ingredient' => $ingredient,
                    'required_quantity' => $required,
                    'available_stock' => $stock,
                    'sufficient_stock' => $stock === null ? null : $stock >= ($required * (float) $ingredient->conversion_factor),
                ];
            }
        }

        return view('admin.recipes.batch-calculator', compact(
            'recipes',
            'selectedRecipe',
            'multiplier',
            'batchIngredients'
        ));
    }

    private function validateRecipe(Request $request, Company $company): array
    {
        return $request->validate([
            'branch_id' => [
                'nullable',
                'integer',
                \Illuminate\Validation\Rule::exists('branches', 'id')
                    ->where('company_id', $company->id)
                    ->where('is_active', true),
            ],
            'product_variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],
            'recipe_name' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'output_quantity' => ['required', 'numeric', 'gt:0'],
            'output_unit_id' => [
                'nullable',
                'integer',
                \Illuminate\Validation\Rule::exists('units', 'id')
                    ->where('company_id', $company->id),
            ],
            'batch_weight' => ['nullable', 'numeric', 'gt:0'],
            'expected_yield' => ['nullable', 'numeric', 'gt:0'],
            'labour_cost' => ['nullable', 'numeric', 'min:0'],
            'packaging_cost' => ['nullable', 'numeric', 'min:0'],
            'other_cost' => ['nullable', 'numeric', 'min:0'],
            'expected_selling_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,inactive'],
            'image' => ['nullable', 'image', 'max:5120'],
            'change_summary' => ['nullable', 'string', 'max:500'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.product_variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],
            'ingredients.*.quantity' => ['required', 'numeric', 'gt:0'],
            'ingredients.*.unit_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('units', 'id')
                    ->where('company_id', $company->id),
            ],
            'ingredients.*.notes' => ['nullable', 'string', 'max:1000'],
            'steps' => ['nullable', 'array'],
            'steps.*.title' => ['nullable', 'string', 'max:150'],
            'steps.*.instruction' => ['nullable', 'string'],
            'steps.*.duration_minutes' => ['nullable', 'integer', 'min:0'],
            'steps.*.temperature' => ['nullable', 'numeric'],
            'steps.*.temperature_unit' => ['nullable', 'in:C,F'],
            'steps.*.notes' => ['nullable', 'string'],
        ]);
    }

    private function findOutputVariant(int $variantId, Company $company): ProductVariant
    {
        $variant = ProductVariant::with('product')
            ->whereKey($variantId)
            ->whereHas('product', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                    ->where('product_type', 'finished_good')
                    ->where('status', 'active');
            })
            ->first();

        if (!$variant) {
            throw ValidationException::withMessages([
                'product_variant_id' => 'Select an active finished-good product belonging to this company.',
            ]);
        }

        return $variant;
    }

    private function syncIngredients(Recipe $recipe, array $items, Company $company): void
    {
        $recipe->ingredients()->delete();

        foreach ($items as $index => $item) {
            $variant = ProductVariant::with(['product', 'unit'])
                ->whereKey($item['product_variant_id'])
                ->whereHas('product', function ($q) use ($company) {
                    $q->where('company_id', $company->id)
                        ->where('product_type', 'raw_material')
                        ->where('status', 'active');
                })
                ->first();

            if (!$variant || !$variant->unit) {
                throw ValidationException::withMessages([
                    "ingredients.{$index}.product_variant_id" => 'Select a valid active raw material.',
                ]);
            }

            if ($recipe->status === 'active' && (float) $variant->cost_price <= 0) {
                throw ValidationException::withMessages([
                    "ingredients.{$index}.product_variant_id" => 'This ingredient has no valid cost price. Configure its inventory cost before activating the recipe.',
                ]);
            }

            $unit = Unit::where('company_id', $company->id)
                ->find($item['unit_id']);

            if (!$unit) {
                throw ValidationException::withMessages([
                    "ingredients.{$index}.unit_id" => 'Select a valid unit belonging to this company.',
                ]);
            }

            $factor = $this->conversionFactor($unit, $variant->unit);
            $branchProduct = null;

            if ($recipe->branch_id) {
                $branchProduct = BranchProduct::where('branch_id', $recipe->branch_id)
                    ->where('product_variant_id', $variant->id)
                    ->first();

                if (!$branchProduct) {
                    throw ValidationException::withMessages([
                        "ingredients.{$index}.product_variant_id" => 'This raw material has no inventory record for the selected branch.',
                    ]);
                }
            }

            $costPerVariantUnit = (float) $variant->cost_price;
            $costPerRecipeUnit = $costPerVariantUnit * $factor;
            $totalCost = (float) $item['quantity'] * $costPerRecipeUnit;

            RecipeIngredient::create([
                'recipe_id' => $recipe->id,
                'product_variant_id' => $variant->id,
                'branch_product_id' => $branchProduct?->id,
                'quantity' => $item['quantity'],
                'unit_id' => $unit->id,
                'conversion_factor' => $factor,
                'cost_per_unit' => $costPerRecipeUnit,
                'total_cost' => $totalCost,
                'sort_order' => $index,
                'notes' => $item['notes'] ?? null,
            ]);
        }
    }

    private function conversionFactor(Unit $recipeUnit, Unit $stockUnit): float
    {
        $recipeKey = $this->normaliseUnit($recipeUnit);
        $stockKey = $this->normaliseUnit($stockUnit);

        if ($recipeKey === $stockKey) {
            return 1;
        }

        $groups = [
            'mass' => ['kg' => 1000, 'g' => 1, 'mg' => 0.001],
            'volume' => ['l' => 1000, 'ml' => 1],
        ];

        foreach ($groups as $group) {
            if (isset($group[$recipeKey], $group[$stockKey])) {
                return $group[$recipeKey] / $group[$stockKey];
            }
        }

        throw ValidationException::withMessages([
            'ingredients' => "Cannot convert {$recipeUnit->name} to {$stockUnit->name}. Choose compatible units.",
        ]);
    }

    private function normaliseUnit(Unit $unit): string
    {
        $value = Str::lower(trim($unit->abbreviation ?: $unit->name));

        $aliases = [
            'kilogram' => 'kg',
            'kilograms' => 'kg',
            'kgs' => 'kg',
            'gram' => 'g',
            'grams' => 'g',
            'gm' => 'g',
            'gms' => 'g',
            'milligram' => 'mg',
            'milligrams' => 'mg',
            'litre' => 'l',
            'litres' => 'l',
            'liter' => 'l',
            'liters' => 'l',
            'millilitre' => 'ml',
            'millilitres' => 'ml',
            'milliliter' => 'ml',
            'milliliters' => 'ml',
            'piece' => 'pcs',
            'pieces' => 'pcs',
            'pc' => 'pcs',
        ];

        return $aliases[$value] ?? $value;
    }

    private function syncSteps(Recipe $recipe, array $steps): void
    {
        $recipe->steps()->delete();

        foreach (array_values($steps) as $index => $step) {
            if (empty(trim($step['instruction'] ?? ''))) {
                continue;
            }

            RecipeStep::create([
                'recipe_id' => $recipe->id,
                'step_number' => $index + 1,
                'title' => $step['title'] ?? null,
                'instruction' => $step['instruction'],
                'duration_minutes' => $step['duration_minutes'] ?? null,
                'temperature' => $step['temperature'] ?? null,
                'temperature_unit' => $step['temperature_unit'] ?? 'C',
                'notes' => $step['notes'] ?? null,
            ]);
        }
    }

    private function recalculateCosts(Recipe $recipe): void
    {
        $recipe->load('ingredients');

        $ingredientCost = (float) $recipe->ingredients->sum('total_cost');
        $labour = (float) $recipe->labour_cost;
        $packaging = (float) $recipe->packaging_cost;
        $other = (float) $recipe->other_cost;

        $manufacturingCost = $ingredientCost + $labour + $packaging + $other;
        $sellingPrice = (float) $recipe->expected_selling_price;
        $profit = $sellingPrice - $manufacturingCost;
        $margin = $sellingPrice > 0 ? ($profit / $sellingPrice) * 100 : 0;

        $recipe->update([
            'ingredient_cost' => $ingredientCost,
            'manufacturing_cost' => $manufacturingCost,
            'expected_profit' => $profit,
            'profit_margin' => $margin,
        ]);
    }

    private function recordVersion(Recipe $recipe, string $summary): void
    {
        $recipe->load([
            'productVariant.product',
            'productVariant.unit',
            'outputUnit',
            'ingredients.productVariant.product',
            'ingredients.productVariant.unit',
            'ingredients.unit',
            'steps',
        ]);

        RecipeVersion::create([
            'recipe_id' => $recipe->id,
            'version' => $recipe->version,
            'snapshot' => $recipe->toArray(),
            'change_summary' => $summary,
            'created_by' => Auth::id(),
        ]);
    }

    private function generateRecipeCode(Company $company): string
    {
        do {
            $code = 'RCP-' . now()->format('ymd') . '-' . Str::upper(Str::random(5));
        } while ($this->recipeQuery($company)->where('recipe_code', $code)->exists());

        return $code;
    }

    private function authorizeRecipe(Recipe $recipe): void
    {
        abort_unless($recipe->company_id === $this->activeCompany()->id, 404);
    }
}