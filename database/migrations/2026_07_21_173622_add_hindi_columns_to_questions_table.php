<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('questions', function (Blueprint $table) {

            $table->text('question_hi')->nullable()->after('question');

            $table->string('option_a_hi')->nullable()->after('option_a');
            $table->string('option_b_hi')->nullable()->after('option_b');
            $table->string('option_c_hi')->nullable()->after('option_c');
            $table->string('option_d_hi')->nullable()->after('option_d');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            //
        });
    }
};
