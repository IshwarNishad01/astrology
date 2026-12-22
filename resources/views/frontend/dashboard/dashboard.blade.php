@extends('frontend.layouts.app')
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<style>
.dx{display:grid;grid-template-columns:minmax(0,1fr);gap:20px;color:#393A36;font:15px/1.65 'Manrope',Arial,sans-serif}
.dx *{box-sizing:border-box}
.dx h1,.dx h3,.dx h4{font-family:'Cormorant Garamond',Georgia,serif;font-weight:600;color:#263B32;margin:0;line-height:1.2}
.dx p{margin:0}
.dx a{text-decoration:none;color:inherit}
.dx>*{animation:dxUp .6s ease both}
.dx>*:nth-child(2){animation-delay:.1s}.dx>*:nth-child(3){animation-delay:.2s}

.dx-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:24px;align-items:center;padding:28px;border-radius:14px;color:#F4F0E7;background:linear-gradient(120deg,#345044,#4a6a59)}
.dx-hero:after{content:"";position:absolute;right:-70px;top:-80px;width:240px;height:240px;border:1px dashed #f0dfb855;border-radius:50%;animation:dxSpin 60s linear infinite}
.dx-hero>*{position:relative;z-index:1;min-width:0}
.dx-hero h1{color:#fff;font-size:clamp(28px,3vw,38px);margin-bottom:6px;overflow-wrap:anywhere}
.dx-hero h4{color:#fff;font-size:22px}
.dx-welcome p{margin-bottom:14px}
.dx-hero .dx-eyebrow{margin-bottom:6px;color:#f0dfb8;font-size:11.5px;font-weight:700;letter-spacing:.22em;text-transform:uppercase}
.dx-soon{padding:18px 20px;border:1px solid #ffffff2e;border-radius:10px;background:#ffffff14}
.dx-soon small{display:block;margin-bottom:6px}

.dx-btn{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:6px;border:1px solid #B4935D;background:transparent;color:#85693a!important;font:700 14px 'Manrope',sans-serif;transition:.25s}
.dx-btn:hover{background:#B4935D;color:#14241c!important;transform:translateY(-2px)}
.dx-hero .dx-btn{background:#d6bd8e;border-color:#d6bd8e;color:#14241c!important}
.dx-hero .dx-btn:hover{background:#f0dfb8}
.dx-soon .dx-btn{margin-top:12px;padding:8px 16px;font-size:13px}

.dx-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.dx-stat,.dx-card{background:#fffdf8;border:1px solid #d8caa9;border-radius:12px;box-shadow:0 6px 18px #263b3212;min-width:0}
.dx-stat{display:flex;gap:12px;align-items:center;padding:14px 16px;transition:transform .3s,border-color .3s}
.dx-stat:hover{transform:translateY(-3px);border-color:#B4935D}
.dx-ic{flex:0 0 42px;height:42px;border-radius:50%;background:#345044;color:#f0dfb8;display:flex;align-items:center;justify-content:center;font-size:17px}
.dx-stat b{display:block;font:600 28px/1 'Cormorant Garamond',serif;color:#263B32}
.dx-stat span{display:block;font-size:13px;color:#6b6c66}

.dx-grid{display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:20px}
.dx-col{display:grid;grid-template-columns:minmax(0,1fr);gap:20px;align-content:start;min-width:0}
.dx-card{padding:22px}
.dx-title{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #e3d9c3}
.dx-title h3{font-size:23px}
.dx-title a{font-size:13px;font-weight:700;color:#85693a}
.dx-chip{display:inline-block;padding:3px 11px;border-radius:999px;font:700 11.5px/1.6 'Manrope',sans-serif;white-space:nowrap}
.dx-chip.ok{background:#e3eee6;color:#263B32}
.dx-chip.wait{background:#f6ecd5;color:#85693a}
.dx-table{overflow-x:auto}
.dx-table table{width:100%;border-collapse:collapse;min-width:480px}
.dx-table th{text-align:left;font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:#85693a;padding:0 10px 10px}
.dx-table td{padding:12px 10px;border-top:1px solid #e3d9c3;font-size:14px}
.dx-table tr:hover td{background:#F4F0E7}
.dx-list{list-style:none;margin:0;padding:0}
.dx-list li{display:flex;align-items:center;gap:12px;padding:12px 0;border-top:1px solid #e3d9c3}
.dx-list li:first-child{border-top:0;padding-top:0}
.dx-list div:not(.dx-ic){flex:1;min-width:0}
.dx-list b{display:block;font-size:14px;color:#263B32;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dx-list small{color:#6b6c66}
.dx-list a.dl{color:#85693a;font-size:17px}
.dx-empty{text-align:center;color:#6b6c66}
.dx-cta{text-align:center;background:#ebe5d8}
.dx-cta p{margin:6px 0 14px}
.dx-steps{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.dx-steps a,.dx-steps span{display:flex;align-items:center;gap:12px;height:100%;padding:16px;border:1px solid #d8caa9;border-radius:10px;font-weight:700;color:#263B32;transition:.25s}
.dx-steps a:hover{border-color:#345044;transform:translateY(-3px)}
.dx-steps b{flex:0 0 32px;height:32px;border-radius:50%;background:#345044;color:#f0dfb8;display:flex;align-items:center;justify-content:center}

@@keyframes dxUp{from{opacity:0;transform:translateY(20px)}}
@@keyframes dxSpin{to{transform:rotate(360deg)}}
@@media(max-width:1100px){.dx-grid{grid-template-columns:minmax(0,1fr)}}
@@media(max-width:800px){.dx-hero,.dx-steps{grid-template-columns:minmax(0,1fr)}.dx-hero{padding:22px 18px}.dx-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.dx-card{padding:18px}}
@@media(max-width:420px){.dx-stat{flex-direction:column;text-align:center;gap:8px;padding:12px 8px}}
@@media(prefers-reduced-motion:reduce){.dx>*,.dx-hero:after{animation:none}}
</style>

@php
    $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    // Real data comes from the controller. Anything not passed shows an empty state.
    $next          = $nextConsultation ?? null;
    $consultations = collect($consultations ?? []);
    $tickets       = collect($tickets ?? []);
    $reports       = collect($reports ?? []);
    $stats         = $stats ?? [];
    $date = fn ($value, $format = 'd M Y') => $value ? \Carbon\Carbon::parse($value)->format($format) : '';
    $chip = fn ($status) => in_array(strtolower((string) $status), ['confirmed', 'completed', 'resolved']) ? 'ok' : 'wait';
@endphp

    <div class="dashboard-section py-5">
        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-3 mb-4">

                    <!-- Mobile 3-Dots Button -->
                    <button class="dashboard-menu-btn d-inline-flex d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#dashboardSidebar" aria-controls="dashboardSidebar" aria-label="Dashboard Menu">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="5" cy="12" r="2.2" fill="#d6b46d" />
                            <circle cx="12" cy="12" r="2.2" fill="#d6b46d" />
                            <circle cx="19" cy="12" r="2.2" fill="#d6b46d" />
                        </svg>
                        <span>Menu</span>
                    </button>

                    <!-- Desktop Sidebar -->
                    <div class="d-none d-lg-block">

                        @include('frontend.dashboard.sidebar')

                    </div>

                </div>

                <!-- Content -->
                <div class="col-lg-9">

                    <div class="dx">

                        <section class="dx-hero">
                            <div class="dx-welcome">
                                <p class="dx-eyebrow">Welcome Back</p>
                                <h1>Namaste, {{ explode(' ', trim(auth()->user()->name))[0] }}.</h1>
                                <p>Track your consultations, download your reports and reach us from one place.</p>
                                <a class="dx-btn" href="{{ $go('appointment') }}">Book a Private Consultation &rarr;</a>
                            </div>
                            <div class="dx-soon">
                                <p class="dx-eyebrow">Next Consultation</p>
                                @if ($next)
                                    <h4>{{ data_get($next, 'service') }}</h4>
                                    <small>{{ $date(data_get($next, 'date'), 'd M Y, h:i A') }} &middot; {{ data_get($next, 'mode') }}</small>
                                    <span class="dx-chip {{ $chip(data_get($next, 'status')) }}">{{ ucfirst(data_get($next, 'status')) }}</span><br>
                                    <a class="dx-btn" href="{{ $go('dashboard.my-games') }}">View details</a>
                                @else
                                    <h4>No upcoming consultation</h4>
                                    <p>Your next booking will appear here.</p>
                                @endif
                            </div>
                        </section>

                        <section class="dx-stats">
                            <div class="dx-stat"><div class="dx-ic"><i class="fa-solid fa-calendar-check"></i></div><div><b>{{ $stats['consultations'] ?? 0 }}</b><span>Consultations</span></div></div>
                            <div class="dx-stat"><div class="dx-ic"><i class="fa-solid fa-clock"></i></div><div><b>{{ $stats['upcoming'] ?? 0 }}</b><span>Upcoming</span></div></div>
                            <div class="dx-stat"><div class="dx-ic"><i class="fa-solid fa-file-lines"></i></div><div><b>{{ $stats['reports'] ?? 0 }}</b><span>Reports</span></div></div>
                            <div class="dx-stat"><div class="dx-ic"><i class="fa-solid fa-headset"></i></div><div><b>{{ $stats['open_tickets'] ?? 0 }}</b><span>Open Tickets</span></div></div>
                        </section>

                        @if (! $next && $consultations->isEmpty() && $tickets->isEmpty() && $reports->isEmpty())
                        <section class="dx-card">
                            <div class="dx-title"><h3>Getting Started</h3></div>
                            <ul class="dx-steps">
                                <li><span><b>&#10003;</b>Account created</span></li>
                                <li><a href="{{ $go('dashboard.profile') }}"><b>2</b>Complete your profile</a></li>
                                <li><a href="{{ $go('appointment') }}"><b>3</b>Book a consultation</a></li>
                            </ul>
                        </section>
                        @else
                        <section class="dx-grid">

                            <div class="dx-col">

                                <div class="dx-card">
                                    <div class="dx-title"><h3>Recent Consultations</h3><a href="{{ $go('dashboard.my-games') }}">See history</a></div>
                                    @if ($consultations->isNotEmpty())
                                        <div class="dx-table">
                                            <table>
                                                <thead><tr><th>Service</th><th>Date</th><th>Mode</th><th>Status</th></tr></thead>
                                                <tbody>
                                                    @foreach ($consultations as $item)
                                                        <tr>
                                                            <td><b>{{ data_get($item, 'service') }}</b></td>
                                                            <td>{{ $date(data_get($item, 'date')) }}</td>
                                                            <td>{{ data_get($item, 'mode') }}</td>
                                                            <td><span class="dx-chip {{ $chip(data_get($item, 'status')) }}">{{ ucfirst(data_get($item, 'status')) }}</span></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="dx-empty">No consultations yet.</p>
                                    @endif
                                </div>

                                <div class="dx-card">
                                    <div class="dx-title"><h3>Support Tickets</h3><a href="{{ $go('dashboard.support') }}">Raise a ticket</a></div>
                                    <ul class="dx-list">
                                        @forelse ($tickets as $ticket)
                                            <li>
                                                <div class="dx-ic"><i class="fa-solid fa-ticket"></i></div>
                                                <div><b>{{ data_get($ticket, 'subject') }}</b><small>{{ $date(data_get($ticket, 'date')) }}</small></div>
                                                <span class="dx-chip {{ $chip(data_get($ticket, 'status')) }}">{{ ucfirst(data_get($ticket, 'status')) }}</span>
                                            </li>
                                        @empty
                                            <li class="dx-empty"><div>No support tickets.</div></li>
                                        @endforelse
                                    </ul>
                                </div>

                            </div>

                            <div class="dx-col">

                                <div class="dx-card">
                                    <div class="dx-title"><h3>Latest Reports</h3><a href="{{ $go('dashboard.reports') }}">View all</a></div>
                                    <ul class="dx-list">
                                        @forelse ($reports as $report)
                                            <li>
                                                <div class="dx-ic"><i class="fa-solid fa-file-pdf"></i></div>
                                                <div><b>{{ data_get($report, 'title') }}</b><small>{{ $date(data_get($report, 'date')) }}</small></div>
                                                @if (data_get($report, 'url'))
                                                    <a class="dl" href="{{ data_get($report, 'url') }}" title="Download" aria-label="Download report"><i class="fa-solid fa-download"></i></a>
                                                @endif
                                            </li>
                                        @empty
                                            <li class="dx-empty"><div>Your reports will appear here.</div></li>
                                        @endforelse
                                    </ul>
                                </div>

                                <div class="dx-card dx-cta">
                                    <h3>Share Your Experience</h3>
                                    <p>Your feedback helps others find the right guidance.</p>
                                    {{-- <a class="dx-btn ghost" href="{{ $go('dashboard.testimonial') }}">Submit Testimonial</a> --}}
                                </div>

                            </div>

                        </section>
                        @endif

                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- Mobile Dashboard Sidebar -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="dashboardSidebar">

        <div class="offcanvas-header">

            <h5>Menu</h5>

            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>

        </div>

        <div class="offcanvas-body">

            @include('frontend.dashboard.sidebar')

        </div>

    </div>
@endsection
