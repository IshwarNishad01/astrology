@php
    $footerPhone = \App\Models\Setting::where('key', 'support_mobile')->value('value');
    $footerEmail = \App\Models\Setting::where('key', 'support_email')->value('value');
    $footerAddress = \App\Models\Setting::where('key', 'address')->value('value');
    $footerDigits = preg_replace('/\D/', '', $footerPhone ?? '');
@endphp

<footer class="vf" id="contact">
    <div class="vf-wrap">
        <div class="vf-cols">
            <div>
                <a href="{{ url('/') }}">
                    <img class="vf-logo" src="{{ asset('public/assets/images/veda-vastu-logo-light.png') }}" alt="Veda Vastu Design Studio">
                </a>
                <h4>Veda Vastu Design Studio</h4>
                <p>Where Vedic Wisdom Meets Intelligent Design.</p>
                <p>India | Global Consultancy</p>
            </div>

            <div>
                <h4>Services</h4>
                <ul>
                    <li><a href="{{ url('/vedic-astrology') }}">Vedic Astrology</a></li>
                    <li><a href="{{ url('/vastu-shastra') }}">Vastu Shastra</a></li>
                    <li><a href="{{ url('/our-approach') }}">Astro-Vastu</a></li>
                    <li><a href="{{ url('/interior-design') }}">Interior Design Concepts</a></li>
                </ul>
            </div>

            <div>
                <h4>Quick Links</h4>
                <ul class="vf-links">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/our-philosophy') }}">Our Philosophy</a></li>
                    <li><a href="{{ url('/vastu-shastra') }}">Vastu Shastra</a></li>
                    <li><a href="{{ url('/vedic-astrology') }}">Vedic Astrology</a></li>
                    <li><a href="{{ url('/interior-design') }}">Interior Design</a></li>
                    <li><a href="{{ url('/our-approach') }}">Our Approach</a></li>
                    <li><a href="{{ url('/portfolio') }}">Portfolio</a></li>
                    <li><a href="{{ url('/insights') }}">Insights</a></li>
                    <li><a href="{{ url('/about') }}">About</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4>Contact</h4>
                <p>
                    @if($footerPhone)
                        Phone: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerPhone) }}">{{ $footerPhone }}</a><br>
                        <a href="https://wa.me/{{ $footerDigits }}" target="_blank" rel="noopener">Chat on WhatsApp</a><br>
                    @endif
                    @if($footerEmail)
                        Email: <a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a><br>
                    @endif
                    @if($footerAddress)
                        Address: {{ $footerAddress }}
                    @endif
                </p>
            </div>
        </div>

        {{-- Social, Privacy Policy and Terms links: add here once the real URLs are ready --}}

        <p class="vf-note">Disclaimer: Vastu and astrology guidance is a traditional, interpretive design approach. No health, financial, relationship or career outcome is guaranteed. It does not replace qualified professional advice.</p>
        <p class="vf-copy">&copy; {{ date('Y') }} Veda Vastu Design Studio. All Rights Reserved.</p>
    </div>
</footer>
