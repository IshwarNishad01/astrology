@extends('frontend.layouts.app')

@section('title', 'Appointments')

@section('content')
<div class="as_main_wrapper">

    {{-- Breadcrumb Banner --}}
    <section class="as_breadcrum_wrapper as_reveal">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1>Appointments</h1> 
                    <ul class="breadcrumb"> 
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li>Appointments</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
   
    {{-- Appointment Section (Original Theme Design) --}}
    <section class="as_appointment_wrapper as_padderBottom40 as_padderTop50 as_reveal">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center">Schedule Your Consultation</h1>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                            <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"></image>
                        </svg>
                    </span>
                    <p class="as_font14 as_padderBottom50 as_padderTop20">Select your preferred date and consultation time slot to reserve your appointment.</p>
                </div>

                <div class="col-lg-10 offset-lg-1 col-md-10 offset-md-1 col-sm-12">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="background: #eafaf1; color: #27ae60; border: 1px solid #27ae60; border-radius: 8px; padding: 14px 18px;">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form class="as_appointment_form" action="{{ route('contact.store') }}" method="POST" id="appointmentForm">
                        @csrf
                        <div class="row">

                            {{-- Left Column Inputs --}}
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="text" name="name" value="" placeholder="Name" class="form-control" required>
                                    <span><img src="{{ asset('assets/images/svg/user1.svg') }}" alt=""></span>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="booking_date" id="bookingDateInput" placeholder="Booking Of Date" class="form-control as_datepicker" required autocomplete="off">
                                    <span><img src="{{ asset('assets/images/svg/calendar.svg') }}" alt=""></span>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="phone" placeholder="Phone Number" class="form-control" required>
                                    <span><img src="{{ asset('assets/images/svg/phone1.svg') }}" alt=""></span>
                                </div>
                            </div>

                            {{-- Right Column Inputs --}}
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="email" name="email" value="" placeholder="Email" class="form-control" required>
                                    <span><img src="{{ asset('assets/images/svg/mail1.svg') }}" alt=""></span>
                                </div>

                                {{-- Booking of Time with Interactive Slots Dropdown --}}
                                <div class="form-group" style="position: relative;" id="timeSlotGroup">
                                    <input type="text" name="booking_time" id="bookingTimeInput" placeholder="Booking Of Time" class="form-control" readonly style="cursor: pointer; background: #ffffff;" onclick="toggleSlotsDropdown()" required autocomplete="off">
                                    <span><img src="{{ asset('assets/images/svg/clock.svg') }}" alt=""></span>

                                    {{-- Interactive 1-Hour Slots Popup --}}
                                    <div id="slotsDropdownMenu" style="display: none; position: absolute; top: calc(100% + 5px); left: 0; right: 0; z-index: 1050; background: #ffffff; border: 1.5px solid #ff7010; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.18); padding: 14px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; border-bottom: 1px solid #f0f0f0; padding-bottom: 6px;">
                                            <span style="font-size: 13px; font-weight: 700; color: #10213a;">
                                                <i class="fa-regular fa-clock me-1" style="color: #ff7010;"></i> Select 1-Hour Slot
                                            </span>
                                            <span onclick="closeSlotsDropdown()" style="cursor: pointer; font-size: 20px; color: #999; line-height: 1;">&times;</span>
                                        </div>

                                        <div class="slots-container" style="display: flex; flex-direction: column; gap: 6px; max-height: 220px; overflow-y: auto;">
                                            @foreach($slots as $sTime)
                                                <div class="slot-item-btn" onclick="selectSlot('{{ $sTime }}')" style="padding: 9px 12px; border: 1px solid #e7e7e7; border-radius: 6px; font-size: 13px; font-weight: 600; color: #10213a; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s ease; background: #fafafa;">
                                                    <span>{{ $sTime }}</span>
                                                    <span style="font-size: 11px; color: #27ae60; font-weight: 600;">Available</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="as_select_box">
                                        <select name="service" id="serviceSelect" class="form-control" data-placeholder="Select service">
                                            @foreach($allServices as $kSlug => $sItem)
                                                <option value="{{ $sItem['title'] }} ({{ $sItem['price'] }})" {{ ($selectedSlug === $kSlug || ($selectedService && $selectedService['slug'] === $kSlug)) ? 'selected' : '' }}>
                                                    {{ $sItem['title'] }} - {{ $sItem['price'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div> 
                                </div>
                            </div>

                            {{-- Full Width Message & Submit --}}
                            <div class="col-lg-12">
                                <div class="form-group as_padderBottom10">
                                    <textarea name="user_address" class="form-control" placeholder="Address / Consultation Details" id="userAddressInput" required></textarea>
                                </div>
                                
                                {{-- Hidden fields to compile cleanly into ContactInquiry --}}
                                <input type="hidden" name="subject" id="finalSubject" value="Consultation Booking Request">
                                <input type="hidden" name="message" id="finalMessage" value="">

                                <button type="submit" class="as_btn">Request Consultation</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section> 

</div>

{{-- Slots Selection Script --}}
<script>
    function toggleSlotsDropdown() {
        var menu = document.getElementById('slotsDropdownMenu');
        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'block';
        } else {
            menu.style.display = 'none';
        }
    }

    function closeSlotsDropdown() {
        document.getElementById('slotsDropdownMenu').style.display = 'none';
    }

    function selectSlot(slotText) {
        document.getElementById('bookingTimeInput').value = slotText;
        
        // Highlight active slot
        document.querySelectorAll('.slot-item-btn').forEach(function(el) {
            el.style.background = '#fafafa';
            el.style.borderColor = '#e7e7e7';
            el.style.color = '#10213a';
        });

        if (event && event.currentTarget) {
            event.currentTarget.style.background = '#fff8f2';
            event.currentTarget.style.borderColor = '#ff7010';
            event.currentTarget.style.color = '#ff7010';
        }

        closeSlotsDropdown();
    }

    // Close slots dropdown when clicked outside
    document.addEventListener('click', function(e) {
        var group = document.getElementById('timeSlotGroup');
        var menu = document.getElementById('slotsDropdownMenu');
        if (group && menu && !group.contains(e.target)) {
            menu.style.display = 'none';
        }
    });

    // Hover effect for slot buttons
    document.querySelectorAll('.slot-item-btn').forEach(function(btn) {
        btn.addEventListener('mouseenter', function() {
            if (this.style.borderColor !== 'rgb(255, 112, 16)') {
                this.style.background = '#f2f5f9';
            }
        });
        btn.addEventListener('mouseleave', function() {
            if (this.style.borderColor !== 'rgb(255, 112, 16)') {
                this.style.background = '#fafafa';
            }
        });
    });

    // Form submit pre-processor
    var form = document.getElementById('appointmentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            var date = document.getElementById('bookingDateInput').value;
            var time = document.getElementById('bookingTimeInput').value;
            var serviceSelect = document.getElementById('serviceSelect');
            var service = serviceSelect ? serviceSelect.value : 'Consultation';
            var address = document.getElementById('userAddressInput').value;

            document.getElementById('finalSubject').value = 'Appointment Booking: ' + service + ' on ' + date + ' (' + time + ')';

            var compiled = "=== APPOINTMENT BOOKING REQUEST ===\n" +
                           "Service: " + service + "\n" +
                           "Booking Date: " + date + "\n" +
                           "Booking Time Slot: " + time + "\n" +
                           "Address / Details: " + address + "\n" +
                           "===================================";

            document.getElementById('finalMessage').value = compiled;
        });
    }
</script>
@endsection
