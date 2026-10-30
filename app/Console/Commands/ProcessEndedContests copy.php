<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Contest;
use App\Models\ContestPrizeAssignment;
use App\Models\QuizResult;
use App\Models\QuizAnswer;
use App\Models\ContestRegistration;
use App\Models\Question;
use App\Models\Setting;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class ProcessEndedContests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:process-ended-contests';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        Contest::where('quiz_status', 0)
            ->where('quiz_start_time', '<=', now())
            ->update([
                'quiz_status' => 1,
            ]);

        // $contests = Contest::where('quiz_end_time', '<=', now())
        //     ->where('rank_generated', false)
        //     ->get();

        $contests = Contest::where('quiz_status', 1)
            ->where('quiz_end_time', '<=', now())
            ->where('rank_generated', false)
            ->get();

        foreach ($contests as $contest) {

            dump($contest->title);

            $registrations = ContestRegistration::where('contest_id', $contest->id)->get();

            dump($registrations->count());

            foreach ($registrations as $registration) {

                $result = QuizResult::where('contest_id', $contest->id)
                    ->where('user_id', $registration->user_id)
                    ->first();

                if ($result) {
                    dump("Result Exists : User " . $registration->user_id);
                } else {
                    dump("Result Missing : User " . $registration->user_id);
                }
            }
            $results = QuizResult::where('contest_id', $contest->id)
                ->orderByDesc('score')
                ->orderBy('time_taken')
                ->get();

            // $rank = 1;

            // foreach ($results as $result) {
            //     $result->update([
            //         'rank' => $rank++
            //     ]);
            // }

            // $contest->update([
            //     'rank_generated' => true
            // ]);
            // $this->assignPrizes($contest);


            DB::transaction(function () use ($contest, $results) {

                $rank = 1;

                foreach ($results as $result) {
                    $result->update([
                        'rank' => $rank++
                    ]);
                }

                // $contest->update([
                //     'rank_generated' => true
                // ]);

                $contest->update([
                    'quiz_status' => 2,
                    'rank_generated' => true,
                ]);

                $this->assignPrizes($contest);
            });

            dump("Rank Generated for : " . $contest->title);
        }
    }
    private function assignPrizes(Contest $contest)
    {
        $prizes = $contest->prizes()->orderBy('rank')->get();

        foreach ($prizes as $prize) {
            $endRank = $prize->end_rank ?: $prize->rank;

            $winners = QuizResult::where('contest_id', $contest->id)
                ->whereBetween('rank', [$prize->rank, $endRank])
                ->orderBy('rank')
                ->get();

            foreach ($winners as $winner) {
                ContestPrizeAssignment::updateOrCreate(
                    [
                        'contest_id' => $contest->id,
                        'user_id' => $winner->user_id,
                        'contest_prize_id' => $prize->id,
                    ],
                    [
                        'rank' => $winner->rank,
                        'amount' => $prize->prize_amount,
                        'status' => 'assigned',
                        'assigned_at' => now(),
                    ]
                );

                $user = $winner->user;
                if ($user) {

                    $user->increment('wallet_balance', $prize->prize_amount);

                    $user->increment('total_winnings', $prize->prize_amount);

                    WalletTransaction::create([
                        'user_id' => $user->id,
                        'transaction_id' => 'WIN' . strtoupper(uniqid()),
                        'amount' => $prize->prize_amount,
                        'type' => 'credit',
                        'description' => 'Winnings - ' . $contest->title . ' Rank #' . $winner->rank,
                        'status' => 'success',
                    ]);
                }
            }
        }
    }
}
