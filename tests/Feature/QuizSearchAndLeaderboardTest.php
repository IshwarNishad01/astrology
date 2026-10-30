<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Contest;
use App\Models\QuizCategory;
use App\Models\QuizResult;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizSearchAndLeaderboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_search_quizzes(): void
    {
        $category = QuizCategory::create([
            'name' => 'Tech',
            'slug' => 'tech',
            'status' => true,
        ]);

        // Create two contests
        $contest1 = Contest::create([
            'title' => 'Laravel Advanced Quiz',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addDays(2),
            'quiz_end_time' => now()->addDays(2)->addHours(2),
            'status' => true,
            'quiz_status' => 0,
        ]);

        $contest2 = Contest::create([
            'title' => 'History General Contest',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addDays(2),
            'quiz_end_time' => now()->addDays(2)->addHours(2),
            'status' => true,
            'quiz_status' => 0,
        ]);

        // Search for 'Laravel'
        $response = $this->get(route('games', ['search' => 'Laravel']));
        $response->assertStatus(200);
        $response->assertSee('Laravel Advanced Quiz');
        $response->assertDontSee('History General Contest');
    }

    public function test_leaderboard_shows_players_correctly(): void
    {
        $user1 = User::factory()->create(['name' => 'Player One']);
        $user2 = User::factory()->create(['name' => 'Player Two']);

        $category = QuizCategory::create([
            'name' => 'Tech',
            'slug' => 'tech',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'Mega Contest',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addDays(2),
            'quiz_end_time' => now()->addDays(2)->addHours(2),
            'status' => true,
            'quiz_status' => 0,
        ]);

        // Record results
        QuizResult::create([
            'contest_id' => $contest->id,
            'user_id' => $user1->id,
            'total_questions' => 10,
            'correct_answers' => 8,
            'wrong_answers' => 2,
            'unanswered' => 0,
            'score' => 8.00,
            'percentage' => 80.00,
            'time_taken' => 120,
            'submitted_at' => now(),
        ]);

        QuizResult::create([
            'contest_id' => $contest->id,
            'user_id' => $user2->id,
            'total_questions' => 10,
            'correct_answers' => 6,
            'wrong_answers' => 4,
            'unanswered' => 0,
            'score' => 6.00,
            'percentage' => 60.00,
            'time_taken' => 150,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($user1)
            ->get(route('dashboard.leaderboard'));

        $response->assertStatus(200);
        $response->assertSee('Player One');
        $response->assertSee('Player Two');
    }

    public function test_user_can_view_my_games(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('dashboard.my-games'));

        $response->assertStatus(200);
    }

    public function test_user_can_view_quiz_result(): void
    {
        // Seed default marks settings
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            ['key' => 'show_result_after_quiz', 'value' => '1'],
        ]);

        $user = User::factory()->create();

        $category = QuizCategory::create([
            'name' => 'Tech',
            'slug' => 'tech',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'Sample Contest',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addDays(2),
            'quiz_end_time' => now()->addDays(2)->addHours(2),
            'status' => true,
            'quiz_status' => 2, // Completed
        ]);

        \App\Models\ContestRegistration::create([
            'contest_id' => $contest->id,
            'user_id' => $user->id,
            'entry_fee' => 0.00,
            'payment_method' => 'free',
            'payment_status' => 'paid',
            'status' => 'registered',
        ]);

        QuizResult::create([
            'contest_id' => $contest->id,
            'user_id' => $user->id,
            'total_questions' => 5,
            'correct_answers' => 4,
            'wrong_answers' => 1,
            'unanswered' => 0,
            'score' => 4.00,
            'percentage' => 80.00,
            'time_taken' => 45,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('quiz.result', $contest->id));

        $response->assertStatus(200);
        $response->assertSee('Result');
    }
}
