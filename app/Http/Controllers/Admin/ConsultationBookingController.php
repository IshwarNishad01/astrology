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
        $query = ConsultationRequest::latest();

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(20)->withQueryString();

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

        $consultation->update(array_filter($data, fn ($v) => $v !== null));

        $mailSent = false;
        if (($consultation->fee_amount ?? 0) > 0 && $consultation->payment_status === 'pending' && !empty($consultation->email)) {
            $payUrl = route('dashboard.my-games');
            $amount = number_format((float) $consultation->fee_amount, 2);
            $name = $consultation->name ?: 'Client';

            try {
                Mail::send('emails.consultation-payment', compact('payUrl', 'amount', 'name'), function ($message) use ($consultation, $amount, $name) {
                    $message->to($consultation->email, $name)
                        ->subject('Consultation Fee Updated - Complete Your Payment (₹' . $amount . ')');
                });
                $mailSent = true;
            } catch (\Throwable $e) {
                // Keep booking update successful even if mail transport fails
            }
        }

        return back()->with('success', $mailSent
            ? 'Consultation updated and payment email sent to client.'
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
}
