<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Contest;
use App\Models\QuizCategory;
use App\Models\Question;
use App\Models\ContestPrize;
use App\Models\QuizResult;
use App\Models\ContestRegistration;
use App\Models\QuizAnswer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RankGenerationAndMinusMarkingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed default marks settings
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            ['key' => 'marks_per_question', 'value' => '2'],
            ['key' => 'negative_marking', 'value' => '1'],
            ['key' => 'negative_marks', 'value' => '0.5'],
            ['key' => 'show_result_after_quiz', 'value' => '1'],
        ]);
    }

    public function test_quiz_submission_calculates_minus_marking(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
        ]);

        $category = QuizCategory::create([
            'name' => 'GK',
            'slug' => 'gk',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'Minus Marking Quiz',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->subHours(1),
            'quiz_end_time' => now()->addHours(1),
            'status' => true,
            'quiz_status' => 1, // Live
        ]);

        $q1 = Question::create([
            'contest_id' => $contest->id,
            'question' => 'Q1',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'correct_answer' => 'A',
        ]);

        $q2 = Question::create([
            'contest_id' => $contest->id,
            'question' => 'Q2',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'correct_answer' => 'A',
        ]);

        $registration = ContestRegistration::create([
            'contest_id' => $contest->id,
            'user_id' => $user->id,
            'entry_fee' => 0.00,
            'payment_method' => 'free',
            'payment_status' => 'paid',
            'status' => 'registered',
            'quiz_started_at' => now()->subMinutes(5),
        ]);

        // Submit one correct answer, one wrong answer
        // Correct answer for Q1
        QuizAnswer::create([
            'contest_id' => $contest->id,
            'question_id' => $q1->id,
            'user_id' => $user->id,
            'selected_answer' => 'A',
        ]);

        // Wrong answer for Q2
        QuizAnswer::create([
            'contest_id' => $contest->id,
            'question_id' => $q2->id,
            'user_id' => $user->id,
            'selected_answer' => 'B',
        ]);

        $response = $this->actingAs($user)
            ->post(route('quiz.submit', $contest->id));

        $response->assertRedirect();
        
        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', $user->id)
            ->first();

        $this->assertNotNull($result);
        $this->assertEquals(1, $result->correct_answers);
        $this->assertEquals(1, $result->wrong_answers);
        // Correct = 1 * 2 = 2 marks
        // Wrong = 1 * 0.5 = 0.5 negative marks
        // Final Score = 2 - 0.5 = 1.5
        $this->assertEquals(1.50, $result->score);
    }

    public function test_admin_can_generate_ranks_and_distribute_prizes(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $user1 = User::factory()->create(['role' => 'user', 'wallet_balance' => 0.00]);
        $user2 = User::factory()->create(['role' => 'user', 'wallet_balance' => 0.00]);

        $category = QuizCategory::create([
            'name' => 'GK',
            'slug' => 'gk',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'Completed Quiz',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDays(3),
            'registration_end' => now()->subDays(2),
            'quiz_start_time' => now()->subDays(1),
            'quiz_end_time' => now()->subHours(20),
            'status' => true,
            'quiz_status' => 2, // Completed
            'rank_generated' => false,
        ]);

        // Add Contest Prizes
        $prize1 = ContestPrize::create([
            'contest_id' => $contest->id,
            'rank' => 1,
            'prize_amount' => 100.00,
        ]);

        $prize2 = ContestPrize::create([
            'contest_id' => $contest->id,
            'rank' => 2,
            'prize_amount' => 50.00,
        ]);

        // Participant Results
        QuizResult::create([
            'contest_id' => $contest->id,
            'user_id' => $user1->id,
            'total_questions' => 2,
            'correct_answers' => 2,
            'wrong_answers' => 0,
            'unanswered' => 0,
            'score' => 4.00,
            'percentage' => 100.00,
            'time_taken' => 50,
            'submitted_at' => now(),
        ]);

        QuizResult::create([
            'contest_id' => $contest->id,
            'user_id' => $user2->id,
            'total_questions' => 2,
            'correct_answers' => 1,
            'wrong_answers' => 1,
            'unanswered' => 0,
            'score' => 1.50,
            'percentage' => 50.00,
            'time_taken' => 30,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.results.generate-ranks', $contest->id));

        $response->assertRedirect();
        
        $contest->refresh();
        $this->assertTrue((bool)$contest->rank_generated);

        $res1 = QuizResult::where('contest_id', $contest->id)->where('user_id', $user1->id)->first();
        $res2 = QuizResult::where('contest_id', $contest->id)->where('user_id', $user2->id)->first();

        $this->assertEquals(1, $res1->rank);
        $this->assertEquals(2, $res2->rank);

        // Check wallet balances updated
        $user1->refresh();
        $user2->refresh();

        $this->assertEquals(100.00, $user1->wallet_balance);
        $this->assertEquals(50.00, $user2->wallet_balance);

        $this->assertDatabaseHas('contest_prize_assignments', [
            'contest_id' => $contest->id,
            'user_id' => $user1->id,
            'rank' => 1,
            'amount' => 100.00,
        ]);
    }
}
