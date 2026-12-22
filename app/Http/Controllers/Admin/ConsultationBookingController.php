<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ConsultationBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = ConsultationRequest::query()
            ->withCount([
                'messages as unread_client_messages_count' => fn ($q) => $q
                    ->where('sender_type', 'client')
                    ->where('is_read', false),
            ]);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('booking_status')) {
            $query->where('booking_status', $request->booking_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->boolean('unread_chat')) {
            $query->whereHas('messages', fn ($q) => $q->where('sender_type', 'client')->where('is_read', false));
        }

        $bookings = $query->latest()->get();

        return view('admin.consultations.index', [
            'bookings' => $bookings,
            'consultations' => $bookings,
        ]);
    }

    public function show(ConsultationRequest $consultation)
    {
        return view('admin.consultations.show', compact('consultation'));
    }

    public function update(Request $request, ConsultationRequest $consultation)
    {
        $data = $request->validate([
            'status'         => 'nullable|string|in:pending,reviewed,contacted,scheduled,completed,cancelled',
            'booking_status' => 'nullable|string|in:pending,confirmed,rescheduled,completed,cancelled',
            'payment_status' => 'nullable|string|in:pending,completed',
            'fee_amount'     => 'nullable|numeric|min:0',
            'preferred_date' => 'nullable|date',
            'preferred_time' => 'nullable|string|max:50',
            'admin_notes'    => 'nullable|string',
        ]);

        $oldStatus = $consultation->booking_status;
        $oldDate = $consultation->preferred_date;
        $oldTime = $consultation->preferred_time;

        $consultation->update(array_filter($data, fn ($v) => $v !== null));
        $consultation->refresh();

        $mailSent = false;
        if (($consultation->fee_amount ?? 0) > 0 && $consultation->payment_status === 'pending' && !empty($consultation->email)) {
            $payUrl = route('dashboard.my-games');
            $isUsd = strtoupper((string) $consultation->payment_currency) === 'USD'
                || (empty($consultation->payment_currency)
                    && !empty($consultation->timezone)
                    && !in_array($consultation->timezone, ['Asia/Kolkata', 'Asia/Calcutta', 'IST'], true));

            $rawAmount = (float) $consultation->fee_amount;
            if ($isUsd) {
                $displayAmount = max(1, round($rawAmount * app(\App\Services\GeoLocationService::class)->getInrToUsdRate(), 2));
                $currencySymbol = '$';
            } else {
                $displayAmount = $rawAmount;
                $currencySymbol = '₹';
            }

            $amount = number_format($displayAmount, 2);
            $name = $consultation->name ?: 'Client';

            try {
                Mail::send('emails.consultation-payment', compact('payUrl', 'amount', 'name', 'currencySymbol'), function ($message) use ($consultation, $amount, $name, $currencySymbol) {
                    $message->to($consultation->email, $name)
                        ->subject('Consultation Fee Updated - Complete Your Payment (' . $currencySymbol . $amount . ')');
                });
                $mailSent = true;
            } catch (\Throwable $e) {
                // Keep booking update successful even if mail transport fails
            }
        }

        $statusChanged = $consultation->booking_status !== $oldStatus
            && in_array($consultation->booking_status, ['confirmed', 'rescheduled', 'cancelled'], true);
        $scheduleChanged = ($consultation->preferred_date !== $oldDate || $consultation->preferred_time !== $oldTime)
            && in_array($consultation->booking_status, ['confirmed', 'rescheduled'], true);

        if (($statusChanged || $scheduleChanged) && !empty($consultation->email)) {
            \App\Services\StudioMailer::send(
                $consultation->email,
                $consultation->name,
                'Consultation ' . ucfirst($consultation->booking_status) . ' - Veda Vastu Design Studio',
                'emails.booking-status-user',
                ['consultation' => $consultation]
            );
            $mailSent = true;
        }

        return back()->with('success', $mailSent
            ? 'Consultation updated and notification email sent to client.'
            : 'Consultation updated successfully.');
    }

    public function messages(ConsultationRequest $consultation)
    {
        $consultation->messages()
            ->where('sender_type', 'client')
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

    public function storeMessage(Request $request, ConsultationRequest $consultation)
    {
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
            'user_id' => auth()->id(),
            'sender_type' => 'admin',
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

    public function updateMessage(Request $request, ConsultationRequest $consultation, \App\Models\ConsultationMessage $message)
    {
        if ($message->consultation_request_id !== $consultation->id || $message->sender_type !== 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message->update(['message' => $data['message']]);

        return response()->json(['message' => $message->message]);
    }

    public function destroyMessage(ConsultationRequest $consultation, \App\Models\ConsultationMessage $message)
    {
        if ($message->consultation_request_id !== $consultation->id) {
            abort(404);
        }

        if ($message->attachment_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($message->attachment_path);
        }

        $message->delete();

        return response()->json(['deleted' => true]);
    }

    public function transactions(Request $request)
    {
        $query = ConsultationRequest::query()
            ->where(function ($q) {
                $q->where('payment_status', 'completed')
                    ->orWhereNotNull('razorpay_payment_id')
                    ->orWhereNotNull('razorpay_order_id');
            });

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%")
                    ->orWhere('razorpay_payment_id', 'like', "%{$search}%")
                    ->orWhere('razorpay_order_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('currency')) {
            $currency = strtoupper((string) $request->currency);
            if ($currency === 'USD') {
                $query->whereRaw('UPPER(payment_currency) = ?', ['USD']);
            } elseif ($currency === 'INR') {
                $query->where(function ($q) {
                    $q->whereNull('payment_currency')
                        ->orWhereRaw('UPPER(payment_currency) = ?', ['INR']);
                });
            }
        }

        $transcations = $query->orderByRaw('COALESCE(paid_at, updated_at, created_at) DESC')
            ->get();

        return view('admin.transcation.index', compact('transcations'));
    }
}
