@extends('frontend.layouts.app')

@section('title', 'Privacy Policy | Veda Vastu Design Studio')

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
        <p class="vp-crumb"><a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; Privacy Policy</p>
        <span class="vp-eyebrow">Veda Vastu Design Studio</span>
        <h1>Privacy Policy</h1>
        <p>This Privacy Policy explains how Veda Vastu Design Studio collects, uses, stores, shares and protects personal information through www.vedavastudesign.com and in connection with enquiries and services.</p>
        <span class="vp-date">Effective date: 7 December 2026</span>
    </div>
</header>

<section class="vp-main">
<div class="vp-wide">
<div class="vp-layout">
    <aside class="vp-nav" aria-label="Sections">
        <h3>On this page</h3>
        <ol>
                    <li><a href="#s1">Who is responsible for your information?</a></li>
                    <li><a href="#s2">Information we may collect</a></li>
                    <li><a href="#s3">Why we use information</a></li>
                    <li><a href="#s4">Consent and choice</a></li>
                    <li><a href="#s5">Sharing information</a></li>
                    <li><a href="#s6">International clients and transfers</a></li>
                    <li><a href="#s7">Retention</a></li>
                    <li><a href="#s8">Security</a></li>
                    <li><a href="#s9">Your privacy requests</a></li>
                    <li><a href="#s10">Children</a></li>
                    <li><a href="#s11">Cookies and analytics</a></li>
                    <li><a href="#s12">Third-party links</a></li>
                    <li><a href="#s13">Updates and contact</a></li>
        </ol>
    </aside>

    <div class="vp-body">
        <section class="vp-sec" id="s1">
            <h2>1. Who is responsible for your information?</h2>
            <p>The website and services are operated by <span class="vp-fill">{{ $legalName }}</span>, trading as Veda Vastu Design Studio, with principal address at <span class="vp-fill">{{ $address }}</span>. For privacy questions, contact <a href="mailto:contact@vedavastudesign.com">contact@vedavastudesign.com</a> or +91 8926135500.</p>
        </section>
        <section class="vp-sec" id="s2">
            <h2>2. Information we may collect</h2>
            <p>Depending on how you interact with us, we may collect:</p>
            <ul>
                <li>Contact and identity details such as name, email address, telephone/WhatsApp number and city/country.</li>
                <li>Consultation information such as date, time and place of birth, questions or objectives, and information you choose to share for an astrology consultation.</li>
                <li>Property and project information such as property location, orientation, floor plans, measurements, photographs, room arrangements and project requirements.</li>
                <li>Booking and transaction information such as service selected, appointment details, payment status, transaction reference and refund status. Card or bank credentials are handled by the payment provider; we do not need your PIN, password or OTP.</li>
                <li>Communications and support information, including emails, form submissions and messages sent to us.</li>
                <li>Technical information such as device/browser details, log data, cookies and website usage information, depending on the tools enabled on the website.</li>
            </ul>
        </section>
        <section class="vp-sec" id="s3">
            <h2>3. Why we use information</h2>
            <p>We use information for purposes such as responding to enquiries; assessing whether a service is suitable; preparing and delivering consultations and reports; scheduling appointments; processing payments and refunds; maintaining client and admin records; providing customer support; protecting website security; improving the website; meeting legal obligations; and handling complaints or disputes.</p>
        </section>
        <section class="vp-sec" id="s4">
            <h2>4. Consent and choice</h2>
            <p>Where consent is the appropriate legal basis, we will request it through a clear affirmative action and explain the purpose. You may withdraw consent for future processing where applicable by contacting us. Withdrawal does not affect processing already lawfully carried out or processing that may continue on another lawful basis. Marketing communications, if introduced, should have a separate optional consent and an unsubscribe method.</p>
            <p>The website should not use pre-ticked boxes for consent. Enquiry and booking forms should clearly identify required fields, optional fields and the purposes for which information is collected.</p>
        </section>
        <section class="vp-sec" id="s5">
            <h2>5. Sharing information</h2>
            <p>We may share only the information reasonably needed with service providers who help us operate the website and deliver services, such as hosting, database, email, scheduling, payment, analytics and technical-support providers. We may also disclose information where required by law, court order or a competent authority, or to establish, exercise or defend legal claims. We do not sell personal information to advertisers.</p>
            <p>If a third-party provider processes information on our behalf, the Studio should use appropriate contractual and security arrangements and review that provider’s privacy terms. The actual providers used by the website should be listed or described accurately before publication.</p>
        </section>
        <section class="vp-sec" id="s6">
            <h2>6. International clients and transfers</h2>
            <p>The website may be accessed by clients outside India. Information may be processed or stored in India or in another country where our service providers operate, subject to applicable law and appropriate safeguards. Please contact us if you need information about the relevant service providers or transfer arrangements.</p>
        </section>
        <section class="vp-sec" id="s7">
            <h2>7. Retention</h2>
            <p>We retain information only for as long as reasonably necessary for the purpose for which it was collected, including delivering the service, maintaining appropriate business and tax records, resolving disputes, enforcing agreements and meeting legal requirements. Retention periods should be set for each category of data and reviewed periodically. When information is no longer required, it should be securely deleted or anonymised, unless retention is legally required.</p>
        </section>
        <section class="vp-sec" id="s8">
            <h2>8. Security</h2>
            <p>We use reasonable technical and organisational measures appropriate to the nature of the information and the risks involved. No website, email or internet transmission can be guaranteed completely secure. Please avoid sending passwords, OTPs, payment credentials or unnecessary sensitive information through ordinary email or public enquiry forms.</p>
        </section>
        <section class="vp-sec" id="s9">
            <h2>9. Your privacy requests</h2>
            <p>Subject to applicable law, you may contact us to request access to personal information, correction or updating of inaccurate information, withdrawal of consent where relevant, deletion where the information is no longer required or where legally permissible, or information about a grievance. We may need to verify your identity before acting. Certain records may need to be retained to comply with law or resolve disputes.</p>
        </section>
        <section class="vp-sec" id="s10">
            <h2>10. Children</h2>
            <p>Our website and consultation services are intended for adults. A parent or lawful guardian should contact us and provide any information relating to a person under 18 only where necessary and with appropriate authority. We do not knowingly seek to profile children or collect their personal information for targeted advertising. The Studio should obtain legal advice before accepting child-related data or offering services directly to minors.</p>
        </section>
        <section class="vp-sec" id="s11">
            <h2>11. Cookies and analytics</h2>
            <p>The website may use essential cookies or similar technologies for security, session management and core functionality. Optional analytics or advertising cookies, if used, should be disclosed and controlled in accordance with applicable law and user choices.</p>
        </section>
        <section class="vp-sec" id="s12">
            <h2>12. Third-party links</h2>
            <p>The website may link to third-party websites or services. Their privacy practices are governed by their own policies. We encourage you to review those policies before providing information.</p>
        </section>
        <section class="vp-sec" id="s13">
            <h2>13. Updates and contact</h2>
            <p>We may update this Privacy Policy to reflect changes in our services, technology or legal requirements. The latest version and effective date will be displayed on this page. Privacy questions or requests may be sent to <a href="mailto:contact@vedavastudesign.com">contact@vedavastudesign.com</a> or +91 8926135500.</p>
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
