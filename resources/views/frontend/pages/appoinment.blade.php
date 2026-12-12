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
                    <div><label for="phone_number">Phone / WhatsApp</label>
                        <div style="display:flex;gap:8px;">
                            <select id="phone_code" style="width:120px;flex:0 0 120px;">
                                <option value="+91">+91 (IN)</option>
                            </select>
                            <input type="tel" id="phone_number" style="flex:1;" maxlength="150" placeholder="Phone number" required>
                        </div>
                        <input type="hidden" id="phone" name="phone" value="{{ old('phone') }}">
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
                    <div><label for="time">Preferred Time (9 AM to 6 PM)</label>
                        <select id="time" name="time" required>
                            <option value="">Please select</option>
                            @foreach (['Morning' => [540, 690], 'Afternoon' => [720, 990], 'Evening' => [1020, 1080]] as $group => [$from, $to])
                                <optgroup label="{{ $group }}">
                                    @for ($m = $from; $m <= $to; $m += 30)
                                        @php($value = sprintf('%02d:%02d', intdiv($m, 60), $m % 60))
                                        <option value="{{ $value }}" @selected(old('time') === $value)>
                                            {{ \Carbon\Carbon::createFromFormat('H:i', $value)->format('h:i A') }}
                                        </option>
                                    @endfor
                                </optgroup>
                            @endforeach
                        </select>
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
                    <div class="ap-full">
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        @error('g-recaptcha-response')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="ap-full"><button type="submit">Send Request</button></div>
                </div>
            </form>
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        </div>
    </div>

    <script>
        (function() {
            var zone = document.getElementById('timezone');
            if (zone && !zone.value && window.Intl) zone.value = Intl.DateTimeFormat().resolvedOptions().timeZone || '';

            var phoneHidden = document.getElementById('phone');
            var phoneCode = document.getElementById('phone_code');
            var phoneNum = document.getElementById('phone_number');
            if (phoneHidden && phoneCode && phoneNum) {
                var rawPhone = (phoneHidden.value || '').trim();
                if (rawPhone) {
                    var matched = rawPhone.match(/^(\+\d{1,4})\s*(.*)$/);
                    if (matched) {
                        phoneCode.value = matched[1];
                        phoneNum.value = matched[2];
                    } else {
                        phoneNum.value = rawPhone;
                    }
                }
                function syncPhone() {
                    var num = phoneNum.value.trim();
                    phoneHidden.value = num ? (phoneCode.value + ' ' + num) : '';
                }
                phoneCode.addEventListener('change', syncPhone);
                phoneNum.addEventListener('input', syncPhone);

                fetch("{{ custom_asset('data/country-codes.json') }}")
                    .then(function(res) { return res.json(); })
                    .then(function(json) {
                        if (!json || !Array.isArray(json.data)) return;
                        var selectedCode = phoneCode.value || '+91';
                        var seen = {};
                        phoneCode.innerHTML = '';
                        json.data.forEach(function(item) {
                            if (!item || !item.dial_code) return;
                            var dial = item.dial_code.trim();
                            var label = dial + (item.code ? ' (' + item.code + ')' : '');
                            var key = dial + '|' + (item.code || '');
                            if (seen[key]) return;
                            seen[key] = true;
                            var opt = document.createElement('option');
                            opt.value = dial;
                            opt.textContent = label;
                            if (dial === selectedCode) opt.selected = true;
                            phoneCode.appendChild(opt);
                        });
                        if (!Array.from(phoneCode.options).some(function(o) { return o.value === selectedCode; })) {
                            var custom = document.createElement('option');
                            custom.value = selectedCode;
                            custom.textContent = selectedCode;
                            custom.selected = true;
                            phoneCode.appendChild(custom);
                        }
                    })
                    .catch(function() {});
            }
        })();
    </script>
@endsection
