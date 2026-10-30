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
        Schema::create('contest_prize_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contest_id')->constrained()->cascadeOnDelete();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->foreignId('contest_prize_id')->constrained()->cascadeOnDelete();

            $table->unsignedInteger('rank');

            $table->decimal('amount', 10, 2);

            $table->enum('status', [
                'assigned',
                'paid',
                'cancelled'
            ])->default('assigned');

            $table->timestamp('assigned_at');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contest_prize_assignments');
    }
};
