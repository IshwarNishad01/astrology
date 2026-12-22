@extends('emails.layout')

@section('title', 'Consultation Request Received')

@section('body')
    <p>Hello {{ $consultation->name }},</p>
    <p>Thank you for submitting your consultation request with <strong>Veda Vastu Design Studio</strong>. We have received your details:</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;width:38%;"><strong>Service</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->service }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Preferred Date</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->preferred_date }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Preferred Time</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->preferred_time }} ({{ $consultation->timezone }})</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Location</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->location }}</td></tr>
    </table>

    <p>Our team will review your request and share the consultation fee and schedule confirmation shortly.</p>
    <p style="margin:24px 0;">
        <a href="{{ route('dashboard.my-games') }}" style="background:#FF6B00;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
            View Your Consultations
        </a>
    </p>
@endsection
