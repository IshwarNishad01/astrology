<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Contest;
use App\Models\ContestPrizeAssignment;
use App\Models\QuizResult;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProcessEndedContests extends Command
{
    protected $signature = 'app:process-ended-contests';

    protected $description = 'Generate contest ranks and distribute prizes';

    public function handle()
    {
        // Start contests whose start time has arrived.
        Contest::where('quiz_status', 0)
            ->where('quiz_start_time', '<=', now())
            ->update([
                'quiz_status' => 1,
            ]);

        // Find ended contests whose ranks are not generated.
        $contests = Contest::where('quiz_status', 1)
            ->where('quiz_end_time', '<=', now())
            ->where('rank_generated', false)
            ->get();

        foreach ($contests as $contest) {
            try {
                DB::transaction(function () use ($contest) {

                    // Lock the contest to prevent concurrent processing.
                    $lockedContest = Contest::whereKey($contest->id)
                        ->lockForUpdate()
                        ->first();

                    if (
                        ! $lockedContest ||
                        $lockedContest->rank_generated ||
                        (int) $lockedContest->quiz_status !== 1 ||
                        ! $lockedContest->quiz_end_time ||
                        $lockedContest->quiz_end_time->isFuture()
                    ) {
                        return;
                    }

                    // Highest score first, then least time taken.
                    $results = QuizResult::where(
                        'contest_id',
                        $lockedContest->id
                    )
                        ->orderByDesc('score')
                        ->orderBy('time_taken')
                        ->orderBy('id')
                        ->get();

                    $position = 0;
                    $rank = 0;
                    $previousScore = null;
                    $previousTime = null;

                    // Competition ranking: 1, 1, 3.
                    foreach ($results as $result) {
                        $position++;

                        $score = (float) $result->score;
                        $time = (int) $result->time_taken;

                        $isTie = $previousScore !== null
                            && $score == $previousScore
                            && $time === $previousTime;

                        if (! $isTie) {
                            $rank = $position;
                        }

                        $result->update([
                            'rank' => $rank,
                        ]);

                        $previousScore = $score;
                        $previousTime = $time;
                    }

                    // Share prizes across tied rank positions.
                    $this->assignPrizes($lockedContest);

                    // Mark complete only after successful processing.
                    $lockedContest->update([
                        'quiz_status' => 2,
                        'rank_generated' => true,
                    ]);
                });

                $this->info(
                    'Ranks and prizes processed: ' . $contest->title
                );
            } catch (\Throwable $e) {
                report($e);

                $this->error(
                    'Failed to process contest ID ' .
                    $contest->id . ': ' . $e->getMessage()
                );
            }
        }

        return self::SUCCESS;
    }

    private function assignPrizes(Contest $contest)
    {
        $prizes = $contest->prizes()
            ->orderBy('rank')
            ->get();

        $results = QuizResult::where('contest_id', $contest->id)
            ->orderBy('rank')
            ->get();

        // Group users who have the same final rank.
        $rankGroups = $results->groupBy('rank');

        foreach ($rankGroups as $groupRank => $winners) {

            $groupCount = $winners->count();

            if ($groupCount === 0) {
                continue;
            }

            // A tie at rank 1 with two users occupies positions 1 and 2.
            $startRank = (int) $groupRank;
            $endRank = $startRank + $groupCount - 1;

            foreach ($prizes as $prize) {

                $prizeStart = (int) $prize->rank;
                $prizeEnd = (int) (
                    $prize->end_rank ?: $prize->rank
                );

                // Find the overlapping prize positions.
                $overlapStart = max($startRank, $prizeStart);
                $overlapEnd = min($endRank, $prizeEnd);

                if ($overlapStart > $overlapEnd) {
                    continue;
                }

                $occupiedPositions =
                    $overlapEnd - $overlapStart + 1;

                // Combine the prizes for all occupied positions,
                // then divide equally among tied users.
                $totalPrize = (float) $prize->prize_amount
                    * $occupiedPositions;

                $share = round(
                    $totalPrize / $groupCount,
                    2
                );

                foreach ($winners as $winner) {

                    $user = $winner->user;

                    if (! $user) {
                        throw new \RuntimeException(
                            'User not found for result ID ' . $winner->id
                        );
                    }

                    // Do not credit an existing assignment again.
                    $assignment = ContestPrizeAssignment::firstOrCreate(
                        [
                            'contest_id' => $contest->id,
                            'user_id' => $winner->user_id,
                            'contest_prize_id' => $prize->id,
                        ],
                        [
                            'rank' => $winner->rank,
                            'amount' => $share,
                            'status' => 'assigned',
                            'assigned_at' => now(),
                        ]
                    );

                    if (! $assignment->wasRecentlyCreated) {
                        continue;
                    }

                    // Credit only the newly created assignment.
                    $user->increment('wallet_balance', $share);

                    $user->increment('total_winnings', $share);

                    WalletTransaction::create([
                        'user_id' => $user->id,
                        'transaction_id' =>
                            'WIN' . strtoupper((string) Str::uuid()),
                        'amount' => $share,
                        'type' => 'credit',
                        'description' =>
                            'Winnings - ' . $contest->title .
                            ' Rank #' . $winner->rank,
                        'status' => 'success',
                    ]);
                }
            }
        }
    }
}
