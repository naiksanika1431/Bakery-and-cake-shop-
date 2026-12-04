<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            $table->foreignId('expense_category_id')
                ->constrained('expense_categories')
                ->restrictOnDelete();

            $table->string('expense_no', 50);
            $table->date('expense_date');

            $table->string('description');
            $table->decimal('amount', 12, 2);

            $table->string('payment_status', 20)->default('unpaid');

            $table->string('payment_method', 50)->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->string('receipt_path')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['company_id', 'expense_no']);

            $table->index([
                'company_id',
                'branch_id',
                'expense_date'
            ]);

            $table->index([
                'company_id',
                'payment_status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
