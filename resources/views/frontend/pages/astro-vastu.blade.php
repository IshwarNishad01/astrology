@extends('frontend.layouts.app')

@section('title', 'Astro-Vastu Consultation | Veda Vastu Design Studio')
@section('meta_description', 'Astro-Vastu consultation: birth chart analysis and Vastu assessment considered together.
    Remote and on-site options.')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Manrope:wght@400;600;700&display=swap"
        rel="stylesheet">
    
    <div id="av">
        <section class="hero">
            <div class="w two">
                <div class="txt">
                    <p class="eb">Astro-Vastu Consultation</p>
                    <h1>Aligning Personal Energies with the Spaces We Live In.</h1>
                    <p class="sub">An integrated approach combining the traditional principles of Vedic Astrology and
                        Vastu Shastra to understand the relationship between an individual, their home and their living
                        environment.</p>
                    <a class="btn" href="#av-enquiry">Begin Your Consultation</a><a class="btn line"
                        href="#av-process">See How It Works</a>
                </div>
                <figure><img src="{{ custom_asset('assets/images/astro-vastu/hero.webp') }}"
                        alt="A person and birth chart connected to a floor plan" width="1400" height="1050"
                        decoding="async">
                    <figcaption>Concept visual</figcaption>
                </figure>
            </div>
        </section>

        <section>
            <div class="w two">
                <div class="an">
                    <h2>What is Astro-Vastu?</h2>
                    <p>Astro-Vastu brings together two traditional Indian knowledge systems. Vedic Astrology studies an
                        individual&rsquo;s birth chart, including the Ascendant, planetary placements, houses and relevant
                        planetary periods. Vastu Shastra examines the relationship between a property and its spatial
                        organisation, including directions, zones, the five elements, entrance and room placement.</p>
                    <p>In an Astro-Vastu consultation, these two perspectives are considered together, to develop
                        recommendations that take account of both your astrological profile and your property. It is a
                        personalised interpretive process, not a formula that assigns a particular room or direction to
                        everyone.</p>
                </div>
                <div class="an">
                    <figure><img src="{{ custom_asset('assets/images/astro-vastu/living.webp') }}"
                            alt="Living room with chart and compass line art" width="1400" height="788" loading="lazy"
                            decoding="async">
                        <figcaption>Concept visual</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="alt">
            <div class="w">
                <div class="head an">
                    <h2>How We Interpret Astro-Vastu</h2>
                </div>
                <div class="g">
                    <article class="c an" style="--d:0ms">
                        <p class="eb">A. The Individual</p>
                        <h3>Birth Chart Analysis</h3>
                        <p>The interpretation is based on traditional Vedic astrological principles and the information you
                            provide.</p>
                        <ul>
                            <li>Ascendant and its ruling planet</li>
                            <li>Relevant planetary placements and house influences</li>
                            <li>Planets associated with home, comfort, family and professional life</li>
                            <li>Relevant planetary periods, where they add context</li>
                        </ul>
                    </article>
                    <article class="c an" style="--d:150ms">
                        <p class="eb">B. The Property</p>
                        <h3>Vastu Assessment</h3>
                        <p>We examine the property using traditional Vastu principles.</p>
                        <ul>
                            <li>Main entrance and orientation</li>
                            <li>Directional zones and their associations</li>
                            <li>Five elements and Brahmasthan</li>
                            <li>45 Devata framework, where relevant</li>
                            <li>Room locations, use and organisation</li>
                            <li>Floor-plan assessment and Vastu gridding</li>
                        </ul>
                    </article>
                    <article class="c an" style="--d:300ms">
                        <p class="eb">C. The Integration</p>
                        <h3>Astro-Vastu Interpretation</h3>
                        <p>Both perspectives are considered together, giving more individual recommendations than general
                            directional rules alone.</p>
                        <p>A property may have characteristics that deserve attention under Vastu. Your chart and practical
                            circumstances add context for prioritising them, alongside family lifestyle, comfort, function
                            and the physical limits of the property.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="dk" id="av-process">
            <div class="w">
                <div class="head an">
                    <h2>The Six-Stage Client Journey</h2>
                </div>
                <div class="an">
                    <figure><img src="{{ custom_asset('assets/images/astro-vastu/process.webp') }}"
                            alt="Birth chart, floor plan, compass, materials and interior in a sequence" width="1400"
                            height="788" loading="lazy" decoding="async">
                        <figcaption>Concept visual</figcaption>
                    </figure>
                </div>
                <div class="steps" role="tablist"><button type="button" role="tab" data-s="0"
                        aria-selected="true"><b>1</b><span>Understanding You</span></button><button type="button"
                        role="tab" data-s="1" aria-selected="false"><b>2</b><span>Understanding Your
                            Property</span></button><button type="button" role="tab" data-s="2"
                        aria-selected="false"><b>3</b><span>Vastu Mapping</span></button><button type="button"
                        role="tab" data-s="3" aria-selected="false"><b>4</b><span>Birth Chart
                            Interpretation</span></button><button type="button" role="tab" data-s="4"
                        aria-selected="false"><b>5</b><span>Integrated Astro-Vastu Assessment</span></button><button
                        type="button" role="tab" data-s="5" aria-selected="false"><b>6</b><span>Personalised
                            Recommendations</span></button></div>
                <div class="pane" data-p="0">
                    <h3>Understanding You</h3>
                    <p>We collect the relevant birth details, family requirements, lifestyle preferences and consultation
                        objectives.</p>
                </div>
                <div class="pane" data-p="1" hidden>
                    <h3>Understanding Your Property</h3>
                    <p>We review the floor plan, orientation, entrance, dimensions, room arrangements and photographs.</p>
                </div>
                <div class="pane" data-p="2" hidden>
                    <h3>Vastu Mapping</h3>
                    <p>We examine directional zones, the five elements, Brahmasthan and other relevant traditional
                        considerations.</p>
                </div>
                <div class="pane" data-p="3" hidden>
                    <h3>Birth Chart Interpretation</h3>
                    <p>We study relevant astrological factors and their traditional significance for the consultation.</p>
                </div>
                <div class="pane" data-p="4" hidden>
                    <h3>Integrated Astro-Vastu Assessment</h3>
                    <p>We bring the two assessments together, identify observations and prioritise practical
                        recommendations.</p>
                </div>
                <div class="pane" data-p="5" hidden>
                    <h3>Personalised Recommendations</h3>
                    <p>We present the findings, suggested spatial adjustments and traditional remedies, where applicable.
                    </p>
                </div>
            </div>
        </section>

        <section>
            <div class="w two">
                <div class="an">
                    <figure><img src="{{ custom_asset('assets/images/astro-vastu/mapping.webp') }}"
                            alt="Floor plan with directional zones and central space" width="1400" height="1050"
                            loading="lazy" decoding="async">
                        <figcaption>Concept visual</figcaption>
                    </figure>
                </div>
                <div class="an">
                    <h2>Vastu Mapping</h2>
                    <p>We examine directional zones and their traditional associations, five-element considerations, the
                        Brahmasthan (central space), room locations and spatial organisation, using floor-plan assessment
                        and Vastu gridding. The 45 Devata framework is included where relevant.</p>
                    <p><small>The visual is illustrative and not a technically accurate Vastu plan.</small></p>
                </div>
            </div>
        </section>

        <section class="alt">
            <div class="w">
                <div class="head an">
                    <h2>What You Will Receive</h2>
                    <p>Depending on the agreed scope, the consultation may include:</p>
                </div>
                <div class="two">
                    <div class="an">
                        <figure><img src="{{ custom_asset('assets/images/astro-vastu/method.webp') }}"
                                alt="Astrology wheel, compass, floor plan and notes on a desk" width="1400"
                                height="1050" loading="lazy" decoding="async">
                            <figcaption>Concept visual</figcaption>
                        </figure>
                    </div>
                    <div class="an">
                        <figure><img src="{{ custom_asset('assets/images/astro-vastu/report.webp') }}"
                                alt="Sample consultation report and boards" width="1400" height="788" loading="lazy"
                                decoding="async">
                            <figcaption>Concept visual</figcaption>
                        </figure>
                    </div>
                </div>
                <ul class="chips">
                    <li class="an" style="--d:0ms">Birth chart observations relevant to the engagement</li>
                    <li class="an" style="--d:100ms">Property orientation and floor-plan assessment</li>
                    <li class="an" style="--d:200ms">Vastu directional mapping and gridding</li>
                    <li class="an" style="--d:300ms">Integrated Astro-Vastu observations</li>
                    <li class="an" style="--d:0ms">Room-wise recommendations and spatial suggestions</li>
                    <li class="an" style="--d:100ms">Five-element and Brahmasthan observations</li>
                    <li class="an" style="--d:200ms">Suggested adjustments and traditional remedies, where appropriate
                    </li>
                    <li class="an" style="--d:300ms">A consolidated digital consultation report</li>
                </ul>
            </div>
        </section>

        <section>
            <div class="w">
                <div class="head an">
                    <h2>Who Is This Consultation For?</h2>
                </div>
                <ul class="chips three">
                    <li class="an" style="--d:0ms">People planning to purchase or build a new home</li>
                    <li class="an" style="--d:100ms">Families moving into a new property</li>
                    <li class="an" style="--d:200ms">Homeowners considering renovation or spatial changes</li>
                    <li class="an" style="--d:300ms">People who want birth-chart considerations in their Vastu
                        assessment</li>
                    <li class="an" style="--d:0ms">NRIs and international clients planning homes in India</li>
                    <li class="an" style="--d:100ms">Individuals seeking a combined astrology and Vastu perspective
                    </li>
                </ul>
            </div>
        </section>

        <section class="dk">
            <div class="w">
                <div class="head an">
                    <h2>Consultation Formats</h2>
                </div>
                <div class="two">
                    <div class="an">
                        <h3>Remote Astro-Vastu Consultation</h3>
                        <p>For clients in India and overseas. The assessment uses your birth details, floor plans, property
                            orientation, photographs and other relevant information.</p>
                    </div>
                    <div class="an">
                        <h3>On-Site Astro-Vastu Assessment</h3>
                        <p>For clients who prefer an in-person assessment, so the property can be examined directly. Travel
                            and accommodation are discussed separately.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="av-enquiry">
            <div class="w">
                <div class="head an">
                    <h2>Begin Your Personal Astro-Vastu Consultation</h2>
                    <p>Every individual and every property is different. Share a little about your requirements, and we will
                        guide you through the appropriate consultation process. Please do not send birth details or property
                        documents yet.</p>
                </div>
                <form id="av-form" method="POST" action="{{ route('book.consultation') }}">
                    @csrf
                    <input type="hidden" name="source" value="astro-vastu">
                    <input type="hidden" name="consent" value="1">
                    @if (session('success')) <p class="av-ok" style="grid-column:1/-1;background:#e3eee6;color:#263B32;padding:12px 16px;border-radius:5px;margin-bottom:8px">{{ session('success') }}</p> @endif
                    <label>Consultation Format<select name="service" data-l="Consultation Format" required>
                            <option value="">Please select</option>
                            <option>Remote Astro-Vastu Consultation</option>
                            <option>On-Site Astro-Vastu Assessment</option>
                        </select></label><label>Name<input type="text" name="name" data-l="Name" required
                            maxlength="150"></label><label>Email<input type="email" name="email" data-l="Email" required
                            maxlength="150"></label><label>Phone / WhatsApp<div data-phone-group style="display:flex;gap:8px;margin-top:4px;"><select data-phone-code style="width:120px;flex:0 0 120px;"><option value="+91">+91 (IN)</option></select><input type="tel" data-phone-number style="flex:1;" data-l="Phone / WhatsApp" required maxlength="150" placeholder="Phone number"><input type="hidden" name="phone"></div></label><script src="{{ custom_asset('js/phone-code.js') }}" defer></script><label>City and Country<input
                            type="text" name="location" data-l="City and Country" required maxlength="150"></label><label>Property
                        Status<select name="property_status" data-l="Property Status" required>
                            <option value="">Please select</option>
                            <option>Planning</option>
                            <option>Under construction</option>
                            <option>Existing property</option>
                            <option>Renovation</option>
                        </select></label><label>Property Type<select name="property_type" data-l="Property Type" required>
                            <option value="">Please select</option>
                            <option>Apartment</option>
                            <option>Independent house</option>
                            <option>Villa</option>
                            <option>Other</option>
                        </select></label><label>Preferred Date<input type="date" name="date" data-l="Preferred Date" min="{{ date('Y-m-d') }}" required></label><label>Preferred Time (9 AM to 6 PM)<select name="time" data-l="Preferred Time" required><option value="">Please select</option>@foreach (['Morning' => [540, 690], 'Afternoon' => [720, 990], 'Evening' => [1020, 1080]] as $group => [$from, $to])<optgroup label="{{ $group }}">@for ($m = $from; $m <= $to; $m += 30)@php($value = sprintf('%02d:%02d', intdiv($m, 60), $m % 60))<option value="{{ $value }}" @selected(old('time') === $value)>{{ \Carbon\Carbon::createFromFormat('H:i', $value)->format('h:i A') }}</option>@endfor</optgroup>@endforeach</select></label><label>Your Time Zone<input type="text" name="timezone" data-l="Time Zone" placeholder="e.g. Asia/Kolkata" maxlength="100" required></label><label class="full">Short Description of Your Requirement
                        <textarea name="message" data-l="Requirement" rows="4" required maxlength="800"></textarea>
                    </label>
                    <div class="full">
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        @error('g-recaptcha-response') <small style="color:#b42318;">{{ $message }}</small> @enderror
                    </div>
                    <div class="full"><button class="btn" type="submit">Send Request</button></div>
                </form>
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            </div>
        </section>

        <section class="alt" style="padding:34px 0">
            <div class="w">
                <p class="note">Astro-Vastu is a traditional interpretive consultation. It does not guarantee outcomes in
                    health, wealth, relationships or career. Recommendations are traditional guidance alongside practical
                    considerations and do not replace architectural, structural or engineering advice.</p>
            </div>
        </section>
    </div>

    <script>
        (function() {
            var page = document.getElementById('av');
            var tabs = Array.prototype.slice.call(page.querySelectorAll('[data-s]'));

            function open(n) {
                tabs.forEach(function(t, i) {
                    t.setAttribute('aria-selected', i === n);
                    t.classList.toggle('done', i <= n);
                });
                page.querySelectorAll('[data-p]').forEach(function(p) {
                    p.hidden = Number(p.dataset.p) !== n;
                });
            }
            tabs.forEach(function(t, i) {
                t.addEventListener('click', function() {
                    open(i);
                });
            });
            open(0);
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
@endsection
