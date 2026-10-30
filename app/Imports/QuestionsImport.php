<?php

namespace App\Imports;

use App\Models\Question;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    protected $contestId;

    public function __construct($contestId)
    {
        $this->contestId = $contestId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            Question::create([
                'contest_id'     => $this->contestId,

                'question'       => $row['question'],
                'question_hi'    => $row['question_hi'],

                'option_a'       => $row['option_a'],
                'option_a_hi'    => $row['option_a_hi'],

                'option_b'       => $row['option_b'],
                'option_b_hi'    => $row['option_b_hi'],

                'option_c'       => $row['option_c'],
                'option_c_hi'    => $row['option_c_hi'],

                'option_d'       => $row['option_d'],
                'option_d_hi'    => $row['option_d_hi'],

                'correct_answer' => strtoupper(trim($row['correct_answer'])),
            ]);
        }
    }
}
