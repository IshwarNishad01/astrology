<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_type')->default('package'); // 'package' (Main 3 Packages) or 'additional' (Additional Services)
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->string('badge')->nullable();
            $table->string('image')->nullable();
            $table->string('price');
            $table->string('price_note')->nullable();
            $table->integer('duration_minutes')->default(60); // 30, 45, 60, 90, 120 minutes for booking slots
            $table->string('duration_text')->nullable(); // e.g. "60–90 Minutes Online Consultation"
            $table->string('mode')->nullable(); // e.g. "Live Video Consultation (Google Meet / Zoom)"
            $table->string('revisions')->nullable(); // e.g. "1 Follow-up Review Session"
            $table->text('short_desc')->nullable();
            $table->longText('overview')->nullable();
            $table->json('deliverables')->nullable(); // Checklist points array
            $table->text('ideal_for')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

