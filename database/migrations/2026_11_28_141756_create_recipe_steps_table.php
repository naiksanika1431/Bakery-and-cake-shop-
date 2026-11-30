<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('recipe_id')
                ->constrained('recipes')
                ->cascadeOnDelete();

            $table->unsignedInteger('step_number');

            $table->string('title', 150)->nullable();
            $table->text('instruction');

            $table->unsignedInteger('duration_minutes')->nullable();

            $table->decimal('temperature', 6, 2)->nullable();
            $table->string('temperature_unit', 10)->default('C');

            $table->string('image')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['recipe_id', 'step_number'],
                'recipe_steps_number_unique'
            );

            $table->index(['recipe_id', 'step_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_steps');
    }
};