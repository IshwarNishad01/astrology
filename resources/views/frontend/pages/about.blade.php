@extends('frontend.layouts.app')

@section('title', 'About | Veda Vastu Design Studio')
@section('meta_description', 'About Veda Vastu Design Studio — global remote and in-person consultancy integrating Vedic Astrology, Vastu Shastra, and Interior Design.')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap"
        rel="stylesheet">
    <div class="va" id="va-about">
        <section class="va-hero">
            <div class="va-wrap">
                <p class="va-eyebrow">About</p>
                <h1>A Vision Rooted in Wisdom. Guided by Understanding.</h1>
            </div>
        </section>

        <section>
            <div class="va-wrap va-split">
                <div>
                    {{-- Founder photo: replace this box with
<img src="{{ custom_asset('assets/images/founder.jpg') }}" alt="Kintala Sudhakar" style="width:100%;border-radius:8px"> --}}
                    <div class="va-photo">Founder photo</div>
                    <h3>Kintala Sudhakar</h3>
                    <p>Founder &amp; Principal Consultant</p>
                </div>
                <div>
                    <p class="va-eyebrow">Veda Vastu Design Studio</p>
                    <h2>Our Story</h2>
                    <p>Veda Vastu Design Studio was founded with a simple belief: the relationship between people and the
                        spaces they inhabit deserves a more thoughtful approach. With a deep interest in Vedic Astrology and
                        Vastu Shastra, Sudhakar&rsquo;s vision is to bring traditional Indian knowledge into meaningful
                        conversations about modern living.</p>
                    <p>The studio&rsquo;s integrated philosophy explores how an individual&rsquo;s birth chart, the
                        characteristics of a property and the principles of thoughtful spatial planning can be considered
                        together. Rather than following a one-size-fits-all approach, the focus is on understanding each
                        client&rsquo;s requirements and providing personalised, clearly explained recommendations.</p>
                </div>
            </div>
        </section>

        <section class="va-vision">
            <div class="va-wrap">
                <p class="va-eyebrow">The Vision</p>
                <p class="va-quote">To build a distinctive consultancy that connects Vedic wisdom, personalised spatial
                    understanding and contemporary design thinking for clients in India and across the world.</p>
            </div>
        </section>

        <section class="va-end">
            <div class="va-wrap">
                <p>At Veda Vastu Design Studio, we believe that a home should be more than a beautiful space. It should be a
                    space that feels meaningful to the people who call it home.</p>
                <a class="va-btn" href="{{ route('appointment') }}">Book a Private Consultation &rarr;</a>
            </div>
        </section>
    </div>
<script>
(function () {
    var page = document.getElementById('va-about');
    if (!('IntersectionObserver' in window)) return;
    var items = page.querySelectorAll('section:not(.va-hero) .va-wrap > *');
    var watcher = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) { e.target.classList.add('va-in'); watcher.unobserve(e.target); }
        });
    }, { threshold: 0.1 });
    items.forEach(function (el) { el.classList.add('va-anim'); watcher.observe(el); });
    page.classList.add('va-js');
})();
</script>
@endsection
