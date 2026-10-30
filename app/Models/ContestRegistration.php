<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContestRegistration extends Model
{
    protected $fillable = [
        'contest_id',
        'user_id',
        'entry_fee',
        'payment_method',
        'payment_status',
        'status',
        'transaction_id',
        'quiz_started_at',
    ];

    protected $casts = [
        'quiz_started_at' => 'datetime',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
