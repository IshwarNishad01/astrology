<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\UserOtpMail;
use App\Models\Otp;
use App\Models\User;
use App\Services\StudioMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('frontend.auth.login');
    }

    public function showRegister()
    {
        return view('frontend.auth.register');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'is_verified' => true,
                    'avatar' => $user->avatar ?: $googleUser->getAvatar(),
                ]);
            } else {
                $user = User::create([
                    'name' => $googleUser->getName() ?: 'User',
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'user',
                    'is_verified' => true,
                    'status' => true,
                ]);

                StudioMailer::send(
                    $user->email,
                    $user->name,
                    'Welcome to Veda Vastu Design Studio',
                    'emails.welcome',
                    ['user' => $user]
                );
            }

            if (!$user->status) {
                return redirect()->route('login')->with('error', 'Your account is disabled.');
            }

            Auth::login($user, true);
            request()->session()->regenerate();

            return redirect()->route('home')->with('success', 'Logged in successfully with Google!');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => 'required',
        ], [
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        $captchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (!$captchaResponse->json('success')) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'g-recaptcha-response' => 'CAPTCHA verification failed. Please try again.',
                ]);
        }

        $user = User::where('email', $credentials['email'])
            ->where('role', 'user')
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->with('error', 'Invalid email or password.');
        }

        if (!$user->status) {
            return back()->with('error', 'Your account is disabled.');
        }

        if (!$user->is_verified) {
            $this->sendOtpToUser($user);

            return redirect()
                ->route('verification.notice')
                ->with('success', 'OTP sent to your email. Please verify your account first.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'g-recaptcha-response' => 'required',
        ], [
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        $captchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (!$captchaResponse->json('success')) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'g-recaptcha-response' => 'CAPTCHA verification failed. Please try again.',
                ]);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'is_verified' => false,
            'status' => true,
            // 'avatar' => 'avatars/defaultUserLogo.jpg',
            'avatar' => null
        ]);

        $this->sendOtpToUser($user);

        return redirect()
            ->route('verification.notice')
            ->with('success', 'Account created successfully. OTP sent to your email.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showVerifyOtp()
    {
        if (!session('verification_user_id')) {
            return redirect()
                ->route('register.show')
                ->with('error', 'Please register or login first.');
        }

        $user = User::find(session('verification_user_id'));

        if (!$user) {
            return redirect()
                ->route('register.show')
                ->with('error', 'User session expired. Please try again.');
        }

        return view('frontend.auth.verify-otp', compact('user'));
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $userId = session('verification_user_id');

        if (!$userId) {
            return redirect()
                ->route('register.show')
                ->with('error', 'Verification session expired. Please try again.');
        }

        $otpRecord = Otp::where('user_id', $userId)->first();

        if (!$otpRecord) {
            return back()->with('error', 'Invalid OTP.');
        }

        if (now()->gt($otpRecord->expires_at)) {
            $otpRecord->delete();

            return back()->with('error', 'OTP has expired. Please request a new one.');
        }

        if (!Hash::check((string) $request->otp, $otpRecord->otp)) {
            $attempts = (int) $otpRecord->attempts + 1;
            if ($attempts >= 5) {
                $otpRecord->delete();

                return back()->with('error', 'Too many invalid attempts. Please request a new OTP.');
            }

            $otpRecord->update(['attempts' => $attempts]);

            return back()->with('error', 'Invalid OTP.');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()
                ->route('register.show')
                ->with('error', 'User not found.');
        }

        $user->update([
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);

        $otpRecord->delete();

        StudioMailer::send(
            $user->email,
            $user->name,
            'Welcome to Veda Vastu Design Studio',
            'emails.welcome',
            ['user' => $user]
        );

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget([
            'verification_user_id',
            'verification_email',
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Your account has been verified successfully.');
    }

    public function resendOtp()
    {
        $userId = session('verification_user_id');

        if (!$userId) {
            return redirect()
                ->route('register.show')
                ->with('error', 'Verification session expired. Please try again.');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()
                ->route('register.show')
                ->with('error', 'User not found.');
        }

        $this->sendOtpToUser($user);

        return back()->with('success', 'OTP resent successfully.');
    }

    private function sendOtpToUser(User $user): void
    {
        $otp = random_int(100000, 999999);

        Otp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'otp' => Hash::make((string) $otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
            ]
        );

        Mail::to($user->email)->send(new UserOtpMail($otp));

        session([
            'verification_user_id' => $user->id,
            'verification_email' => $user->email,
        ]);
    }

    public function showForgotPassword()
    {
        return view('frontend.auth.forget-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', 'user')
            ->first();

        if (!$user) {
            return back()->with('error', 'User email not found.');
        }

        $otp = random_int(100000, 999999);

        \Illuminate\Support\Facades\DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => Hash::make((string) $otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        Mail::to($request->email)->send(new UserOtpMail($otp));

        session([
            'password_reset_email' => $request->email,
            'password_reset_verified' => false,
        ]);

        return redirect()->route('password.verify-otp.show')->with('success', 'OTP sent to your email.');
    }

    public function showForgotPasswordVerifyOtp()
    {
        if (!session('password_reset_email')) {
            return redirect()->route('password.request')->with('error', 'Please request OTP first.');
        }
        return view('frontend.auth.verify-forgot-otp');
    }

    public function verifyForgotPasswordOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $email = session('password_reset_email');
        $reset = \Illuminate\Support\Facades\DB::table('password_resets')
            ->where('email', $email)
            ->first();

        if (!$reset) {
            return back()->with('error', 'Invalid OTP.');
        }

        if (now()->gt($reset->expires_at)) {
            \Illuminate\Support\Facades\DB::table('password_resets')->where('email', $email)->delete();

            return back()->with('error', 'OTP has expired.');
        }

        if (!Hash::check((string) $request->otp, $reset->otp)) {
            $attempts = (int) ($reset->attempts ?? 0) + 1;
            if ($attempts >= 5) {
                \Illuminate\Support\Facades\DB::table('password_resets')->where('email', $email)->delete();

                return back()->with('error', 'Too many invalid attempts. Please request a new OTP.');
            }

            \Illuminate\Support\Facades\DB::table('password_resets')
                ->where('email', $email)
                ->update(['attempts' => $attempts]);

            return back()->with('error', 'Invalid OTP.');
        }

        session([
            'password_reset_verified' => true,
        ]);

        return redirect()->route('password.reset');
    }

    public function showResetPassword()
    {
        if (!session('password_reset_email') || !session('password_reset_verified')) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Please verify OTP first.');
        }

        return view('frontend.auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        if (!session('password_reset_email') || !session('password_reset_verified')) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Please verify OTP first.');
        }

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = session('password_reset_email');

        $user = User::where('email', $email)->first();
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        \Illuminate\Support\Facades\DB::table('password_resets')->where('email', $email)->delete();

        session()->forget(['password_reset_email', 'password_reset_verified']);

        return redirect()->route('login')->with('success', 'Password reset successfully. Please login.');
    }
}
