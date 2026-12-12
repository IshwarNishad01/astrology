@extends('frontend.layouts.app')

@section('title', 'Interior Design | Veda Personal Space Blueprint')
@section('meta_description', 'Veda Personal Space Blueprint: Vedic Astrology, Vastu Shastra and AI-assisted design
    visualisation in one personalised process.')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap"
        rel="stylesheet">
    
    <div id="bp">
        <section class="hero">
            <div class="w">
                <div class="txt">
                    <p class="eb">Interior Design</p>
                    <h1>Veda Personal Space Blueprint</h1>
                    <p class="sub">Where Personal Insight Meets Spatial Intelligence.</p>
                    <p>Every individual is different, and every space has its own character. At Veda Vastu Design Studio, we
                        bring together the traditional perspectives of Vedic Astrology and Vastu Shastra with contemporary
                        design thinking and AI-assisted visualisation. Our approach begins by understanding the individual,
                        assessing the property and exploring how these insights can inform thoughtful spatial
                        recommendations and personalised design concepts.</p>
                    <a class="btn" href="#bp-journey">Explore Our Approach</a><a class="btn line"
                        href="#bp-enquiry">Discuss Your Space</a>
                </div>
                <div><svg class="hplan" viewBox="0 0 400 400" role="img"
                        aria-label="Animated floor plan with Vastu grid and compass">
                        <g class="ring">
                            <circle cx="200" cy="200" r="178" />
                        </g><text x="200" y="40">N</text><text x="366" y="205">E</text><text x="200" y="372">S</text><text
                            x="34" y="205">W</text>
                        <path pathLength="1" class="wl"
                            d="M60 60H340V340H60ZM200 60V150M200 195V340M60 200H110M150 200H200M200 225H265M300 225H340" />
                        <path pathLength="1" class="fn" d="M78 78H158V150H78ZM78 100H158" />
                        <path pathLength="1" class="fn"
                            d="M232 112a30 30 0 1 0 60 0a30 30 0 1 0-60 0M254 70h16M254 154h16" />
                        <path pathLength="1" class="fn" d="M78 240H168V272H78ZM78 272V308H108V272" />
                        <path pathLength="1" class="fn" d="M222 258H318V318H222ZM222 276H318" />
                        <path pathLength="1" class="gl" d="M60 60V340M60 60H340" />
                        <path pathLength="1" class="gl" d="M153 60V340M60 153H340" />
                        <path pathLength="1" class="gl" d="M247 60V340M60 247H340" />
                        <path pathLength="1" class="gl" d="M340 60V340M60 340H340" />
                    </svg></div>
            </div>
        </section>

        <section>
            <div class="w">
                <div class="head an">
                    <h2>The Three Pillars</h2>
                    <p>We begin by understanding the individual, the property and the way the space needs to function. We
                        then develop agreed spatial recommendations and visual concepts that help you explore possibilities
                        for your home.</p>
                </div>
                <div class="g">
                    <article class="c an" style="--d:0ms">
                        <p class="eb">Pillar One: The Individual</p>
                        <h3>Vedic Astrology</h3>
                        <p>A traditional interpretive framework for understanding an individual&rsquo;s birth chart. It adds
                            a personal perspective; it does not dictate a room layout or guarantee life outcomes.</p>
                        <ul>
                            <li>Ascendant and relevant planetary placements</li>
                            <li>Relevant houses and planetary periods where appropriate</li>
                            <li>Preferences, lifestyle, family and practical needs</li>
                        </ul>
                    </article>
                    <article class="c an" style="--d:120ms">
                        <p class="eb">Pillar Two: The Space</p>
                        <h3>Vastu Shastra</h3>
                        <p>A traditional framework for examining a property, its directions and spatial organisation, based
                            on the property information you supply.</p>
                        <ul>
                            <li>Orientation, entrance and directional zones</li>
                            <li>Floor-plan review and Vastu gridding</li>
                            <li>Five elements and Brahmasthan</li>
                            <li>45 Devata framework, where included</li>
                            <li>Room use, recommendations and feasible remedies</li>
                        </ul>
                    </article>
                    <article class="c an" style="--d:240ms">
                        <p class="eb">Pillar Three: The Design</p>
                        <h3>AI-Assisted Visualisation</h3>
                        <p>AI tools help translate agreed recommendations into visual concepts. They do not replace
                            professional judgement, technical drawings or construction documents.</p>
                        <ul>
                            <li>Room-wise concepts and furniture ideas</li>
                            <li>Colours, materials, finishes and lighting</li>
                            <li>Moodboards and alternative directions</li>
                            <li>Labelled concept visuals with limitations</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section>
            <div class="w">
                <div class="head an">
                    <h2>How It All Connects</h2>
                    <p>Interior Design brings the other three perspectives into one considered space.</p>
                </div>
                <div class="rel an">
                    <div>
                        <h3>Vedic Astrology</h3>
                        <p>Understanding the individual.</p>
                    </div>
                    <div>
                        <h3>Vastu Shastra</h3>
                        <p>Understanding the property.</p>
                    </div>
                    <div>
                        <h3>AI Visualisation</h3>
                        <p>Exploring design possibilities.</p>
                    </div>
                    <div class="core">
                        <h3>Interior Design</h3>
                        <p>A personalised space, shaped by agreed recommendations.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="bp-map">
            <div class="w">
                <div class="head an"><span class="tag">Illustrative Concept</span>
                    <h2 style="margin-top:14px">Explore the Vastu Map</h2>
                    <p>Select a zone on the sample plan. Use the slider to reveal or hide the Vastu grid.</p>
                </div>
                <div class="two an">
                    <div>
                        <div class="map">
                            <svg viewBox="60 60 280 280" aria-hidden="true">
                                <path pathLength="1" class="wl"
                                    d="M60 60H340V340H60ZM200 60V150M200 195V340M60 200H110M150 200H200M200 225H265M300 225H340" />
                                <path pathLength="1" class="fn" d="M78 78H158V150H78ZM78 100H158" />
                                <path pathLength="1" class="fn"
                                    d="M232 112a30 30 0 1 0 60 0a30 30 0 1 0-60 0M254 70h16M254 154h16" />
                                <path pathLength="1" class="fn" d="M78 240H168V272H78ZM78 272V308H108V272" />
                                <path pathLength="1" class="fn" d="M222 258H318V318H222ZM222 276H318" />
                            </svg>
                            <div class="ov"><button type="button" data-n="North-West"
                                    data-t="Traditionally associated with the Air element."
                                    aria-pressed="false">NW</button><button type="button" data-n="North"
                                    data-t="The northern directional zone of the property."
                                    aria-pressed="false">N</button><button type="button" data-n="North-East"
                                    data-t="Traditionally associated with the Water element."
                                    aria-pressed="false">NE</button><button type="button" data-n="West"
                                    data-t="The western directional zone of the property."
                                    aria-pressed="false">W</button><button type="button" data-n="Brahmasthan"
                                    data-t="The central zone, traditionally associated with Space."
                                    aria-pressed="true">C</button><button type="button" data-n="East"
                                    data-t="The eastern directional zone of the property."
                                    aria-pressed="false">E</button><button type="button" data-n="South-West"
                                    data-t="Traditionally associated with the Earth element."
                                    aria-pressed="false">SW</button><button type="button" data-n="South"
                                    data-t="The southern directional zone of the property."
                                    aria-pressed="false">S</button><button type="button" data-n="South-East"
                                    data-t="Traditionally associated with the Fire element."
                                    aria-pressed="false">SE</button></div>
                        </div>
                        <label class="range">Vastu overlay<input type="range" id="bp-range" min="0"
                                max="100" value="100"></label>
                    </div>
                    <div class="info" aria-live="polite">
                        <h3 id="bp-zn">Brahmasthan</h3>
                        <p id="bp-zt">The central zone, traditionally associated with Space.</p>
                        <p><small>General traditional associations. Recommendations depend on the actual property.</small>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="alt" id="bp-journey">
            <div class="w">
                <div class="head an">
                    <h2>The Six-Stage Client Journey</h2>
                </div>
                <div class="prog" aria-hidden="true"><i id="bp-bar"></i></div>
                <ol>
                    <li class="on"><button type="button" aria-expanded="true">Understanding You</button>
                        <div class="more">
                            <p>Occupants, family needs, lifestyle, preferences, project objectives and relevant birth
                                details when the selected service requires them.</p>
                        </div>
                    </li>
                    <li class=""><button type="button" aria-expanded="false">Understanding Your Property</button>
                        <div class="more">
                            <p>Floor plan, orientation, dimensions, entrance, room arrangements, photographs and practical
                                requirements.</p>
                        </div>
                    </li>
                    <li class=""><button type="button" aria-expanded="false">Vastu Mapping</button>
                        <div class="more">
                            <p>Directional zones, five elements, Brahmasthan and the 45 Devata framework, as relevant to the
                                property and agreed scope.</p>
                        </div>
                    </li>
                    <li class=""><button type="button" aria-expanded="false">Personalised Interpretation</button>
                        <div class="more">
                            <p>For an Astro-Vastu engagement, birth-chart considerations are brought together with the
                                property assessment, keeping traditional interpretation distinct from practical design
                                constraints.</p>
                        </div>
                    </li>
                    <li class=""><button type="button" aria-expanded="false">Spatial and Design
                            Recommendations</button>
                        <div class="more">
                            <p>Room-use suggestions, spatial planning options, design direction, colour and material ideas.
                            </p>
                        </div>
                    </li>
                    <li class=""><button type="button" aria-expanded="false">Visualisation and Blueprint
                            Presentation</button>
                        <div class="more">
                            <p>Annotated plans, moodboards and AI-assisted visuals, consolidated into a digital blueprint.
                            </p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="dk">
            <div class="w">
                <div class="head an">
                    <h2>A Personalised Blueprint, Not a Standard Template</h2>
                    <p>Deliverables vary with the agreed scope and property information.</p>
                </div>
                <div class="folder an">
                    <div class="tabs"><button type="button" data-tab="0" aria-pressed="true">01
                            Assessment</button><button type="button" data-tab="1" aria-pressed="false">02
                            Planning</button><button type="button" data-tab="2" aria-pressed="false">03
                            Presentation</button></div>
                    <div class="panel" data-panel="0">
                        <div class="item" style="--d:0ms"><b>1</b>Personal and project brief summary</div>
                        <div class="item" style="--d:90ms"><b>2</b>Property and floor-plan assessment</div>
                        <div class="item" style="--d:180ms"><b>3</b>Vastu observations and recommendations</div>
                        <div class="item" style="--d:270ms"><b>4</b>Astrological interpretation, when included</div>
                    </div>
                    <div class="panel" data-panel="1" hidden>
                        <div class="item" style="--d:0ms"><b>1</b>Personalised spatial-planning suggestions</div>
                        <div class="item" style="--d:90ms"><b>2</b>Room-wise design concepts</div>
                        <div class="item" style="--d:180ms"><b>3</b>Colour, material and lighting guidance</div>
                    </div>
                    <div class="panel" data-panel="2" hidden>
                        <div class="item" style="--d:0ms"><b>1</b>Moodboards and AI-assisted visual concepts</div>
                        <div class="item" style="--d:90ms"><b>2</b>Consolidated digital presentation or blueprint</div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="w">
                <div class="head an"><span class="tag">Illustrative Concept</span>
                    <h2 style="margin-top:14px">One Home, From Assessment to Visualisation</h2>
                    <p>A sample example, not a completed client project. The visuals are not construction drawings.</p>
                </div>
                <div class="tabs light"><button type="button" data-f="all" aria-pressed="true">All</button><button
                        type="button" data-f="plan" aria-pressed="false">Plans</button><button type="button"
                        data-f="mood" aria-pressed="false">Moodboard</button><button type="button" data-f="room"
                        aria-pressed="false">Room Visuals</button></div>
                <div class="g">
                    @php
                        $bpGallery = [
                            ['plan', 'floor-plan', 'Sample Floor Plan'],
                            ['plan', 'vastu-overlay', 'Vastu Assessment Overlay'],
                            ['plan', 'observations', 'Spatial Observations'],
                            ['mood', 'moodboard', 'Interior Moodboard'],
                            ['room', 'room-1', 'Living Room Concept'],
                            ['room', 'room-2', 'Bedroom Concept'],
                        ];
                    @endphp
                    @foreach ($bpGallery as [$cat, $file, $title])
                        <button type="button" class="shot" data-cat="{{ $cat }}"
                            data-title="{{ $title }}">
                            <span class="ph">
                                @if (file_exists(public_path('assets/images/blueprint/' . $file . '.webp')))
                                    <img src="{{ asset('assets/images/blueprint/' . $file . '.webp') }}"
                                        alt="{{ $title }}, illustrative concept" loading="lazy" decoding="async"
                                        width="800" height="600">
                                @else
                                    <span>Image coming soon</span>
                                @endif
                            </span>
                            <strong>{{ $title }}</strong><small>Illustrative Concept</small>
                        </button>
                    @endforeach
                </div>
                <div class="lb" id="bp-lb" role="dialog" aria-modal="true" aria-label="Concept viewer" hidden>
                    <button type="button" data-go="0" aria-label="Close">&times;</button><button type="button"
                        data-go="-1" aria-label="Previous">&lsaquo;</button>
                    <figure>
                        <div></div>
                        <figcaption></figcaption>
                    </figure><button type="button" data-go="1" aria-label="Next">&rsaquo;</button>
                </div>
            </div>
        </section>

        <section class="alt">
            <div class="w">
                <div class="head an">
                    <h2>Who This Approach Is For</h2>
                    <p>Whether you already know Vastu or are discovering it for the first time.</p>
                </div>
                <div class="g">
                    <article class="who an" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M6 22L24 7l18 15M11 19v22h26V19" />
                        </svg>
                        <h3>Planning a New Home</h3>
                        <p>Individuals shaping a home from the beginning.</p>
                    </article>
                    <article class="who an" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M8 42h32M12 42V14h16v28M28 22h8v20M17 20h6M17 28h6" />
                        </svg>
                        <h3>Buying or Building</h3>
                        <p>Families purchasing or constructing a property.</p>
                    </article>
                    <article class="who an" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M10 38l18-18M26 10a9 9 0 0 0 12 12l-6-2-4-4z" />
                        </svg>
                        <h3>Renovating</h3>
                        <p>Homeowners considering renovation or reorganisation.</p>
                    </article>
                    <article class="who an" style="--d:0ms"><svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M24 22a7 7 0 1 0 0-14a7 7 0 0 0 0 14zM10 41c0-18 28-18 28 0" />
                        </svg>
                        <h3>Personalised Planning</h3>
                        <p>Clients seeking a personal approach to interiors.</p>
                    </article>
                    <article class="who an" style="--d:120ms"><svg viewBox="0 0 48 48" aria-hidden="true">
                            <path
                                d="M24 6a13 13 0 0 1 13 13c0 10-13 23-13 23S11 29 11 19A13 13 0 0 1 24 6zM24 15v8M20 19h8" />
                        </svg>
                        <h3>NRIs</h3>
                        <p>Planning or renovating homes in India.</p>
                    </article>
                    <article class="who an" style="--d:240ms"><svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M24 5a19 19 0 1 0 .1 0zM5 24h38M24 5c-12 12-12 26 0 38M24 5c12 12 12 26 0 38" />
                        </svg>
                        <h3>International Clients</h3>
                        <p>Interested in Indian spatial traditions and contemporary design.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="bp-enquiry">
            <div class="w">
                <div class="head an">
                    <h2>Discuss Your Space</h2>
                    <p>This is an enquiry, not a booking. We review your requirements, confirm feasibility and scope, and
                        then share fees and scheduling. Please do not send birth details or property documents yet.</p>
                </div>
                <form id="bp-form" method="POST" action="{{ route('book.consultation') }}">
                    @csrf
                    <input type="hidden" name="source" value="interior-design">
                    <input type="hidden" name="service" value="Interior Design Consultation">
                    <input type="hidden" name="consent" value="1">
                    @if (session('success')) <p style="grid-column:1/-1;background:#e3eee6;color:#263B32;padding:12px 16px;border-radius:5px;margin-bottom:8px">{{ session('success') }}</p> @endif
                    <label>Full Name<input type="text" name="name" data-l="Full Name" required maxlength="150"></label>
                    <label>Email<input type="email" name="email" data-l="Email" required maxlength="150"></label>
                    <label>Phone / WhatsApp<div data-phone-group style="display:flex;gap:8px;margin-top:4px;"><select data-phone-code style="width:120px;flex:0 0 120px;"><option value="+91">+91 (IN)</option></select><input type="tel" data-phone-number style="flex:1;" data-l="Phone / WhatsApp" required maxlength="150" placeholder="Phone number"><input type="hidden" name="phone"></div></label>
                    <script src="{{ custom_asset('js/phone-code.js') }}" defer></script>
                    <label>City and Country<input type="text" name="location" data-l="City and Country" required
                            maxlength="150"></label>
                    <label>Property Status<select name="property_status" data-l="Property Status" required>
                            <option value="">Please select</option>
                            <option>Planning</option>
                            <option>Under construction</option>
                            <option>Existing property</option>
                            <option>Renovation</option>
                        </select></label>
                    <label>Property Type<select name="property_type" data-l="Property Type" required>
                            <option value="">Please select</option>
                            <option>Apartment</option>
                            <option>Independent house</option>
                            <option>Villa</option>
                            <option>Other</option>
                        </select></label>
                    <label>Area of Interest<select name="area_of_interest" data-l="Area of Interest" required>
                            <option value="">Please select</option>
                            <option>Integrated assessment</option>
                            <option>Vastu review</option>
                            <option>Design concepts</option>
                            <option>AI visualisation</option>
                        </select></label>
                    <label>Floor Plan or Photos Available? (optional)<select data-l="Floor Plan or Photos Available?">
                            <option value="">Not specified</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select></label>
                    <label>Preferred Date<input type="date" name="date" data-l="Preferred Date" min="{{ date('Y-m-d') }}" required></label>
                    <label>Preferred Time (9 AM to 6 PM)<select name="time" data-l="Preferred Time" required><option value="">Please select</option>@foreach (['Morning' => [540, 690], 'Afternoon' => [720, 990], 'Evening' => [1020, 1080]] as $group => [$from, $to])<optgroup label="{{ $group }}">@for ($m = $from; $m <= $to; $m += 30)@php($value = sprintf('%02d:%02d', intdiv($m, 60), $m % 60))<option value="{{ $value }}" @selected(old('time') === $value)>{{ \Carbon\Carbon::createFromFormat('H:i', $value)->format('h:i A') }}</option>@endfor</optgroup>@endforeach</select></label>
                    <label class="full">Your Time Zone<input type="text" name="timezone" data-l="Time Zone" placeholder="e.g. Asia/Kolkata" maxlength="100" required></label>
                    <label class="full">Brief Description of Requirements
                        <textarea name="message" data-l="Requirements" rows="4" required maxlength="800"></textarea>
                    </label>
                    <div class="full">
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        @error('g-recaptcha-response') <small style="color:#b42318;">{{ $message }}</small> @enderror
                    </div>
                    <div class="full"><button class="btn dark" type="submit">Send Request</button></div>
                </form>
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            </div>
        </section>

        <section class="alt" style="padding:36px 0">
            <div class="w">
                <p class="note">This is a developing signature offering; scope is confirmed individually. Astrological
                    and Vastu interpretations are traditional guidance, not guarantees of health, wealth, relationship,
                    career or other outcomes. AI imagery is conceptual and may not reflect exact dimensions, materials,
                    structural feasibility or buildable details. Architectural drawings, engineering approvals, construction
                    supervision, procurement and turnkey execution are not automatically included.</p>
            </div>
        </section>
    </div>

    <script>
        (function() {
            var page = document.getElementById('bp');
            if (!('IntersectionObserver' in window)) return;
            var watcher = new IntersectionObserver(function(entries) {
                entries.forEach(function(x) {
                    if (x.isIntersecting) {
                        x.target.classList.add('in');
                        watcher.unobserve(x.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            page.querySelectorAll('.an').forEach(function(el) {
                watcher.observe(el);
            });
            page.classList.add('js');
        })();
    </script>
    <script>
        (function() {
            var page = document.getElementById('bp');

            function all(q) {
                return Array.prototype.slice.call(page.querySelectorAll(q));
            }

            function press(list, active) {
                list.forEach(function(b) {
                    b.setAttribute('aria-pressed', b === active);
                });
            }
            var zones = all('.ov button');
            zones.forEach(function(b) {
                b.addEventListener('click', function() {
                    press(zones, b);
                    document.getElementById('bp-zn').textContent = b.dataset.n;
                    document.getElementById('bp-zt').textContent = b.dataset.t;
                });
            });
            document.getElementById('bp-range').addEventListener('input', function() {
                var o = page.querySelector('.ov');
                o.style.opacity = this.value / 100;
                o.style.pointerEvents = this.value < 20 ? 'none' : 'auto';
            });
            var steps = all('ol li'),
                bar = document.getElementById('bp-bar');
            steps.forEach(function(li, i) {
                li.querySelector('button').addEventListener('click', function() {
                    steps.forEach(function(x) {
                        x.classList.toggle('on', x === li);
                        x.querySelector('button').setAttribute('aria-expanded', x === li);
                    });
                    bar.style.width = ((i + 1) / steps.length * 100) + '%';
                });
            });
            bar.style.width = (100 / steps.length) + '%';
            var tabs = all('[data-tab]');
            tabs.forEach(function(b) {
                b.addEventListener('click', function() {
                    press(tabs, b);
                    all('[data-panel]').forEach(function(p) {
                        p.hidden = p.dataset.panel !== b.dataset.tab;
                    });
                });
            });
            var filters = all('[data-f]'),
                shots = all('.shot');
            filters.forEach(function(b) {
                b.addEventListener('click', function() {
                    press(filters, b);
                    shots.forEach(function(s) {
                        s.hidden = b.dataset.f !== 'all' && s.dataset.cat !== b.dataset.f;
                    });
                });
            });
            var box = document.getElementById('bp-lb'),
                view = box.querySelector('figure div'),
                cap = box.querySelector('figcaption'),
                current;

            function show(shot) {
                current = shot;
                view.innerHTML = '';
                var img = shot.querySelector('img');
                if (img) view.appendChild(img.cloneNode());
                else view.textContent = 'Image coming soon';
                cap.textContent = shot.dataset.title + ' (Illustrative Concept)';
                box.hidden = false;
            }

            function go(step) {
                if (!step) {
                    box.hidden = true;
                    current.focus();
                    return;
                }
                var list = shots.filter(function(s) {
                    return !s.hidden;
                });
                show(list[(list.indexOf(current) + step + list.length) % list.length]);
            }
            shots.forEach(function(s) {
                s.addEventListener('click', function() {
                    show(s);
                    box.querySelector('button').focus();
                });
            });
            all('[data-go]').forEach(function(b) {
                b.addEventListener('click', function() {
                    go(Number(b.dataset.go));
                });
            });
            document.addEventListener('keydown', function(e) {
                if (box.hidden) return;
                if (e.key === 'Escape') go(0);
                if (e.key === 'ArrowRight') go(1);
                if (e.key === 'ArrowLeft') go(-1);
            });
        })();
    </script>
@endsection
