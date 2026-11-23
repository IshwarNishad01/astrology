<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_type',
        'title',
        'slug',
        'tagline',
        'badge',
        'image',
        'price',
        'price_note',
        'duration_minutes',
        'duration_text',
        'mode',
        'revisions',
        'short_desc',
        'overview',
        'deliverables',
        'ideal_for',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'deliverables' => 'array',
        'status' => 'boolean',
        'sort_order' => 'integer',
        'duration_minutes' => 'integer',
    ];

    /**
     * Scope for active services
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope for packages (Top 3)
     */
    public function scopePackages($query)
    {
        return $query->where('service_type', 'package');
    }

    /**
     * Scope for additional services
     */
    public function scopeAdditional($query)
    {
        return $query->where('service_type', 'additional');
    }
}

