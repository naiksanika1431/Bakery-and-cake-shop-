<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('low_stock_alerts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_product_id')
                ->constrained('branch_products')
                ->restrictOnDelete();

            $table->string('alert_type', 30);
            $table->decimal('current_stock', 12, 3);
            $table->decimal('minimum_stock', 12, 3);

            $table->string('status', 20)->default('active');

            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'alert_type']);
            $table->index(['branch_product_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('low_stock_alerts');
    }
};
