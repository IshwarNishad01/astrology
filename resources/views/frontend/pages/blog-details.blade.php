@extends('frontend.layouts.app')

@section('title', ($blog->title ?? 'Insight') . ' | Insights | Veda Vastu Design Studio')
@section('meta_description', $blog->short_description ?? '')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

@php
    $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($blog->content ?? '')) / 200));
    $blogImage = $blog->image
        ? (\Illuminate\Support\Str::startsWith($blog->image, ['http://', 'https://', 'assets/']) ? custom_asset($blog->image) : custom_asset('storage/' . $blog->image))
        : null;
@endphp

<div class="va" id="va-show">
<header class="vs-head">
<div class="vs-wide">
    <p class="vs-crumb"><a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; <a href="{{ route('insights') }}">Insights</a></p>
    <span class="vs-chip">{{ $blog->category?->name ?? 'Insights' }}</span>
    <h1>{{ $blog->title }}</h1>
    <div class="vs-by"><span>By <b>{{ $blog->author ?: 'Veda Vastu Design Studio' }}</b></span><span>{{ optional($blog->created_at)->format('d F Y') }}</span><span>{{ $readMinutes }} min read</span></div>
</div>
</header>

<section class="vs-main">
<div class="vs-wide">
<div class="vs-layout">
    <div class="vs-col">
        @if ($blogImage)
            <img class="vs-cover" src="{{ $blogImage }}" alt="{{ $blog->title }}" decoding="async">
        @endif
        <article class="vs-text">
            {!! $blog->content !!}
        </article>
        <div class="vs-end"><p>This article is a traditional, interpretive perspective for general reading. It does not guarantee outcomes and does not replace architectural, structural or engineering advice.</p></div>
    </div>

    <aside class="vs-aside">
        <div class="vs-box">
            <h4>Share</h4>
            <div class="vs-btns">
                <a href="https://wa.me/?text={{ urlencode($blog->title . ' ' . url()->current()) }}" target="_blank" rel="noopener">WhatsApp</a>
                <button type="button" id="vsCopy" data-url="{{ url()->current() }}">Copy link</button>
            </div>
        </div>
        <div class="vs-box vs-cta-box">
            <h4>Personal Guidance</h4>
            <p>Every individual and every property is different. Speak with us about your home.</p>
            <a href="{{ route('appointment') }}">Book a Consultation</a>
        </div>
    </aside>
</div>
</div>
</section>

@if (isset($recentBlogs) && $recentBlogs->count())
<section class="vs-rel">
<div class="vs-wide">
    <h2>Keep Reading</h2>
    <div class="vi-grid">
        @foreach ($recentBlogs as $i => $item)
            @php
                $itemImage = $item->image
                    ? (\Illuminate\Support\Str::startsWith($item->image, ['http://', 'https://', 'assets/']) ? custom_asset($item->image) : custom_asset('storage/' . $item->image))
                    : null;
                $itemCategory = $item->category?->name ?? 'Insights';
            @endphp
            <article class="vi-card va-anim" style="--d:{{ $i * 110 }}ms">
                <a class="vi-img {{ $itemImage ? '' : 'none' }}" href="{{ route('blogs.show', $item->slug) }}" tabindex="-1" aria-hidden="true">
                    @if ($itemImage)
                        <img src="{{ $itemImage }}" alt="" loading="lazy" decoding="async">
                    @else
                        {{ mb_substr($itemCategory, 0, 1) }}
                    @endif
                </a>
                <div class="vi-body">
                    <p class="vi-meta">{{ $itemCategory }}</p>
                    <h3><a href="{{ route('blogs.show', $item->slug) }}">{{ $item->title }}</a></h3>
                    <p class="vi-sum">{{ $item->short_description }}</p>
                    <a class="vi-more" href="{{ route('blogs.show', $item->slug) }}">Read article &rarr;</a>
                </div>
            </article>
        @endforeach
    </div>
    <p class="vs-more-all"><a class="va-btn" href="{{ route('insights') }}">View all insights</a></p>
</div>
</section>
@endif

</div>

<script>
(function () {
    var btn = document.getElementById('vsCopy');
    btn.addEventListener('click', function () {
        var url = btn.getAttribute('data-url');
        var done = function () { btn.textContent = 'Link copied'; setTimeout(function () { btn.textContent = 'Copy link'; }, 2000); };
        if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done); }
        else { var t = document.createElement('input'); t.value = url; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); done(); }
    });
    if (!('IntersectionObserver' in window)) return;
    var page = document.getElementById('va-show');
    page.classList.add('va-js');
    var watcher = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) { entry.target.classList.add('va-in'); watcher.unobserve(entry.target); }
        });
    }, { threshold: 0.12 });
    page.querySelectorAll('.va-anim').forEach(function (el) { watcher.observe(el); });
})();
</script>
@endsection
