<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('otps')) {
            Schema::table('otps', function (Blueprint $table) {
                $table->string('otp', 255)->change();
            });
        }

        if (Schema::hasTable('password_resets')) {
            Schema::table('password_resets', function (Blueprint $table) {
                $table->string('otp', 255)->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('otps')) {
            Schema::table('otps', function (Blueprint $table) {
                $table->string('otp', 6)->change();
            });
        }

        if (Schema::hasTable('password_resets')) {
            Schema::table('password_resets', function (Blueprint $table) {
                $table->string('otp', 6)->change();
            });
        }
    }
};
