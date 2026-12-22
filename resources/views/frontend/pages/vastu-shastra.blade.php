@extends('frontend.layouts.app')

@section('title', 'Vastu Shastra | Veda Vastu Design Studio')
@section('meta_description', 'Remote and on-site Vastu Shastra consultations for homes and commercial spaces. Practical spatial alignment without structural demolition.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">


<div class="va" id="va-vastu">
<section class="vh-banner">
<div class="vh-bg" role="img" aria-label="Brass compass on a floor plan with a lamp and Ganesha idol"></div>
<div class="va-wrap vh-cols">
<div class="vh-text">
<p class="va-eyebrow">Vastu Shastra</p>
<h1>The Wisdom of Space. The Art of Balance.</h1>
<p>Vastu Shastra is an ancient Indian knowledge system concerned with the relationship between built environments, directions, spatial organisation and the five elements. We approach Vastu through a structured assessment of the property, its orientation, layout and functional use.</p>
<a class="va-btn" href="{{ route('appointment') }}">Book a Private Consultation &rarr;</a>
</div>
<div class="vh-gridbox"><svg class="va-grid" viewBox="0 0 350 350" role="img" aria-label="Illustrative Vastu grid with the central Brahmasthan">
<rect class="va-core" x="130" y="130" width="90" height="90"/><path pathLength="1" d="M40 40v270M40 40h270"/><path pathLength="1" d="M70 40v270M40 70h270"/><path pathLength="1" d="M100 40v270M40 100h270"/><path pathLength="1" d="M130 40v270M40 130h270"/><path pathLength="1" d="M160 40v270M40 160h270"/><path pathLength="1" d="M190 40v270M40 190h270"/><path pathLength="1" d="M220 40v270M40 220h270"/><path pathLength="1" d="M250 40v270M40 250h270"/><path pathLength="1" d="M280 40v270M40 280h270"/><path pathLength="1" d="M310 40v270M40 310h270"/>
<text x="175" y="25">N</text><text x="332" y="181">E</text><text x="175" y="340">S</text><text x="18" y="181">W</text>
<text class="va-mid" x="175" y="179">Brahmasthan</text></svg></div>
</div>
</section>

<section>
<div class="va-wrap">
<div class="va-head va-anim"><h2>Our Vastu Consultation Includes</h2></div>
<div class="va-cards">
<article class="va-card va-anim" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="19"/><path d="M31 15l-4 12-10 6 4-12z"/></svg><h3>Directional Analysis</h3><p>Understanding the orientation and directional zones of the property.</p></article>
<article class="va-card va-anim" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M7 7h34v34H7zM18 7v34M30 7v34M7 18h34M7 30h34"/></svg><h3>Vastu Gridding</h3><p>Mapping the property using an appropriate Vastu grid.</p></article>
<article class="va-card va-anim" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 5l18 13-7 22H13L6 18z"/><circle cx="24" cy="25" r="6"/></svg><h3>Five-Element Alignment</h3><p>Studying the traditional relationship between Earth, Water, Fire, Air and Space.</p></article>
<article class="va-card va-anim" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M7 7h34v34H7z"/><path d="M18 18h12v12H18z"/></svg><h3>Brahmasthan Assessment</h3><p>Evaluating the central zone of the property.</p></article>
<article class="va-card va-anim" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="19"/><circle cx="24" cy="24" r="10"/><path d="M24 5v38M5 24h38M11 11l26 26M37 11L11 37"/></svg><h3>45 Devata Framework</h3><p>Studying the traditional Vastu Purusha Mandala and its directional divisions.</p></article>
<article class="va-card va-anim" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M7 8h34v32H7zM24 8v12M24 28v12M7 24h10M31 24h10"/></svg><h3>Room and Space Assessment</h3><p>Reviewing the placement and functional use of important areas.</p></article>
<article class="va-card va-anim" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="19"/><path d="M15 25l6 6 12-13"/></svg><h3>Practical Recommendations</h3><p>Suggesting suitable modifications and non-demolition remedies wherever appropriate.</p></article>
</div>
</div>
</section>

<section class="va-dark">
<div class="va-wrap">
<h2 class="va-anim">The Five Elements</h2>
<ul><li class="va-anim" style="--d:0ms">Earth</li><li class="va-anim" style="--d:120ms">Water</li><li class="va-anim" style="--d:240ms">Fire</li><li class="va-anim" style="--d:360ms">Air</li><li class="va-anim" style="--d:480ms">Space</li></ul>
</div>
</section>

<section>
<div class="va-wrap va-head va-anim" style="margin-bottom:0">
<p>We believe Vastu recommendations should be practical, clearly explained and considerate of the existing structure. Whether it is a new home, an existing residence or a commercial property, our objective is to help clients understand their space and make informed decisions.</p>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim">
<h2>Consultation Options</h2>
<p>Remote Vastu Consultation | On-Site Vastu Assessment</p>
<a class="va-btn" href="{{ route('appointment') }}">Book a Private Consultation &rarr;</a>
</div>
</section>
</div>

<script>
(function () {
    var page = document.getElementById('va-vastu');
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
