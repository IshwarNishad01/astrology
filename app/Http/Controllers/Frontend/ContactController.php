<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Services\StudioMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:150',
            'email'                => 'required|email|max:150',
            'phone'                => ['required', 'string', 'max:25', 'regex:/^\+?[0-9\s\-\(\)]{7,20}$/'],
            'location'             => 'required|string|max:150',
            'consultation'         => 'required|string|max:200',
            'message'              => 'required|string|max:2000',
            'g-recaptcha-response' => 'required',
        ], [
            'phone.regex'                   => 'Please enter a valid phone number.',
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

        $inquiry = ContactInquiry::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'],
            'location' => $validated['location'],
            'service'  => $validated['consultation'],
            'message'  => $validated['message'],
        ]);

        StudioMailer::sendToAdmin(
            'New Contact Enquiry: ' . $inquiry->service . ' (' . $inquiry->name . ')',
            'emails.contact-admin',
            ['inquiry' => $inquiry]
        );

        StudioMailer::send(
            $inquiry->email,
            $inquiry->name,
            'We Received Your Enquiry - Veda Vastu Design Studio',
            'emails.contact-user',
            ['inquiry' => $inquiry]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => 'Thank you! Your enquiry has been received. We will get back to you soon.',
            ]);
        }

        return back()->with('success', 'Thank you! Your enquiry has been received. We will get back to you soon.');
    }
}
