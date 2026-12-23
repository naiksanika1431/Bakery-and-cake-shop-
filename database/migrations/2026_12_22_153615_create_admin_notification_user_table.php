<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_notification_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('admin_notification_id')
                ->constrained('admin_notifications')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('read_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['admin_notification_id', 'user_id'],
                'admin_notification_user_unique'
            );

            $table->index(['user_id', 'read_at', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notification_user');
    }
};
