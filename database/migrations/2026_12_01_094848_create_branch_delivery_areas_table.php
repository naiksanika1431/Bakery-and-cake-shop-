<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branch_delivery_areas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->cascadeOnDelete();

            $table->char('pincode', 6);

            $table->decimal('delivery_charge', 12, 2)->default(0);

            $table->decimal('minimum_order_amount', 12, 2)->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['branch_id', 'pincode'],
                'branch_delivery_areas_branch_pincode_unique'
            );

            $table->index(
                ['branch_id', 'pincode', 'is_active'],
                'branch_delivery_areas_lookup_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_delivery_areas');
    }
};
