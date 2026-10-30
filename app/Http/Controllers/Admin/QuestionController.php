<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\QuestionsImport;
use App\Models\Contest;
use App\Models\Question;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contests = Contest::with('category')
            ->withCount('questions')
            ->having('questions_count', '>', 0)
            ->latest()
            ->paginate(10);

        $importContests = Contest::where('status', 1)
            ->orderBy('title')
            ->get();

        return view('admin.questions.index', compact('contests', 'importContests'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $contests = Contest::where('status', 1)
            ->orderBy('title')
            ->get();

        return view('admin.questions.create', compact('contests'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contest_id'      => 'required|exists:contests,id',
            'question'        => 'nullable|string',
            'question_hi'     => 'nullable|string',

            'option_a'        => 'nullable|string',
            'option_a_hi'     => 'nullable|string',

            'option_b'        => 'nullable|string',
            'option_b_hi'     => 'nullable|string',

            'option_c'        => 'nullable|string',
            'option_c_hi'     => 'nullable|string',

            'option_d'        => 'nullable|string',
            'option_d_hi'     => 'nullable|string',

            'correct_answer'  => 'nullable|in:A,B,C,D',
        ]);

        if ($request->filled('questions')) {
            $questions = json_decode($request->questions, true);

            if (! is_array($questions) || empty($questions)) {
                return back()->with('error', 'No questions found to save.');
            }

            foreach ($questions as $question) {
                Question::create([
                    'contest_id'     => $request->contest_id,

                    'question'       => $question['question'],
                    'question_hi'    => $question['question_hi'] ?? null,

                    'option_a'       => $question['option_a'],
                    'option_a_hi'    => $question['option_a_hi'] ?? null,

                    'option_b'       => $question['option_b'],
                    'option_b_hi'    => $question['option_b_hi'] ?? null,

                    'option_c'       => $question['option_c'],
                    'option_c_hi'    => $question['option_c_hi'] ?? null,

                    'option_d'       => $question['option_d'],
                    'option_d_hi'    => $question['option_d_hi'] ?? null,

                    'correct_answer' => $question['correct_answer'],
                ]);
            }
        } else {
            $singleQuestion = $request->validate([
                'question'       => 'required|string',
                'question_hi'    => 'required|string',

                'option_a'       => 'required|string',
                'option_a_hi'    => 'required|string',

                'option_b'       => 'required|string',
                'option_b_hi'    => 'required|string',

                'option_c'       => 'required|string',
                'option_c_hi'    => 'required|string',

                'option_d'       => 'required|string',
                'option_d_hi'    => 'required|string',

                'correct_answer' => 'required|in:A,B,C,D',
            ]);

            Question::create([
                'contest_id'     => $request->contest_id,

                'question'       => $singleQuestion['question'],
                'question_hi'    => $singleQuestion['question_hi'],

                'option_a'       => $singleQuestion['option_a'],
                'option_a_hi'    => $singleQuestion['option_a_hi'],

                'option_b'       => $singleQuestion['option_b'],
                'option_b_hi'    => $singleQuestion['option_b_hi'],

                'option_c'       => $singleQuestion['option_c'],
                'option_c_hi'    => $singleQuestion['option_c_hi'],

                'option_d'       => $singleQuestion['option_d'],
                'option_d_hi'    => $singleQuestion['option_d_hi'],

                'correct_answer' => $singleQuestion['correct_answer'],
            ]);
        }

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Questions added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $contest = Contest::with('category')->findOrFail($id);

        $questions = Question::where('contest_id', $id)
            ->latest()
            ->get();

        return view('admin.questions.show', compact('contest', 'questions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        return response()->json($question);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question'        => 'required|string',
            'question_hi'     => 'required|string',

            'option_a'        => 'required|string',
            'option_a_hi'     => 'required|string',

            'option_b'        => 'required|string',
            'option_b_hi'     => 'required|string',

            'option_c'        => 'required|string',
            'option_c_hi'     => 'required|string',

            'option_d'        => 'required|string',
            'option_d_hi'     => 'required|string',

            'correct_answer'  => 'required|in:A,B,C,D',
        ]);
        $question->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Question updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()
            ->back()
            ->with('success', 'Question deleted successfully.');
    }
    public function importForm()
    {
        // CSV upload page
    }

    public function import(Request $request)
    {
        $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'csv_file'   => 'required|mimes:csv,txt',
        ]);

        Excel::import(
            new QuestionsImport($request->contest_id),
            $request->file('csv_file')
        );

        return redirect()->back()->with('success', 'Questions imported successfully.');
    }
}
