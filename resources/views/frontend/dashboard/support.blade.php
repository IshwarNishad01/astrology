@extends('frontend.layouts.app')

@section('title', 'Support / Tickets | Veda Vastu Design Studio')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">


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
                <div class="dx-sup">
                    <section class="dx-head">
                        <div>
                            <p class="dx-eyebrow">Support &amp; Help</p>
                            <h1>Support Tickets</h1>
                            <p>Have a question about your consultation, floor plan, or report? Raise a ticket and we will respond promptly.</p>
                        </div>
                    </section>

                    <div class="dx-sgrid">
                        <div class="dx-scard">
                            <h2 class="dx-stitle">Raise a New Ticket</h2>
                            @if(session('success'))
                                <div class="alert alert-success py-2 mb-3">{{ session('success') }}</div>
                            @endif
                            @if($errors->any())
                                <div class="alert alert-danger py-2 mb-3">
                                    <ul class="mb-0 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('dashboard.support.ticket.store') }}">
                                @csrf
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="e.g. Question about my Vastu report" required>

                                <label for="category">Related Consultation</label>
                                <select id="category" name="category">
                                    <option value="General" {{ old('category') === 'General' ? 'selected' : '' }}>General Enquiry</option>
                                    <option value="Vastu" {{ old('category') === 'Vastu' ? 'selected' : '' }}>Vastu Consultation</option>
                                    <option value="Astrology" {{ old('category') === 'Astrology' ? 'selected' : '' }}>Vedic Astrology</option>
                                    <option value="Astro-Vastu" {{ old('category') === 'Astro-Vastu' ? 'selected' : '' }}>Astro-Vastu Consultation</option>
                                    <option value="Reschedule" {{ old('category') === 'Reschedule' ? 'selected' : '' }}>Reschedule / Billing</option>
                                </select>

                                <label for="message">Message</label>
                                <textarea id="message" name="message" rows="4" placeholder="Describe your question or request..." required>{{ old('message') }}</textarea>

                                <button type="submit" class="dx-btn">Submit Ticket</button>
                            </form>
                        </div>

                        <div class="dx-scard">
                            <h2 class="dx-stitle">Your Recent Tickets</h2>
                            <div class="dx-tlist">
                                @forelse($tickets as $ticket)
                                    <div class="dx-titem">
                                        <div>
                                            <b>{{ $ticket->subject }}</b>
                                            <small>#{{ $ticket->ticket_number }} &middot; {{ $ticket->created_at?->format('d M Y') }}</small>
                                        </div>
                                        <span class="dx-chip {{ in_array(strtolower($ticket->status), ['resolved', 'closed']) ? 'ok' : '' }}">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </span>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No support tickets raised yet.</p>
                                @endforelse
                            </div>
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
@endsection