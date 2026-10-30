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
        Schema::create('contest_registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contest_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->decimal('entry_fee', 10, 2)->default(0);

            $table->enum('payment_method', ['free', 'online', 'wallet'])->default('free');

            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');

            $table->enum('status', ['registered', 'cancelled'])->default('registered');

            $table->string('transaction_id')->nullable();

            $table->timestamps();

            $table->unique(['contest_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contest_registrations');
    }
};
