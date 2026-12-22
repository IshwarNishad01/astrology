@extends('emails.layout')

@section('title', 'We Received Your Enquiry')

@section('body')
    <p>Hello {{ $inquiry->name }},</p>
    <p>Thank you for reaching out to <strong>Veda Vastu Design Studio</strong>. We have received your enquiry regarding <strong>{{ $inquiry->service }}</strong>.</p>
    <p>Our team will review your message and respond shortly.</p>
    <p style="background:#faf7f2;padding:12px 16px;border-left:3px solid #7A2E0E;font-size:14px;color:#444;">
        <strong>Your Message:</strong><br>{{ $inquiry->message }}
    </p>
    <p style="color:#666;font-size:13px;">Warm regards,<br>Veda Vastu Design Studio</p>
@endsection
