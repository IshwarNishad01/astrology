<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_inquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_inquiries', 'floorplan_file')) {
                $table->string('floorplan_file')->nullable()->after('message');
            }
            if (!Schema::hasColumn('contact_inquiries', 'birth_date')) {
                $table->string('birth_date')->nullable()->after('floorplan_file');
            }
            if (!Schema::hasColumn('contact_inquiries', 'birth_time')) {
                $table->string('birth_time')->nullable()->after('birth_date');
            }
            if (!Schema::hasColumn('contact_inquiries', 'birth_place')) {
                $table->string('birth_place')->nullable()->after('birth_time');
            }
            if (!Schema::hasColumn('contact_inquiries', 'booking_date')) {
                $table->string('booking_date')->nullable()->after('birth_place');
            }
            if (!Schema::hasColumn('contact_inquiries', 'booking_time')) {
                $table->string('booking_time')->nullable()->after('booking_date');
            }
            if (!Schema::hasColumn('contact_inquiries', 'service')) {
                $table->string('service')->nullable()->after('booking_time');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_inquiries', function (Blueprint $table) {
            foreach (['service', 'booking_time', 'booking_date', 'birth_place', 'birth_time', 'birth_date', 'floorplan_file'] as $col) {
                if (Schema::hasColumn('contact_inquiries', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
