<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'product_variant_id',
        'recipe_code',
        'recipe_name',
        'category',
        'image',
        'description',
        'output_quantity',
        'output_unit_id',
        'batch_weight',
        'expected_yield',
        'ingredient_cost',
        'labour_cost',
        'packaging_cost',
        'other_cost',
        'manufacturing_cost',
        'expected_selling_price',
        'expected_profit',
        'profit_margin',
        'version',
        'status',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'output_quantity' => 'decimal:3',
            'batch_weight' => 'decimal:3',
            'expected_yield' => 'decimal:2',
            'ingredient_cost' => 'decimal:2',
            'labour_cost' => 'decimal:2',
            'packaging_cost' => 'decimal:2',
            'other_cost' => 'decimal:2',
            'manufacturing_cost' => 'decimal:2',
            'expected_selling_price' => 'decimal:2',
            'expected_profit' => 'decimal:2',
            'profit_margin' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function outputUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'output_unit_id');
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class)
            ->orderBy('sort_order');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(RecipeStep::class)
            ->orderBy('step_number');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(RecipeVersion::class)
            ->orderByDesc('version');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}