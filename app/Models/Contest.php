<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contest extends Model
{
    protected $fillable = [
        'title',
        'banner',
        'description',
        'category_id',
        'entry_fee',
        'base_amount',
        'is_tax',
        'tax_amount',
        'is_platform_charge',
        'platform_charge',
        'registration_start',
        'registration_end',
        'quiz_start_time',
        'quiz_end_time',
        'max_participants',
        'status',
        'rank_generated',
        'quiz_status',
    ];

    protected $casts = [
        'registration_start' => 'datetime',
        'registration_end'   => 'datetime',
        'quiz_start_time'    => 'datetime',
        'quiz_end_time'      => 'datetime',
        'status'             => 'boolean',
    ];

    protected $appends = [
        'banner_url',
        'prize_pool',
        'prize_slots',
    ];

    public function getBannerUrlAttribute()
    {
        if ($this->banner) {
            if (filter_var($this->banner, FILTER_VALIDATE_URL)) {
                return $this->banner;
            }
            return asset('storage/' . $this->banner);
        }
        return null;
    }

    public function category()
    {
        return $this->belongsTo(QuizCategory::class, 'category_id');
    }

    public function prizes()
    {
        return $this->hasMany(ContestPrize::class);
    }
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
    public function registrations()
    {
        return $this->hasMany(ContestRegistration::class);
    }
    public function results()
    {
        return $this->hasMany(QuizResult::class);
    }
    public function prizeAssignments()
    {
        return $this->hasMany(ContestPrizeAssignment::class);
    }

    public function getPrizePoolAttribute(): float
    {
        return (float) $this->prizes->sum(fn ($prize) => $prize->total_amount);
    }

    public function getPrizeSlotsAttribute(): int
    {
        return (int) $this->prizes->sum(fn ($prize) => $prize->range_size);
    }
}
