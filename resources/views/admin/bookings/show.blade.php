@extends('admin.layouts.app')

@section('title', 'Booking Details')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Booking #BK-{{ $id ?? '1' }}</h4>
                <p class="text-muted mb-0">Consultation booking details</p>
            </div>

            <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">
                <i class="mdi mdi-arrow-left"></i> Back
            </a>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Client Info</h5>
                        <p class="mb-2"><strong>Name:</strong> Aryan Malhotra</p>
                        <p class="mb-2"><strong>Email:</strong> aryan.m@gmail.com</p>
                        <p class="mb-2"><strong>Phone:</strong> +91 98201 44521</p>
                        <p class="mb-2"><strong>City:</strong> Jaipur, Rajasthan</p>
                        <p class="mb-0"><strong>Status:</strong>
                            <span class="badge bg-success">Confirmed</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Booking Details</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-3">
                                <tbody>
                                    <tr>
                                        <th width="200" class="bg-light">Service</th>
                                        <td>Comprehensive Vedic Horoscope &amp; Kundli</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Consultation Mode</th>
                                        <td>Video Call (45 Minutes)</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Appointment Slot</th>
                                        <td>14 Nov 2026, 04:00 PM</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Consultation Fee</th>
                                        <td><strong>₹2,499</strong> (Paid via UPI)</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Birth Details</th>
                                        <td>DOB: 18 Aug 1992 | Time: 04:25 AM | Place: Jaipur, Rajasthan</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="fw-semibold text-dark mb-2">Client Notes / Question</h6>
                        <div class="border rounded-2 p-3 bg-light text-muted fs-14">
                            Seeking guidance on career promotion, upcoming planetary dasha, health remedies, and auspicious timing for a new business setup.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
