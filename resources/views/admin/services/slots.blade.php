@extends('admin.layouts.app')

@section('title', 'Slot & Timing Settings')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">Slot &amp; Timing Settings</h4>
            <p class="text-muted mb-0">Configure daily consultation hours, breaks, and working days.</p>
        </div>

        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i> Back to Services
        </a>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Simple Settings Form --}}
    <form action="{{ route('admin.services.slots.update') }}" method="POST">
        @csrf

        <div class="card border shadow-none">
            <div class="card-body">

                {{-- SECTION 1: WORKING HOURS --}}
                <h5 class="fs-15 fw-semibold mb-3 border-bottom pb-2">
                    <i class="mdi mdi-clock-outline text-primary me-1"></i> Daily Working Hours
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Start Time (From) <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $startTime) }}" required>
                        <div class="form-text text-muted">e.g. 09:00 AM (Morning)</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">End Time (To) <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $endTime) }}" required>
                        <div class="form-text text-muted">e.g. 06:00 PM (18:00 Evening)</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Slot Duration (Minutes) <span class="text-danger">*</span></label>
                        <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $durationMinutes) }}" min="15" max="240" step="5" required>
                        <div class="form-text text-muted">60 mins = 1 hour slots</div>
                    </div>
                </div>

                {{-- SECTION 2: BREAKS (MULTIPLE) --}}
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fs-15 fw-semibold mb-0">
                        <i class="mdi mdi-silverware-fork-knife text-warning me-1"></i> Breaks (Lunch, Tea, Dinner)
                    </h5>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addBreakRow()">
                        <i class="mdi mdi-plus me-1"></i> Add Break
                    </button>
                </div>

                <div id="breaksContainer" class="mb-4">
                    @if(!empty($breaks))
                        @foreach($breaks as $bIdx => $bItem)
                            <div class="row g-2 align-items-center mb-2 break-row" id="break_row_{{ $bIdx }}">
                                <div class="col-md-5">
                                    <input type="text" name="break_titles[]" class="form-control" placeholder="Break Name (e.g. Lunch Break)" value="{{ $bItem['title'] ?? 'Break ' . ($bIdx + 1) }}">
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text">From</span>
                                        <input type="time" name="break_starts[]" class="form-control" value="{{ $bItem['start'] ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text">To</span>
                                        <input type="time" name="break_ends[]" class="form-control" value="{{ $bItem['end'] ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-outline-danger w-100" onclick="removeBreakRow('break_row_{{ $bIdx }}')">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div id="noBreaksText" class="text-muted fs-13 mb-4" style="display: {{ empty($breaks) ? 'block' : 'none' }};">
                    No breaks added yet. Click "+ Add Break" if you want to exclude lunch or rest hours.
                </div>

                {{-- SECTION 3: WORKING DAYS --}}
                <h5 class="fs-15 fw-semibold mb-3 border-bottom pb-2">
                    <i class="mdi mdi-calendar-check text-success me-1"></i> Working Days
                </h5>

                <div class="row g-2 mb-4">
                    @php
                        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    @endphp

                    @foreach ($daysOfWeek as $day)
                        @php
                            $isWorking = in_array($day, $workingDays);
                        @endphp
                        <div class="col-md-3 col-sm-6">
                            <div class="form-check p-2 border rounded">
                                <input class="form-check-input ms-1 me-2" type="checkbox" name="working_days[]" value="{{ $day }}" id="day_{{ $day }}" {{ $isWorking ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="day_{{ $day }}">
                                    {{ $day }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- SECTION 4: SPECIAL HOLIDAYS / OFF DATES --}}
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fs-15 fw-semibold mb-0">
                        <i class="mdi mdi-calendar-remove text-danger me-1"></i> Special Holidays / Off Dates
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="addHolidayRow()">
                        <i class="mdi mdi-plus me-1"></i> Add Holiday Date
                    </button>
                </div>

                <div id="holidaysContainer" class="mb-2">
                    @if(!empty($holidays))
                        @foreach($holidays as $hIdx => $hItem)
                            <div class="row g-2 align-items-center mb-2 holiday-row" id="holiday_row_{{ $hIdx }}">
                                <div class="col-md-7">
                                    <input type="text" name="holiday_titles[]" class="form-control" placeholder="Holiday Occasion (e.g. Diwali / Vacation)" value="{{ $hItem['title'] ?? 'Holiday ' . ($hIdx + 1) }}">
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                        <input type="date" name="holiday_dates[]" class="form-control" value="{{ $hItem['date'] ?? '' }}" min="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-outline-danger w-100" onclick="removeHolidayRow('holiday_row_{{ $hIdx }}')">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div id="noHolidaysText" class="text-muted fs-13 mb-4" style="display: {{ empty($holidays) ? 'block' : 'none' }};">
                    No special holidays added. Click "+ Add Holiday Date" to select any specific date when consultations will be closed.
                </div>

                {{-- SUBMIT BUTTON --}}
                <div class="border-top pt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="mdi mdi-content-save me-1"></i> Save Settings
                    </button>
                </div>

            </div>
        </div>
    </form>

</div>

<script>
    var breakCounter = {{ count($breaks) }};

    function addBreakRow() {
        breakCounter++;
        var container = document.getElementById('breaksContainer');
        var noBreaks = document.getElementById('noBreaksText');
        if (noBreaks) noBreaks.style.display = 'none';

        var div = document.createElement('div');
        div.className = 'row g-2 align-items-center mb-2 break-row';
        div.id = 'break_row_' + breakCounter;

        div.innerHTML = 
            '<div class="col-md-5">' +
                '<input type="text" name="break_titles[]" class="form-control" placeholder="Break Name (e.g. Tea Break)" value="Break ' + breakCounter + '">' +
            '</div>' +
            '<div class="col-md-3">' +
                '<div class="input-group">' +
                    '<span class="input-group-text">From</span>' +
                    '<input type="time" name="break_starts[]" class="form-control" value="13:00">' +
                '</div>' +
            '</div>' +
            '<div class="col-md-3">' +
                '<div class="input-group">' +
                    '<span class="input-group-text">To</span>' +
                    '<input type="time" name="break_ends[]" class="form-control" value="14:00">' +
                '</div>' +
            '</div>' +
            '<div class="col-md-1 text-end">' +
                '<button type="button" class="btn btn-outline-danger w-100" onclick="removeBreakRow(\'break_row_' + breakCounter + '\')">' +
                    '<i class="mdi mdi-delete"></i>' +
                '</button>' +
            '</div>';

        container.appendChild(div);
    }

    function removeBreakRow(id) {
        var el = document.getElementById(id);
        if (el) el.remove();

        var rows = document.querySelectorAll('.break-row');
        if (rows.length === 0) {
            var noBreaks = document.getElementById('noBreaksText');
            if (noBreaks) noBreaks.style.display = 'block';
        }
    }

    var holidayCounter = {{ count($holidays) }};

    function addHolidayRow() {
        holidayCounter++;
        var container = document.getElementById('holidaysContainer');
        var noHolidays = document.getElementById('noHolidaysText');
        if (noHolidays) noHolidays.style.display = 'none';

        var div = document.createElement('div');
        div.className = 'row g-2 align-items-center mb-2 holiday-row';
        div.id = 'holiday_row_' + holidayCounter;

        div.innerHTML = 
            '<div class="col-md-7">' +
                '<input type="text" name="holiday_titles[]" class="form-control" placeholder="Holiday Occasion (e.g. Vacation / Festival)" value="Holiday ' + holidayCounter + '">' +
            '</div>' +
            '<div class="col-md-4">' +
                '<div class="input-group">' +
                    '<span class="input-group-text"><i class="mdi mdi-calendar"></i></span>' +
                    '<input type="date" name="holiday_dates[]" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">' +
                '</div>' +
            '</div>' +
            '<div class="col-md-1 text-end">' +
                '<button type="button" class="btn btn-outline-danger w-100" onclick="removeHolidayRow(\'holiday_row_' + holidayCounter + '\')">' +
                    '<i class="mdi mdi-delete"></i>' +
                '</button>' +
            '</div>';

        container.appendChild(div);
    }

    function removeHolidayRow(id) {
        var el = document.getElementById(id);
        if (el) el.remove();

        var rows = document.querySelectorAll('.holiday-row');
        if (rows.length === 0) {
            var noHolidays = document.getElementById('noHolidaysText');
            if (noHolidays) noHolidays.style.display = 'block';
        }
    }
</script>
@endsection
