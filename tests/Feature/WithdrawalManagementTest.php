<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_withdrawal_request(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'wallet_balance' => 800.00,
            'total_winnings' => 300.00,
            'role' => 'user',
        ]);

        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount' => 200.00,
            'payment_method' => 'UPI',
            'payment_details' => 'test@upi',
            'status' => 'pending',
        ]);

        $transaction = WalletTransaction::create([
            'user_id' => $user->id,
            'transaction_id' => 'WDR12345',
            'amount' => 200.00,
            'type' => 'debit',
            'description' => 'Withdrawal request',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.withdrawal.update', $withdrawal->id), [
                'status' => 'approved',
                'admin_notes' => 'Payout completed successfully'
            ]);

        $response->assertRedirect();
        $withdrawal->refresh();
        $transaction->refresh();

        $this->assertEquals('approved', $withdrawal->status);
        $this->assertEquals('success', $transaction->status);
    }

    public function test_admin_can_reject_withdrawal_request_and_refund_user(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'wallet_balance' => 800.00,
            'total_winnings' => 300.00,
            'role' => 'user',
        ]);

        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount' => 200.00,
            'payment_method' => 'UPI',
            'payment_details' => 'test@upi',
            'status' => 'pending',
        ]);

        $transaction = WalletTransaction::create([
            'user_id' => $user->id,
            'transaction_id' => 'WDR12345',
            'amount' => 200.00,
            'type' => 'debit',
            'description' => 'Withdrawal request',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.withdrawal.update', $withdrawal->id), [
                'status' => 'rejected',
                'admin_notes' => 'Invalid payment details'
            ]);

        $response->assertRedirect();
        $withdrawal->refresh();
        $transaction->refresh();
        $user->refresh();

        $this->assertEquals('rejected', $withdrawal->status);
        $this->assertEquals('failed', $transaction->status);
        
        // Refund checks: 800 + 200 = 1000, 300 + 200 = 500
        $this->assertEquals(1000.00, $user->wallet_balance);
        $this->assertEquals(500.00, $user->total_winnings);

        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'amount' => 200.00,
            'type' => 'credit',
            'description' => 'Refund - Withdrawal Rejected',
            'status' => 'success',
        ]);
    }
}
