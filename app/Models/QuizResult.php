<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    protected $fillable = [
        'contest_id',
        'user_id',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'unanswered',
        'score',
        'percentage',
        'rank',
        'submitted_at',
        'time_taken'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'score' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function prizeAssignment()
    {
        return $this->hasOne(ContestPrizeAssignment::class, 'user_id', 'user_id');
    }

    public function prizeAssignments()
    {
        return $this->hasMany(ContestPrizeAssignment::class, 'user_id', 'user_id');
    }
}
