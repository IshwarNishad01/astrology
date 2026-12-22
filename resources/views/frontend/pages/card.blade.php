<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#183b32">
<title>Veda Vastu Design Studio | Digital Card</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--green:#183b32;--deep:#102a24;--gold:#c5a66a;--cream:#f7f4ed;--muted:#69766f}
*{box-sizing:border-box}
body{margin:0;background:#e9e8e1;color:#26352e;font-family:"DM Sans",sans-serif}
.card-shell{max-width:520px;min-height:100vh;margin:auto;background:var(--cream);box-shadow:0 0 40px #142b241c;overflow:hidden}
.topbar{height:7px;background:linear-gradient(90deg,var(--gold),#ead8a9,var(--gold))}
.brand-row{padding:24px 26px 10px;display:flex;justify-content:space-between;align-items:center}
.brand{font-family:"Playfair Display",serif;color:var(--green);font-size:21px;letter-spacing:1.5px;font-weight:700}
.brand small{display:block;font:500 9px "DM Sans",sans-serif;letter-spacing:3px;color:#8a7448;margin-top:2px}
.pill{font-size:10px;letter-spacing:1px;text-transform:uppercase;color:#6d785f;border:1px solid #d8d4c8;border-radius:30px;padding:7px 10px}
.hero{margin:14px 18px 0;border-radius:5px;min-height:420px;position:relative;overflow:hidden;color:white;background:linear-gradient(180deg,#102a2430 0%,#102a24e8 100%),url("https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1100&q=85") center/cover;display:flex;align-items:end}
.hero-content{padding:30px 25px 28px}
.eyebrow{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:#e2c98e;font-weight:700}
h1,h2,h3{font-family:"Playfair Display",serif}
.hero h1{font-size:clamp(37px,9vw,51px);line-height:1.08;margin:13px 0}
.hero p{font-size:13px;line-height:1.75;color:#e8e9e1;max-width:390px;margin-bottom:20px}
.btn-main{display:inline-flex;align-items:center;justify-content:center;background:var(--gold);color:#172d26;border-radius:3px;padding:13px 17px;font-size:12px;font-weight:700;text-decoration:none;border:1px solid var(--gold)}
.btn-main:hover{background:transparent;color:#f6e5b9}
.quick-actions{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;padding:20px 18px 25px}
.action{border:1px solid #dedacd;background:#fff;color:var(--green);text-align:center;text-decoration:none;padding:13px 4px;border-radius:4px;font-size:10px;font-weight:600}
.action .ico{display:block;font-size:19px;margin-bottom:6px}
.section{padding:27px 24px}
.section-kicker{color:#9a7b43;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase}
.section h2{font-size:29px;color:var(--green);margin:7px 0 10px}
.intro{font-size:13px;line-height:1.8;color:var(--muted)}
.services{display:grid;grid-template-columns:1fr;gap:10px;margin-top:18px}
.service{display:flex;gap:15px;align-items:center;background:#fff;border:1px solid #e7e2d6;padding:15px;border-radius:4px}
.service-icon{width:43px;height:43px;flex:0 0 43px;border-radius:50%;background:#f1ead9;color:#987b48;display:grid;place-items:center;font-size:20px}
.service h3{font-size:18px;color:var(--green);margin:0 0 3px}
.service p{font-size:11px;color:var(--muted);margin:0;line-height:1.5}
.blueprint{margin:6px 18px 22px;background:var(--green);color:white;padding:27px 23px;border-radius:4px;position:relative}
.blueprint .section-kicker{color:#dfc58d}
.blueprint h2{font-size:28px;color:#f5e9cd;margin:8px 0}
.blueprint p{font-size:12px;line-height:1.75;color:#d7e0d9;margin:0}
.steps{display:flex;flex-wrap:wrap;gap:7px;margin-top:17px}
.steps span{font-size:10px;border:1px solid #6d8277;padding:7px 9px;border-radius:30px;color:#f0e6d1}
.contact{background:#eee9dd;padding:27px 24px}
.contact h2{font-size:28px;color:var(--green)}
.contact p{font-size:12px;color:var(--muted);line-height:1.7}
.contact-link{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #dcd6c9;color:#2e4238;text-decoration:none;font-size:12px}
.contact-link b{display:block;font-size:9px;text-transform:uppercase;letter-spacing:1px;color:#8d794f;margin-bottom:2px}
.contact-link .symbol{font-size:18px;width:26px;text-align:center}
.form-wrap{padding:26px 24px}
.form-wrap h2{font-size:28px;color:var(--green)}
.form-control,.form-select{border-radius:3px;border:1px solid #dcd8cd;padding:12px;font-size:12px;background:#fff}
.form-control:focus,.form-select:focus{border-color:var(--gold);box-shadow:0 0 0 .15rem #c5a66a25}
.btn-submit{width:100%;background:var(--green);color:white;border:0;border-radius:3px;padding:14px;font-size:12px;font-weight:700}
.btn-submit:hover{background:var(--deep)}
footer{background:var(--deep);color:#cdd5cf;text-align:center;padding:23px 20px 80px;font-size:10px;line-height:1.7}
footer strong{font-family:"Playfair Display",serif;color:#e2ca95;font-size:16px}
.sticky-cta{position:fixed;bottom:0;left:50%;transform:translateX(-50%);width:min(520px,100%);display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:10px 14px;background:#f7f4edf2;backdrop-filter:blur(12px);border-top:1px solid #ddd7c8;z-index:10}
.sticky-cta a{padding:12px 8px;text-align:center;border-radius:3px;text-decoration:none;font-size:11px;font-weight:700}
.whatsapp{background:#208b59;color:white}.book{background:var(--green);color:white}
@media(min-width:700px){body{padding:24px 0}.card-shell{border-radius:8px;min-height:auto}.sticky-cta{bottom:24px;border-radius:5px;width:490px}}
</style>
</head>
<body>
<main class="card-shell">
<div class="topbar"></div>
<div class="brand-row">
  <div class="brand">VEDA VASTU<small>DESIGN STUDIO</small></div>
  <span class="pill">India · Global Consultancy</span>
</div>

<header class="hero">
  <div class="hero-content">
    <div class="eyebrow">Astrology · Vastu · Interior Design</div>
    <h1>A Home That<br>Understands You.</h1>
    <p>Where Vedic wisdom meets intelligent design. Personalised spaces shaped around the people who live in them.</p>
    <a class="btn-main" href="https://vedavastudesign.com/" target="_blank" rel="noopener">Explore Our Studio&nbsp; ↗</a>
  </div>
</header>

<nav class="quick-actions" aria-label="Quick actions">
  <a class="action" href="tel:+918926273155"><span class="ico">☎</span>Call Us</a>
  <a class="action" href="https://wa.me/918926273155" target="_blank" rel="noopener"><span class="ico">◉</span>WhatsApp</a>
  <a class="action" href="mailto:kintalasudhakar24@gmail.com"><span class="ico">✉</span>Email</a>
  <button class="action" onclick="saveContact()" style="border:1px solid #dedacd"><span class="ico">＋</span>Save Contact</button>
</nav>

<section class="section">
  <div class="section-kicker">A holistic approach</div>
  <h2>More Than Interior Design.</h2>
  <p class="intro">A beautiful home is more than walls and furniture. It is a space where people grow, relationships evolve and everyday experiences unfold. Our approach brings together three connected dimensions.</p>
  <div class="services">
    <article class="service"><div class="service-icon">✧</div><div><h3>Vedic Astrology</h3><p>The individual behind the space — personal insight through Vedic wisdom.</p></div></article>
    <article class="service"><div class="service-icon">⌂</div><div><h3>Vastu Shastra</h3><p>The wisdom of space — thoughtful spatial planning and Vastu mapping.</p></div></article>
    <article class="service"><div class="service-icon">◇</div><div><h3>Interior Design</h3><p>The art of thoughtful living — functional, personal and contemporary spaces.</p></div></article>
  </div>
</section>

<section class="blueprint">
  <div class="section-kicker">Our signature methodology</div>
  <h2>The Veda Personal<br>Space Blueprint</h2>
  <p>One home. Every individual. A thoughtful design. An integrated journey connecting the people, purpose and potential of your space.</p>
  <div class="steps"><span>Property Assessment</span><span>Vastu Mapping</span><span>Birth Chart</span><span>Spatial Planning</span><span>Design & AI Visualisation</span></div>
</section>

<section class="contact">
  <div class="section-kicker">Let’s connect</div>
  <h2>Begin Your Design Journey.</h2>
  <p>Consultations are available remotely and in person, in India and across the world.</p>
  <a class="contact-link" href="tel:+918926273155"><span class="symbol">☎</span><span><b>Phone</b>+91 89262 73155</span></a>
  <a class="contact-link" href="mailto:kintalasudhakar24@gmail.com"><span class="symbol">✉</span><span><b>Email</b>kintalasudhakar24@gmail.com</span></a>
  <a class="contact-link" href="https://vedavastudesign.com/" target="_blank" rel="noopener"><span class="symbol">↗</span><span><b>Website</b>vedavastudesign.com</span></a>
  <a class="contact-link" href="https://maps.google.com/?q=Maruti+Residency+Amlidih+Raipur" target="_blank" rel="noopener"><span class="symbol">⌖</span><span><b>Studio</b>Maruti Residency, Amlidih, Raipur 492001</span></a>
</section>

<section class="form-wrap">
  <div class="section-kicker">Personal consultation</div>
  <h2>Send an Enquiry.</h2>
  <p class="intro">Share a few details and the team can get back to you.</p>
  <form id="enquiryForm">
    <div class="mb-2"><input class="form-control" required placeholder="Your name"></div>
    <div class="mb-2"><input class="form-control" type="tel" required placeholder="Mobile number"></div>
    <div class="mb-2"><input class="form-control" type="email" placeholder="Email address"></div>
    <div class="mb-2"><select class="form-select" required><option value="">Interested in...</option><option>Vedic Astrology</option><option>Vastu Shastra</option><option>Interior Design</option><option>Astro-Vastu Consultation</option><option>Other Enquiry</option></select></div>
    <div class="mb-3"><textarea class="form-control" rows="3" placeholder="Tell us briefly about your requirement"></textarea></div>
    <button class="btn-submit" type="submit">Submit Enquiry&nbsp; →</button>
  </form>
  <p class="mt-3 mb-0" style="font-size:10px">Demo preview: enquiry form needs backend integration before launch.</p>
</section>

<footer>
  <strong>VEDA VASTU DESIGN STUDIO</strong><br>
  Where Vedic Wisdom Meets Intelligent Design.<br><br>
  Vastu and astrology guidance is a traditional, interpretive design approach. No specific outcome is guaranteed and it does not replace qualified professional advice.<br><br>
  © <span id="year"></span> Veda Vastu Design Studio
</footer>
</main>

<div class="sticky-cta">
  <a class="whatsapp" href="https://wa.me/918926273155?text=Hello%20Veda%20Vastu%20Design%20Studio%2C%20I%20would%20like%20to%20know%20more." target="_blank" rel="noopener">WhatsApp Us</a>
  <a class="book" href="https://vedavastudesign.com/" target="_blank" rel="noopener">Book Consultation</a>
</div>

<script>
document.getElementById('year').textContent = new Date().getFullYear();
function saveContact(){
 const vcard = `BEGIN:VCARD
VERSION:3.0
FN:Veda Vastu Design Studio
ORG:Veda Vastu Design Studio
TEL;TYPE=WORK,CELL:+918926273155
EMAIL: kintalasudhakar24@gmail.com
URL:https://vedavastudesign.com/
ADR:;;Maruti Residency, Amlidih;Raipur;;492001;India
END:VCARD`;
 const blob=new Blob([vcard],{type:'text/vcard'});
 const url=URL.createObjectURL(blob);
 const a=document.createElement('a');a.href=url;a.download='veda-vastu-design-studio.vcf';a.click();
 URL.revokeObjectURL(url);
}
document.getElementById('enquiryForm').addEventListener('submit',function(e){
 e.preventDefault();
 alert('This is a design preview. Connect this form to the website backend to store enquiries.');
});
</script>
</body>
</html>
