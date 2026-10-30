<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [

        'contest_id',

        'question',
        'question_hi',

        'option_a',
        'option_a_hi',

        'option_b',
        'option_b_hi',

        'option_c',
        'option_c_hi',

        'option_d',
        'option_d_hi',

        'correct_answer',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }
}
