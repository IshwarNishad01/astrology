<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\ContestPrizeAssignment;
use App\Models\Question;
use App\Models\QuizAnswer;
use App\Models\QuizResult;
use App\Models\Setting;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private function noCache($response)
    {
        return $response
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    private function getRegistration(Contest $contest)
    {
        return auth()->user()
            ->contestRegistrations()
            ->where('contest_id', $contest->id)
            ->first();
    }

    private function finalizeQuiz(Contest $contest)
    {
        $userId = auth()->id();
        $existingResult = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingResult) {
            return $existingResult;
        }
        $registration = $this->getRegistration($contest);
        $questions = $contest->questions()->orderBy('id')->get();
        $answers = QuizAnswer::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->pluck('selected_answer', 'question_id');

        $correctAnswers = 0;
        $wrongAnswers = 0;
        $unanswered = 0;

        foreach ($questions as $question) {
            $selectedAnswer = $answers[$question->id] ?? null;

            if ($selectedAnswer === null) {
                $unanswered++;
                continue;
            }

            if ($selectedAnswer === $question->correct_answer) {
                $correctAnswers++;
            } else {
                $wrongAnswers++;
            }
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $marksPerQuestion = (float) ($settings['marks_per_question'] ?? 1);
        $negativeMarkingEnabled = (bool) ($settings['negative_marking'] ?? false);
        $negativeMarksPerQuestion = (float) ($settings['negative_marks'] ?? 0);

        $totalQuestions = $questions->count();
        $score = $correctAnswers * $marksPerQuestion;

        if ($negativeMarkingEnabled) {
            $score -= $wrongAnswers * $negativeMarksPerQuestion;
        }

        // Fix #11: Score can never be negative
        $score = max(0, $score);

        $percentage = $totalQuestions > 0
            ? round((($correctAnswers * $marksPerQuestion) / ($totalQuestions * $marksPerQuestion)) * 100, 2)
            : 0;
        $timeTaken = 0;

        if ($registration && $registration->quiz_started_at) {
            $timeTaken = $registration->quiz_started_at->diffInSeconds(now());

            // Fix #13: Cap time_taken at quiz duration to prevent over-counting on auto-submit
            if ($contest->quiz_start_time && $contest->quiz_end_time) {
                $quizDuration = $contest->quiz_start_time->diffInSeconds($contest->quiz_end_time);
                $timeTaken = min($timeTaken, $quizDuration);
            }
        }

        return QuizResult::updateOrCreate(
            [
                'contest_id' => $contest->id,
                'user_id' => $userId,
            ],
            [
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $wrongAnswers,
                'unanswered' => $unanswered,
                'score' => $score,
                'percentage' => $percentage,
                // 'rank' => null,
                'time_taken' => $timeTaken,
                'submitted_at' => now(),
            ]
        );
    }

    private function redirectAfterQuiz(Contest $contest)
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        if ((int) ($settings['show_result_after_quiz'] ?? 1) === 0) {
            return redirect()
                ->route('contest.details', $contest->id)
                ->with('success', 'Quiz submitted successfully.');
        }

        return redirect()
            ->route('quiz.result', $contest->id)
            ->with('success', 'Quiz submitted successfully.');
    }

    public function instructions(Contest $contest)
    {
        $registration = $this->getRegistration($contest);

        if (! $registration) {
            return redirect()
                ->route('contest.details', $contest->id)
                ->with('error', 'Please register for this contest first.');
        }

        return view('frontend.pages.quiz.instructions', compact(
            'contest',
            'registration'
        ));
    }

    public function start(Contest $contest)
    {
        $userId = auth()->id();
        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->first();

        if ($result) {
            return redirect()->route('quiz.result', $contest->id);
        }
        $registration = $this->getRegistration($contest);

        if (! $registration) {
            return redirect()
                ->route('contest.details', $contest->id)
                ->with('error', 'Please register first.');
        }
        if (! $registration->quiz_started_at) {
            $registration->forceFill([
                'quiz_started_at' => now(),
            ])->save();
        }

        if (now()->lt($contest->quiz_start_time)) {
            return redirect()
                ->route('quiz.instructions', $contest->id)
                ->with('error', 'Quiz has not started yet.');
        }

        if (now()->gte($contest->quiz_end_time)) {
            $this->finalizeQuiz($contest);

            return $this->redirectAfterQuiz($contest);
        }

        $questions = $contest->questions()->orderBy('id')->get();

        if ($questions->isEmpty()) {
            return back()->with('error', 'No questions found.');
        }

        $answeredQuestionIds = QuizAnswer::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->pluck('question_id')
            ->toArray();

        $question = null;

        foreach ($questions as $item) {
            if (! in_array($item->id, $answeredQuestionIds)) {
                $question = $item;
                break;
            }
        }

        if (! $question) {
            $this->finalizeQuiz($contest);

            return $this->redirectAfterQuiz($contest);
        }

        $currentQuestionNumber = count($answeredQuestionIds) + 1;
        $timeLeftSeconds = now()->diffInSeconds($contest->quiz_end_time);
        $selectedAnswer = null;

        return $this->noCache(response()->view('frontend.pages.quiz.play', compact(
            'contest',
            'question',
            'currentQuestionNumber',
            'questions',
            'timeLeftSeconds',
            'answeredQuestionIds',
            'selectedAnswer'
        )));
    }

    public function saveAnswer(Request $request, Contest $contest)
    {
        $userId = auth()->id();
        $isAjax = $request->ajax() || $request->expectsJson();
        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->first();

        if ($result) {
            return $isAjax
                ? response()->json(['error' => 'Quiz already completed.'], 403)
                : redirect()->route('quiz.result', $contest->id);
        }

        $registration = $this->getRegistration($contest);

        if (! $registration) {
            return $isAjax
                ? response()->json(['error' => 'Please register first.'], 403)
                : redirect()
                    ->route('contest.details', $contest->id)
                    ->with('error', 'Please register first.');
        }

        if (now()->lt($contest->quiz_start_time)) {
            return $isAjax
                ? response()->json(['error' => 'Quiz has not started yet.'], 403)
                : redirect()
                    ->route('quiz.instructions', $contest->id)
                    ->with('error', 'Quiz has not started yet.');
        }

        if (now()->gte($contest->quiz_end_time)) {
            $this->finalizeQuiz($contest);

            return $isAjax
                ? response()->json(['error' => 'Quiz time has expired.'], 403)
                : $this->redirectAfterQuiz($contest);
        }

        if ($request->boolean('submit_quiz')) {
            return $this->submitQuiz($request, $contest);
        }

        $validated = $request->validate([
            'question_id' => 'required|integer|exists:questions,id',
        ]);

        $question = Question::where('contest_id', $contest->id)
            ->where('id', $validated['question_id'])
            ->first();

        if (! $question) {
            return $isAjax
                ? response()->json(['error' => 'Invalid question.'], 422)
                : back()->with('error', 'Invalid question.');
        }

        if ($request->boolean('remove_answer')) {
            QuizAnswer::where('contest_id', $contest->id)
                ->where('question_id', $question->id)
                ->where('user_id', $userId)
                ->delete();

            return $isAjax
                ? response()->json(['message' => 'Answer removed successfully.'])
                : redirect()->route('quiz.question', [$contest->id, 1]);
        }

        $request->validate([
            'selected_answer' => 'required|in:A,B,C,D',
        ]);

        QuizAnswer::updateOrCreate(
            [
                'contest_id' => $contest->id,
                'question_id' => $question->id,
                'user_id' => $userId,
            ],
            [
                'selected_answer' => $request->selected_answer,
            ]
        );

        return $isAjax
            ? response()->json(['message' => 'Answer saved successfully.'])
            : redirect()->route('quiz.start', $contest->id);
    }

    public function showQuestion(Contest $contest, $index)
    {
        $userId = auth()->id();
        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->first();

        if ($result) {
            return redirect()->route('quiz.result', $contest->id);
        }
        $registration = $this->getRegistration($contest);

        if (! $registration) {
            return redirect()
                ->route('contest.details', $contest->id)
                ->with('error', 'Please register first.');
        }

        if (now()->lt($contest->quiz_start_time)) {
            return redirect()
                ->route('quiz.instructions', $contest->id)
                ->with('error', 'Quiz has not started yet.');
        }

        if (now()->gte($contest->quiz_end_time)) {
            $this->finalizeQuiz($contest);

            return $this->redirectAfterQuiz($contest);
        }

        $questions = $contest->questions()->orderBy('id')->get();

        if ($questions->isEmpty()) {
            return back()->with('error', 'No questions found.');
        }

        $index = (int) $index;

        if ($index < 1 || $index > $questions->count()) {
            return redirect()->route('quiz.start', $contest->id);
        }

        $question = $questions->get($index - 1);
        $answeredQuestionIds = QuizAnswer::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->pluck('question_id')
            ->toArray();

        $selectedAnswer = QuizAnswer::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->where('question_id', $question->id)
            ->value('selected_answer');

        $currentQuestionNumber = $index;
        $timeLeftSeconds = now()->diffInSeconds($contest->quiz_end_time);

        return $this->noCache(response()->view('frontend.pages.quiz.play', compact(
            'contest',
            'question',
            'currentQuestionNumber',
            'questions',
            'timeLeftSeconds',
            'answeredQuestionIds',
            'selectedAnswer'
        )));
    }

    public function submitQuiz(Request $request, Contest $contest)
    {
        $userId = auth()->id();

        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->first();

        if ($result) {
            return redirect()->route('quiz.result', $contest->id);
        }
        $registration = $this->getRegistration($contest);

        if (! $registration) {
            return redirect()
                ->route('contest.details', $contest->id)
                ->with('error', 'Please register first.');
        }

        if (now()->lt($contest->quiz_start_time)) {
            return redirect()
                ->route('quiz.instructions', $contest->id)
                ->with('error', 'Quiz has not started yet.');
        }

        $this->finalizeQuiz($contest);

        return $this->redirectAfterQuiz($contest);
    }

    public function result(Contest $contest)
    {
        $userId = auth()->id();
        $registration = $this->getRegistration($contest);

        if (! $registration) {
            return redirect()
                ->route('contest.details', $contest->id)
                ->with('error', 'Please register first.');
        }

        $settings = Setting::pluck('value', 'key')->toArray();

        if ((int) ($settings['show_result_after_quiz'] ?? 1) === 0) {
            return redirect()
                ->route('contest.details', $contest->id)
                ->with('success', 'Quiz submitted successfully.');
        }

        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->first();

        if (! $result) {
            if (now()->lt($contest->quiz_end_time)) {
                return redirect()
                    ->route('quiz.start', $contest->id)
                    ->with('error', 'Please complete the quiz first.');
            }

            $result = $this->finalizeQuiz($contest);
        }

        $answers = QuizAnswer::with('question')
            ->where('contest_id', $contest->id)
            ->where('user_id', $userId)
            ->orderBy('question_id')
            ->get();

        $showCorrectAnswers = (int) ($settings['show_correct_answers'] ?? 1) === 1;

        return $this->noCache(response()->view('frontend.pages.quiz.result', compact(
            'contest',
            'result',
            'answers',
            'showCorrectAnswers'
        )));
    }
    // private function generateRanks(Contest $contest)
    // {
    //     if ($contest->rank_generated) {
    //         return;
    //     }

    //     $results = QuizResult::where('contest_id', $contest->id)
    //         ->orderByDesc('score')
    //         ->orderBy('time_taken')
    //         ->get();

    //     $rank = 1;

    //     foreach ($results as $result) {
    //         $result->update([
    //             'rank' => $rank++
    //         ]);
    //     }

    //     $contest->update([
    //         'rank_generated' => true
    //     ]);
    //     $this->assignPrizes($contest);
    // }
    // private function assignPrizes(Contest $contest)
    // {
    //     $prizes = $contest->prizes()->orderBy('rank')->get();

    //     foreach ($prizes as $prize) {

    //         $winner = QuizResult::where('contest_id', $contest->id)
    //             ->where('rank', $prize->rank)
    //             ->first();

    //         if (! $winner) {
    //             continue;
    //         }

    //         ContestPrizeAssignment::updateOrCreate(
    //             [
    //                 'contest_id' => $contest->id,
    //                 'user_id' => $winner->user_id,
    //                 'contest_prize_id' => $prize->id,
    //             ],
    //             [
    //                 'rank' => $winner->rank,
    //                 'amount' => $prize->prize_amount,
    //                 'status' => 'assigned',
    //                 'assigned_at' => now(),
    //             ]
    //         );
    //     }
    // }
}
