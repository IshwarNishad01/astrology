<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consultation Fee Payment</title>
</head>
<body style="margin:0;padding:24px;background:#f8f5f0;font-family:Arial,sans-serif;color:#222;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;padding:28px;border:1px solid #e5e7eb;border-radius:12px;">
        <h2 style="color:#7A2E0E;margin-top:0;">Veda Vastu Design</h2>
        <p>Hello {{ $name }},</p>
        <p>Your consultation fee has been updated to <strong>{{ $currencySymbol ?? '₹' }}{{ $amount }}</strong>.</p>
        <p>Please click the button below to complete your payment directly from your dashboard:</p>
        <p style="margin:24px 0;">
            <a href="{{ $payUrl }}" style="background:#FF6B00;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
                Pay {{ $currencySymbol ?? '₹' }}{{ $amount }} Now
            </a>
        </p>
        <p style="color:#666;font-size:13px;">
            If the button does not work, copy and open this link:<br>
            <a href="{{ $payUrl }}" style="color:#7A2E0E;">{{ $payUrl }}</a>
        </p>
    </div>
</body>
</html>
