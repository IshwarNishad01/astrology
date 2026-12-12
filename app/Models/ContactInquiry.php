<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'location',
        'subject',
        'message',
        'floorplan_file',
        'birth_date',
        'birth_time',
        'birth_place',
        'booking_date',
        'booking_time',
        'service',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
