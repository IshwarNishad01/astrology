<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Services\StudioMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ConsultationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'source' => 'nullable|string|max:50',
            'service' => 'required|string|max:150',
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9\s\-\(\)]{7,20}$/'],
            'location' => 'required|string|max:150',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|string|max:50',
            'timezone' => 'required|timezone:all',
            'property_status' => 'nullable|string|max:100',
            'property_type' => 'nullable|string|max:100',
            'area_of_interest' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
            'consent' => 'accepted',
            'g-recaptcha-response' => 'required',
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        $captchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (!data_get($captchaResponse->json(), 'success')) {
            return back()->withErrors(['g-recaptcha-response' => 'CAPTCHA verification failed. Please try again.'])->withInput();
        }

        $consultation = ConsultationRequest::create([
            'user_id' => auth()->id(),
            'source' => $validated['source'] ?? 'book-consultation',
            'service' => $validated['service'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'preferred_date' => $validated['date'],
            'preferred_time' => $validated['time'],
            'timezone' => $validated['timezone'],
            'property_status' => $validated['property_status'] ?? null,
            'property_type' => $validated['property_type'] ?? null,
            'area_of_interest' => $validated['area_of_interest'] ?? null,
            'message' => $validated['message'],
        ]);

        StudioMailer::sendToAdmin(
            'New Consultation Booking: ' . $consultation->service . ' (' . $consultation->name . ')',
            'emails.booking-admin',
            ['consultation' => $consultation]
        );

        StudioMailer::send(
            $consultation->email,
            $consultation->name,
            'Consultation Request Received - Veda Vastu Design Studio',
            'emails.booking-user',
            ['consultation' => $consultation]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you! Your consultation request has been received. We will review it and get back to you shortly.',
            ]);
        }

        return back()->with('success', 'Thank you! Your consultation request has been received. We will review it and get back to you shortly.');
    }
}
