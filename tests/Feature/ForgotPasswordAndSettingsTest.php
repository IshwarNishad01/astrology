<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserOtpMail;
use Tests\TestCase;

class ForgotPasswordAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_forgot_password_otp(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'reset@test.com',
            'role' => 'user',
        ]);

        $response = $this->post(route('password.send-otp'), [
            'email' => 'reset@test.com',
        ]);

        $response->assertRedirect(route('password.verify-otp.show'));
        $this->assertEquals('reset@test.com', session('password_reset_email'));

        Mail::assertSent(UserOtpMail::class);
    }

    public function test_user_can_change_password_when_logged_in(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)
            ->post(route('dashboard.profile.password'), [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response->assertRedirect();
        $user->refresh();
        $this->assertTrue(Hash::check('new-password', $user->password));
    }

    public function test_user_can_verify_forgot_password_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@test.com',
            'role' => 'user',
        ]);

        \Illuminate\Support\Facades\DB::table('password_resets')->insert([
            'email' => 'reset@test.com',
            'otp' => '123456',
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session([
            'password_reset_email' => 'reset@test.com',
            'password_reset_verified' => false,
        ]);

        $response = $this->post(route('password.verify-otp.submit'), [
            'otp' => '123456',
        ]);

        $response->assertRedirect(route('password.reset'));
        $this->assertTrue(session('password_reset_verified'));
    }

    public function test_user_can_reset_password_with_verified_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@test.com',
            'password' => Hash::make('old-password'),
            'role' => 'user',
        ]);

        session([
            'password_reset_email' => 'reset@test.com',
            'password_reset_verified' => true,
        ]);

        $response = $this->post(route('password.update'), [
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertRedirect(route('login'));
        $user->refresh();
        $this->assertTrue(Hash::check('new-password-123', $user->password));
    }

    public function test_user_can_update_profile_details(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)
            ->post(route('dashboard.profile.update'), [
                'name' => 'New Name',
                'phone' => '1234567890',
                'gender' => 'Male',
                'city' => 'New York',
                'state' => 'NY',
                'pincode' => '10001',
                'address' => '123 Test St',
            ]);

        $response->assertRedirect();
        $user->refresh();
        $this->assertEquals('New Name', $user->name);
        $this->assertEquals('1234567890', $user->phone);
        $this->assertEquals('Male', $user->gender);
    }
}
