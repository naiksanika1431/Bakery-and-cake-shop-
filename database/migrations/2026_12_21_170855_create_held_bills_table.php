<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('held_bills', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id')->index();
            $table->unsignedBigInteger('branch_id')->index();
            $table->unsignedBigInteger('user_id')->index();

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone', 30)->nullable();
            $table->string('customer_email')->nullable();

            $table->string('invoice_type', 30)->default('non_gst');

            $table->string('discount_type', 30)->default('percentage');
            $table->decimal('discount_value', 12, 2)->default(0);

            $table->json('items');

            $table->timestamps();

            $table->index(
                ['company_id', 'branch_id', 'user_id'],
                'held_bills_owner_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('held_bills');
    }
};
