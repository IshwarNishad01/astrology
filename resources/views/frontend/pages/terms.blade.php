@extends('frontend.layouts.app')

@section('title', 'Terms & Conditions | Veda Vastu Design Studio')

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
        <p class="vp-crumb"><a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; Terms &amp; Conditions</p>
        <span class="vp-eyebrow">Veda Vastu Design Studio</span>
        <h1>Terms &amp; Conditions</h1>
        <p>These Terms & Conditions govern access to and use of the Veda Vastu Design Studio website and the consultation and related services offered through it. By using the website, submitting an enquiry, or confirming a paid booking, you agree to these terms. If you do not agree, please do not use the website or purchase a service.</p>
        <span class="vp-date">Effective date: 7 December 2026</span>
    </div>
</header>

<section class="vp-main">
<div class="vp-wide">
<div class="vp-layout">
    <aside class="vp-nav" aria-label="Sections">
        <h3>On this page</h3>
        <ol>
                    <li><a href="#s1">About the Studio and its services</a></li>
                    <li><a href="#s2">Nature of consultations and no guaranteed outcomes</a></li>
                    <li><a href="#s3">Enquiries, scope and booking confirmation</a></li>
                    <li><a href="#s4">Client information and responsibilities</a></li>
                    <li><a href="#s5">Fees and payment</a></li>
                    <li><a href="#s6">Appointments, rescheduling and client participation</a></li>
                    <li><a href="#s7">Reports, deliverables and timelines</a></li>
                    <li><a href="#s8">Intellectual property and permitted use</a></li>
                    <li><a href="#s9">Confidentiality and privacy</a></li>
                    <li><a href="#s10">Third-party services and website availability</a></li>
                    <li><a href="#s11">Limitation of liability</a></li>
                    <li><a href="#s12">Complaints, governing law and changes</a></li>
        </ol>
    </aside>

    <div class="vp-body">
        <section class="vp-sec" id="s1">
            <h2>1. About the Studio and its services</h2>
            <p>Veda Vastu Design Studio (referred to as “Veda Vastu”, “we”, “us” or “our”) provides traditional Vedic Astrology, Vastu Shastra and integrated Astro-Vastu consultations. Depending on availability and the agreed scope, services may be offered remotely or on-site. Interior design and AI-assisted visualisation content on the website may describe the Studio’s design approach or developing capabilities; a particular design, visualisation or execution service is included only where it is expressly listed in the written proposal or booking confirmation.</p>
            <p>The legal name of the business operating the website and its principal business address: <span class="vp-fill">{{ $legalName }}</span> and <span class="vp-fill">{{ $address }}</span>.</p>
        </section>
        <section class="vp-sec" id="s2">
            <h2>2. Nature of consultations and no guaranteed outcomes</h2>
            <p>Astrology and Vastu are traditional interpretive knowledge systems. Consultations provide cultural, traditional and personal guidance based on the information supplied by the client and the scope agreed. They are not guarantees or predictions of any particular result in health, wealth, relationships, education, career, business, property value or other matters. Results and interpretations may vary by practitioner, tradition and information available.</p>
            <p>Our services are not medical, psychological, legal, financial, architectural, structural, engineering, surveying or construction advice. Do not delay or avoid professional care, safety measures, regulatory approvals or technical inspections based on a consultation. Structural changes, electrical/plumbing work and construction must be assessed by appropriately qualified professionals.</p>
        </section>
        <section class="vp-sec" id="s3">
            <h2>3. Enquiries, scope and booking confirmation</h2>
            <p>An enquiry form is a request for information and does not by itself create a confirmed appointment or professional engagement. We will review the enquiry and, where appropriate, confirm the service scope, fee, format, expected timeline, information required and available appointment options in writing. A booking is confirmed only when we communicate acceptance and, where payment is required, receive the applicable payment.</p>
            <p>The written proposal or booking confirmation will take priority for the specific service if it expressly varies a general provision of these terms, subject always to applicable law.</p>
        </section>
        <section class="vp-sec" id="s4">
            <h2>4. Client information and responsibilities</h2>
            <p>Clients are responsible for providing complete and accurate information relevant to the service, which may include date, time and place of birth; property address or general location; floor plans and dimensions; property orientation; photographs; and household or project requirements. Please identify information that is uncertain. We are not responsible for conclusions affected by inaccurate, incomplete, outdated or incorrectly measured information supplied by the client.</p>
            <p>Clients should only submit personal information or property documents they are authorised to share. Do not submit another person’s birth details or personal information without appropriate authority or consent.</p>
        </section>
        <section class="vp-sec" id="s5">
            <h2>5. Fees and payment</h2>
            <p>Fees, applicable taxes (if any), payment milestones and payment methods will be communicated before a paid booking is confirmed. Payments must be made through the payment method or link authorised by Veda Vastu. Payment processing may be handled by a third-party payment provider under its own terms and privacy practices. We do not ask clients to share card PINs, passwords, OTPs or full payment credentials with us.</p>
            <p>Any additional work, extra property, additional consultation time, travel, accommodation or out-of-scope deliverable will be discussed and approved separately before charges are incurred.</p>
        </section>
        <section class="vp-sec" id="s6">
            <h2>6. Appointments, rescheduling and client participation</h2>
            <p>Appointment date, time, time zone, duration and mode will be stated in the confirmation. Clients should join remote sessions on time and ensure a stable connection and suitable environment. If a client is late, the session may still end at the originally scheduled time unless we agree otherwise.</p>
            <p>Rescheduling and cancellations are governed by the <a href="{{ $go('refund.policy') }}">Refund & Cancellation Policy</a> displayed on the website and supplied with the booking confirmation. Any exception should be agreed in writing.</p>
        </section>
        <section class="vp-sec" id="s7">
            <h2>7. Reports, deliverables and timelines</h2>
            <p>The specific deliverables and estimated delivery dates will be stated in the booking confirmation or proposal. Reports and recommendations are prepared from the information available and the agreed scope. A report is not a certified architectural plan, structural drawing, engineering document, legal opinion or statutory approval. AI-generated or AI-assisted images are conceptual illustrations and may not represent exact dimensions, material performance, construction feasibility or final buildable details.</p>
        </section>
        <section class="vp-sec" id="s8">
            <h2>8. Intellectual property and permitted use</h2>
            <p>Unless otherwise agreed in writing, website text, branding, original report formats, diagrams, visual concepts and other materials created by Veda Vastu remain our intellectual property or are used under licence. After full payment, the client receives a personal, non-exclusive, non-transferable licence to use the deliverables for the property or purpose identified in the engagement. They may not resell, publish, reproduce commercially, alter and redistribute, or present the materials as their own professional work without our written permission.</p>
            <p>Clients retain ownership of materials they supply, while granting us permission to use those materials only as reasonably necessary to assess and deliver the agreed service, subject to the <a href="{{ $go('privacy.policy') }}">Privacy Policy</a>.</p>
        </section>
        <section class="vp-sec" id="s9">
            <h2>9. Confidentiality and privacy</h2>
            <p>We handle client information in accordance with the <a href="{{ $go('privacy.policy') }}">Privacy Policy</a>. Please do not send highly sensitive information through an ordinary enquiry form. Where detailed birth data, floor plans or photographs are required, we will explain the appropriate submission method.</p>
        </section>
        <section class="vp-sec" id="s10">
            <h2>10. Third-party services and website availability</h2>
            <p>The website may link to or rely on third-party services, including payment processors, email, hosting, analytics or video platforms. Those services are governed by their own terms. We do not control third-party systems and are not responsible for their independent content, policies or outages. We will take reasonable steps to keep the website available but do not guarantee uninterrupted or error-free access.</p>
        </section>
        <section class="vp-sec" id="s11">
            <h2>11. Limitation of liability</h2>
            <p>To the extent permitted by applicable law, Veda Vastu is not liable for indirect, incidental, special or consequential loss, or for decisions made by a client or third party based on an interpretation or recommendation. Nothing in these terms excludes or limits liability that cannot lawfully be excluded or limited, including applicable consumer rights, liability for fraud or wilful misconduct, or remedies for deficient services where provided by law.</p>
        </section>
        <section class="vp-sec" id="s12">
            <h2>12. Complaints, governing law and changes</h2>
            <p>Please contact us first using the details in the <a href="{{ $go('support.policy') }}">Support Policy</a>. These terms are governed by the laws of India. Subject to mandatory consumer protections and applicable jurisdiction rules, disputes shall be subject to the competent courts in <span class="vp-fill">{{ $jurisdiction }}</span>. We may update these terms from time to time; the version applicable to a booking will be the version presented at the time of confirmation, unless a change is required by law or agreed with the client.</p>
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
