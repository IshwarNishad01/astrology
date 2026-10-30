<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'payment_method',
        'payment_details',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'payment_details' => 'array',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actions()
    {
        return $this->hasMany(
            \App\Models\WithdrawalAction::class
        );
    }
}
