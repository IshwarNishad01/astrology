<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_reviews', function (Blueprint $table) {
            $table->dropForeign(['consultation_request_id']);
            $table->unsignedBigInteger('consultation_request_id')->nullable()->change();
            $table->foreign('consultation_request_id')
                ->references('id')
                ->on('consultation_requests')
                ->cascadeOnDelete();
            $table->string('service_name', 150)->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('consultation_reviews', function (Blueprint $table) {
            $table->dropColumn('service_name');
            $table->dropForeign(['consultation_request_id']);
            $table->unsignedBigInteger('consultation_request_id')->nullable(false)->change();
            $table->foreign('consultation_request_id')
                ->references('id')
                ->on('consultation_requests')
                ->cascadeOnDelete();
        });
    }
};
