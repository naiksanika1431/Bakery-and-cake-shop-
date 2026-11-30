<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wastage_records', function (Blueprint $table) {
            $table->id();

            // Company and branch
            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            // Inventory references
            $table->foreignId('branch_product_id')
                ->constrained('branch_products')
                ->restrictOnDelete();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();

            $table->string('product_type', 50);

            // Wastage quantity and cost snapshots
            $table->decimal('quantity', 12, 3);
            $table->decimal('unit_cost', 12, 2);
            $table->decimal('total_cost', 14, 2);

            // Wastage information
            $table->string('reason', 100);
            $table->date('wastage_date');
            $table->text('notes')->nullable();
            $table->string('photo_path')->nullable();

            // Recorded by
            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Reporting indexes
            $table->index(['company_id', 'branch_id']);
            $table->index(['branch_id', 'wastage_date']);
            $table->index(['product_type', 'reason']);
            $table->index('product_variant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wastage_records');
    }
};