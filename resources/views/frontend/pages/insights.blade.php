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
@forelse($categories as $category)
<article class="va-card va-anim" style="--d:{{ $loop->index % 2 === 0 ? '0ms' : '120ms' }}">
<h3>{{ $category->name }}</h3>
<ul>
@forelse($category->blogs as $blog)
<li style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
    @if(!empty($blog->image))
        @php
            $thumbUrl = \Illuminate\Support\Str::startsWith($blog->image, ['http://', 'https://', 'assets/'])
                ? custom_asset($blog->image)
                : custom_asset('storage/' . $blog->image);
        @endphp
        <a href="{{ route('blogs.show', $blog->slug) }}" style="flex-shrink:0;">
            <img src="{{ $thumbUrl }}" alt="{{ $blog->title }}" style="width:52px;height:40px;object-fit:cover;border-radius:6px;display:block;border:1px solid #e3d9c3;">
        </a>
    @endif
    <a href="{{ route('blogs.show', $blog->slug) }}" style="flex:1;min-width:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $blog->title }}</a>
    <a href="{{ route('blogs.show', $blog->slug) }}" style="flex-shrink:0;padding:3px 11px;border:1px solid #B4935D;border-radius:999px;font-size:11.5px;font-weight:600;color:#85693a;text-decoration:none;white-space:nowrap;">Read &rarr;</a>
</li>
@empty
<li>Articles coming soon<small>Check back later</small></li>
@endforelse
</ul>
</article>
@empty
<p>No insights available at the moment.</p>
@endforelse
</div>
</div>
</section>

<section class="va-end">
<div class="va-wrap va-anim"><a class="va-btn" href="{{ route('appointment') }}">Book a Private Consultation &rarr;</a></div>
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
