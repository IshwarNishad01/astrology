<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Veda Vastu Design Studio')</title>
</head>
<body style="margin:0;padding:24px;background:#f8f5f0;font-family:Arial,sans-serif;color:#222;line-height:1.6;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;padding:28px;border:1px solid #e5e7eb;border-radius:12px;">
        <h2 style="color:#7A2E0E;margin-top:0;margin-bottom:16px;">Veda Vastu Design Studio</h2>

        @yield('body')

        <hr style="border:none;border-top:1px solid #eee;margin:24px 0 16px;">
        <p style="color:#777;font-size:12px;margin:0;">
            Veda Vastu Design Studio &bull; Where Vedic Wisdom Meets Intelligent Design<br>
            <a href="{{ url('/') }}" style="color:#7A2E0E;text-decoration:none;">{{ url('/') }}</a>
        </p>
    </div>
</body>
</html>
