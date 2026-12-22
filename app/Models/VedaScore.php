<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VedaScore extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'property_type',
        'city',
        'total_score',
        'grade',
        'entrance_score',
        'kitchen_score',
        'bedroom_score',
        'toilet_score',
        'plot_score',
        'center_score',
        'astro_score',
        'answers',
        'ip_address',
        'is_read',
    ];

    protected $casts = [
        'answers' => 'array',
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
