@extends('emails.layout')

@section('title', 'New Contact Enquiry Received')

@section('body')
    <p>Hello Admin,</p>
    <p>A new contact enquiry has been submitted on the website:</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;width:35%;"><strong>Name</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $inquiry->name }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Email</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $inquiry->email }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Phone</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $inquiry->phone }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Location</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $inquiry->location }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Subject / Service</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $inquiry->service }}</td></tr>
        <tr><td style="padding:8px;border:1px solid #eee;background:#faf7f2;"><strong>Message</strong></td><td style="padding:8px;border:1px solid #eee;">{{ $inquiry->message }}</td></tr>
    </table>

    <p style="margin:24px 0;">
        <a href="{{ route('admin.contacts.show', $inquiry->id) }}" style="background:#7A2E0E;color:#ffffff;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:700;display:inline-block;">
            View Enquiry in Admin
        </a>
    </p>
@endsection
