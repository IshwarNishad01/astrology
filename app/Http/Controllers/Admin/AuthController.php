<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }
    // public function login(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if (Auth::attempt($credentials)) {

    //         if (Auth::user()->role !== 'admin') {
    //             Auth::logout();
    //             return back()->with('error', 'Unauthorized Access');
    //         }

    //         $request->session()->regenerate();

    //         return redirect()->route('admin.dashboard');
    //     }

    //     return back()->with('error', 'Invalid Email or Password');
    // }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => 'required',
        ], [
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        $captchaVerified = false;
        try {
            $captchaResponse = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);
            $captchaVerified = $captchaResponse->successful() && (bool) $captchaResponse->json('success');
        } catch (\Throwable $e) {
            $captchaVerified = false;
        }

        if (!$captchaVerified) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'g-recaptcha-response' => 'CAPTCHA verification failed. Please try again.',
                ]);
        }

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {

            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                return back()->with('error', 'Unauthorized Access');
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function showForgotPassword()
    {
        return view('admin.auth.forget-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', 'admin')
            ->first();

        if (!$user) {
            return back()->with('error', 'Admin email not found.');
        }

        $otp = rand(100000, 999999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );


        Mail::to($request->email)->send(new AdminOtpMail($otp));

        session([
            'password_reset_email' => $request->email,
            'password_reset_verified' => false,
        ]);

        return redirect()->route('admin.password.verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $reset = DB::table('password_resets')
            ->where('email', session('password_reset_email'))
            ->where('otp', $request->otp)
            ->first();

        if (!$reset) {
            return back()->with('error', 'Invalid OTP.');
        }

        if (now()->gt($reset->expires_at)) {
            return back()->with('error', 'OTP has expired.');
        }

        session([
            'password_reset_verified' => true,
        ]);

        return redirect()->route('admin.password.reset');
    }

    public function showVerifyOtp()
    {
        return view('admin.auth.verify-otp');
    }

    public function showResetPassword()
    {
        if (!session('password_reset_email') || !session('password_reset_verified')) {
            return redirect()
                ->route('admin.password.request')
                ->with('error', 'Please verify OTP first.');
        }

        return view('admin.auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        if (!session('password_reset_email') || !session('password_reset_verified')) {
            return redirect()
                ->route('admin.password.request')
                ->with('error', 'Please verify OTP first.');
        }

        $request->validate([
            'password' => 'required|confirmed',
        ]);

        $email = session('password_reset_email');

        $reset = DB::table('password_resets')
            ->where('email', $email)
            ->first();

        if (!$reset) {
            return redirect()
                ->route('admin.password.request')
                ->with('error', 'Password reset session expired. Please try again.');
        }

        if (now()->gt($reset->expires_at)) {
            DB::table('password_resets')->where('email', $email)->delete();

            return redirect()
                ->route('admin.password.request')
                ->with('error', 'OTP has expired. Please request a new one.');
        }

        $user = User::where('email', $email)
            ->where('role', 'admin')
            ->first();

        if (!$user) {
            return redirect()
                ->route('admin.password.request')
                ->with('error', 'Admin account not found.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        DB::table('password_resets')->where('email', $email)->delete();

        session()->forget([
            'password_reset_email',
            'password_reset_verified',
        ]);

        return redirect()
            ->route('admin.login')
            ->with('success', 'Password reset successfully. Please login with your new password.');
    }
}
