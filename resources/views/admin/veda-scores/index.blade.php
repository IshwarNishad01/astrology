@extends('admin.layouts.app')

@section('title', 'Veda Score Leads')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">Veda Score Leads</h4>
            <p class="text-muted mb-0">Track users who calculated their house Veda Score</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Veda Score Checks</p>
                    <h3 class="mb-0 fw-bold">{{ $totalChecks }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Checks Today</p>
                    <h3 class="mb-0 fw-bold text-primary">{{ $todayChecks }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Average Score</p>
                    <h3 class="mb-0 fw-bold text-success">{{ $averageScore }} / 100</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.veda-scores.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
                <select name="grade" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Score Grades</option>
                    <option value="excellent" @selected(request('grade') === 'excellent')>Excellent (80+)</option>
                    <option value="good" @selected(request('grade') === 'good')>Good (65–79)</option>
                    <option value="average" @selected(request('grade') === 'average')>Average (50–64)</option>
                    <option value="risky" @selected(request('grade') === 'risky')>Poor / Risky (&lt;50)</option>
                </select>
                <select name="property_type" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Property Types</option>
                    @foreach ($propertyTypes as $pt)
                        <option value="{{ $pt }}" @selected(request('property_type') === $pt)>{{ $pt }}</option>
                    @endforeach
                </select>
                @if (request('grade') || request('property_type'))
                    <a href="{{ route('admin.veda-scores.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle datatable">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Client &amp; WhatsApp</th>
                            <th>Property &amp; City</th>
                            <th>Score &amp; Grade</th>
                            <th>Breakdown</th>
                            <th>Date &amp; Time</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vedaScores as $index => $entry)
                            @php
                                $digits = preg_replace('/\D/', '', $entry->phone ?? '');
                                $waNumber = strlen($digits) === 10 ? '91' . $digits : $digits;
                                $score = (int) $entry->total_score;
                                $badgeClass = $score >= 80 ? 'bg-success' : ($score >= 65 ? 'bg-info' : ($score >= 50 ? 'bg-warning text-dark' : 'bg-danger'));
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $entry->name ?: 'Anonymous' }}</strong>
                                    @if (!$entry->is_read)
                                        <span class="badge bg-warning text-dark ms-1">New</span>
                                    @endif
                                    @if ($entry->phone)
                                        <br>
                                        <small>
                                            @if ($waNumber)
                                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="text-success fw-semibold">
                                                    <i class="mdi mdi-whatsapp"></i> {{ $entry->phone }}
                                                </a>
                                            @else
                                                {{ $entry->phone }}
                                            @endif
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ $entry->property_type ?: '-' }}
                                    @if ($entry->city)
                                        <br><small class="text-muted">{{ $entry->city }}</small>
                                    @endif
                                </td>

                                <td>
                                    <strong class="fs-15">{{ $entry->total_score }} / 100</strong>
                                    <br>
                                    <span class="badge {{ $badgeClass }}">{{ $entry->grade }}</span>
                                </td>

                                <td>
                                    <small class="d-block text-muted">
                                        Entrance: <strong>{{ $entry->entrance_score }}/20</strong> |
                                        Kitchen: <strong>{{ $entry->kitchen_score }}/15</strong> |
                                        Bedroom: <strong>{{ $entry->bedroom_score }}/15</strong>
                                    </small>
                                    <small class="d-block text-muted">
                                        Toilet: <strong>{{ $entry->toilet_score }}/10</strong> |
                                        Plot: <strong>{{ $entry->plot_score }}/10</strong> |
                                        Center: <strong>{{ $entry->center_score }}/10</strong> |
                                        Astro: <strong>{{ $entry->astro_score }}/20</strong>
                                    </small>
                                </td>

                                <td>
                                    {{ $entry->created_at->format('d M Y') }}
                                    <br>
                                    <small class="text-muted">{{ $entry->created_at->format('h:i A') }}</small>
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-info" title="View Details"
                                            data-bs-toggle="modal" data-bs-target="#vedaScoreModal{{ $entry->id }}">
                                            <i class="mdi mdi-eye"></i>
                                        </button>
                                        <form action="{{ route('admin.veda-scores.destroy', $entry->id) }}" method="POST" onsubmit="return confirm('Delete this Veda Score entry?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">No Veda Score checks recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach ($vedaScores as $entry)
        @php
            $digits = preg_replace('/\D/', '', $entry->phone ?? '');
            $waNumber = strlen($digits) === 10 ? '91' . $digits : $digits;
            $score = (int) $entry->total_score;
            $badgeClass = $score >= 80 ? 'bg-success' : ($score >= 65 ? 'bg-info' : ($score >= 50 ? 'bg-warning text-dark' : 'bg-danger'));
            $answers = $entry->answers ?? [];
            $answerLabels = [
                'entrance' => 'Main Entrance Direction',
                'kitchen' => 'Kitchen Direction',
                'bedroom' => 'Master Bedroom Direction',
                'toilet' => 'Toilet / Septic Tank',
                'shape' => 'Plot / Flat Shape',
                'slope' => 'Slope / Balcony',
                'center' => 'Brahmasthan (Center)',
                'rashi' => 'Rashi / Moon Sign',
                'facing' => 'House Facing',
                'muhurat' => 'Griha Pravesh Muhurat',
                'stress' => 'Financial / Health Stress (2 yrs)',
            ];
        @endphp
        <div class="modal fade" id="vedaScoreModal{{ $entry->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Veda Score Details — {{ $entry->name ?: 'Anonymous' }}
                            <span class="badge {{ $badgeClass }} ms-2">{{ $entry->total_score }}/100 ({{ $entry->grade }})</span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="fw-semibold mb-2">Client Details</h6>
                                    <p class="mb-1"><strong>Name:</strong> {{ $entry->name ?: 'Anonymous' }}</p>
                                    <p class="mb-1">
                                        <strong>WhatsApp:</strong>
                                        @if ($waNumber)
                                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="text-success fw-semibold">
                                                <i class="mdi mdi-whatsapp"></i> {{ $entry->phone }}
                                            </a>
                                        @else
                                            {{ $entry->phone ?: '-' }}
                                        @endif
                                    </p>
                                    <p class="mb-1"><strong>Property Type:</strong> {{ $entry->property_type ?: '-' }}</p>
                                    <p class="mb-1"><strong>City:</strong> {{ $entry->city ?: '-' }}</p>
                                    <p class="mb-0"><strong>Checked On:</strong> {{ $entry->created_at->format('d M Y, h:i A') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="fw-semibold mb-2">Score Breakdown</h6>
                                    <div class="d-flex justify-content-between border-bottom py-1"><span>Main Entrance</span><strong>{{ $entry->entrance_score }} / 20</strong></div>
                                    <div class="d-flex justify-content-between border-bottom py-1"><span>Kitchen</span><strong>{{ $entry->kitchen_score }} / 15</strong></div>
                                    <div class="d-flex justify-content-between border-bottom py-1"><span>Master Bedroom</span><strong>{{ $entry->bedroom_score }} / 15</strong></div>
                                    <div class="d-flex justify-content-between border-bottom py-1"><span>Toilet / Septic</span><strong>{{ $entry->toilet_score }} / 10</strong></div>
                                    <div class="d-flex justify-content-between border-bottom py-1"><span>Plot Shape + Slope</span><strong>{{ $entry->plot_score }} / 10</strong></div>
                                    <div class="d-flex justify-content-between border-bottom py-1"><span>Brahmasthan (Center)</span><strong>{{ $entry->center_score }} / 10</strong></div>
                                    <div class="d-flex justify-content-between py-1"><span>Astro Compatibility</span><strong>{{ $entry->astro_score }} / 20</strong></div>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-semibold mb-2">Selected Vastu &amp; Astro Answers</h6>
                        @if (!empty($answers))
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <tbody>
                                        @foreach ($answerLabels as $key => $label)
                                            @if (isset($answers[$key]) && $answers[$key] !== '')
                                                <tr>
                                                    <th width="42%">{{ $label }}</th>
                                                    <td>{{ $answers[$key] }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">No detailed answers recorded for this entry.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        @if ($waNumber)
                            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Namaste ' . ($entry->name ?: '') . ', we received your Veda Score (' . $entry->total_score . '/100). Let us know if you would like a detailed Vastu & Astro consultation.') }}"
                               target="_blank" rel="noopener" class="btn btn-success">
                                <i class="mdi mdi-whatsapp me-1"></i> Message on WhatsApp
                            </a>
                        @endif
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection
