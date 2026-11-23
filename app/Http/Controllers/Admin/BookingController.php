<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of astrology & Vastu bookings.
     */
    public function index()
    {
        return view('admin.bookings.index');
    }

    /**
     * Display the specified booking details.
     */
    public function show(string $id)
    {
        return view('admin.bookings.show', compact('id'));
    }

    /**
     * Update the booking status (e.g. Confirmed, Completed, Cancelled).
     */
    public function update(Request $request, string $id)
    {
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking status updated successfully.');
    }

    /**
     * Remove the specified booking.
     */
    public function destroy(string $id)
    {
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }
}

