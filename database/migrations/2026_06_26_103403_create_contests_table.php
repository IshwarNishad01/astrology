<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contests', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('banner')->nullable();
            $table->text('description')->nullable();

            $table->foreignId('category_id')
                ->constrained('quiz_categories')
                ->cascadeOnDelete();

            $table->decimal('entry_fee', 10, 2)->default(0);

            $table->dateTime('registration_start');
            $table->dateTime('registration_end');

            $table->dateTime('quiz_start_time');
            $table->dateTime('quiz_end_time');

            $table->unsignedInteger('max_participants')->nullable();

            $table->boolean('status')->default(1);

            // 0 = Pending, 1 = Live, 2 = Completed
            $table->tinyInteger('quiz_status')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contests');
    }
};
