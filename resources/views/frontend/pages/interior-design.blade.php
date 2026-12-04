@extends('frontend.layouts.app')

@section('title', 'Interior Design | Veda Vastu Design Studio')
@section('meta_description', 'Contemporary interior design and AI visualisation shaped by Vastu Shastra and Vedic wisdom for residential, commercial, and wellness spaces.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<div class="va" id="va-interior">
<section class="vh-banner">
<div class="vh-bg" role="img" aria-label="Contemporary living room with Vastu mandala wall art"></div>
<div class="va-wrap vh-cols">
<div class="vh-text">
<p class="va-eyebrow">Interior Design</p>
<h1>Spaces Designed Around You.</h1>
<p>A beautiful interior is not simply about furniture, finishes and colours. It is about creating an environment that reflects the people who live in it. Our design vision brings together contemporary interior aesthetics and the traditional principles of Vastu Shastra.</p>
<a class="va-btn" href="{{ route('appoinment') }}">Discuss Your Project &rarr;</a>
</div>
<div class="vh-gridbox"><svg class="va-grid" viewBox="0 0 350 350" role="img" aria-label="Illustrative floor plan"><path pathLength="1" d="M30 40H320V310H30Z"/><path pathLength="1" d="M180 40V130M180 170V310"/><path pathLength="1" d="M30 180H100M140 180H180"/><path pathLength="1" d="M180 200H240M280 200H320"/><path pathLength="1" d="M55 65H135V125H55Z"/><path pathLength="1" d="M55 82H135"/><path pathLength="1" d="M215 75a35 35 0 1 0 70 0a35 35 0 1 0 -70 0"/><path pathLength="1" d="M55 225H150V285H55Z"/><path pathLength="1" d="M55 240H150"/><path pathLength="1" d="M205 235H295V280H205Z"/></svg></div>
</div>
</section>

<section>
<div class="va-wrap">
<div class="va-head va-anim">
<h2>Our Design Philosophy</h2>
<p>We believe that good design should be visually refined, functionally intelligent and thoughtfully planned.</p>
</div>
<div class="va-cards">
<article class="va-card va-anim" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="19"/><path d="M31 15l-4 12-10 6 4-12z"/></svg><h3>Vastu-Informed Space Planning</h3><p>Considering directional and spatial principles during planning.</p></article>
<article class="va-card va-anim" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M6 22L24 7l18 15M11 19v22h26V19"/><path d="M20 41V29h8v12"/></svg><h3>Personalised Room Concepts</h3><p>Understanding the lifestyle and needs of the occupants.</p></article>
<article class="va-card va-anim" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="18" cy="19" r="11"/><circle cx="31" cy="19" r="11"/><circle cx="24" cy="31" r="11"/></svg><h3>Colour and Material Selection</h3><p>A balanced visual language through textures, finishes and colours.</p></article>
<article class="va-card va-anim" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 5v9M14 26c0-16 20-16 20 0zM20 31h8M10 42h28M16 42v-6h16v6"/></svg><h3>Furniture and Lighting Concepts</h3><p>Comfort, functionality and atmosphere.</p></article>
<article class="va-card va-anim" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M10 42V7h28v35M5 42h38M17 15h4M27 15h4M17 24h4M27 24h4M20 42v-9h8v9"/></svg><h3>Residential Interior Concepts</h3><p>Thoughtful design approaches for homes and apartments.</p></article>
<article class="va-card va-anim" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M6 8h36v26H6zM18 42h12M24 34v8"/><path d="M24 13l8 4v9l-8 4-8-4v-9zM16 17l8 4 8-4M24 21v9"/></svg><h3>AI Visualisation</h3><p>Helping clients explore design possibilities through visual representations.</p></article>
</div>
</div>
</section>

<section style="padding-top:0">
<div class="va-wrap">
<div class="va-head va-anim"><h2>Design Concepts</h2></div>
{{-- Replace each box with an <img>. Label AI or sample images as "Concept visual". --}}
<div class="va-photos"><div class="va-ph va-anim" style="--d:0ms">Living room photo</div><div class="va-ph va-anim" style="--d:120ms">Bedroom photo</div><div class="va-ph va-anim" style="--d:240ms">Study / Workspace photo</div></div>
</div>
</section>

<section class="va-dark">
<div class="va-wrap va-head va-anim" style="margin-bottom:0">
<p style="font:italic 500 clamp(24px,3vw,34px)/1.45 'Cormorant Garamond',Georgia,serif;margin:0">Our vision is to create spaces where traditional wisdom and contemporary design can coexist naturally.</p>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim">
<p>Detailed design execution, project scope and availability can be discussed individually.</p>
<a class="va-btn" href="{{ route('appoinment') }}">Discuss Your Project &rarr;</a>
</div>
</section>
</div>

<script>
(function () {
    var page = document.getElementById('va-interior');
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
