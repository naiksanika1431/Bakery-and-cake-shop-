<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->constrained()
                ->cascadeOnDelete();

            // Billing preferences
            $table->string('default_invoice_type', 20)->default('non_gst');

            // Payment methods
            $table->boolean('allow_cash')->default(true);
            $table->boolean('allow_upi')->default(true);
            $table->boolean('allow_card')->default(true);
            $table->boolean('allow_split_payment')->default(true);
            $table->boolean('allow_due_payment')->default(true);

            // Receipt settings
            $table->boolean('show_customer_details')->default(true);
            $table->boolean('show_gst_breakdown')->default(true);
            $table->text('receipt_footer')->nullable();

            // Checkout settings
            $table->boolean('confirm_before_checkout')->default(true);
            $table->boolean('auto_print_invoice')->default(false);

            // Discount settings
            $table->boolean('allow_item_discount')->default(true);
            $table->boolean('allow_bill_discount')->default(true);

            $table->timestamps();

            $table->unique(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_settings');
    }
};
