<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:150',
            'email'          => 'required|email|max:150',
            'phone'          => 'nullable|string|max:30',
            'subject'        => 'nullable|string|max:200',
            'message'        => 'nullable|string|max:4000',
            'user_address'   => 'nullable|string|max:1000',
            'service'        => 'nullable|string|max:200',
            'booking_date'   => 'nullable|string|max:50',
            'booking_time'   => 'nullable|string|max:50',
            'birth_date'     => 'nullable|string|max:50',
            'birth_time'     => 'nullable|string|max:50',
            'birth_place'    => 'nullable|string|max:150',
            'floorplan_file' => 'nullable|file|mimes:pdf,dwg,png,jpg,jpeg,webp|max:25600',
        ]);

        // Handle Floorplan / Architectural Layout File Upload
        if ($request->hasFile('floorplan_file')) {
            $file = $request->file('floorplan_file');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $path = $file->storeAs('floorplans', $filename, 'public');
            $validated['floorplan_file'] = $path;
        }

        // Construct a structured message if appointment details are provided
        if (empty($validated['message'])) {
            $msgLines = [];
            if (!empty($validated['service'])) {
                $msgLines[] = "Service: " . $validated['service'];
            }
            if (!empty($validated['booking_date'])) {
                $msgLines[] = "Requested Date: " . $validated['booking_date'];
            }
            if (!empty($validated['booking_time'])) {
                $msgLines[] = "Requested Time: " . $validated['booking_time'];
            }
            if (!empty($validated['birth_date']) || !empty($validated['birth_time']) || !empty($validated['birth_place'])) {
                $msgLines[] = "--- Birth Parameters ---";
                if (!empty($validated['birth_date'])) $msgLines[] = "Birth Date: " . $validated['birth_date'];
                if (!empty($validated['birth_time'])) $msgLines[] = "Birth Time: " . $validated['birth_time'];
                if (!empty($validated['birth_place'])) $msgLines[] = "Birth Place: " . $validated['birth_place'];
            }
            if (!empty($validated['floorplan_file'])) {
                $msgLines[] = "Floorplan Attached: Yes (" . $validated['floorplan_file'] . ")";
            }
            if (!empty($request->input('user_address'))) {
                $msgLines[] = "Address / Notes: " . $request->input('user_address');
            }

            $validated['message'] = !empty($msgLines) ? implode("\n", $msgLines) : 'Consultation booking request received.';
        }

        ContactInquiry::create($validated);

        return back()->with('success', 'Thank you! Your consultation request along with intake details has been received successfully. Our team will review your files and connect with you shortly.');
    }
}


