@extends('frontend.layouts.app')

@section('title', 'Book a Consultation | Veda Vastu Design Studio')
@section('meta_description', 'Request a private consultation for Vedic Astrology, Remote or On-Site Vastu Assessment, or
    Astro-Vastu spatial planning.')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Manrope:wght@400;600;700&display=swap"
        rel="stylesheet">

    <div class="ap">
        <section class="ap-hero">
            <div class="ap-wrap">
                <p class="ap-eyebrow">Book a Consultation</p>
                <h1>Request a Private Consultation</h1>
                <p>Share your details and preferred time. We will review your request and confirm the appointment.</p>
            </div>
        </section>

        <div class="ap-wrap ap-body">
            <aside>
                <h2>How It Works</h2>
                <ol>
                    <li>Send your request</li>
                    <li>We review and confirm scope and fee</li>
                    <li>You receive payment instructions</li>
                    <li>Booking is confirmed after payment</li>
                    <li>Consultation online or in person</li>
                </ol>
            </aside>

            <form method="POST" action="{{ url('/book-consultation') }}">
                @csrf
                @if (session('success'))
                    <p class="ap-ok" role="status">{{ session('success') }}</p>
                @endif
                <div class="ap-grid">
                    <div class="ap-full"><label for="service">Consultation Service</label>
                        <select id="service" name="service" required>
                            <option value="">Please select</option>
                            @foreach (['Vedic Astrology Consultation', 'Remote Vastu Consultation', 'On-Site Vastu Assessment', 'Remote Astro-Vastu Consultation', 'On-Site Astro-Vastu Assessment'] as $service)
                                <option @selected(old('service') === $service)>{{ $service }}</option>
                            @endforeach
                        </select>
                        @error('service')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div><label for="name">Full Name</label><input type="text" id="name" name="name"
                            value="{{ old('name') }}" maxlength="150" required>
                        @error('name')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div><label for="email">Email Address</label><input type="email" id="email" name="email"
                            value="{{ old('email') }}" maxlength="150" required>
                        @error('email')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div><label for="phone">Phone / WhatsApp</label><input type="tel" id="phone" name="phone"
                            value="{{ old('phone') }}" maxlength="150" required>
                        @error('phone')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div><label for="location">City and Country</label><input type="text" id="location" name="location"
                            value="{{ old('location') }}" maxlength="150" required>
                        @error('location')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div><label for="date">Preferred Date</label><input type="date" id="date" name="date"
                            value="{{ old('date') }}" maxlength="150" required min="{{ date('Y-m-d') }}">
                        @error('date')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div><label for="time">Preferred Time</label><input type="time" id="time" name="time"
                            value="{{ old('time') }}" maxlength="150" required>
                        @error('time')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="ap-full"><label for="timezone">Your Time Zone</label>
                        <input type="text" id="timezone" name="timezone" value="{{ old('timezone') }}" maxlength="100"
                            placeholder="e.g. Asia/Kolkata" required>
                        @error('timezone')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="ap-full"><label for="message">Brief Description of Your Requirements</label>
                        <textarea id="message" name="message" rows="4" maxlength="2000" required>{{ old('message') }}</textarea>
                        @error('message')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="ap-full"><label class="ap-check"><input type="checkbox" name="consent" value="1"
                                required> I agree to be contacted about this request.</label>
                        @error('consent')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="ap-full"><button type="submit">Send Request</button></div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            var zone = document.getElementById('timezone');
            if (zone && !zone.value && window.Intl) zone.value = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
        })();
    </script>
@endsection
