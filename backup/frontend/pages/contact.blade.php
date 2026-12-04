@extends('frontend.layouts.app')

@section('title', 'Contact | Veda Vastu Design Studio')
@section('meta_description', 'Get in touch with Veda Vastu Design Studio for remote or on-site Vastu Shastra, Vedic Astrology, and Astro-Vastu consultations.')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<div class="va" id="va-contact">
    <section class="va-hero">
        <div class="va-wrap">
            <p class="va-eyebrow">Contact</p>
            <h1>Let&rsquo;s Understand Your Space Together.</h1>
            <p class="va-intro">Whether you are planning a new home, evaluating an existing property or seeking personal astrological guidance, we would be happy to understand your requirements.</p>
        </div>
    </section>

    <section>
        <div class="va-wrap va-split">
            <div>
                <h2>Consultation Services</h2>
                <ul>
                    <li>Vedic Astrology Consultation</li>
                    <li>Remote Vastu Consultation</li>
                    <li>On-Site Vastu Assessment</li>
                    <li>Personalised Astro-Vastu Consultation</li>
                </ul>
                <h3>Veda Vastu Design Studio</h3>
                <p>India | Global Consultancy</p>
                <p>Phone: <a class="va-link" href="tel:+918926135500">+91 8926135500</a><br>
                    WhatsApp: <a class="va-link" href="https://wa.me/918926135500" target="_blank" rel="noopener">Chat with us</a><br>
                    Email: <a class="va-link" href="mailto:contact@vedavastudesign.com">contact@vedavastudesign.com</a><br>
                    Website: <a class="va-link" href="https://www.vedavastudesign.com">www.vedavastudesign.com</a></p>
            </div>

            <div>
                <p>Every meaningful space begins with understanding. Tell us a little about yours.</p>
                @if (session('success')) <p class="va-ok">{{ session('success') }}</p> @endif
                <form method="POST" action="{{ url('/contact') }}">
                    @csrf
                    <label>Full Name<input type="text" name="name" value="{{ old('name') }}" maxlength="150" required></label>
                    @error('name') <small>{{ $message }}</small> @enderror
                    <label>Email Address<input type="email" name="email" value="{{ old('email') }}" maxlength="150" required></label>
                    @error('email') <small>{{ $message }}</small> @enderror
                    <label>Phone / WhatsApp<input type="tel" name="phone" value="{{ old('phone') }}" maxlength="150" required></label>
                    @error('phone') <small>{{ $message }}</small> @enderror
                    <label>City and Country<input type="text" name="location" value="{{ old('location') }}" maxlength="150" required></label>
                    @error('location') <small>{{ $message }}</small> @enderror
                    <label>Consultation Required<select name="consultation" required>
                            <option value="">Please select</option>
                            @foreach (['Vedic Astrology Consultation', 'Remote Vastu Consultation', 'On-Site Vastu Assessment', 'Personalised Astro-Vastu Consultation'] as $service)
                            <option @selected(old('consultation')===$service)>{{ $service }}</option>
                            @endforeach
                        </select></label>
                    @error('consultation') <small>{{ $message }}</small> @enderror
                    <label>Brief Description of Your Requirements<textarea name="message" rows="5" maxlength="2000" required>{{ old('message') }}</textarea></label>
                    @error('message') <small>{{ $message }}</small> @enderror
                    <button type="submit">Request a Private Consultation</button>
                </form>
            </div>
        </div>
    </section>
</div>
<script>
    (function() {
        var page = document.getElementById('va-contact');
        if (!('IntersectionObserver' in window)) return;
        var items = page.querySelectorAll('section:not(.va-hero) .va-wrap > *');
        var watcher = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) {
                if (e.isIntersecting) {
                    e.target.classList.add('va-in');
                    watcher.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.1
        });
        items.forEach(function(el) {
            el.classList.add('va-anim');
            watcher.observe(el);
        });
        page.classList.add('va-js');
    })();
</script>
@endsection