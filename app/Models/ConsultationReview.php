<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationReview extends Model
{
    protected $fillable = [
        'consultation_request_id',
        'user_id',
        'name',
        'service_name',
        'rating',
        'comment',
        'is_approved',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
    ];

    public function consultation()
    {
        return $this->belongsTo(ConsultationRequest::class, 'consultation_request_id');
    }
}
