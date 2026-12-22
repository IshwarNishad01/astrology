@extends('emails.layout')

@section('title', 'Consultation Status Update')

@section('body')
    <p>Hello {{ $consultation->name }},</p>
    <p>There is an update on your consultation request for <strong>{{ $consultation->service }}</strong>:</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;width:38%;"><strong>Booking Status</strong></td><td style="padding:8px;border:1px solid #eee;"><strong>{{ ucfirst($consultation->booking_status) }}</strong></td></tr>
        @if($consultation->preferred_date)
            <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Date</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->preferred_date }}</td></tr>
        @endif
        @if($consultation->preferred_time)
            <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Time</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->preferred_time }} ({{ $consultation->timezone }})</td></tr>
        @endif
        @if($consultation->admin_notes)
            <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Note from Advisor</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->admin_notes }}</td></tr>
        @endif
    </table>

    <p style="margin:24px 0;">
        <a href="{{ route('dashboard.my-games') }}" style="background:#FF6B00;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
            View Consultation in Dashboard
        </a>
    </p>
@endsection
