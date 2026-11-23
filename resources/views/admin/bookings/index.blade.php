@extends('admin.layouts.app')

@section('title', 'Bookings')

@section('content')
    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Bookings</h4>
                <p class="text-muted mb-0">All astrology service and consultation bookings</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle datatable">
                        <thead>
                            <tr>
                                <th width="60">#</th>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Service</th>
                                <th>Appointment Slot</th>
                                <th>Fee</th>
                                <th width="110">Status</th>
                                <th width="100" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><strong>Aryan Malhotra</strong></td>
                                <td>aryan.m@gmail.com</td>
                                <td>+91 98201 44521</td>
                                <td>Vedic Horoscope &amp; Kundli</td>
                                <td>14 Nov 2026, 04:00 PM</td>
                                <td>₹2,499</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 1) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><strong>Priyanka Sengupta</strong></td>
                                <td>priyanka.s@gmail.com</td>
                                <td>+91 97112 88390</td>
                                <td>Kundli Milan (Matchmaking)</td>
                                <td>14 Nov 2026, 06:15 PM</td>
                                <td>₹1,800</td>
                                <td><span class="badge bg-info">Completed</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 2) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><strong>Harshvardhan Singhal</strong></td>
                                <td>h.singhal@yahoo.com</td>
                                <td>+91 98990 12345</td>
                                <td>Commercial Vastu Audit</td>
                                <td>15 Nov 2026, 11:30 AM</td>
                                <td>₹11,000</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 3) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><strong>Dr. Sunita Deshmukh</strong></td>
                                <td>sunita.doc@gmail.com</td>
                                <td>+91 94220 98765</td>
                                <td>Career Astrology Guidance</td>
                                <td>15 Nov 2026, 02:00 PM</td>
                                <td>₹1,500</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 4) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><strong>Rohan Kapoor</strong></td>
                                <td>rohan.kapoor@outlook.com</td>
                                <td>+91 98100 55432</td>
                                <td>Home Vastu Planning</td>
                                <td>16 Nov 2026, 05:00 PM</td>
                                <td>₹6,500</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 5) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td><strong>Aditya Vardhan</strong></td>
                                <td>aditya.v@gmail.com</td>
                                <td>+91 99887 66554</td>
                                <td>Gemstone Recommendation</td>
                                <td>16 Nov 2026, 07:30 PM</td>
                                <td>₹999</td>
                                <td><span class="badge bg-info">Completed</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 6) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td><strong>Kavita Joshi</strong></td>
                                <td>kavita.j@outlook.com</td>
                                <td>+91 98234 11223</td>
                                <td>Yearly Varshphal Report</td>
                                <td>17 Nov 2026, 11:00 AM</td>
                                <td>₹1,800</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 7) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td><strong>Rajesh Khandelwal</strong></td>
                                <td>rajesh.k@yahoo.com</td>
                                <td>+91 98111 22334</td>
                                <td>Factory Vastu Audit</td>
                                <td>18 Nov 2026, 10:00 AM</td>
                                <td>₹15,000</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', 8) }}" class="btn btn-sm btn-info" title="View Details">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
