<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();

            // Coupon and order
            $table->foreignId('coupon_id')
                ->constrained('coupons')
                ->restrictOnDelete();

            $table->foreignId('order_id')
                ->unique()
                ->constrained('orders')
                ->restrictOnDelete();

            // Customer identification
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            $table->foreignId('customer_account_id')
                ->nullable()
                ->constrained('customer_accounts')
                ->nullOnDelete();

            // Staff member who applied the coupon (POS)
            $table->foreignId('applied_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Discount information
            $table->decimal('discount_amount', 12, 2);

            // Usage status and history
            $table->enum('status', ['applied', 'reversed'])
                ->default('applied');

            $table->dateTime('used_at')->nullable();
            $table->dateTime('reversed_at')->nullable();
            $table->text('reversal_reason')->nullable();

            $table->timestamps();

            $table->index(['coupon_id', 'status']);
            $table->index(['customer_id', 'coupon_id']);
            $table->index(['customer_account_id', 'coupon_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
    }
};
