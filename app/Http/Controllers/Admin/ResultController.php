<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $contests = Contest::withCount([
            'registrations',
            'results'
        ])
            ->where('quiz_status', 2) // Completed
            ->latest()
            ->paginate(10);

        return view('admin.results.index', compact('contests'));
    }
    public function show(Contest $contest)
    {
        $results = QuizResult::with([
            'user',
            'prizeAssignment' => function ($query) use ($contest) {
                $query->where('contest_id', $contest->id);
            },
        ])
            ->where('contest_id', $contest->id)
            ->orderByDesc('score')
            ->orderBy('time_taken')
            ->paginate(20);

        return view('admin.results.show', compact('contest', 'results'));
    }
    public function leaderboard(Contest $contest)
    {
        $leaderboard = QuizResult::with('user')
            ->where('contest_id', $contest->id)
            ->orderByDesc('score')
            ->orderBy('time_taken')
            ->get();

        return view('frontend.pages.quiz.leaderboard', compact(
            'contest',
            'leaderboard'
        ));
    }

    // public function generateRanks(Contest $contest)
    // {
    //     if ($contest->rank_generated) {
    //         return back()->with('error', 'Ranks have already been generated for this contest.');
    //     }

    //     \Illuminate\Support\Facades\DB::transaction(function() use ($contest) {
    //         $results = QuizResult::where('contest_id', $contest->id)
    //             ->orderByDesc('score')
    //             ->orderBy('time_taken')
    //             ->get();

    //         $rank = 1;
    //         foreach ($results as $result) {
    //             $result->update([
    //                 'rank' => $rank++
    //             ]);
    //         }

    //         $contest->update([
    //             'rank_generated' => true
    //         ]);

    //         // Assign Prizes
    //         $prizes = $contest->prizes()->orderBy('rank')->get();

    //         foreach ($prizes as $prize) {
    //             $winner = QuizResult::where('contest_id', $contest->id)
    //                 ->where('rank', $prize->rank)
    //                 ->first();

    //             if (!$winner) {
    //                 continue;
    //             }

    //             \App\Models\ContestPrizeAssignment::updateOrCreate(
    //                 [
    //                     'contest_id' => $contest->id,
    //                     'user_id' => $winner->user_id,
    //                     'contest_prize_id' => $prize->id,
    //                 ],
    //                 [
    //                     'rank' => $winner->rank,
    //                     'amount' => $prize->prize_amount,
    //                     'status' => 'assigned',
    //                     'assigned_at' => now(),
    //                 ]
    //             );

    //             // Credit the prize amount to winner's wallet
    //             $user = $winner->user;
    //             if ($user) {
    //                 $user->increment('wallet_balance', $prize->prize_amount);
    //                 $user->increment('total_winnings', $prize->prize_amount);

    //                 \App\Models\WalletTransaction::create([
    //                     'user_id' => $user->id,
    //                     'transaction_id' => 'WIN' . strtoupper(uniqid()),
    //                     'amount' => $prize->prize_amount,
    //                     'type' => 'credit',
    //                     'description' => 'Winnings - ' . $contest->title . ' Rank #' . $winner->rank,
    //                     'status' => 'success',
    //                 ]);
    //             }
    //         }
    //     });

    //     return back()->with('success', 'Ranks generated and prizes distributed successfully.');
    // }
}
