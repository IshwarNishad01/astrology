@extends('emails.layout')

@section('title', 'Payment Receipt - Veda Vastu Design Studio')

@section('body')
    <p>Hello {{ $consultation->name }},</p>
    <p>Thank you! Your consultation payment has been received successfully.</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;width:40%;"><strong>Service</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->service }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Amount Paid</strong></td><td style="padding:8px;border:1px solid #eee;"><strong>{{ $currencySymbol }}{{ $amount }}</strong> ({{ $currency }})</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Payment ID</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->razorpay_payment_id }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Order ID</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $consultation->razorpay_order_id }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Paid On</strong></td><td style="padding:8px;border:1px solid #eee;">{{ ($consultation->paid_at ?? now())->format('d M Y, h:i A') }}</td></tr>
    </table>

    <p style="margin:24px 0;">
        <a href="{{ route('dashboard.my-games') }}" style="background:#FF6B00;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
            Open My Consultations
        </a>
    </p>
@endsection
