@php
    $footerPhone = \App\Models\Setting::where('key', 'support_mobile')->value('value');
    $footerEmail = \App\Models\Setting::where('key', 'support_email')->value('value');
    $footerAddress = \App\Models\Setting::where('key', 'address')->value('value');
    $footerCopyright = \App\Models\Setting::where('key', 'copyright')->value('value');
    $footerDigits = preg_replace('/\D/', '', $footerPhone ?? '');
    if (strlen($footerDigits) === 10) {
        $footerWa = '91' . $footerDigits;
        $footerTel = '+91' . $footerDigits;
    } else {
        $footerWa = $footerDigits;
        $footerTel = $footerDigits ? '+' . $footerDigits : '';
    }
@endphp

<footer class="vf" id="contact">
    <div class="vf-wrap">
        <div class="vf-cols">
            <div>
                <a href="{{ url('/') }}">
                    <img class="vf-logo" src="{{ custom_asset('assets/images/veda-vastu-logo-light.png') }}" alt="Veda Vastu Design Studio">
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
                    <li><a href="{{ route('astro.vastu') }}">Astro-Vastu</a></li>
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
                        Phone: <a href="tel:{{ $footerTel }}">{{ $footerPhone }}</a><br>
                        <a href="https://wa.me/{{ $footerWa }}" target="_blank" rel="noopener">Chat on WhatsApp</a><br>
                    @endif
                    @if($footerEmail)
                        <span style="white-space:nowrap;">Email: <a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a></span><br>
                    @endif
                    @if($footerAddress)
                        Address: {{ $footerAddress }}
                    @endif
                </p>
            </div>
        </div>

        <p class="vf-links" style="margin:24px 0 12px;font-size:13.5px;display:flex;flex-wrap:wrap;align-items:center;gap:8px 14px;">
            <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
            <span aria-hidden="true" style="opacity:.45;">|</span>
            <a href="{{ route('privacy') }}">Privacy Policy</a>
            <span aria-hidden="true" style="opacity:.45;">|</span>
            <a href="{{ route('refund.policy') }}">Refund &amp; Cancellation</a>
            <span aria-hidden="true" style="opacity:.45;">|</span>
            <a href="{{ route('support.policy') }}">Support Policy</a>
        </p>

        <p class="vf-note">Disclaimer: Vastu and astrology guidance is a traditional, interpretive design approach. No health, financial, relationship or career outcome is guaranteed. It does not replace qualified professional advice.</p>
        <p class="vf-copy">&copy; {{ date('Y') }} {!! $footerCopyright ?: 'Veda Vastu Design Studio' !!}. All Rights Reserved. &nbsp;|&nbsp; Designed and Developed by <a href="https://www.raysitworld.com/" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:underline;">Rays IT &amp; Design World</a></p>
    </div>
</footer>
