<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contest_prizes', function (Blueprint $table) {
            $table->unsignedInteger('end_rank')->nullable()->after('rank');
        });

        DB::table('contest_prizes')->update([
            'end_rank' => DB::raw('rank'),
        ]);
    }

    public function down(): void
    {
        Schema::table('contest_prizes', function (Blueprint $table) {
            $table->dropColumn('end_rank');
        });
    }
};
