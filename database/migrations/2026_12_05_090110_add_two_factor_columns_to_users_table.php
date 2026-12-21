<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Encrypted Google Authenticator secret
            $table->text('two_factor_secret')->nullable();

            // Temporary secret during authenticator setup
            $table->text('two_factor_pending_secret')->nullable();

            // Set only after successful OTP verification
            $table->timestamp('two_factor_enabled_at')->nullable();

            // Prevent reuse of an already accepted TOTP time-step
            $table->unsignedBigInteger('two_factor_last_used_step')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_secret',
                'two_factor_pending_secret',
                'two_factor_enabled_at',
                'two_factor_last_used_step',
            ]);
        });
    }
};
