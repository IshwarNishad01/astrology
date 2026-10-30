<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Contest;
use App\Models\QuizCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed standard settings needed by the application
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            ['key' => 'marks_per_question', 'value' => '1'],
            ['key' => 'negative_marking', 'value' => '0'],
            ['key' => 'negative_marks', 'value' => '0'],
        ]);
    }

    public function test_user_can_add_money_to_wallet(): void
    {
        $user = User::factory()->create([
            'wallet_balance' => 0.00,
            'role' => 'user',
            'is_verified' => true,
        ]);

        $response = $this->actingAs($user)
            ->post(route('dashboard.wallet.add'), [
                'amount' => 500
            ]);

        $response->assertStatus(200);
        $response->assertViewIs('frontend.dashboard.wallet_checkout');

        // Now post to verification route
        $verifyResponse = $this->actingAs($user)
            ->post(route('dashboard.wallet.deposit.verify'), [
                'amount' => 500,
                'razorpay_payment_id' => 'pay_mock_123',
                'razorpay_order_id' => 'order_mock_123',
                'razorpay_signature' => 'mock_sig_123',
            ]);

        $verifyResponse->assertRedirect(route('dashboard.wallet'));
        $user->refresh();
        $this->assertEquals(500.00, $user->wallet_balance);
        
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'amount' => 500,
            'type' => 'credit',
            'status' => 'success',
        ]);
    }

    public function test_user_cannot_add_invalid_amount_to_wallet(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => true,
        ]);

        $response = $this->actingAs($user)
            ->post(route('dashboard.wallet.add'), [
                'amount' => -10
            ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_user_can_request_withdrawal_from_winnings(): void
    {
        $user = User::factory()->create([
            'wallet_balance' => 1000.00,
            'total_winnings' => 500.00,
            'role' => 'user',
            'is_verified' => true,
        ]);

        $response = $this->actingAs($user)
            ->post(route('dashboard.wallet.withdraw'), [
                'amount' => 200,
                'payment_method' => 'UPI',
                'payment_details' => 'test@upi'
            ]);

        $response->assertRedirect();
        $user->refresh();
        $this->assertEquals(800.00, $user->wallet_balance);
        $this->assertEquals(300.00, $user->total_winnings);

        $this->assertDatabaseHas('withdrawals', [
            'user_id' => $user->id,
            'amount' => 200,
            'payment_method' => 'UPI',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'amount' => 200,
            'type' => 'debit',
            'status' => 'pending',
        ]);
    }

    public function test_user_cannot_withdraw_more_than_wallet_balance(): void
    {
        $user = User::factory()->create([
            'wallet_balance' => 50.00,
            'total_winnings' => 500.00,
            'role' => 'user',
            'is_verified' => true,
        ]);

        $response = $this->actingAs($user)
            ->post(route('dashboard.wallet.withdraw'), [
                'amount' => 200,
                'payment_method' => 'UPI',
                'payment_details' => 'test@upi'
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Insufficient wallet balance for withdrawal.');
    }

    public function test_user_can_pay_for_contest_using_wallet(): void
    {
        $user = User::factory()->create([
            'wallet_balance' => 100.00,
            'role' => 'user',
            'is_verified' => true,
        ]);

        $category = QuizCategory::create([
            'name' => 'General Knowlegde',
            'slug' => 'gk',
            'status' => true,
        ]);

        $contest = Contest::create([
            'title' => 'GK Mega Contest',
            'category_id' => $category->id,
            'entry_fee' => 50.00,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDay(),
            'quiz_start_time' => now()->addDays(2),
            'quiz_end_time' => now()->addDays(2)->addHours(2),
            'status' => true,
            'quiz_status' => 0,
        ]);

        $response = $this->actingAs($user)
            ->post(route('contest.pay-wallet', $contest->id));

        $response->assertRedirect(route('contest.details', $contest->id));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertEquals(50.00, $user->wallet_balance);

        $this->assertDatabaseHas('contest_registrations', [
            'contest_id' => $contest->id,
            'user_id' => $user->id,
            'payment_method' => 'wallet',
            'payment_status' => 'paid',
            'status' => 'registered',
        ]);
    }
}
