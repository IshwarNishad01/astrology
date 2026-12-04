@extends('frontend.layouts.app')

@section('title', 'Insights | Veda Vastu Design Studio')
@section('meta_description', 'Educational articles, guides, and insights on Vastu Shastra, Vedic Astrology, and thoughtful contemporary spatial design.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<div class="va" id="va-insights">
<section class="vh-banner">
<div class="vh-bg" role="img" aria-label="Open Vedic manuscript with sacred geometry, books and warm lamp"></div>
<div class="va-wrap">
<div class="vh-text">
<p class="va-eyebrow">Insights</p>
<h1>Knowledge That Connects Tradition and Modern Living.</h1>
<p>Explore ideas, perspectives and practical discussions from the worlds of Vedic Astrology, Vastu Shastra and thoughtful interior design. Our Insights section aims to make traditional knowledge accessible and relevant to contemporary lifestyles.</p>
</div>
</div>
</section>

<section>
<div class="va-wrap">
<div class="va-cards">
<article class="va-card va-anim" style="--d:0ms"><h3>Vastu Shastra</h3><ul><li>Understanding the Brahmasthan<small>Article coming soon</small></li><li>The Five Elements<small>Article coming soon</small></li><li>The 45 Devatas<small>Article coming soon</small></li><li>Vastu considerations before buying a property<small>Article coming soon</small></li></ul></article>
<article class="va-card va-anim" style="--d:120ms"><h3>Vedic Astrology</h3><ul><li>Importance of Lagna<small>Article coming soon</small></li><li>The Twelve Houses<small>Article coming soon</small></li><li>Planetary periods<small>Article coming soon</small></li><li>The Moon in Vedic Astrology<small>Article coming soon</small></li></ul></article>
<article class="va-card va-anim" style="--d:0ms"><h3>Astro-Vastu</h3><ul><li>What Is Astro-Vastu?<small>Article coming soon</small></li><li>Considering the individual alongside the property<small>Article coming soon</small></li><li>Birth charts and spatial planning<small>Article coming soon</small></li><li>The Veda Personal Space Blueprint explained<small>Article coming soon</small></li></ul></article>
<article class="va-card va-anim" style="--d:120ms"><h3>Interior Design</h3><ul><li>Vastu in modern interior planning<small>Article coming soon</small></li><li>Functional living spaces<small>Article coming soon</small></li><li>Light, colour and materials<small>Article coming soon</small></li><li>AI visualisation in interior concepts<small>Article coming soon</small></li></ul></article>
</div>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim"><a class="va-btn" href="{{ route('appoinment') }}">Book a Private Consultation &rarr;</a></div>
</section>
</div>

<script>
(function () {
    var page = document.getElementById('va-insights');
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
