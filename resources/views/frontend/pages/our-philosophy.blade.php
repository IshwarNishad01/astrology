@extends('frontend.layouts.app')

@section('title', 'Our Philosophy | Veda Vastu Design Studio')
@section('meta_description', 'Learn the philosophy behind Veda Vastu Design Studio — designing thoughtful spaces that honour both the architecture and the people who inhabit it.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<div class="va" id="va-philosophy">
<section class="va-hero" style="text-align:center">
<div class="va-wrap">
<p class="va-eyebrow">Our Philosophy</p>
<h1>More Than Spaces. A Deeper Understanding of Living.</h1>
<p style="max-width:760px;margin:0 auto">We believe a home is more than walls, furniture and architecture. It is where relationships grow, memories are created and everyday life unfolds. Our philosophy is rooted in the understanding that people and spaces should be considered together.</p>
</div>
</section>

<section>
<div class="va-wrap">
<div class="va-cards">
<article class="va-card va-anim" style="--d:0ms"><h3>Vastu Shastra</h3><p>Vastu Shastra offers a traditional framework for understanding directions, spatial organisation and the five elements.</p></article>
<article class="va-card va-anim" style="--d:120ms"><h3>Vedic Astrology</h3><p>Vedic Astrology offers a traditional framework for understanding an individual&rsquo;s birth chart and life tendencies.</p></article>
<article class="va-card va-anim" style="--d:240ms"><h3>Interior Design</h3><p>Thoughtful interior design brings functionality, comfort and visual expression into the environment.</p></article>
</div>
<div class="va-head va-anim" style="margin:40px auto 0">
<p>When these disciplines are thoughtfully considered together, they offer a distinctive approach to creating personalised living environments.</p>
</div>
</div>
</section>

<section style="background:#ebe5d8">
<div class="va-wrap">
<div class="va-head va-anim"><h2>Our Core Beliefs</h2></div>
<div class="va-cards">
<article class="va-card va-anim" style="--d:0ms"><h3>People Before Spaces</h3><p>Every space should be understood in relation to the people who inhabit it.</p></article>
<article class="va-card va-anim" style="--d:120ms"><h3>Wisdom with Purpose</h3><p>Ancient knowledge should be approached thoughtfully and applied with practical understanding.</p></article>
<article class="va-card va-anim" style="--d:240ms"><h3>Design with Intention</h3><p>Aesthetics, functionality and spatial planning should work together.</p></article>
<article class="va-card va-anim" style="--d:360ms"><h3>Personalisation Over Templates</h3><p>Every individual, family and property deserves an approach that considers its own requirements.</p></article>
</div>
</div>
</section>

<section class="va-dark">
<div class="va-wrap va-head va-anim" style="margin-bottom:0">
<p style="font:italic 500 clamp(24px,3vw,34px)/1.45 'Cormorant Garamond',Georgia,serif;margin:0">We don&rsquo;t simply look at how a space is designed. We look at how that space is experienced by the people who live in it.</p>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim"><a class="va-btn" href="{{ route('appointment') }}">Book a Private Consultation &rarr;</a></div>
</section>
</div>

<script>
(function () {
    var page = document.getElementById('va-philosophy');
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
