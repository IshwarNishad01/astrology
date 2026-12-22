<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\ContestPrizeAssignment;
use App\Models\ContestRegistration;
use App\Models\QuizResult;
use App\Models\Setting;
use App\Models\SupportTicket;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $allConsultations = \App\Models\ConsultationRequest::where(function ($query) use ($user) {
            $query->where('user_id', $user->id);

            if ($user->email) {
                $query->orWhere('email', $user->email);
            }
        })
            ->latest()
            ->get();

        $upcomingConsultations = $allConsultations->filter(function ($item) {
            return in_array(strtolower((string) $item->booking_status), ['confirmed', 'upcoming', 'approved', 'pending', ''], true);
        });

        $nextRecord = $upcomingConsultations->sortBy('preferred_date')->first();
        $nextConsultation = $nextRecord ? [
            'service' => $nextRecord->service ?: 'Consultation',
            'date' => $nextRecord->preferred_date ?: $nextRecord->created_at,
            'mode' => $nextRecord->location ?: 'Remote',
            'status' => $nextRecord->booking_status ?: 'pending',
        ] : null;

        $tickets = SupportTicket::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $openTicketsCount = SupportTicket::where('user_id', $user->id)
            ->whereIn('status', ['open', 'in_progress'])
            ->count();

        $stats = [
            'consultations' => $allConsultations->count(),
            'upcoming' => $upcomingConsultations->count(),
            'reports' => 0,
            'open_tickets' => $openTicketsCount,
        ];

        $consultations = $allConsultations->take(5)->map(fn ($item) => [
            'service' => $item->service ?: 'Consultation',
            'date' => $item->preferred_date ?: $item->created_at,
            'mode' => $item->location ?: 'Remote',
            'status' => $item->booking_status ?: 'pending',
        ]);

        return view('frontend.dashboard.dashboard', compact(
            'consultations',
            'nextConsultation',
            'tickets',
            'stats'
        ));
    }

    public function profile()
    {
        return view('frontend.dashboard.profile');
    }

    public function support()
    {
        $user = auth()->user();
        $supportEmail = Setting::where('key', 'support_email')->value('value') ?: 'support@astrology.com';
        $supportMobile = Setting::where('key', 'support_mobile')->value('value') ?: '+91 98765 43210';
        $address = Setting::where('key', 'address')->value('value') ?: 'Astrology & Vastu Research Center';

        $tickets = SupportTicket::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $stats = [
            'total'    => SupportTicket::where('user_id', $user->id)->count(),
            'open'     => SupportTicket::where('user_id', $user->id)->whereIn('status', ['open', 'in_progress'])->count(),
            'resolved' => SupportTicket::where('user_id', $user->id)->where('status', 'resolved')->count(),
        ];

        return view('frontend.dashboard.support', compact(
            'supportEmail',
            'supportMobile',
            'address',
            'tickets',
            'stats'
        ));
    }

    public function createTicket()
    {
        $supportEmail = Setting::where('key', 'support_email')->value('value') ?: 'support@astrology.com';
        $supportMobile = Setting::where('key', 'support_mobile')->value('value') ?: '+91 98765 43210';

        return view('frontend.dashboard.create-ticket', compact('supportEmail', 'supportMobile'));
    }

    public function showTicket($id)
    {
        $ticket = SupportTicket::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $supportEmail = Setting::where('key', 'support_email')->value('value') ?: 'support@astrology.com';
        $supportMobile = Setting::where('key', 'support_mobile')->value('value') ?: '+91 98765 43210';

        return view('frontend.dashboard.show-ticket', compact('ticket', 'supportEmail', 'supportMobile'));
    }

    public function storeTicket(Request $request)
    {
        $validated = $request->validate([
            'subject'  => 'required|string|max:200',
            'category' => 'required|string|max:100',
            'priority' => 'nullable|in:low,medium,high',
            'message'  => 'required|string|max:3000',
        ]);

        $ticketNumber = 'TKT-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'user_id'       => auth()->id(),
            'subject'       => $validated['subject'],
            'category'      => $validated['category'],
            'priority'      => $validated['priority'] ?? 'medium',
            'message'       => $validated['message'],
            'status'        => 'open',
        ]);

        return redirect()->route('dashboard.support')
            ->with('success', "Support ticket {$ticketNumber} has been created successfully! Our team will review and reply shortly.");
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate(
            [
                'name'    => 'required|string|max:255',
                'phone'   => 'nullable|string|max:20',
                'gender'  => 'nullable|in:Male,Female,Other',
                // 'dob'     => 'nullable|date',
                'dob'     => 'nullable|date|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),
                'city'    => 'nullable|string|max:255',
                'state'   => 'nullable|string|max:255',
                'country' => 'nullable|string|max:100',
                'pincode' => 'nullable|string|max:6',
                'address' => 'nullable|string|max:500',
                'avatar'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ],
            [
                'dob.before_or_equal' => 'You must be at least 18 years old.',
            ]
        );

        $profileImage = $request->file('avatar') ?? $request->file('image');

        if ($profileImage) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $validated['avatar'] = $profileImage->store('avatars', 'public');
        }

        unset($validated['image']);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }
    public function myGames()
    {
        $games = auth()->user()
            ->contestRegistrations()
            ->with([
                'contest.category',
                'contest',
            ])
            ->latest()
            ->paginate(10);

        $user = auth()->user();
        $consultations = $user
            ? \App\Models\ConsultationRequest::where(function ($query) use ($user) {
                $query->where('user_id', $user->id);

                if ($user->email) {
                    $query->orWhere('email', $user->email);
                }
            })
                ->latest()
                ->paginate(10)
            : collect();

        return view('frontend.dashboard.consultations', compact('games', 'consultations'));
    }

    public function gameDetails(Contest $contest)
    {
        $registration = auth()->user()
            ->contestRegistrations()
            ->where('contest_id', $contest->id)
            ->first();

        if (! $registration) {
            return redirect()
                ->route('dashboard.my-games')
                ->with('error', 'You have not joined this contest.');
        }

        $contest->loadMissing('category')->loadCount('questions');

        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', auth()->id())
            ->first();

        $prize = ContestPrizeAssignment::where('contest_id', $contest->id)
            ->where('user_id', auth()->id())
            ->first();

        $leaderboard = QuizResult::with([
            'user',
            'prizeAssignment' => function ($query) use ($contest) {
                $query->where('contest_id', $contest->id);
            },
        ])
            ->where('contest_id', $contest->id)
            ->orderByRaw('CASE WHEN rank IS NULL THEN 1 ELSE 0 END')
            ->orderBy('rank')
            ->orderByDesc('score')
            ->orderBy('time_taken')
            ->take(5)
            ->get();

        return view('frontend.dashboard.game-details', compact(
            'contest',
            'result',
            'prize',
            'leaderboard'
        ));
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function consultationMessages(\App\Models\ConsultationRequest $consultation)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($consultation->user_id !== $user->id && $consultation->email !== $user->email) {
            abort(403);
        }

        $consultation->messages()
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => $consultation->messages()->get()->map(fn ($m) => [
                'id' => $m->id,
                'sender_type' => $m->sender_type,
                'message' => $m->message,
                'attachment_url' => $m->attachment_path ? route('consultation.chat.file', basename($m->attachment_path)) : null,
                'attachment_name' => $m->attachment_name,
                'attachment_type' => $m->attachment_type,
                'time' => $m->created_at->format('d M, h:i A'),
            ]),
        ]);
    }

    public function storeConsultationMessage(Request $request, \App\Models\ConsultationRequest $consultation)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($consultation->user_id !== $user->id && $consultation->email !== $user->email) {
            abort(403);
        }

        $data = $request->validate([
            'message' => 'nullable|string|max:2000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx|max:10240',
        ]);

        if (empty(trim((string) ($data['message'] ?? ''))) && !$request->hasFile('attachment')) {
            return response()->json(['message' => 'Please enter a message or attach a file.'], 422);
        }

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('consultation-chats', 'public');
            $attachmentName = $file->getClientOriginalName();
            $attachmentType = str_starts_with((string) $file->getMimeType(), 'image/') ? 'image' : 'document';
        }

        $msg = $consultation->messages()->create([
            'user_id' => $user->id,
            'sender_type' => 'client',
            'message' => $data['message'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_type' => $attachmentType,
            'is_read' => false,
        ]);

        return response()->json([
            'message' => [
                'id' => $msg->id,
                'sender_type' => $msg->sender_type,
                'message' => $msg->message,
                'attachment_url' => $msg->attachment_path ? route('consultation.chat.file', basename($msg->attachment_path)) : null,
                'attachment_name' => $msg->attachment_name,
                'attachment_type' => $msg->attachment_type,
                'time' => $msg->created_at->format('d M, h:i A'),
            ],
        ]);
    }

    public function updateConsultationMessage(Request $request, \App\Models\ConsultationRequest $consultation, \App\Models\ConsultationMessage $message)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($consultation->user_id !== $user->id && $consultation->email !== $user->email) {
            abort(403);
        }

        if ($message->consultation_request_id !== $consultation->id || $message->sender_type !== 'client') {
            abort(403);
        }

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message->update(['message' => $data['message']]);

        return response()->json(['message' => $message->message]);
    }

    public function destroyConsultationMessage(\App\Models\ConsultationRequest $consultation, \App\Models\ConsultationMessage $message)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($consultation->user_id !== $user->id && $consultation->email !== $user->email) {
            abort(403);
        }

        if ($message->consultation_request_id !== $consultation->id || $message->sender_type !== 'client') {
            abort(403);
        }

        if ($message->attachment_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($message->attachment_path);
        }

        $message->delete();

        return response()->json(['deleted' => true]);
    }

    public function createConsultationOrder(\App\Models\ConsultationRequest $consultation)
    {
        $user = auth()->user();
        if ($consultation->user_id !== $user->id && $consultation->email !== $user->email) {
            abort(403);
        }

        if ($consultation->payment_status === 'completed') {
            return response()->json(['message' => 'Payment already completed.'], 422);
        }

        $amount = (float) ($consultation->fee_amount ?? 0);
        if ($amount <= 0) {
            return response()->json(['message' => 'Consultation fee is not set yet.'], 422);
        }

        $key = config('services.razorpay.key');
        $secret = config('services.razorpay.secret');
        if (!$key || !$secret) {
            return response()->json(['message' => 'Payment gateway is not configured.'], 500);
        }

        $currency = session('geo.currency', 'INR') === 'USD' ? 'USD' : 'INR';
        $chargeAmount = $currency === 'USD'
            ? max(1, round($amount * app(\App\Services\GeoLocationService::class)->getInrToUsdRate(), 2))
            : $amount;

        $api = new Api($key, $secret);
        $order = $api->order->create([
            'receipt' => 'consult_' . $consultation->id . '_' . time(),
            'amount' => (int) round($chargeAmount * 100),
            'currency' => $currency,
        ]);

        $consultation->update([
            'razorpay_order_id' => $order['id'],
            'payment_currency' => $currency,
            'paid_amount' => $chargeAmount,
        ]);

        return response()->json([
            'order_id' => $order['id'],
            'amount' => (int) round($chargeAmount * 100),
            'currency' => $currency,
            'key' => $key,
            'name' => $consultation->name ?: $user->name,
            'email' => $consultation->email ?: $user->email,
            'phone' => $consultation->phone ?: ($user->phone ?? ''),
        ]);
    }

    public function verifyConsultationPayment(Request $request, \App\Models\ConsultationRequest $consultation)
    {
        $user = auth()->user();
        if ($consultation->user_id !== $user->id && $consultation->email !== $user->email) {
            abort(403);
        }

        if ($consultation->payment_status === 'completed') {
            return response()->json(['message' => 'Payment already completed.'], 422);
        }

        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        if (!$consultation->razorpay_order_id || $consultation->razorpay_order_id !== $request->razorpay_order_id) {
            return response()->json(['message' => 'Order ID mismatch for this consultation.'], 422);
        }

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            $payment = $api->payment->fetch($request->razorpay_payment_id);
        } catch (SignatureVerificationError $e) {
            return response()->json(['message' => 'Payment signature verification failed.'], 422);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Razorpay consultation payment verification error: ' . $e->getMessage());
            return response()->json(['message' => 'Unable to verify payment with Razorpay.'], 422);
        }

        $expectedAmountSubunits = (int) round(((float) $consultation->paid_amount) * 100);
        if (
            ($payment->status ?? null) !== 'captured'
            || ($payment->order_id ?? null) !== $consultation->razorpay_order_id
            || ($payment->currency ?? null) !== $consultation->payment_currency
            || (int) ($payment->amount ?? 0) !== $expectedAmountSubunits
        ) {
            return response()->json(['message' => 'Payment details did not match the consultation order.'], 422);
        }

        $consultation->update([
            'payment_status' => 'completed',
            'razorpay_payment_id' => $payment->id,
            'paid_at' => now(),
        ]);

        $currency = strtoupper((string) ($consultation->payment_currency ?: 'INR'));
        $currencySymbol = $currency === 'USD' ? '$' : '₹';
        $amount = number_format((float) ($consultation->paid_amount ?? $consultation->fee_amount ?? 0), 2);

        \App\Services\StudioMailer::send(
            $consultation->email ?: $user->email,
            $consultation->name ?: $user->name,
            'Payment Receipt (' . $currencySymbol . $amount . ') - Veda Vastu Design Studio',
            'emails.payment-receipt-user',
            compact('consultation', 'amount', 'currency', 'currencySymbol')
        );

        \App\Services\StudioMailer::sendToAdmin(
            'Payment Received (' . $currencySymbol . $amount . ') - ' . ($consultation->name ?: $user->name),
            'emails.payment-received-admin',
            compact('consultation', 'amount', 'currency', 'currencySymbol')
        );

        return response()->json([
            'ok' => true,
            'message' => 'Payment completed successfully.',
        ]);
    }

    public function storeConsultationReview(Request $request, \App\Models\ConsultationRequest $consultation)
    {
        $user = auth()->user();
        if ($consultation->user_id !== $user->id && $consultation->email !== $user->email) {
            abort(403);
        }

        if ($consultation->booking_status !== 'completed') {
            return back()->with('error', 'You can only review completed consultations.');
        }

        if ($consultation->review()->exists()) {
            return back()->with('error', 'You have already submitted a review for this consultation.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        \App\Models\ConsultationReview::updateOrCreate(
            ['consultation_request_id' => $consultation->id],
            [
                'user_id' => $user->id,
                'name' => $consultation->name ?: $user->name,
                'rating' => $data['rating'],
                'comment' => $data['comment'],
                'is_approved' => false,
            ]
        );

        return back()->with('success', 'Thank you for your review!');
    }

    public function consultationChatFile(string $filename)
    {
        $safeName = basename($filename);
        $user = auth()->user();

        $message = \App\Models\ConsultationMessage::with('consultationRequest')
            ->where('attachment_path', 'consultation-chats/' . $safeName)
            ->first();

        if (!$message || !$message->consultationRequest) {
            abort(404);
        }

        $consultation = $message->consultationRequest;
        if (
            $user->role !== 'admin'
            && $consultation->user_id !== $user->id
            && $consultation->email !== $user->email
        ) {
            abort(403);
        }

        $path = storage_path('app/public/consultation-chats/' . $safeName);
        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }
}
