<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();

            $table->foreignId('recipe_id')
                ->constrained('recipes')
                ->cascadeOnDelete();

            // Existing inventory product variant used as ingredient.
            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();

            // Branch inventory reference for stock availability checks.
            $table->foreignId('branch_product_id')
                ->nullable()
                ->constrained('branch_products')
                ->nullOnDelete();

            // Required quantity and measurement unit in the recipe.
            $table->decimal('quantity', 12, 4);

            $table->foreignId('unit_id')
                ->constrained('units')
                ->restrictOnDelete();

            // Number of inventory units represented by one recipe unit.
            // Example: 1 kg = 1000 g.
            $table->decimal('conversion_factor', 14, 6)->default(1);

            // Cost snapshot used when this recipe version is saved.
            $table->decimal('cost_per_unit', 12, 4)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);

            $table->unsignedInteger('sort_order')->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['recipe_id', 'sort_order']);
            $table->index('product_variant_id');
            $table->index('branch_product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_ingredients');
    }
};