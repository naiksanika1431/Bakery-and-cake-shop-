<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();

            $table->string('recipe_code', 50);
            $table->string('recipe_name', 150);
            $table->string('category', 100)->nullable();

            $table->string('image')->nullable();
            $table->text('description')->nullable();

            $table->decimal('output_quantity', 12, 3)->default(1);

            $table->foreignId('output_unit_id')
                ->nullable()
                ->constrained('units')
                ->nullOnDelete();

            $table->decimal('batch_weight', 12, 3)->nullable();
            $table->decimal('expected_yield', 8, 2)->nullable();

            $table->decimal('ingredient_cost', 12, 2)->default(0);
            $table->decimal('labour_cost', 12, 2)->default(0);
            $table->decimal('packaging_cost', 12, 2)->default(0);
            $table->decimal('other_cost', 12, 2)->default(0);
            $table->decimal('manufacturing_cost', 12, 2)->default(0);

            $table->decimal('expected_selling_price', 12, 2)->default(0);
            $table->decimal('expected_profit', 12, 2)->default(0);
            $table->decimal('profit_margin', 8, 2)->default(0);

            $table->unsignedInteger('version')->default(1);

            $table->enum('status', ['draft', 'active', 'inactive'])
                ->default('draft');

            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['company_id', 'recipe_code'],
                'recipes_company_code_unique'
            );

            $table->index(['company_id', 'branch_id', 'status']);
            $table->index('product_variant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};