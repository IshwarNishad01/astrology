<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('veda_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('property_type', 100)->nullable();
            $table->string('city', 120)->nullable();
            $table->unsignedTinyInteger('total_score');
            $table->string('grade', 60);
            $table->unsignedTinyInteger('entrance_score')->default(0);
            $table->unsignedTinyInteger('kitchen_score')->default(0);
            $table->unsignedTinyInteger('bedroom_score')->default(0);
            $table->unsignedTinyInteger('toilet_score')->default(0);
            $table->unsignedTinyInteger('plot_score')->default(0);
            $table->unsignedTinyInteger('center_score')->default(0);
            $table->unsignedTinyInteger('astro_score')->default(0);
            $table->json('answers')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('veda_scores');
    }
};
