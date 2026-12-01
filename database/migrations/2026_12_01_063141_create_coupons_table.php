<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            // Company ownership
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            // Coupon identification
            $table->string('code', 50);
            $table->string('name');
            $table->text('description')->nullable();

            // Discount configuration
            $table->enum('discount_type', ['percentage', 'fixed']);
            $table->decimal('discount_value', 12, 2);

            // Order conditions
            $table->decimal('minimum_order_amount', 12, 2)->default(0);
            $table->decimal('maximum_discount_amount', 12, 2)->nullable();

            // Validity
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('expires_at')->nullable();

            // Usage limits
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('usage_limit_per_customer')->nullable();
            $table->unsignedInteger('usage_count')->default(0);

            // Eligibility
            $table->boolean('first_order_only')->default(false);

            // Sales channels
            $table->boolean('is_online')->default(true);
            $table->boolean('is_pos')->default(true);

            // Status
            $table->enum('status', ['draft', 'active', 'inactive'])
                ->default('draft');

            // Audit information
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Indexes and company-specific coupon code
            $table->unique(['company_id', 'code']);
            $table->index(['company_id', 'status']);
            $table->index(['starts_at', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
