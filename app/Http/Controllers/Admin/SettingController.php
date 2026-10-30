<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function general()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.general', compact('settings'));
    }

    public function generalStore(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'nullable|string|max:255',
            'support_email' => 'nullable|email|max:255',
            'support_mobile' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'timezone' => 'nullable|string|max:100',
            'copyright' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'dark_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
        ]);

        $validated['app_name'] = $validated['app_name'] ?? config('app.name');

        foreach (
            [
                'app_name',
                'support_email',
                'support_mobile',
                'address',
                'timezone',
                'copyright',
            ] as $key
        ) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $validated[$key] ?? null]
            );
        }

        if ($request->hasFile('logo')) {
            $currentLogo = Setting::where('key', 'logo')->value('value');
            if ($currentLogo) {
                Storage::disk('public')->delete($currentLogo);
            }

            $logoPath = $request->file('logo')->store('settings', 'public');
            Setting::updateOrCreate(
                ['key' => 'logo'],
                ['value' => $logoPath]
            );
        }

        if ($request->hasFile('dark_logo')) {
            $currentDarkLogo = Setting::where('key', 'dark_logo')->value('value');
            if ($currentDarkLogo) {
                Storage::disk('public')->delete($currentDarkLogo);
            }

            $darkLogoPath = $request->file('dark_logo')->store('settings', 'public');
            Setting::updateOrCreate(
                ['key' => 'dark_logo'],
                ['value' => $darkLogoPath]
            );
        }

        if ($request->hasFile('favicon')) {
            $currentFavicon = Setting::where('key', 'favicon')->value('value');
            if ($currentFavicon) {
                Storage::disk('public')->delete($currentFavicon);
            }

            $faviconPath = $request->file('favicon')->store('settings', 'public');
            Setting::updateOrCreate(
                ['key' => 'favicon'],
                ['value' => $faviconPath]
            );
        }

        return back()->with('success', 'General settings updated successfully.');
    }
    public function quiz()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.quiz', compact('settings'));
    }
    public function quizStore(Request $request)
    {
        $validated = $request->validate([
            // 'default_quiz_duration'     => 'nullable|integer|min:1',
            // 'passing_percentage'        => 'nullable|numeric|min:0|max:100',
            'marks_per_question'        => 'nullable|numeric|min:0',
            'negative_marks'            => 'nullable|numeric|min:0',
            'platform_charge'            => 'nullable|numeric|min:0',
            'tax_amount'            => 'nullable|numeric|min:0',

            'negative_marking'          => 'required|boolean',
            'allow_platform_charge'          => 'required|boolean',
            'allow_tax'          => 'required|boolean',
            // 'shuffle_questions'         => 'required|boolean',
            // 'shuffle_options'           => 'required|boolean',
            // 'allow_multiple_attempts'   => 'required|boolean',
            // 'show_result_after_quiz'    => 'required|boolean',
            // 'show_correct_answers'      => 'required|boolean',
        ]);

        foreach ($validated as $key => $value) {

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Quiz settings updated successfully.');
    }
    public function payment()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.payment', compact('settings'));
    }
    public function paymentStore(Request $request)
    {
        $validated = $request->validate([
            'razorpay_key'      => 'nullable|string|max:255',
            'razorpay_secret'   => 'nullable|string|max:255',

            // 'cashfree_app_id'   => 'nullable|string|max:255',
            // 'cashfree_secret'   => 'nullable|string|max:255',

            // 'phonepe_merchant_id' => 'nullable|string|max:255',
            // 'phonepe_salt_key'    => 'nullable|string|max:255',

            'upi_id' => 'nullable|string|max:255',
        ]);

        foreach ($validated as $key => $value) {

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Payment settings updated successfully.');
    }
    public function referral()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.referral', compact('settings'));
    }

    public function referralStore(Request $request)
    {
        $validated = $request->validate([
            'enable_referral'  => 'required|boolean',
            'signup_bonus'     => 'nullable|numeric|min:0',
            'referral_bonus'   => 'nullable|numeric|min:0',
            'per_invite_reward' => 'nullable|numeric|min:0',
        ]);

        foreach ($validated as $key => $value) {

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Referral settings updated successfully.');
    }
    public function wallet()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.wallet', compact('settings'));
    }

    public function walletStore(Request $request)
    {
        $validated = $request->validate([
            'wallet_enable'        => 'required|boolean',
            'minimum_withdraw'     => 'nullable|numeric|min:0',
            'maximum_withdraw'     => 'nullable|numeric|min:0',
            'withdrawal_charge'    => 'nullable|numeric|min:0',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Wallet settings updated successfully.');
    }
    public function notification()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.notification', compact('settings'));
    }

    public function notificationStore(Request $request)
    {
        $validated = $request->validate([
            'push_notification'  => 'required|boolean',
            'email_notification' => 'required|boolean',
            'sms_notification'   => 'required|boolean',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Notification settings updated successfully.');
    }
    public function social()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.social', compact('settings'));
    }

    public function socialStore(Request $request)
    {
        $validated = $request->validate([
            'facebook'  => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'youtube'   => 'nullable|url|max:255',
            'telegram'  => 'nullable|url|max:255',
            'twitter'   => 'nullable|url|max:255',
            'linkedin'  => 'nullable|url|max:255',
            'website'   => 'nullable|url|max:255',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Social links updated successfully.');
    }
    public function seo()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.seo', compact('settings'));
    }

    public function seoStore(Request $request)
    {
        $validated = $request->validate([
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords'    => 'nullable|string|max:500',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'SEO settings updated successfully.');
    }
    public function smtp()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.smtp', compact('settings'));
    }

    public function smtpStore(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer'       => 'required|string|max:50',
            'mail_host'         => 'required|string|max:255',
            'mail_port'         => 'required|integer',
            'mail_username'     => 'required|string|max:255',
            'mail_password'     => 'nullable|string|max:255',
            'mail_encryption'   => 'nullable|string|max:20',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name'    => 'required|string|max:255',
        ]);

        foreach ($validated as $key => $value) {

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'SMTP settings updated successfully.');
    }
}
