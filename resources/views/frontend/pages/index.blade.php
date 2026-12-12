@extends('frontend.layouts.app')

@section('title', 'Veda Vastu Design Studio | Astrology, Vastu & Interior Design')
@section('meta_description', 'Personalised spaces through the integration of Vedic Astrology, Vastu Shastra and contemporary Interior Design. Remote & In-Person global consultancy.')
@section('canonical', url('/'))

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- ===== HEADER END ===== -->

    <main id="home">
        <!-- HERO -->
        <section class="hero">
            <div class="wrap">
                <p class="eyebrow">Astrology | Vastu | Interior Design</p>
                <h1>A Home That<br>Understands You.</h1>
                <p class="sub">Where Vedic Wisdom Meets<br>Intelligent Design.</p>
                <p class="lead">Personalised spaces through the integration of Vedic Astrology, Vastu Shastra and
                    contemporary Interior Design.</p>
                <div class="actions"><a class="btn solid" href="{{ route('our.approach') }}">Discover Our Approach &rarr;</a><a
                        class="btn" href="{{ route('appoinment') }}">Book a Private Consultation</a></div>
            </div>
        </section>

        <!-- SERVICES STRIP -->
        <section class="feats" id="services">
            <div class="wrap">
                <div class="feat"><svg class="vv-ic" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M24 4l6 8h8v8l6 4-6 4v8h-8l-6 8-6-8h-8v-8l-6-4 6-4v-8h8z" />
                        <path d="M24 14l10 10-10 10-10-10z" />
                        <circle cx="24" cy="24" r="3" />
                    </svg>
                    <h3>Vastu Shastra</h3>
                    <p>The Wisdom of Space</p>
                </div>
                <div class="feat"><svg class="vv-ic" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M27 7a18 18 0 1 0 14 27A15 15 0 0 1 27 7z" />
                        <path d="M36 8v8M32 12h8M42 21v4M40 23h4" />
                    </svg>
                    <h3>Vedic Astrology</h3>
                    <p>The Individual Behind the Space</p>
                </div>
                <div class="feat"><svg class="vv-ic" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 24V11a4 4 0 0 1 4-4h16a4 4 0 0 1 4 4v13" />
                        <path d="M6 24h8v6h20v-6h8v12H6zM10 36v6M38 36v6" />
                    </svg>
                    <h3>Interior Design</h3>
                    <p>The Art of Thoughtful Living</p>
                </div>
                <div class="feat"><svg class="vv-ic" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8h36v26H6zM18 42h12M24 34v8" />
                        <path d="M24 13l8 4v9l-8 4-8-4v-9zM16 17l8 4 8-4M24 21v9" />
                    </svg>
                    <h3>AI Visualisation</h3>
                    <p>See Your Space Before It&rsquo;s Built</p>
                </div>
                <div class="feat"><svg class="vv-ic" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="24" cy="24" r="19" />
                        <ellipse cx="24" cy="24" rx="9" ry="19" />
                        <path d="M5 24h38M9 13h30M9 35h30" />
                    </svg>
                    <h3>Global Consultancy</h3>
                    <p>In India and Across the World</p>
                </div>
            </div>
        </section>

        <!-- PHILOSOPHY -->
        <section class="block" id="philosophy">
            <div class="wrap split">
                <img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-1.webp') }}"
                    alt="Courtyard with Ganesha statue and lily pond">
                <div>
                    <p class="eyebrow">More Than Interior Design</p>
                    <h2>Design Beyond Dimensions. Create Beyond Expectations.</h2>
                    <p>A beautiful home is more than an arrangement of walls, furniture and colours. It is a space where
                        individuals grow, relationships evolve and everyday experiences unfold.</p>
                    <p>At Veda Vastu Design Studio, we believe that thoughtful design begins with understanding both the
                        space and the people who inhabit it.</p>
                    <a class="btn" href="{{ route('our.philosophy') }}">Our Philosophy &rarr;</a>
                </div>
            </div>
        </section>

        <!-- BLUEPRINT -->
        <section class="block blue" id="approach">
            <div class="wrap">
                <h2>The Veda Personal Space Blueprint</h2>
                <p class="tag">One Home. Every Individual. A Thoughtful Design.</p>
                <div class="steps">
                    <div class="step"><svg class="vv-ic" viewBox="0 0 48 48" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 22L22 7l17 15M10 19v22h18" />
                            <circle cx="32" cy="32" r="7" />
                            <path d="M37 37l7 7" />
                        </svg>
                        <p>Property<br>Assessment</p>
                    </div>
                    <div class="step"><svg class="vv-ic" viewBox="0 0 48 48" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="24" cy="24" r="20" />
                            <path d="M32 14l-5 13-11 7 5-13zM24 4v4M24 40v4M4 24h4M40 24h4" />
                        </svg>
                        <p>Vastu<br>Mapping</p>
                    </div>
                    <div class="step"><svg class="vv-ic" viewBox="0 0 48 48" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="24" cy="24" r="20" />
                            <circle cx="24" cy="24" r="12" />
                            <circle cx="24" cy="24" r="4" />
                            <path
                                d="M24 4v8M24 36v8M4 24h8M36 24h8M10 10l5.5 5.5M32.500 32.500L38 38M38 10l-5.500 5.500M15.500 32.500L10 38" />
                        </svg>
                        <p>Birth Chart<br>Interpretation</p>
                    </div>
                    <div class="step"><svg class="vv-ic" viewBox="0 0 48 48" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 6h38v36H5zM24 6v14M24 28v14M5 24h12M31 24h12" />
                        </svg>
                        <p>Personalised<br>Spatial Planning</p>
                    </div>
                    <div class="step"><svg class="vv-ic" viewBox="0 0 48 48" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M4 7h40v28H4zM17 43h14M24 35v8M10 29h28M13 29V19h6v10M19 29v-14h10v14M29 29v-8h6v8" />
                        </svg>
                        <p>Design &amp;<br>AI Visualisation</p>
                    </div>
                </div>
                <div class="sig">
                    <p class="eyebrow">A Signature Approach</p>
                    <p>An integrated methodology that brings together Vastu, Astrology and Interior Design to create a
                        home designed around its space, its purpose and its people.</p>
                    <a class="btn tan" href="{{ route('our.approach') }}">Explore the Veda Method &rarr;</a>
                </div>
            </div>
        </section>

        <!-- DESIGN SERVICES -->
        <section class="block" id="spaces">
            <div class="wrap">
                <div class="head">
                    <p class="eyebrow">Our Design Experience</p>
                    <h2>From Traditional Wisdom to Contemporary Spaces.</h2>
                    <p>Thoughtful design for homes, workspaces and wellness environments &mdash; in India and around the
                        world.</p>
                </div>
                <div class="cards">
                    <article class="card"><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-2.webp') }}"
                            alt="Residential Design">
                        <h3>Residential Design</h3>
                        <p>Homes that balance individual preferences, family functionality and considered design.</p>
                    </article>
                    <article class="card"><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-3.webp') }}"
                            alt="Commercial Design">
                        <h3>Commercial Design</h3>
                        <p>Workspaces that support productivity, functionality and harmonious energy flow.</p>
                    </article>
                    <article class="card"><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-4.webp') }}"
                            alt="Specialised Spaces">
                        <h3>Specialised Spaces</h3>
                        <p>Meditation, study and wellness spaces designed for balance, focus and clarity.</p>
                    </article>
                </div>
                <div class="center"><a class="btn" href="{{ route('interior.design') }}">Explore Our Design Services &rarr;</a></div>
            </div>
        </section>

        <!-- INTERIOR SHOWCASE -->
        <section class="block" id="showcase">
            <div class="wrap">
                <div class="head">
                    <p class="eyebrow">Interior Showcase</p>
                    <h2>Spaces, Imagined with Intention.</h2>
                    <p>Concept visualisations for illustration. These are not completed projects.</p>
                </div>
                <div class="gallery">
                    <figure><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-5.webp') }}"
                            alt="Living concept">
                        <figcaption>Living<small>Concept visual</small></figcaption>
                    </figure>
                    <figure><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-6.webp') }}"
                            alt="Bedroom concept">
                        <figcaption>Bedroom<small>Concept visual</small></figcaption>
                    </figure>
                    <figure><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-7.webp') }}"
                            alt="Dining concept">
                        <figcaption>Dining<small>Concept visual</small></figcaption>
                    </figure>
                    <figure><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-8.webp') }}"
                            alt="Workspace concept">
                        <figcaption>Workspace<small>Concept visual</small></figcaption>
                    </figure>
                    <figure><img loading="lazy" src="{{ custom_asset('assets/images/home/home-img-9.webp') }}"
                            alt="Meditation concept">
                        <figcaption>Meditation<small>Concept visual</small></figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- OUR PROCESS -->
        <section class="block world" id="process">
            <div class="wrap">
                <div class="head">
                    <p class="eyebrow">Our Process</p>
                    <h2>From First Conversation to Final Design.</h2>
                </div>
                <ol class="process">
                    <li><strong>Discover</strong></li>
                    <li><strong>Analyse</strong></li>
                    <li><strong>Conceptualise</strong></li>
                    <li><strong>Visualise</strong></li>
                    <li><strong>Refine</strong></li>
                    <li><strong>Deliver</strong></li>
                </ol>
            </div>
        </section>

        <!-- GLOBAL CONSULTANCY -->
        <section class="block" id="global">
            <div class="wrap">
                <div class="head">
                    <p class="eyebrow">Global Consultancy</p>
                    <h2>In India and Across the World.</h2>
                    <p>Consultations are available remotely and in person.</p>
                </div>
                <div class="points">
                    <div>
                        <h3>Remote Consultancy</h3>
                        <p>Share your digital floor plans and discuss them with us online.</p>
                    </div>
                    <div>
                        <h3>In-Person Visits</h3>
                        <p>Site visits depend on location and availability.</p>
                    </div>
                    <div>
                        <h3>International Enquiries</h3>
                        <p>Tell us your country and time zone so we can arrange a suitable meeting.</p>
                    </div>
                </div>
                <div class="center"><a class="btn" href="{{ route('contact') }}">Send an Enquiry &rarr;</a></div>
            </div>
        </section>

        <!-- TESTIMONIALS: demo placeholders; empty the list below to hide this section -->
        <?php
$testimonials = [
    // DEMO PLACEHOLDERS: replace with genuine, permitted feedback before going live
    ['text' => '[Sample 1: client feedback will appear here. This is not a real review.]', 'name' => '[Client name]'],
    ['text' => '[Sample 2: client feedback will appear here. This is not a real review.]', 'name' => '[Client name]'],
    ['text' => '[Sample 3: client feedback will appear here. This is not a real review.]', 'name' => '[Client name]'],
];
$realReviews = \App\Models\ConsultationReview::where('is_approved', true)->latest()->take(6)->get();
if ($realReviews->isNotEmpty()) {
    $testimonials = $realReviews->map(fn ($r) => ['text' => $r->comment, 'name' => $r->name])->toArray();
}
if ($testimonials): ?>
        <section class="block world" id="testimonials">
            <div class="wrap">
                <div class="head">
                    <p class="eyebrow">Testimonials</p>
                    <h2>What Our Clients Say.</h2>
                    @if ($realReviews->isEmpty())
                        <p><strong>Demo layout only. No real reviews yet.</strong></p>
                    @endif
                </div>
                <div class="points">
                    <?php foreach ($testimonials as $t): ?>
                    <div>
                        <p><?php echo htmlspecialchars($t['text']); ?></p>
                        <h3><?php echo htmlspecialchars($t['name']); ?></h3>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- CALL TO ACTION -->
        <section class="cta">
            <div class="wrap">
                <h2>Your Space Deserves a More Personal Approach.</h2>
                <p>Let&rsquo;s bring together the wisdom of Vedic traditions and the possibilities of contemporary
                    design to create a space that feels considered, functional and uniquely yours.</p>
                <a class="btn solid" href="{{ route('appoinment') }}">Book Your Private Consultation &rarr;</a>
            </div>
            <img loading="lazy" class="lotus" src="{{ custom_asset('assets/images/home/lotus.webp') }}" alt="Lotus">
        </section>
    </main>



<style>
    .vv-wait { opacity: 0; }

    #home .btn { transition: translate .3s ease, box-shadow .3s ease; }
    #home .btn:hover { translate: 0 -3px; box-shadow: 0 10px 22px rgba(38, 59, 50, .22); }

    #home .card, #home .points > div { transition: translate .4s ease, box-shadow .4s ease; }
    #home .card:hover, #home .points > div:hover { translate: 0 -8px; box-shadow: 0 18px 36px rgba(38, 59, 50, .14); }

    #home .card, #home .gallery figure { overflow: hidden; }
    #home .card img, #home .gallery img { transition: scale .8s ease; }
    #home .card:hover img, #home .gallery figure:hover img { scale: 1.07; }

    #home .feat .vv-ic, #home .step .vv-ic { transition: translate .35s ease, scale .35s ease; }
    #home .feat:hover .vv-ic, #home .step:hover .vv-ic { translate: 0 -5px; scale: 1.1; }

    @keyframes vv-float { 50% { translate: 0 -10px; } }

    @media (prefers-reduced-motion: reduce) {
        #home *, #home .lotus { animation: none !important; transition: none !important; }
    }
</style>

<script>
(function () {
    function start() {
        var root = document.getElementById('home');
        if (!root || !('IntersectionObserver' in window) || !Element.prototype.animate) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var ease = 'cubic-bezier(.2,.7,.2,1)';
        var moves = {
            up:    { opacity: 0, transform: 'translateY(40px)' },
            left:  { opacity: 0, transform: 'translateX(-30px)' },
            right: { opacity: 0, transform: 'translateX(30px)' },
            zoom:  { opacity: 0, transform: 'scale(.92)' }
        };

        function play(el, type, delay) {
            el.animate([moves[type], { opacity: 1, transform: 'none' }],
                { duration: 900, delay: delay, easing: ease, fill: 'backwards' });
        }

        /* SVG icons draw themselves line by line */
        function draw(box, delay) {
            box.querySelectorAll('.vv-ic *').forEach(function (shape) {
                if (!shape.getTotalLength) return;
                var len = shape.getTotalLength();
                shape.animate([
                    { strokeDasharray: len, strokeDashoffset: len },
                    { strokeDasharray: len, strokeDashoffset: 0 }
                ], { duration: 1400, delay: delay, easing: 'ease-in-out', fill: 'backwards' });
            });
        }

        /* Hero: one by one on page load */
        root.querySelectorAll('.hero .wrap > *').forEach(function (el, i) {
            play(el, 'up', 150 + i * 160);
        });

        /* Other sections: animate on scroll */
        var items = new Map();
        var watcher = new IntersectionObserver(function (entries) {
            var order = 0;
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target, delay = order++ * 130;
                el.classList.remove('vv-wait');
                play(el, items.get(el), delay);
                draw(el, delay);
                watcher.unobserve(el);
            });
        }, { threshold: 0.12 });

        [
            ['.feat', 'up'],
            ['.split > img', 'left'],
            ['.split > div > *', 'right'],
            ['.blue h2, .blue .tag', 'up'],
            ['.step', 'up'],
            ['.sig', 'right'],
            ['.head > *', 'up'],
            ['.card', 'up'],
            ['.gallery figure', 'zoom'],
            ['.process li', 'up'],
            ['.points > div', 'up'],
            ['.center', 'up'],
            ['.cta .wrap > *', 'up']
        ].forEach(function (rule) {
            root.querySelectorAll(rule[0]).forEach(function (el) {
                items.set(el, rule[1]);
                el.classList.add('vv-wait');
                watcher.observe(el);
            });
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
    else start();
})();
</script>
@endsection
