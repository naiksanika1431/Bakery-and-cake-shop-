<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->string('gstin', 15)->nullable()->after('pincode');
            $table->string('gst_registration_type', 20)
                ->default('unregistered')->after('gstin');
            $table->char('gst_state_code', 2)->nullable()->after('gst_registration_type');
            $table->string('invoice_prefix', 20)->nullable()->after('gst_state_code');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('invoice_number', 50)->nullable()->unique()->after('order_number');

            // Seller snapshot
            $table->string('seller_name')->nullable();
            $table->string('seller_gstin', 15)->nullable();
            $table->text('seller_address')->nullable();
            $table->string('seller_city')->nullable();
            $table->string('seller_state')->nullable();
            $table->string('seller_pincode', 10)->nullable();
            $table->char('seller_state_code', 2)->nullable();

            // Buyer snapshot
            $table->string('buyer_gstin', 20)->nullable();
            $table->text('buyer_address')->nullable();
            $table->string('buyer_city')->nullable();
            $table->string('buyer_state')->nullable();
            $table->string('buyer_pincode', 10)->nullable();

            // Place of supply and GST breakup
            $table->string('place_of_supply')->nullable();
            $table->char('place_of_supply_state_code', 2)->nullable();
            $table->string('gst_supply_type', 20)->nullable();

            $table->decimal('cgst_amount', 12, 2)->default(0);
            $table->decimal('sgst_amount', 12, 2)->default(0);
            $table->decimal('igst_amount', 12, 2)->default(0);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('hsn_code', 20)->nullable();

            $table->decimal('cgst_rate', 5, 2)->default(0);
            $table->decimal('sgst_rate', 5, 2)->default(0);
            $table->decimal('igst_rate', 5, 2)->default(0);

            $table->decimal('cgst_amount', 12, 2)->default(0);
            $table->decimal('sgst_amount', 12, 2)->default(0);
            $table->decimal('igst_amount', 12, 2)->default(0);
        });

        Schema::create('branch_invoice_sequences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->cascadeOnDelete();

            $table->string('financial_year', 9);
            $table->unsignedBigInteger('last_number')->default(0);

            $table->timestamps();

            $table->unique(
                ['branch_id', 'financial_year'],
                'branch_invoice_sequence_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_invoice_sequences');

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn([
                'hsn_code',
                'cgst_rate',
                'sgst_rate',
                'igst_rate',
                'cgst_amount',
                'sgst_amount',
                'igst_amount',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);

            $table->dropColumn([
                'invoice_number',
                'seller_name',
                'seller_gstin',
                'seller_address',
                'seller_city',
                'seller_state',
                'seller_pincode',
                'seller_state_code',
                'buyer_gstin',
                'buyer_address',
                'buyer_city',
                'buyer_state',
                'buyer_pincode',
                'place_of_supply',
                'place_of_supply_state_code',
                'gst_supply_type',
                'cgst_amount',
                'sgst_amount',
                'igst_amount',
            ]);
        });

        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn([
                'gstin',
                'gst_registration_type',
                'gst_state_code',
                'invoice_prefix',
            ]);
        });
    }
};
