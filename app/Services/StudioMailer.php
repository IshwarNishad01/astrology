<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StudioMailer
{
    public static function adminEmail(): ?string
    {
        $supportEmail = Setting::where('key', 'support_email')->value('value');
        if (!empty($supportEmail) && filter_var($supportEmail, FILTER_VALIDATE_EMAIL)) {
            return $supportEmail;
        }

        $adminUserEmail = User::where('role', 'admin')->value('email');
        if (!empty($adminUserEmail) && filter_var($adminUserEmail, FILTER_VALIDATE_EMAIL)) {
            return $adminUserEmail;
        }

        $fromAddress = config('mail.from.address');
        return !empty($fromAddress) && filter_var($fromAddress, FILTER_VALIDATE_EMAIL)
            ? $fromAddress
            : null;
    }

    public static function send(?string $to, ?string $toName, string $subject, string $view, array $data = []): bool
    {
        if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::send($view, $data, function ($message) use ($to, $toName, $subject) {
                $message->to($to, $toName ?: null)->subject($subject);
            });

            return true;
        } catch (\Throwable $e) {
            Log::warning('StudioMailer failed to send email', [
                'view' => $view,
                'to' => $to,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public static function sendToAdmin(string $subject, string $view, array $data = []): bool
    {
        return self::send(self::adminEmail(), 'Veda Vastu Admin', $subject, $view, $data);
    }
}
