<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_requests', function (Blueprint $table) {
            $table->id();
            $table->string('source', 50)->default('book-consultation'); // book-consultation, astro-vastu, interior-design
            $table->string('service', 150);
            $table->string('name', 150);
            $table->string('email', 150);
            $table->string('phone', 150);
            $table->string('location', 150);
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time', 50)->nullable();
            $table->string('timezone', 100)->nullable();
            $table->string('property_status', 100)->nullable();
            $table->string('property_type', 100)->nullable();
            $table->string('area_of_interest', 150)->nullable();
            $table->text('message')->nullable();
            $table->string('booking_status', 30)->default('pending'); // pending, confirmed, rescheduled, cancelled
            $table->decimal('fee_amount', 10, 2)->nullable();
            $table->string('payment_link', 500)->nullable();
            $table->string('payment_status', 30)->default('pending'); // pending, completed
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_requests');
    }
};
