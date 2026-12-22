<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->string('razorpay_order_id')->nullable()->after('payment_status')->index();
            $table->string('razorpay_payment_id')->nullable()->after('razorpay_order_id');
            $table->string('payment_currency', 10)->nullable()->after('razorpay_payment_id');
            $table->decimal('paid_amount', 10, 2)->nullable()->after('payment_currency');
            $table->timestamp('paid_at')->nullable()->after('paid_amount');
        });
    }

    public function down(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->dropColumn([
                'razorpay_order_id',
                'razorpay_payment_id',
                'payment_currency',
                'paid_amount',
                'paid_at',
            ]);
        });
    }
};
