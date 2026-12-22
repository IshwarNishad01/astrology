<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('otps') && !Schema::hasColumn('otps', 'attempts')) {
            Schema::table('otps', function (Blueprint $table) {
                $table->unsignedTinyInteger('attempts')->default(0)->after('otp');
            });
        }

        if (Schema::hasTable('password_resets') && !Schema::hasColumn('password_resets', 'attempts')) {
            Schema::table('password_resets', function (Blueprint $table) {
                $table->unsignedTinyInteger('attempts')->default(0)->after('otp');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('otps') && Schema::hasColumn('otps', 'attempts')) {
            Schema::table('otps', function (Blueprint $table) {
                $table->dropColumn('attempts');
            });
        }

        if (Schema::hasTable('password_resets') && Schema::hasColumn('password_resets', 'attempts')) {
            Schema::table('password_resets', function (Blueprint $table) {
                $table->dropColumn('attempts');
            });
        }
    }
};
