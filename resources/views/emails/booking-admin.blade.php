@extends('emails.layout')

@section('title', 'New Consultation Booking Received')

@section('body')
    <p>Hello Admin,</p>
    <p>A new consultation booking request has been submitted on the website:</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;width:38%;"><strong>Client Name</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->name }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Email</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->email }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Phone / WhatsApp</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->phone }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Service</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->service }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Preferred Slot</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->preferred_date }} at {{ $consultation->preferred_time }} ({{ $consultation->timezone }})</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Location</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->location }}</td></tr>
        @if($consultation->property_type || $consultation->property_status)
            <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Property</strong></td><td style="padding:8px;border:1px solid #eee;">{{ trim(($consultation->property_type ?? '') . ' ' . ($consultation->property_status ? '(' . $consultation->property_status . ')' : '')) }}</td></tr>
        @endif
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Message</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->message }}</td></tr>
    </table>

    <p style="margin:24px 0;">
        <a href="{{ route('admin.consultations.show', $consultation->id) }}" style="background:#7A2E0E;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
            Open Booking in Admin
        </a>
    </p>
@endsection
