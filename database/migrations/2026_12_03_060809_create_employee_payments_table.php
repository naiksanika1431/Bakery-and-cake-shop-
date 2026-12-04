<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('branches')
                ->nullOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('payment_number')->unique();

            $table->date('period_start');
            $table->date('period_end');

            $table->decimal('salary_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2);

            $table->date('payment_date')->nullable();

            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('pending');

            $table->string('reference_number')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'branch_id', 'employee_id']);

            $table->index(
                ['employee_id', 'period_start', 'period_end'],
                'employee_payment_period_index'
            );

            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_payments');
    }
};