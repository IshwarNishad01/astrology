@extends('frontend.layouts.app')

@section('title', 'Refund & Cancellation Policy | Veda Vastu Design Studio')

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
        <p class="vp-crumb"><a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; Refund &amp; Cancellation Policy</p>
        <span class="vp-eyebrow">Veda Vastu Design Studio</span>
        <h1>Refund &amp; Cancellation Policy</h1>
        <p>This policy applies to paid consultations and related services booked through Veda Vastu Design Studio. It should be read with the <a href="{{ $go('terms.conditions') }}">Terms & Conditions</a>.</p>
        <span class="vp-date">Effective date: 7 December 2026</span>
    </div>
</header>

<section class="vp-main">
<div class="vp-wide">
<div class="vp-layout">
    <aside class="vp-nav" aria-label="Sections">
        <h3>On this page</h3>
        <ol>
                    <li><a href="#s1">Client cancellation</a></li>
                    <li><a href="#s2">Rescheduling</a></li>
                    <li><a href="#s3">Cancellation by Veda Vastu</a></li>
                    <li><a href="#s4">Completed consultations and delivered reports</a></li>
                    <li><a href="#s5">Digital and customised work</a></li>
                    <li><a href="#s6">How to request a cancellation or refund</a></li>
                    <li><a href="#s7">Refund processing</a></li>
                    <li><a href="#s8">Legal rights</a></li>
        </ol>
    </aside>

    <div class="vp-body">
        <section class="vp-sec" id="s1">
            <h2>1. Client cancellation</h2>
            <p>If you request cancellation at least 48 hours before the scheduled appointment start time, you may request a refund of the amount paid for the cancelled service. Approved refunds will be made to the original payment method wherever possible. No payment gateway deduction will be made unless a charge is actually imposed, clearly disclosed before payment and lawfully deductible.</p>
            <p>If you request cancellation between 24 and 48 hours before the appointment, you may request one free rescheduling, subject to availability. If rescheduling is not possible, please contact us; any refund request will be assessed fairly in accordance with applicable law and the circumstances.</p>
            <p>For a cancellation requested less than 24 hours before the appointment, or where the client does not attend (“no-show”), the booking will ordinarily be treated as late cancellation and no refund will ordinarily be due. This does not affect any refund or other right that cannot lawfully be excluded, including where the service is deficient, materially different from what was agreed, or Veda Vastu is otherwise legally required to refund.</p>
        </section>
        <section class="vp-sec" id="s2">
            <h2>2. Rescheduling</h2>
            <p>One rescheduling request made 24 to 48 hours before the appointment may be accommodated without an additional rescheduling fee, subject to availability. Requests made less than 24 hours before the appointment, repeated changes, or failure to attend may be treated as a late cancellation. Any alternative arrangement will be confirmed in writing.</p>
        </section>
        <section class="vp-sec" id="s3">
            <h2>3. Cancellation by Veda Vastu</h2>
            <p>If Veda Vastu cancels a confirmed appointment and cannot offer a mutually acceptable replacement appointment, the client may choose a full refund of the amount paid for the cancelled service or an alternative appointment. Any refund will be initiated within a reasonable period and in accordance with applicable payment-system and legal requirements.</p>
        </section>
        <section class="vp-sec" id="s4">
            <h2>4. Completed consultations and delivered reports</h2>
            <p>Once a consultation has been provided or a report/deliverable has been supplied, a change of mind or dissatisfaction with an interpretation or opinion alone will not ordinarily qualify for a refund, provided the service was delivered in accordance with the agreed scope. This does not limit remedies available under applicable law where a service is deficient, not delivered, materially misrepresented or otherwise legally refundable.</p>
        </section>
        <section class="vp-sec" id="s5">
            <h2>5. Digital and customised work</h2>
            <p>Where work has been specifically commissioned or customised, the booking confirmation should identify the stages of work and any payment milestones. If a client cancels after work has begun but before final delivery, any amount retained or refunded will be assessed against work actually completed, costs clearly disclosed in advance and applicable law. We will not apply an automatic forfeiture that overrides statutory consumer rights.</p>
        </section>
        <section class="vp-sec" id="s6">
            <h2>6. How to request a cancellation or refund</h2>
            <p>Email <a href="mailto:contact@vedavastudesign.com">contact@vedavastudesign.com</a> with the subject “Cancellation / Refund Request”. Include your name, booking reference, service, scheduled appointment date and payment reference. You may also contact us at +91 8926135500. Please do not send full card details or OTPs.</p>
        </section>
        <section class="vp-sec" id="s7">
            <h2>7. Refund processing</h2>
            <p>We will acknowledge the request and communicate the decision. Approved refunds will be initiated to the original payment method wherever feasible. The time taken for the amount to appear in the account depends on the bank, card issuer or payment provider. We will share available transaction or refund reference details where provided to us.</p>
        </section>
        <section class="vp-sec" id="s8">
            <h2>8. Legal rights</h2>
            <p>Nothing in this policy is intended to remove or reduce any consumer right or remedy available under applicable Indian law or any mandatory law applicable to the client’s transaction. Where this policy conflicts with mandatory law, the law will prevail.</p>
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
