@extends('frontend.layouts.app')

@section('title', 'Support Policy | Veda Vastu Design Studio')

@section('content')
@php
    $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    // Fill these in once the client confirms them (shown highlighted until then)
    $legalName    = '[INSERT REGISTERED / LEGAL BUSINESS NAME]';
    $address      = '[INSERT PRINCIPAL BUSINESS ADDRESS]';
    $jurisdiction = '[INSERT CITY / STATE AFTER LEGAL REVIEW]';
    $officerName  = '[INSERT NAME]';
    $officerDesig = '[INSERT DESIGNATION]';
@endphp
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
.vp{background:#F4F0E7;color:#393A36;font:16px/1.8 'Manrope',Arial,sans-serif;text-align:left}
.vp *{box-sizing:border-box}
.vp h1,.vp h2{font-family:'Cormorant Garamond',Georgia,serif;font-weight:600;color:#263B32;line-height:1.2;margin:0}
.vp p{margin:0 0 16px}
.vp a{color:#85693a;font-weight:600}
.vp-wide{width:calc(100% - 32px);max-width:1140px;margin:0 auto}
.vp-head{padding:44px 0 36px;background:linear-gradient(120deg,#ebe5d8,#F4F0E7);border-bottom:1px solid #e3d9c3}
.vp-crumb{margin:0 0 14px;font-size:13px;color:#6b6c66}
.vp-crumb a{text-decoration:none}
.vp-eyebrow{display:block;margin-bottom:10px;font-size:12px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#85693a}
.vp-head h1{margin:0 0 12px;font-size:clamp(34px,4.4vw,52px)}
.vp-head p{max-width:780px;margin:0 0 10px;color:#555751}
.vp-date{font-size:14px;font-weight:700;color:#85693a}
.vp-main{padding:44px 0 72px}
.vp-layout{display:grid;grid-template-columns:260px minmax(0,1fr);gap:48px;align-items:start}
.vp-nav{position:sticky;top:110px;padding:20px;background:#fffdf8;border:1px solid #d8caa9;border-radius:12px}
.vp-nav h3{margin:0 0 10px;font:700 12px 'Manrope',Arial,sans-serif;letter-spacing:.2em;text-transform:uppercase;color:#85693a}
.vp-nav ol{list-style:none;margin:0;padding:0;counter-reset:n}
.vp-nav li{counter-increment:n}
.vp-nav a{display:block;padding:7px 0 7px 12px;border-left:2px solid #e3d9c3;color:#555751;font-size:13.5px;font-weight:500;line-height:1.4;text-decoration:none;transition:.2s}
.vp-nav a:before{content:counter(n) ". "}
.vp-nav a:hover,.vp-nav a.on{border-left-color:#B4935D;color:#263B32;font-weight:700}
.vp-body{min-width:0;padding:34px 38px;background:#fffdf8;border:1px solid #d8caa9;border-radius:12px}
.vp-sec{padding-bottom:6px;scroll-margin-top:110px}
.vp-sec+.vp-sec{margin-top:26px;padding-top:26px;border-top:1px solid #e3d9c3}
.vp-body h2{position:relative;margin-bottom:14px;padding-left:16px;font-size:clamp(24px,2.6vw,30px)}
.vp-body h2:before{content:"";position:absolute;left:0;top:.2em;bottom:.2em;width:4px;border-radius:4px;background:#B4935D}
.vp-body ul{margin:0 0 16px;padding:0;list-style:none}
.vp-body li{position:relative;margin-bottom:8px;padding-left:26px}
.vp-body li:before{content:"";position:absolute;left:3px;top:.8em;width:8px;height:8px;background:#B4935D;transform:rotate(45deg)}
.vp-card{margin:0 0 16px;padding:18px 22px;background:#F4F0E7;border-left:4px solid #B4935D;border-radius:0 10px 10px 0}
.vp-card div{display:flex;flex-wrap:wrap;gap:4px 14px;padding:4px 0}
.vp-card b{flex:0 0 150px;color:#263B32}
.vp-card span{min-width:0;overflow-wrap:anywhere}
.vp-fill{padding:1px 6px;border-radius:4px;background:#f6ecd5;color:#85693a;font-weight:700}
.vp-foot{margin-top:30px;padding-top:20px;border-top:1px solid #e3d9c3;font-size:14px;color:#6b6c66}
.vp-foot a{margin-right:14px}
@@media(max-width:900px){.vp-layout{grid-template-columns:minmax(0,1fr);gap:24px}.vp-nav{position:static}.vp-body{padding:24px 18px}.vp-head{padding:32px 0 26px}.vp-main{padding:28px 0 48px}}
@@media(max-width:480px){.vp-card b{flex-basis:100%}}
</style>

<div class="vp" id="vp">
<header class="vp-head">
    <div class="vp-wide">
        <p class="vp-crumb"><a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; Support Policy</p>
        <span class="vp-eyebrow">Veda Vastu Design Studio</span>
        <h1>Support Policy</h1>
        <p>Veda Vastu Design Studio aims to provide clear and timely assistance before, during and after a consultation.</p>
        <span class="vp-date">Effective date: 7 December 2026</span>
    </div>
</header>

<section class="vp-main">
<div class="vp-wide">
<div class="vp-layout">
    <aside class="vp-nav" aria-label="Sections">
        <h3>On this page</h3>
        <ol>
                    <li><a href="#s1">Contact channels</a></li>
                    <li><a href="#s2">What we can help with</a></li>
                    <li><a href="#s3">Information to include in a support request</a></li>
                    <li><a href="#s4">Response and grievance handling</a></li>
                    <li><a href="#s5">Escalation</a></li>
                    <li><a href="#s6">Scope of support</a></li>
                    <li><a href="#s7">Privacy and security</a></li>
                    <li><a href="#s8">Service interruptions</a></li>
        </ol>
    </aside>

    <div class="vp-body">
        <section class="vp-sec" id="s1">
            <h2>1. Contact channels</h2>
            <ul>
                <li>Email: <a href="mailto:contact@vedavastudesign.com">contact@vedavastudesign.com</a></li>
                <li>Phone / WhatsApp: +91 8926135500</li>
                <li>Website: www.vedavastudesign.com</li>
            </ul>
            <p>Support hours: Monday to Saturday, 10:00 AM to 6:00 PM Indian Standard Time (IST), excluding public holidays.</p>
        </section>
        <section class="vp-sec" id="s2">
            <h2>2. What we can help with</h2>
            <ul>
                <li>General service and consultation enquiries.</li>
                <li>Booking confirmation, appointment scheduling and rescheduling.</li>
                <li>Payment confirmation, failed transactions and refund-status queries.</li>
                <li>Instructions for submitting birth details, floor plans, photographs and other consultation information.</li>
                <li>Report delivery and clarification of the agreed deliverables.</li>
                <li>Website account, login, dashboard and technical issues.</li>
                <li>Complaints about the service or website.</li>
            </ul>
        </section>
        <section class="vp-sec" id="s3">
            <h2>3. Information to include in a support request</h2>
            <p>Please include your name, registered email or phone number, booking/reference number (if available), service name, a short description of the issue and relevant dates. For payment queries, share the transaction reference or payment-provider reference only. Never share card PINs, passwords, OTPs or full card/bank credentials.</p>
        </section>
        <section class="vp-sec" id="s4">
            <h2>4. Response and grievance handling</h2>
            <p>Our target is to acknowledge ordinary support enquiries within one business day and provide an update or next step as soon as reasonably possible. More complex issues may require additional time; we will try to keep you informed.</p>
            <p>For consumer grievances, the Studio will acknowledge receipt within 48 hours and endeavour to resolve the grievance within one month, in line with applicable requirements.</p>
            <div class="vp-card">
                <div><b>Grievance Officer</b><span><span class="vp-fill">{{ $officerName }}</span></span></div>
                <div><b>Designation</b><span><span class="vp-fill">{{ $officerDesig }}</span></span></div>
                <div><b>Email</b><span><a href="mailto:contact@vedavastudesign.com">contact@vedavastudesign.com</a></span></div>
                <div><b>Phone</b><span>+91 8926135500</span></div>
                <div><b>Postal address</b><span><span class="vp-fill">{{ $address }}</span></span></div>
            </div>
        </section>
        <section class="vp-sec" id="s5">
            <h2>5. Escalation</h2>
            <p>If your issue is not resolved through the first support interaction, reply to the existing email thread with “Escalation” in the subject, or request escalation to the Grievance Officer. Please include the previous reference number and explain the outstanding issue.</p>
        </section>
        <section class="vp-sec" id="s6">
            <h2>6. Scope of support</h2>
            <p>Support can assist with service administration, bookings, payments, reports and website access. It does not replace a paid consultation, provide a new astrological or Vastu assessment, or provide emergency, medical, legal, financial, architectural or engineering advice. Any additional consultation or work may require a separate booking and fee.</p>
        </section>
        <section class="vp-sec" id="s7">
            <h2>7. Privacy and security</h2>
            <p>Please use the official contact details above and share only information necessary to resolve your request. We will handle support communications in accordance with the <a href="{{ $go('privacy.policy') }}">Privacy Policy</a>. Do not send passwords, OTPs or payment credentials.</p>
        </section>
        <section class="vp-sec" id="s8">
            <h2>8. Service interruptions</h2>
            <p>If a scheduled remote consultation is disrupted by a technical issue on our side, contact support as soon as possible. We will work with you to arrange a reasonable replacement time or other appropriate solution. If a disruption is caused by the client’s device, network or third-party platform, we will try to assist with troubleshooting, subject to availability.</p>
        </section>

        <div class="vp-foot">
            <a href="{{ $go('terms.conditions') }}">Terms &amp; Conditions</a><a href="{{ $go('refund.policy') }}">Refund &amp; Cancellation</a><a href="{{ $go('privacy.policy') }}">Privacy Policy</a><a href="{{ $go('support.policy') }}">Support Policy</a>
        </div>
    </div>
</div>
</div>
</section>
</div>

<script>
(function () {
    var links = document.querySelectorAll('#vp .vp-nav a');
    var secs = document.querySelectorAll('#vp .vp-sec');
    if (!links.length) return;
    function spy() {
        var cur = 0;
        secs.forEach(function (s, i) { if (s.getBoundingClientRect().top < 180) cur = i; });
        links.forEach(function (l, i) { l.classList.toggle('on', i === cur); });
    }
    window.addEventListener('scroll', spy, { passive: true });
    spy();
})();
</script>
@endsection
