@extends('frontend.layouts.app')

@section('title', 'Vedic Astrology | Veda Vastu Design Studio')
@section('meta_description', 'Personalised Vedic Astrology and birth chart consultations integrated with spatial and Vastu planning for clarity and alignment.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<div class="va" id="va-astro">
<section class="vh-banner">
<div class="vh-bg" role="img" aria-label="Vedic Astrology zodiac wheel, birth chart and armillary sphere"></div>
<div class="va-wrap vh-cols">
<div class="vh-text">
<p class="va-eyebrow">Vedic Astrology</p>
<h1>Understanding the Individual Behind the Journey.</h1>
<p>Vedic Astrology, also known as Jyotisha, is a traditional Indian system that interprets planetary positions at the time of birth. A birth chart offers a framework for exploring an individual&rsquo;s personality, tendencies, strengths, challenges and different areas of life.</p>
<a class="va-btn" href="{{ route('appointment') }}">Book a Personal Astrology Consultation &rarr;</a>
</div>
<div class="vh-gridbox"><svg class="va-grid" viewBox="0 0 350 350" role="img" aria-label="Illustrative birth chart showing twelve houses"><path class="va-core" style="fill:#B4935D;stroke:none" d="M175 25L250 100L175 175L100 100Z"/><path pathLength="1" d="M25 25H325V325H25Z"/><path pathLength="1" d="M25 25L325 325"/><path pathLength="1" d="M325 25L25 325"/><path pathLength="1" d="M175 25L325 175L175 325L25 175Z"/><text x="175" y="105">1</text><text x="100" y="65">2</text><text x="60" y="105">3</text><text x="100" y="180">4</text><text x="60" y="255">5</text><text x="100" y="295">6</text><text x="175" y="255">7</text><text x="250" y="295">8</text><text x="290" y="255">9</text><text x="250" y="180">10</text><text x="290" y="105">11</text><text x="250" y="65">12</text></svg></div>
</div>
</section>

<section>
<div class="va-wrap va-head va-anim" style="margin-bottom:0">
<p>At Veda Vastu Design Studio, we offer personalised Vedic Astrology consultations with an emphasis on clarity, thoughtful interpretation and practical guidance.</p>
</div>
</section>

<section style="padding-top:0">
<div class="va-wrap">
<div class="va-head va-anim"><h2>Areas of Consultation</h2></div>
<div class="va-cards">
<article class="va-card va-anim" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M7 7h34v34H7zM7 7l34 34M41 7L7 41M24 7l17 17-17 17L7 24z"/></svg><h3>Birth Chart Analysis</h3><p>Lagna, planetary placements and house influences.</p></article>
<article class="va-card va-anim" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M7 16h34v24H7zM18 16V9h12v7M7 27h34"/></svg><h3>Career and Profession</h3><p>Professional tendencies, opportunities and direction.</p></article>
<article class="va-card va-anim" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="18" cy="24" r="11"/><circle cx="30" cy="24" r="11"/></svg><h3>Relationships and Family</h3><p>Relationship patterns and important life themes.</p></article>
<article class="va-card va-anim" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true"><ellipse cx="24" cy="13" rx="14" ry="6"/><path d="M10 13v22c0 8 28 8 28 0V13M10 24c0 8 28 8 28 0"/></svg><h3>Wealth and Finances</h3><p>Traditional astrological interpretation of financial tendencies.</p></article>
<article class="va-card va-anim" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="6"/><ellipse cx="24" cy="24" rx="20" ry="11"/><circle cx="43" cy="21" r="2"/></svg><h3>Dasha and Transit Analysis</h3><p>Planetary periods and significant transits.</p></article>
<article class="va-card va-anim" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="19"/><path d="M18 19c0-8 12-8 12 0 0 5-6 5-6 10M24 35v1"/></svg><h3>Personal Guidance</h3><p>Exploring important questions through the birth chart.</p></article>
</div>
</div>
</section>

<section class="va-dark">
<div class="va-wrap va-head va-anim" style="margin-bottom:0">
<p style="font:italic 500 clamp(24px,3vw,32px)/1.45 'Cormorant Garamond',Georgia,serif;margin:0">Astrology should encourage understanding, awareness and informed reflection. Our consultations aim to explain astrological interpretations in a clear and personalised manner rather than offering unrealistic promises.</p>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim">
<h2>Begin with Your Birth Chart</h2>
<a class="va-btn" href="{{ route('appointment') }}">Book a Personal Astrology Consultation &rarr;</a>
</div>
</section>
</div>

<script>
(function () {
    var page = document.getElementById('va-astro');
    if (!('IntersectionObserver' in window)) return;
    page.classList.add('va-js');
    var watcher = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('va-in');
                watcher.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });
    page.querySelectorAll('.va-anim').forEach(function (el) { watcher.observe(el); });
})();
</script>
@endsection
