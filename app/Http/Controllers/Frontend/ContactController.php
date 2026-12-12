<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:150',
            'email'                => 'required|email|max:150',
            'phone'                => 'required|string|max:150',
            'location'             => 'required|string|max:150',
            'consultation'         => 'required|string|max:200',
            'message'              => 'required|string|max:2000',
            'g-recaptcha-response' => 'required',
        ], [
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

        ContactInquiry::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'],
            'location' => $validated['location'],
            'service'  => $validated['consultation'],
            'message'  => $validated['message'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => 'Thank you! Your enquiry has been received. We will get back to you soon.',
            ]);
        }

        return back()->with('success', 'Thank you! Your enquiry has been received. We will get back to you soon.');
    }
}
