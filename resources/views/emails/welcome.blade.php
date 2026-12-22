@extends('emails.layout')

@section('title', 'Welcome to Veda Vastu Design Studio')

@section('body')
    <p>Hello {{ $user->name }},</p>
    <p>Welcome to <strong>Veda Vastu Design Studio</strong>! Your account has been successfully created and verified.</p>
    <p>From your client dashboard, you can book private consultations, track schedules, chat directly with our team, and manage payments.</p>
    <p style="margin:24px 0;">
        <a href="{{ route('dashboard') }}" style="background:#FF6B00;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
            Go to Your Dashboard
        </a>
    </p>
    <p style="color:#666;font-size:13px;">Warm regards,<br>Veda Vastu Design Studio</p>
@endsection
