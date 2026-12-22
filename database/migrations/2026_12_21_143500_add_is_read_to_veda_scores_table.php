<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('veda_scores', function (Blueprint $table) {
            $table->boolean('is_read')->default(false)->after('ip_address');
        });
    }

    public function down(): void
    {
        Schema::table('veda_scores', function (Blueprint $table) {
            $table->dropColumn('is_read');
        });
    }
};
