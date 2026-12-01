<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cart_id')
                ->constrained('carts')
                ->cascadeOnDelete();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();

            $table->foreignId('branch_product_id')
                ->constrained('branch_products')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            // Price snapshot for cart display.
            // Checkout will validate the latest branch price.
            $table->decimal('unit_price', 12, 2);

            $table->timestamps();

            $table->unique(
                ['cart_id', 'branch_product_id'],
                'cart_items_cart_branch_product_unique'
            );

            $table->index('product_variant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
