@extends('emails.layout')

@section('title', 'Consultation Payment Received')

@section('body')
    <p>Hello Admin,</p>
    <p>A client has completed a consultation payment via Razorpay:</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;width:40%;"><strong>Client</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->name }} ({{ $consultation->email }})</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Service</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->service }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Amount Paid</strong></td><td style="padding:8px;border:1px solid #eee;"><strong>{{ $currencySymbol }}{{ $amount }}</strong> ({{ $currency }})</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Razorpay Payment ID</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->razorpay_payment_id }}</td></tr>
    </table>

    <p style="margin:24px 0;">
        <a href="{{ route('admin.consultations.show', $consultation->id) }}" style="background:#7A2E0E;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
            View Consultation in Admin
        </a>
    </p>
@endsection
