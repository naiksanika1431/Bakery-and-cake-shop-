<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
        });

        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->foreignId('branch_id')
                ->nullable()
                ->change()
                ->constrained('branches')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
        });

        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->foreignId('branch_id')
                ->nullable(false)
                ->change()
                ->constrained('branches')
                ->cascadeOnDelete();
        });
    }
};
