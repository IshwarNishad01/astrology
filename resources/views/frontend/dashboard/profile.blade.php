@extends('frontend.layouts.app')

@section('title', 'My Profile | Veda Vastu Design Studio')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">


@php
    $u = auth()->user();
    $avatarSrc = $u->avatar
        ? (str_starts_with($u->avatar, 'http') ? $u->avatar : custom_asset('storage/' . $u->avatar))
        : custom_asset('assets/images/user.png');
@endphp

<div class="dashboard-section py-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <button class="dashboard-menu-btn d-inline-flex d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#dashboardSidebar" aria-controls="dashboardSidebar" aria-label="Dashboard Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="5" cy="12" r="2.2" fill="#d6b46d" />
                        <circle cx="12" cy="12" r="2.2" fill="#d6b46d" />
                        <circle cx="19" cy="12" r="2.2" fill="#d6b46d" />
                    </svg>
                    <span>Menu</span>
                </button>
                <div class="d-none d-lg-block">
                    @include('frontend.dashboard.sidebar')
                </div>
            </div>

            <div class="col-lg-9">
                <div class="dx-prof">
                    <section class="dx-head">
                        <div>
                            <p class="dx-eyebrow">Account Settings</p>
                            <h1>My Profile</h1>
                            <p>Keep your personal details, birth date, and contact information up to date.</p>
                        </div>
                    </section>

                    @if (session('success'))
                        <div class="dx-ok">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="dx-err">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="dx-pgrid">
                        <div class="dx-pcard">
                            <h2 class="dx-ptitle">Personal Information</h2>
                            <form action="{{ route('dashboard.profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="dx-fgrid">
                                    <div class="dx-full dx-avatar-row">
                                        <img src="{{ $avatarSrc }}" alt="{{ $u->name }}" class="dx-avatar" id="dxAvatarImg">
                                        <div>
                                            <label for="avatar">Profile Photo</label>
                                            <input type="file" id="avatar" name="avatar" accept="image/*">
                                            <small>JPG or PNG. The new photo is saved when you click Save Changes.</small>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="name">Full Name</label>
                                        <input type="text" id="name" name="name" value="{{ old('name', $u->name) }}" required>
                                    </div>
                                    <div>
                                        <label for="email">Email Address</label>
                                        <input type="email" id="email" value="{{ $u->email }}" readonly>
                                        <small>Email cannot be changed here.</small>
                                    </div>
                                    <div>
                                        <label for="phone_number">Phone / WhatsApp</label>
                                        <div style="display:flex;gap:8px;">
                                            <select id="phone_code" style="width:120px;flex:0 0 120px;">
                                                <option value="+91">+91 (IN)</option>
                                            </select>
                                            <input type="tel" id="phone_number" style="flex:1;" placeholder="Phone number">
                                        </div>
                                        <input type="hidden" id="phone" name="phone" value="{{ old('phone', $u->phone) }}">
                                    </div>
                                    <div>
                                        <label for="gender">Gender</label>
                                        <select id="gender" name="gender">
                                            <option value="">Select</option>
                                            <option value="Male" @selected(old('gender', $u->gender) === 'Male')>Male</option>
                                            <option value="Female" @selected(old('gender', $u->gender) === 'Female')>Female</option>
                                            <option value="Other" @selected(old('gender', $u->gender) === 'Other')>Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="dob">Date of Birth</label>
                                        <input type="date" id="dob" name="dob" value="{{ old('dob', $u->dob ? \Carbon\Carbon::parse($u->dob)->format('Y-m-d') : '') }}" max="{{ date('Y-m-d') }}">
                                    </div>
                                    <div>
                                        <label for="city">City</label>
                                        <input type="text" id="city" name="city" value="{{ old('city', $u->city) }}">
                                    </div>
                                    <div>
                                        <label for="country">Country</label>
                                        <select id="country" name="country" data-selected="{{ old('country', $u->country) }}">
                                            <option value="">Select Country</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="state">State</label>
                                        <select id="state" name="state" data-selected="{{ old('state', $u->state) }}">
                                            <option value="">Select State</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="pincode">Pincode / Postal Code</label>
                                        <input type="text" id="pincode" name="pincode" value="{{ old('pincode', $u->pincode) }}">
                                    </div>
                                    <div class="dx-full">
                                        <label for="address">Address</label>
                                        <textarea id="address" name="address" rows="3">{{ old('address', $u->address) }}</textarea>
                                    </div>
                                    <div class="dx-full">
                                        <button type="submit" class="dx-btn" style="color: #fff !important;">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="dx-pcard">
                            <h2 class="dx-ptitle">Change Password</h2>
                            <form action="{{ route('dashboard.profile.password') }}" method="POST">
                                @csrf
                                <div class="dx-fgrid">
                                    <div class="dx-full">
                                        <label for="current_password">Current Password</label>
                                        <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                                    </div>
                                    <div class="dx-full">
                                        <label for="password">New Password</label>
                                        <input type="password" id="password" name="password" autocomplete="new-password" required>
                                    </div>
                                    <div class="dx-full">
                                        <label for="password_confirmation">Confirm New Password</label>
                                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                                        <small id="dxMatch" aria-live="polite"></small>
                                    </div>
                                    <div class="dx-full">
                                        <label class="dx-show"><input type="checkbox" id="dxShow"> Show passwords</label>
                                    </div>
                                    <div class="dx-full">
                                        <button type="submit" class="dx-btn w-100" style="color: #fff !important;">Update Password</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="dashboardSidebar">
    <div class="offcanvas-header">
        <h5>Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        @include('frontend.dashboard.sidebar')
    </div>
</div>
<script>
(function () {
    var file = document.getElementById('avatar');
    var img = document.getElementById('dxAvatarImg');
    if (file && img) {
        file.addEventListener('change', function () {
            var f = file.files[0];
            if (f && f.type.indexOf('image/') === 0) img.src = URL.createObjectURL(f);
        });
    }
    var pw = document.getElementById('password');
    var pw2 = document.getElementById('password_confirmation');
    var note = document.getElementById('dxMatch');
    function check() {
        var bad = pw2.value && pw.value !== pw2.value;
        note.textContent = pw2.value ? (bad ? 'Passwords do not match yet.' : 'Passwords match.') : '';
        note.style.color = bad ? '#a33' : '#2f6b45';
        pw2.setCustomValidity(bad ? 'Passwords do not match.' : '');
    }
    pw.addEventListener('input', check);
    pw2.addEventListener('input', check);
    document.getElementById('dxShow').addEventListener('change', function () {
        var type = this.checked ? 'text' : 'password';
        ['current_password', 'password', 'password_confirmation'].forEach(function (id) {
            document.getElementById(id).type = type;
        });
    });
    document.querySelectorAll('.dx-prof form').forEach(function (form) {
        form.addEventListener('submit', function () {
            form.querySelector('button[type="submit"]').disabled = true;
        });
    });

    var countryStates = {};

    var countryEl = document.getElementById('country');
    var stateEl = document.getElementById('state');
    if (countryEl && stateEl) {
        var savedCountry = (countryEl.getAttribute('data-selected') || '').trim();
        var savedState = (stateEl.getAttribute('data-selected') || '').trim();

        function renderCountries() {
            var currentVal = countryEl.value || savedCountry;
            countryEl.innerHTML = '<option value="">Select Country</option>';
            Object.keys(countryStates).sort().forEach(function (c) {
                var opt = document.createElement('option');
                opt.value = c;
                opt.textContent = c;
                if (c === currentVal) opt.selected = true;
                countryEl.appendChild(opt);
            });
            if (currentVal && !countryStates[currentVal]) {
                var customCountry = document.createElement('option');
                customCountry.value = currentVal;
                customCountry.textContent = currentVal;
                customCountry.selected = true;
                countryEl.appendChild(customCountry);
            }
        }

        function populateStates(country, selectedState) {
            stateEl.innerHTML = '<option value="">Select State</option>';
            var states = countryStates[country] || [];
            states.forEach(function (s) {
                var opt = document.createElement('option');
                opt.value = s;
                opt.textContent = s;
                if (s === selectedState) opt.selected = true;
                stateEl.appendChild(opt);
            });
            if (selectedState && states.indexOf(selectedState) === -1) {
                var customState = document.createElement('option');
                customState.value = selectedState;
                customState.textContent = selectedState;
                customState.selected = true;
                stateEl.appendChild(customState);
            }
        }

        renderCountries();
        populateStates(countryEl.value, savedState);
        countryEl.addEventListener('change', function () {
            populateStates(this.value, '');
        });

        fetch("{{ custom_asset('data/countries-states.json') }}")
            .then(function (res) { return res.json(); })
            .then(function (json) {
                if (!json || !Array.isArray(json.data)) return;
                json.data.forEach(function (item) {
                    if (!item || !item.name) return;
                    var list = Array.isArray(item.states)
                        ? item.states.map(function (s) { return s.name; }).filter(Boolean)
                        : [];
                    if (list.length || !countryStates[item.name]) {
                        countryStates[item.name] = list;
                    }
                });
                renderCountries();
                populateStates(countryEl.value, savedState);
            })
            .catch(function () {});
    }
    var phoneHidden = document.getElementById('phone');
    var phoneCode = document.getElementById('phone_code');
    var phoneNum = document.getElementById('phone_number');
    if (phoneHidden && phoneCode && phoneNum) {
        var rawPhone = (phoneHidden.value || '').trim();
        if (rawPhone) {
            var matched = rawPhone.match(/^(\+\d{1,4})\s*(.*)$/);
            if (matched) {
                var codeOpt = Array.from(phoneCode.options).find(function (o) { return o.value === matched[1]; });
                if (!codeOpt) {
                    codeOpt = document.createElement('option');
                    codeOpt.value = matched[1];
                    codeOpt.textContent = matched[1];
                    phoneCode.appendChild(codeOpt);
                }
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
            .then(function (res) { return res.json(); })
            .then(function (json) {
                if (!json || !Array.isArray(json.data)) return;
                var selectedCode = phoneCode.value || '+91';
                var seen = {};
                phoneCode.innerHTML = '';
                json.data.forEach(function (item) {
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
                if (!Array.from(phoneCode.options).some(function (o) { return o.value === selectedCode; })) {
                    var custom = document.createElement('option');
                    custom.value = selectedCode;
                    custom.textContent = selectedCode;
                    custom.selected = true;
                    phoneCode.appendChild(custom);
                }
            })
            .catch(function () {});
    }
})();
</script>
@endsection