@extends('frontend.layouts.app')

@section('title', 'Portfolio | Veda Vastu Design Studio')
@section('meta_description', 'Explore Veda Vastu Design Studio portfolio — residential spaces, Vastu layout studies, Astro-Vastu concepts, interior design, and AI visualisation.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<div class="va" id="va-portfolio">
<section class="vh-banner">
<div class="vh-bg" role="img" aria-label="Modern architectural villa with warm evening lighting and landscaped garden"></div>
<div class="va-wrap">
<div class="vh-text">
<p class="va-eyebrow">Portfolio</p>
<h1>Ideas, Spaces and Thoughtful Transformations.</h1>
<p>Explore our approach to spatial planning, Vastu assessment and contemporary design concepts. Our portfolio will showcase selected work and visual studies that demonstrate how traditional principles and modern design thinking can come together.</p>
</div>
</div>
</section>

<section>
<div class="va-wrap">
<div class="va-layout">
<div class="va-filters" role="group" aria-label="Project categories">
<button type="button" data-filter="all" aria-pressed="true">All Projects</button>
<button type="button" data-filter="0" aria-pressed="false">Residential Spaces</button>
<button type="button" data-filter="1" aria-pressed="false">Vastu Layout Studies</button>
<button type="button" data-filter="2" aria-pressed="false">Astro-Vastu Spatial Concepts</button>
<button type="button" data-filter="3" aria-pressed="false">Interior Design Concepts</button>
<button type="button" data-filter="4" aria-pressed="false">AI Visualisation</button>
<button type="button" data-filter="5" aria-pressed="false">Commercial Spaces</button>
</div>
{{-- Add only completed work, genuine case studies, or projects clearly labelled "Concept". Images below are conceptual/AI-generated and labelled as such. --}}
<div class="va-cards">
<article class="va-card va-anim" data-cat="0" style="--d:0ms"><div class="va-ph">Visuals Coming Soon</div><h3>Residential Spaces</h3><p>Project details coming soon.</p></article>
<article class="va-card va-anim" data-cat="1" style="--d:120ms"><div class="va-ph">Visuals Coming Soon</div><h3>Vastu Layout Studies</h3><p>Project details coming soon.</p></article>
<article class="va-card va-anim" data-cat="2" style="--d:240ms"><div class="va-ph">Visuals Coming Soon</div><h3>Astro-Vastu Spatial Concepts</h3><p>Project details coming soon.</p></article>
<article class="va-card va-anim" data-cat="3" style="--d:0ms"><div class="va-ph">Visuals Coming Soon</div><h3>Interior Design Concepts</h3><p>Project details coming soon.</p></article>
<article class="va-card va-anim" data-cat="4" style="--d:120ms"><div class="va-ph">Visuals Coming Soon</div><h3>AI Visualisation</h3><p>Project details coming soon.</p></article>
<article class="va-card va-anim" data-cat="5" style="--d:240ms"><div class="va-ph">Visuals Coming Soon</div><h3>Commercial Spaces</h3><p>Project details coming soon.</p></article>
</div>
</div>
</div>
</section>

<section style="background:#ebe5d8">
<div class="va-wrap">
<div class="va-head va-anim" style="text-align:center">
<p class="va-eyebrow">Case Study Structure</p>
<h2>What Each Project Shows</h2>
</div>
<div class="va-shows">
<div class="va-show-card va-anim" style="--d:0ms"><span>01</span><h3>Project Overview</h3><p>Scope, goals, and the vision behind the space.</p></div>
<div class="va-show-card va-anim" style="--d:80ms"><span>02</span><h3>Property &amp; Orientation</h3><p>Property type, layout, and directional alignment, where relevant.</p></div>
<div class="va-show-card va-anim" style="--d:160ms"><span>03</span><h3>Design or Vastu Challenge</h3><p>Key spatial, functional, or energetic constraints addressed.</p></div>
<div class="va-show-card va-anim" style="--d:240ms"><span>04</span><h3>Assessment &amp; Approach</h3><p>How Vedic principles and design thinking guided the analysis.</p></div>
<div class="va-show-card va-anim" style="--d:320ms"><span>05</span><h3>Conceptual Recommendations</h3><p>Practical layout, zoning, and material suggestions.</p></div>
<div class="va-show-card va-anim" style="--d:400ms"><span>06</span><h3>Design Visualisation</h3><p>Final conceptual or spatial renders, where available.</p></div>
</div>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim"><a class="va-btn" href="{{ route('appointment') }}">Book a Private Consultation &rarr;</a></div>
</section>
</div>

<script>
(function () {
    var page = document.getElementById('va-portfolio');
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
<script>
(function () {
    var buttons = document.querySelectorAll('#va-portfolio .va-filters button');
    var projects = document.querySelectorAll('#va-portfolio [data-cat]');
    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === button); });
            projects.forEach(function (p) {
                p.hidden = button.dataset.filter !== 'all' && p.dataset.cat !== button.dataset.filter;
                if (!p.hidden) p.classList.add('va-in');
            });
        });
    });
})();
</script>
@endsection