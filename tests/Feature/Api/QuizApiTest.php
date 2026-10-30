<?php

namespace Tests\Feature\Api;

use App\Mail\UserOtpMail;
use App\Models\ContactInquiry;
use App\Models\Contest;
use App\Models\ContestRegistration;
use App\Models\Otp;
use App\Models\Question;
use App\Models\QuizAnswer;
use App\Models\QuizCategory;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;
use Tests\TestCase;

class QuizApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed default settings for tests
        DB::table('settings')->insert([
            ['key' => 'marks_per_question', 'value' => '2'],
            ['key' => 'negative_marking', 'value' => '1'],
            ['key' => 'negative_marks', 'value' => '0.5'],
            ['key' => 'show_result_after_quiz', 'value' => '1'],
            ['key' => 'show_correct_answers', 'value' => '1'],
        ]);
    }

    public function test_user_authentication_flow_apis(): void
    {
        Mail::fake();

        // 1. Register API
        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'user_id']);

        $userId = $response->json('user_id');

        $this->assertDatabaseHas('users', [
            'email' => 'john@test.com',
            'is_verified' => false,
        ]);

        Mail::assertSent(UserOtpMail::class);
        $otpCode = Otp::where('user_id', $userId)->value('otp');
        $this->assertNotNull($otpCode);

        // 2. Resend OTP API
        Mail::fake();
        $response = $this->postJson('/api/resend-otp', [
            'user_id' => $userId,
        ]);
        $response->assertStatus(200)
            ->assertJson(['message' => 'OTP resent successfully.']);
        Mail::assertSent(UserOtpMail::class);

        // Fetch the fresh OTP code since resending changed it
        $freshOtpCode = Otp::where('user_id', $userId)->value('otp');
        $this->assertNotNull($freshOtpCode);

        // 3. Verify OTP API
        $response = $this->postJson('/api/verify-otp', [
            'user_id' => $userId,
            'otp' => $freshOtpCode,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'token', 'user']);

        $token = $response->json('token');
        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'is_verified' => true,
        ]);

        // 4. Logout API
        $logoutResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout');

        $logoutResponse->assertStatus(200)
            ->assertJson(['message' => 'Logged out successfully.']);

        // 5. Login API
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'john@test.com',
            'password' => 'secret123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_forgot_password_flow_apis(): void
    {
        Mail::fake();
        $user = User::factory()->create([
            'email' => 'forgot@test.com',
            'role' => 'user',
            'is_verified' => true,
        ]);

        // 1. Forgot password request
        $response = $this->postJson('/api/forgot-password', [
            'email' => 'forgot@test.com',
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'OTP sent to your email.']);

        Mail::assertSent(UserOtpMail::class);
        $otp = DB::table('password_resets')->where('email', 'forgot@test.com')->value('otp');
        $this->assertNotNull($otp);

        // 2. Verify forgot password OTP
        $verifyResponse = $this->postJson('/api/forgot-password/verify', [
            'email' => 'forgot@test.com',
            'otp' => $otp,
        ]);

        $verifyResponse->assertStatus(200)
            ->assertJsonStructure(['message', 'reset_token']);

        $resetToken = $verifyResponse->json('reset_token');

        // 3. Reset password
        $resetResponse = $this->postJson('/api/reset-password', [
            'email' => 'forgot@test.com',
            'reset_token' => $resetToken,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $resetResponse->assertStatus(200)
            ->assertJson(['message' => 'Password reset successfully. Please login.']);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_profile_apis(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
        ]);

        // Get Profile
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/profile');
        $response->assertStatus(200)
            ->assertJsonStructure(['user']);

        // Update Profile
        $updateResponse = $this->actingAs($user, 'sanctum')->postJson('/api/profile', [
            'name' => 'Updated Name',
            'phone' => '1234567890',
            'gender' => 'Male',
        ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('user.name', 'Updated Name')
            ->assertJsonPath('user.phone', '1234567890');

        // Change Password
        $passwordResponse = $this->actingAs($user, 'sanctum')->postJson('/api/profile/change-password', [
            'current_password' => 'password',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);

        $passwordResponse->assertStatus(200)
            ->assertJson(['message' => 'Password changed successfully.']);

        $user->refresh();
        $this->assertTrue(Hash::check('newsecret123', $user->password));
    }

    public function test_contests_and_categories_apis(): void
    {
        $category = QuizCategory::create([
            'name' => 'Science',
            'slug' => 'science',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'Biology Trivia',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->subHour(),
            'quiz_end_time' => now()->addHour(),
            'status' => true,
            'quiz_status' => 1,
        ]);

        // Categories API
        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonCount(1, 'categories');

        // Contests Listing API
        $this->getJson('/api/contests')
            ->assertStatus(200)
            ->assertJsonStructure(['contests' => ['data']]);

        // Single Contest Detail API
        $this->getJson("/api/contests/{$contest->id}")
            ->assertStatus(200)
            ->assertJsonPath('contest.title', 'Biology Trivia');
    }

    public function test_contest_registration_and_quiz_play_apis(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
            'wallet_balance' => 100,
        ]);

        $category = QuizCategory::create([
            'name' => 'History',
            'slug' => 'history',
            'status' => true,
        ]);

        // 1. Free Contest Registration
        $freeContest = Contest::create([
            'title' => 'WW2 Trivia',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->subHour(),
            'quiz_end_time' => now()->addHour(),
            'status' => true,
            'quiz_status' => 1,
        ]);

        $q1 = Question::create([
            'contest_id' => $freeContest->id,
            'question' => 'Q1',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'correct_answer' => 'A',
        ]);

        $regResponse = $this->actingAs($user, 'sanctum')->postJson("/api/contests/{$freeContest->id}/register");
        $regResponse->assertStatus(200)
            ->assertJson(['message' => 'Registration Successful.']);

        $this->assertDatabaseHas('contest_registrations', [
            'contest_id' => $freeContest->id,
            'user_id' => $user->id,
        ]);

        // 2. Quiz Play Flow
        // Instructions
        $this->actingAs($user, 'sanctum')->getJson("/api/quiz/{$freeContest->id}/instructions")
            ->assertStatus(200)
            ->assertJsonStructure(['contest', 'registration']);

        // Start Quiz
        $this->actingAs($user, 'sanctum')->postJson("/api/quiz/{$freeContest->id}/start")
            ->assertStatus(200)
            ->assertJsonStructure(['time_left_seconds', 'total_questions']);

        // Get Question
        $qResponse = $this->actingAs($user, 'sanctum')->getJson("/api/quiz/{$freeContest->id}/question/1");
        $qResponse->assertStatus(200)
            ->assertJsonPath('question.id', $q1->id)
            ->assertJsonMissingPath('question.correct_answer'); // Ensure correct answer is hidden

        // Save Answer
        $ansResponse = $this->actingAs($user, 'sanctum')->postJson("/api/quiz/{$freeContest->id}/answer", [
            'question_id' => $q1->id,
            'selected_answer' => 'A',
        ]);
        $ansResponse->assertStatus(200)
            ->assertJson(['message' => 'Answer saved successfully.']);

        $this->assertDatabaseHas('quiz_answers', [
            'contest_id' => $freeContest->id,
            'question_id' => $q1->id,
            'selected_answer' => 'A',
        ]);

        // Submit Quiz
        $submitResponse = $this->actingAs($user, 'sanctum')->postJson("/api/quiz/{$freeContest->id}/submit");
        $submitResponse->assertStatus(200)
            ->assertJsonStructure(['message', 'result']);

        $this->assertDatabaseHas('quiz_results', [
            'contest_id' => $freeContest->id,
            'user_id' => $user->id,
            'correct_answers' => 1,
        ]);

        // Result API
        $this->actingAs($user, 'sanctum')->getJson("/api/quiz/{$freeContest->id}/result")
            ->assertStatus(200)
            ->assertJsonStructure(['contest', 'result', 'answers']);
    }

    public function test_wallet_and_withdrawal_apis(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
            'wallet_balance' => 500,
            'total_winnings' => 300,
        ]);

        // Get Wallet Details
        $this->actingAs($user, 'sanctum')->getJson('/api/wallet')
            ->assertStatus(200)
            ->assertJsonPath('wallet_balance', 500)
            ->assertJsonPath('total_winnings', 300);

        // Add Money
        $this->actingAs($user, 'sanctum')->postJson('/api/wallet/add', ['amount' => 150])
            ->assertStatus(200)
            ->assertJsonPath('wallet_balance', 650);

        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'amount' => 150,
            'type' => 'credit',
        ]);

        // Withdraw Money
        $this->actingAs($user, 'sanctum')->postJson('/api/wallet/withdraw', [
            'amount' => 200,
            'payment_method' => 'UPI',
            'payment_details' => 'test@upi',
        ])->assertStatus(200)
            ->assertJsonPath('wallet_balance', 450);

        $this->assertDatabaseHas('withdrawals', [
            'user_id' => $user->id,
            'amount' => 200,
            'payment_method' => 'UPI',
            'status' => 'pending',
        ]);

        // Get Withdrawals List
        $this->actingAs($user, 'sanctum')->getJson('/api/wallet/withdrawals')
            ->assertStatus(200)
            ->assertJsonStructure(['withdrawals']);
    }

    public function test_leaderboard_and_contact_apis(): void
    {
        $user = User::factory()->create(['name' => 'Leader User']);
        
        $category = QuizCategory::create([
            'name' => 'History',
            'slug' => 'history',
            'status' => true,
        ]);
        
        $contest = Contest::create([
            'title' => 'Leaderboard Trivia',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->subHour(),
            'quiz_end_time' => now()->addHour(),
            'status' => true,
            'quiz_status' => 1,
        ]);

        QuizResult::create([
            'contest_id' => $contest->id,
            'user_id' => $user->id,
            'total_questions' => 5,
            'correct_answers' => 4,
            'wrong_answers' => 1,
            'unanswered' => 0,
            'score' => 8.00,
            'percentage' => 80.00,
            'time_taken' => 120,
        ]);

        // Leaderboard API
        $this->getJson('/api/leaderboard')
            ->assertStatus(200)
            ->assertJsonStructure(['leaderboard' => ['data']]);

        // Contest Leaderboard API
        $this->getJson("/api/contests/{$contest->id}/leaderboard")
            ->assertStatus(200)
            ->assertJsonStructure(['contest', 'leaderboard' => ['data']]);

        // Contact inquiry API
        $this->postJson('/api/contact', [
            'name' => 'Alice',
            'email' => 'alice@test.com',
            'phone' => '9876543210',
            'subject' => 'Support request',
            'message' => 'Help with payments',
        ])->assertStatus(201)
            ->assertJson(['message' => 'Thank you for contacting us. We will get back to you soon.']);

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'alice@test.com',
            'subject' => 'Support request',
        ]);
    }

    public function test_paid_contest_registration_with_wallet_api(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
            'wallet_balance' => 50,
        ]);

        $category = QuizCategory::create([
            'name' => 'Science',
            'slug' => 'science',
            'status' => true,
        ]);

        $paidContest = Contest::create([
            'title' => 'Paid Trivia',
            'category_id' => $category->id,
            'entry_fee' => 30.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addHour(),
            'quiz_end_time' => now()->addHours(2),
            'status' => true,
            'quiz_status' => 0,
        ]);

        // Register paid contest via wallet balance
        $response = $this->actingAs($user, 'sanctum')->postJson("/api/contests/{$paidContest->id}/pay-wallet");
        $response->assertStatus(200)
            ->assertJson(['message' => 'Contest registered successfully using wallet balance.']);

        $user->refresh();
        $this->assertEquals(20.00, $user->wallet_balance);

        $this->assertDatabaseHas('contest_registrations', [
            'contest_id' => $paidContest->id,
            'user_id' => $user->id,
            'entry_fee' => 30.00,
            'payment_method' => 'wallet',
            'payment_status' => 'paid',
        ]);
    }

    public function test_home_summary_and_my_contests_list_apis(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
        ]);

        $category = QuizCategory::create([
            'name' => 'General',
            'slug' => 'general',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'Home Trivia',
            'category_id' => $category->id,
            'entry_fee' => 0.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addHour(),
            'quiz_end_time' => now()->addHours(2),
            'status' => true,
            'quiz_status' => 0,
        ]);

        ContestRegistration::create([
            'contest_id' => $contest->id,
            'user_id' => $user->id,
            'entry_fee' => 0.00,
            'payment_method' => 'free',
            'payment_status' => 'paid',
            'status' => 'registered',
        ]);

        $this->getJson('/api/home')
            ->assertStatus(200)
            ->assertJsonStructure([
                'featured_contest',
                'live_contests',
                'upcoming_contests',
                'total_prize_pool',
                'all_recent_contests'
            ]);

        $this->actingAs($user, 'sanctum')->getJson('/api/my-contests')
            ->assertStatus(200)
            ->assertJsonStructure([
                'registrations' => ['data']
            ])
            ->assertJsonCount(1, 'registrations.data');
    }

    public function test_paid_contest_registration_with_online_payment_verify_api(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
        ]);

        $category = QuizCategory::create([
            'name' => 'Online Pay Category',
            'slug' => 'online-pay',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'Paid Online Trivia',
            'category_id' => $category->id,
            'entry_fee' => 50.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addHour(),
            'quiz_end_time' => now()->addHours(2),
            'status' => true,
            'quiz_status' => 0,
        ]);

        // Verify endpoint using mock signature bypass
        $response = $this->actingAs($user, 'sanctum')->postJson('/api/payment/verify', [
            'contest_id' => $contest->id,
            'razorpay_payment_id' => 'pay_mock_test123',
            'razorpay_order_id' => 'order_test123',
            'razorpay_signature' => 'mock_signature_test123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Payment successful. Contest registered successfully.');

        $this->assertDatabaseHas('contest_registrations', [
            'contest_id' => $contest->id,
            'user_id' => $user->id,
            'payment_method' => 'online',
            'payment_status' => 'paid',
            'transaction_id' => 'pay_mock_test123',
        ]);
    }

    public function test_wallet_deposit_initiation_and_verify_apis(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
            'wallet_balance' => 100,
        ]);

        // Verify verifyDeposit using mock signature bypass
        $response = $this->actingAs($user, 'sanctum')->postJson('/api/wallet/deposit/verify', [
            'amount' => 250,
            'razorpay_payment_id' => 'pay_mock_dep123',
            'razorpay_order_id' => 'order_dep123',
            'razorpay_signature' => 'mock_signature_dep123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Money deposited successfully.')
            ->assertJsonPath('wallet_balance', 350);

        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'amount' => 250,
            'type' => 'credit',
            'transaction_id' => 'pay_mock_dep123',
        ]);
    }

    public function test_web_wallet_deposit_verify_route(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
            'wallet_balance' => 100,
        ]);

        $response = $this->actingAs($user)->post('/wallet/deposit/verify', [
            'amount' => 500,
            'razorpay_payment_id' => 'pay_mock_webdep123',
            'razorpay_order_id' => 'order_webdep123',
            'razorpay_signature' => 'mock_signature_webdep123',
        ]);

        $response->assertRedirect(route('dashboard.wallet'))
            ->assertSessionHas('success', 'Money added to wallet successfully.');

        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'amount' => 500,
            'type' => 'credit',
            'transaction_id' => 'pay_mock_webdep123',
        ]);

        $this->assertEquals(600, $user->fresh()->wallet_balance);
    }
}
