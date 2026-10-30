<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContestPrizeAssignment extends Model
{
    protected $fillable = [
        'contest_id',
        'user_id',
        'contest_prize_id',
        'rank',
        'amount',
        'status',
        'assigned_at',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'assigned_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function prize()
    {
        return $this->belongsTo(ContestPrize::class, 'contest_prize_id');
    }
}