@extends('frontend.layouts.app')

@section('title', 'Our Approach | Veda Vastu Design Studio')
@section('meta_description', 'Discover The Veda Method — our 5-step signature approach combining property assessment, Vastu mapping, birth chart interpretation, and spatial planning.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<div class="va" id="va-approach">
<section class="vh-banner">
<div class="vh-bg" role="img" aria-label="Architectural house model and floor plan with compass"></div>
<div class="va-wrap">
<div class="vh-text">
<p class="va-eyebrow">Our Approach</p>
<h1>A Thoughtful Process. A Personalised Outcome.</h1>
<p>Every property is different. Every individual is different. That is why our approach begins with understanding rather than assumptions.</p>
</div>
</div>
</section>

<section>
<div class="va-wrap">
<div class="va-head va-anim"><h2>The Veda Personal Space Blueprint</h2></div>
<ol class="va-steps">
<li class="va-anim"><div class="va-box"><h3>Understanding You</h3><p>We begin by understanding the occupants, their requirements, lifestyle and relevant birth details.</p></div></li>
<li class="va-anim"><div class="va-box"><h3>Understanding Your Property</h3><p>We study the property&rsquo;s orientation, floor plan, dimensions and functional arrangement.</p></div></li>
<li class="va-anim"><div class="va-box"><h3>Vastu Mapping</h3><p>We assess directional zones, the five elements, Brahmasthan and the traditional 45 Devata framework.</p></div></li>
<li class="va-anim"><div class="va-box"><h3>Birth Chart Interpretation</h3><p>Where Astro-Vastu is selected, we interpret the relevant birth charts as an additional layer of personalised assessment.</p></div></li>
<li class="va-anim"><div class="va-box"><h3>Personalised Spatial Recommendations</h3><p>We bring together the property assessment and individual considerations to develop practical recommendations for room use and spatial planning.</p></div></li>
<li class="va-anim"><div class="va-box"><h3>Design and Visualisation</h3><p>Where included in the agreed scope, design concepts and AI visualisations help communicate possible spatial solutions.</p></div></li>
</ol>
</div>
</section>

<section class="va-dark">
<div class="va-wrap va-head va-anim" style="margin-bottom:0">
<h2>Our Promise</h2>
<p style="font:italic 500 clamp(24px,3vw,32px)/1.45 'Cormorant Garamond',Georgia,serif;margin:0">A thoughtful, transparent and individualised consultation process, with clear explanations and practical recommendations.</p>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim"><a class="va-btn" href="{{ route('appointment') }}">Book a Private Consultation &rarr;</a></div>
</section>
</div>

<script>
(function () {
    var page = document.getElementById('va-approach');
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
