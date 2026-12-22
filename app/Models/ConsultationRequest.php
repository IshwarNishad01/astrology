<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationRequest extends Model
{
    protected $fillable = [
        'user_id',
        'source',
        'service',
        'name',
        'email',
        'phone',
        'location',
        'preferred_date',
        'preferred_time',
        'timezone',
        'property_status',
        'property_type',
        'area_of_interest',
        'message',
        'booking_status',
        'fee_amount',
        'payment_link',
        'payment_status',
        'razorpay_order_id',
        'razorpay_payment_id',
        'payment_currency',
        'paid_amount',
        'paid_at',
        'admin_notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];
    public function messages()
    {
        return $this->hasMany(ConsultationMessage::class)->orderBy('created_at', 'asc');
    }

    public function latestClientMessage()
    {
        return $this->hasOne(ConsultationMessage::class)
            ->where('sender_type', 'client')
            ->latestOfMany();
    }

    public function review()
    {
        return $this->hasOne(ConsultationReview::class, 'consultation_request_id');
    }
}
