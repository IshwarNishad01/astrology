<?php

namespace Tests\Feature;

use App\Models\ConsultationMessage;
use App\Models\ConsultationRequest;
use App\Models\ContactInquiry;
use App\Models\Otp;
use App\Models\Setting;
use App\Models\User;
use App\Models\VedaScore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_gets_403_on_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_verified' => true]);

        $this->actingAs($user)->get('/admin/consultations')->assertStatus(403);
        $this->actingAs($user)->get('/admin/reviews')->assertStatus(403);
        $this->actingAs($user)->get('/admin/transcations')->assertStatus(403);
        $this->actingAs($user)->get('/admin/veda-scores')->assertStatus(403);
    }

    public function test_veda_score_can_be_saved_and_viewed_by_admin(): void
    {
        $this->postJson(route('veda.score.save'), [
            'name' => 'Rahul Sharma',
            'phone' => '9876543210',
            'property_type' => 'Flat / Apartment',
            'city' => 'Raipur',
            'total_score' => 82,
            'grade' => 'EXCELLENT • Veda Certified',
            'entrance_score' => 20,
            'kitchen_score' => 15,
            'bedroom_score' => 15,
            'toilet_score' => 10,
            'plot_score' => 10,
            'center_score' => 10,
            'astro_score' => 2,
            'answers' => ['entrance' => 'East - E3 / E4 (Best)'],
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('veda_scores', [
            'name' => 'Rahul Sharma',
            'phone' => '9876543210',
            'city' => 'Raipur',
            'total_score' => 82,
        ]);

        $admin = User::factory()->create(['role' => 'admin', 'is_verified' => true]);
        $this->actingAs($admin)
            ->get(route('admin.veda-scores.index'))
            ->assertOk()
            ->assertSee('Rahul Sharma')
            ->assertSee('82 / 100');

        $this->assertDatabaseHas('veda_scores', [
            'name' => 'Rahul Sharma',
            'is_read' => true,
        ]);
    }

    public function test_consultation_payment_verification_rejects_mismatched_order_and_unauthorized_user(): void
    {
        $owner = User::factory()->create(['role' => 'user', 'is_verified' => true]);
        $otherUser = User::factory()->create(['role' => 'user', 'is_verified' => true]);

        $consultation = ConsultationRequest::create([
            'user_id' => $owner->id,
            'service' => 'Vastu Shastra',
            'name' => $owner->name,
            'email' => $owner->email,
            'phone' => '+919876543210',
            'location' => 'Delhi',
            'preferred_date' => now()->addDays(2)->toDateString(),
            'preferred_time' => '11:00 AM',
            'timezone' => 'Asia/Kolkata',
            'message' => 'Test consultation',
            'fee_amount' => 5000,
            'payment_status' => 'pending',
            'razorpay_order_id' => 'order_expected_123',
            'payment_currency' => 'INR',
            'paid_amount' => 5000,
        ]);

        // Another user cannot verify someone else's consultation
        $this->actingAs($otherUser)
            ->postJson(route('dashboard.consultations.verify-payment', $consultation), [
                'razorpay_order_id' => 'order_expected_123',
                'razorpay_payment_id' => 'pay_test_123',
                'razorpay_signature' => 'sig_test_123',
            ])
            ->assertStatus(403);

        // Owner cannot reuse a different Razorpay order ID
        $this->actingAs($owner)
            ->postJson(route('dashboard.consultations.verify-payment', $consultation), [
                'razorpay_order_id' => 'order_other_999',
                'razorpay_payment_id' => 'pay_test_123',
                'razorpay_signature' => 'sig_test_123',
            ])
            ->assertStatus(422);

        $this->assertSame('pending', $consultation->fresh()->payment_status);
    }

    public function test_otp_is_hashed_and_invalidated_after_five_failed_attempts(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'role' => 'user',
            'is_verified' => false,
        ]);

        $plainOtp = '123456';
        Otp::create([
            'user_id' => $user->id,
            'otp' => Hash::make($plainOtp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $stored = Otp::where('user_id', $user->id)->first();
        $this->assertNotSame($plainOtp, $stored->otp);
        $this->assertTrue(Hash::check($plainOtp, $stored->otp));

        for ($i = 1; $i <= 5; $i++) {
            $response = $this->withSession(['verification_user_id' => $user->id])
                ->post(route('verification.verify'), ['otp' => '000000']);

            $response->assertRedirect();
        }

        // After 5 failed attempts, OTP record must be invalidated/deleted
        $this->assertDatabaseMissing('otps', ['user_id' => $user->id]);
    }

    public function test_otp_verify_route_is_rate_limited(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_verified' => false]);

        for ($i = 0; $i < 5; $i++) {
            $this->withSession(['verification_user_id' => $user->id])
                ->post(route('verification.verify'), ['otp' => '000000'])
                ->assertStatus(302);
        }

        // 6th request within 1 minute hits throttle:5,1
        $this->withSession(['verification_user_id' => $user->id])
            ->post(route('verification.verify'), ['otp' => '000000'])
            ->assertStatus(429);
    }

    public function test_consultation_chat_file_requires_authentication_and_ownership(): void
    {
        $owner = User::factory()->create(['role' => 'user', 'is_verified' => true]);
        $otherUser = User::factory()->create(['role' => 'user', 'is_verified' => true]);

        $consultation = ConsultationRequest::create([
            'user_id' => $owner->id,
            'service' => 'Vastu Shastra',
            'name' => $owner->name,
            'email' => $owner->email,
            'phone' => '+919876543210',
            'location' => 'Delhi',
            'preferred_date' => now()->addDays(2)->toDateString(),
            'preferred_time' => '11:00 AM',
            'timezone' => 'Asia/Kolkata',
            'message' => 'Test consultation',
        ]);

        ConsultationMessage::create([
            'consultation_request_id' => $consultation->id,
            'user_id' => $owner->id,
            'sender_type' => 'user',
            'message' => 'Floor plan',
            'attachment_path' => 'consultation-chats/secret-plan.pdf',
        ]);

        $this->get(route('consultation.chat.file', 'secret-plan.pdf'))
            ->assertRedirect(route('login'));

        $this->actingAs($otherUser)
            ->get(route('consultation.chat.file', 'secret-plan.pdf'))
            ->assertStatus(403);
    }

    public function test_booking_contact_welcome_and_status_emails_are_sent_to_admin_and_user(): void
    {
        Setting::create(['key' => 'support_email', 'value' => 'admin@vedavastudesign.com']);
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        // 1. Booking sends email to Admin and User
        $this->postJson(route('book.consultation'), [
            'service' => 'Vastu Shastra',
            'name' => 'Aarav',
            'email' => 'aarav@example.com',
            'phone' => '+919876543210',
            'location' => 'Mumbai',
            'date' => now()->addDays(3)->toDateString(),
            'time' => '11:00 AM',
            'timezone' => 'Asia/Kolkata',
            'message' => 'Need home vastu audit',
            'consent' => 1,
            'g-recaptcha-response' => 'ok',
        ])->assertOk();

        // 2. Contact enquiry sends email to Admin and User
        $this->postJson(route('contact.store'), [
            'name' => 'Priya',
            'email' => 'priya@example.com',
            'phone' => '+919876543211',
            'location' => 'Delhi',
            'consultation' => 'Interior Design',
            'message' => 'Looking for interior design consultation',
            'g-recaptcha-response' => 'ok',
        ])->assertOk();

        // 3. OTP verification sends Welcome email to User
        $user = User::factory()->create([
            'email' => 'welcome@example.com',
            'role' => 'user',
            'is_verified' => false,
        ]);
        Otp::create([
            'user_id' => $user->id,
            'otp' => Hash::make('654321'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);
        $this->withSession(['verification_user_id' => $user->id])
            ->post(route('verification.verify'), ['otp' => '654321'])
            ->assertRedirect(route('home'));

        // 4. Admin confirming booking sends status update email to User
        $admin = User::factory()->create(['role' => 'admin', 'is_verified' => true]);
        $consultation = ConsultationRequest::first();
        $this->actingAs($admin)
            ->patch(route('admin.consultations.update', $consultation), [
                'booking_status' => 'confirmed',
                'admin_notes' => 'Zoom link shared in chat.',
            ])->assertRedirect();

        // 5. Payment receipt templates render cleanly too
        $consultation->update([
            'payment_status' => 'completed',
            'razorpay_payment_id' => 'pay_abc123',
            'razorpay_order_id' => 'order_abc123',
            'payment_currency' => 'INR',
            'paid_amount' => 5000,
            'paid_at' => now(),
        ]);
        \App\Services\StudioMailer::send(
            $consultation->email,
            $consultation->name,
            'Payment Receipt Test',
            'emails.payment-receipt-user',
            ['consultation' => $consultation, 'amount' => '5,000.00', 'currency' => 'INR', 'currencySymbol' => '₹']
        );
        \App\Services\StudioMailer::sendToAdmin(
            'Payment Alert Test',
            'emails.payment-received-admin',
            ['consultation' => $consultation, 'amount' => '5,000.00', 'currency' => 'INR', 'currencySymbol' => '₹']
        );

        $messages = Mail::mailer('array')->getSymfonyTransport()->messages();
        $subjects = $messages->map(fn ($m) => $m->getOriginalMessage()->getSubject())->all();

        $this->assertCount(8, $messages);
        $this->assertContains('New Consultation Booking: Vastu Shastra (Aarav)', $subjects);
        $this->assertContains('Consultation Request Received - Veda Vastu Design Studio', $subjects);
        $this->assertContains('New Contact Enquiry: Interior Design (Priya)', $subjects);
        $this->assertContains('We Received Your Enquiry - Veda Vastu Design Studio', $subjects);
        $this->assertContains('Welcome to Veda Vastu Design Studio', $subjects);
        $this->assertContains('Consultation Confirmed - Veda Vastu Design Studio', $subjects);
        $this->assertContains('Payment Receipt Test', $subjects);
        $this->assertContains('Payment Alert Test', $subjects);
    }

    public function test_admin_dashboard_renders_live_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_verified' => true]);
        $client = User::factory()->create(['name' => 'Karan Verma', 'role' => 'user', 'is_verified' => true]);

        $consultation = ConsultationRequest::create([
            'user_id' => $client->id,
            'service' => 'Astro-Vastu',
            'name' => 'Karan Verma',
            'email' => $client->email,
            'phone' => '+919876543210',
            'location' => 'Pune',
            'preferred_date' => now()->addDays(2)->toDateString(),
            'preferred_time' => '10:30 AM',
            'timezone' => 'Asia/Kolkata',
            'message' => 'Home audit',
            'booking_status' => 'pending',
            'payment_status' => 'completed',
            'fee_amount' => 4500,
            'paid_amount' => 4500,
            'payment_currency' => 'INR',
        ]);

        ConsultationMessage::create([
            'consultation_request_id' => $consultation->id,
            'user_id' => $client->id,
            'sender_type' => 'client',
            'message' => 'First message.',
            'is_read' => false,
        ]);

        ConsultationMessage::create([
            'consultation_request_id' => $consultation->id,
            'user_id' => $client->id,
            'sender_type' => 'client',
            'message' => 'Uploaded my house floor plan.',
            'is_read' => false,
        ]);

        VedaScore::create([
            'name' => 'Sonia Gupta',
            'phone' => '9876543211',
            'property_type' => 'Flat / Apartment',
            'city' => 'Indore',
            'total_score' => 76,
            'grade' => 'GOOD',
            'entrance_score' => 15,
            'kitchen_score' => 15,
            'bedroom_score' => 10,
            'toilet_score' => 8,
            'plot_score' => 8,
            'center_score' => 10,
            'astro_score' => 10,
        ]);

        ContactInquiry::create([
            'name' => 'Rohit Joshi',
            'email' => 'rohit@example.com',
            'phone' => '+919876543212',
            'location' => 'Jaipur',
            'service' => 'Vedic Astrology',
            'message' => 'Enquiry message',
            'is_read' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Karan Verma')
            ->assertSee('Sonia Gupta')
            ->assertSee('Rohit Joshi')
            ->assertSee('Uploaded my house floor plan.')
            ->assertSee('2 New')
            ->assertDontSee('First message.')
            ->assertSee('Recent Transactions')
            ->assertSee('4,500.00')
            ->assertDontSee('Aryan Malhotra');

        $this->actingAs($admin)
            ->get(route('admin.consultations.index'))
            ->assertOk()
            ->assertSee('badge rounded-pill bg-danger')
            ->assertDontSee('table-warning');
    }
}
