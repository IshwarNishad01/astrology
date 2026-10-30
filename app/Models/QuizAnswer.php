<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    protected $fillable = [
        'contest_id',
        'question_id',
        'user_id',
        'selected_answer',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
