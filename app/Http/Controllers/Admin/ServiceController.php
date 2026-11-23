<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index(Request $request)
    {
        $query = Service::query();

        // Optional filter by service type
        if ($request->filled('type')) {
            $query->where('service_type', $request->type);
        }

        // Optional search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $services = $query->orderBy('sort_order', 'asc')->latest()->paginate(15)->withQueryString();

        $totalCount = Service::count();
        $packagesCount = Service::where('service_type', 'package')->count();
        $additionalCount = Service::where('service_type', 'additional')->count();

        return view('admin.services.index', compact('services', 'totalCount', 'packagesCount', 'additionalCount'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type'     => 'required|in:package,additional',
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:services,slug',
            'tagline'          => 'nullable|string|max:255',
            'badge'            => 'nullable|string|max:100',
            'price'            => 'required|string|max:100',
            'price_note'       => 'nullable|string|max:255',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'duration_text'    => 'nullable|string|max:150',
            'mode'             => 'nullable|string|max:150',
            'revisions'        => 'nullable|string|max:150',
            'short_desc'       => 'nullable|string',
            'overview'         => 'nullable|string',
            'ideal_for'        => 'nullable|string',
            'sort_order'       => 'nullable|integer',
            'status'           => 'nullable|boolean',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'deliverables'     => 'nullable|array',
            'deliverables.*'   => 'nullable|string',
        ]);

        // Process Deliverables (remove empty strings)
        $deliverables = [];
        if (!empty($request->deliverables)) {
            $deliverables = array_values(array_filter(
                array_map('trim', $request->deliverables),
                fn($val) => $val !== ''
            ));
        }

        // Handle Image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
        }

        // Slug generation
        $baseSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        // Auto-fill duration_text if empty
        $durationText = $validated['duration_text'] ?? null;
        if (empty($durationText)) {
            $durationText = $validated['duration_minutes'] . ' Minutes Consultation';
        }

        // Format Single Price
        $rawPrice = preg_replace('/[^0-9.]/', '', (string)($validated['price'] ?? '0'));
        $formattedPrice = is_numeric($rawPrice) && (float)$rawPrice > 0 ? '₹ ' . number_format((float)$rawPrice) : $validated['price'];

        Service::create([
            'service_type'     => $validated['service_type'],
            'title'            => $validated['title'],
            'slug'             => $slug,
            'tagline'          => $validated['tagline'] ?? null,
            'badge'            => $validated['badge'] ?? null,
            'image'            => $imagePath,
            'price'            => $formattedPrice,
            'price_note'       => $validated['price_note'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'duration_text'    => $durationText,
            'mode'             => $validated['mode'] ?? 'Live Online Consultation',
            'revisions'        => $validated['revisions'] ?? null,
            'short_desc'       => $validated['short_desc'] ?? null,
            'overview'         => $validated['overview'] ?? null,
            'deliverables'     => $deliverables,
            'ideal_for'        => $validated['ideal_for'] ?? null,
            'sort_order'       => $validated['sort_order'] ?? 0,
            'status'           => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'service_type'     => 'required|in:package,additional',
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'tagline'          => 'nullable|string|max:255',
            'badge'            => 'nullable|string|max:100',
            'price'            => 'required|string|max:100',
            'price_note'       => 'nullable|string|max:255',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'duration_text'    => 'nullable|string|max:150',
            'mode'             => 'nullable|string|max:150',
            'revisions'        => 'nullable|string|max:150',
            'short_desc'       => 'nullable|string',
            'overview'         => 'nullable|string',
            'ideal_for'        => 'nullable|string',
            'sort_order'       => 'nullable|integer',
            'status'           => 'nullable|boolean',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'deliverables'     => 'nullable|array',
            'deliverables.*'   => 'nullable|string',
        ]);

        // Process Deliverables
        $deliverables = [];
        if (!empty($request->deliverables)) {
            $deliverables = array_values(array_filter(
                array_map('trim', $request->deliverables),
                fn($val) => $val !== ''
            ));
        }

        // Handle Image
        $imagePath = $service->image;
        if ($request->hasFile('image')) {
            // Delete old uploaded image if in storage
            if ($service->image && !str_starts_with($service->image, 'assets/')) {
                Storage::disk('public')->delete($service->image);
            }
            $imagePath = $request->file('image')->store('services', 'public');
        }

        // Slug
        $baseSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        // Format Single Price
        $rawPrice = preg_replace('/[^0-9.]/', '', (string)($validated['price'] ?? '0'));
        $formattedPrice = is_numeric($rawPrice) && (float)$rawPrice > 0 ? '₹ ' . number_format((float)$rawPrice) : $validated['price'];

        $service->update([
            'service_type'     => $validated['service_type'],
            'title'            => $validated['title'],
            'slug'             => $slug,
            'tagline'          => $validated['tagline'] ?? null,
            'badge'            => $validated['badge'] ?? null,
            'image'            => $imagePath,
            'price'            => $formattedPrice,
            'price_note'       => $validated['price_note'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'duration_text'    => $validated['duration_text'] ?? ($validated['duration_minutes'] . ' Minutes Consultation'),
            'mode'             => $validated['mode'] ?? 'Live Online Consultation',
            'revisions'        => $validated['revisions'] ?? null,
            'short_desc'       => $validated['short_desc'] ?? null,
            'overview'         => $validated['overview'] ?? null,
            'deliverables'     => $deliverables,
            'ideal_for'        => $validated['ideal_for'] ?? null,
            'sort_order'       => $validated['sort_order'] ?? 0,
            'status'           => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        if ($service->image && !str_starts_with($service->image, 'assets/')) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }

    /**
     * Quick toggle status.
     */
    public function toggleStatus(Service $service)
    {
        $service->status = !$service->status;
        $service->save();

        return back()->with('success', 'Service status updated.');
    }

    /**
     * Show the slot and timing configuration page.
     */
    public function slotSettings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        $workingDays = isset($settings['slot_working_days'])
            ? json_decode($settings['slot_working_days'], true)
            : ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        if (!is_array($workingDays)) {
            $workingDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        }

        $startTime = $settings['slot_start_time'] ?? '18:00';
        $endTime = $settings['slot_end_time'] ?? '21:00';

        // Multiple Breaks Support
        $breaks = isset($settings['slot_breaks']) ? json_decode($settings['slot_breaks'], true) : [];
        if (!is_array($breaks) || empty($breaks)) {
            if (!empty($settings['slot_break_start']) && !empty($settings['slot_break_end']) && ($settings['slot_break_enabled'] ?? '') === '1') {
                $breaks = [
                    [
                        'title' => 'Lunch Break',
                        'start' => $settings['slot_break_start'],
                        'end' => $settings['slot_break_end']
                    ]
                ];
            } else {
                $breaks = [];
            }
        }

        $durationMinutes = (int)($settings['slot_duration_minutes'] ?? 60);
        $bufferMinutes = (int)($settings['slot_buffer_minutes'] ?? 0);

        // Holidays with date picker support
        $holidaysRaw = $settings['slot_holidays'] ?? '';
        $holidays = [];
        if (!empty($holidaysRaw)) {
            $decoded = json_decode($holidaysRaw, true);
            if (is_array($decoded)) {
                $holidays = $decoded;
            } else {
                $dates = array_filter(array_map('trim', explode(',', $holidaysRaw)));
                foreach ($dates as $d) {
                    $holidays[] = ['title' => 'Holiday', 'date' => $d];
                }
            }
        }

        return view('admin.services.slots', compact(
            'workingDays',
            'startTime',
            'endTime',
            'breaks',
            'durationMinutes',
            'bufferMinutes',
            'holidays'
        ));
    }

    /**
     * Update slot and timing configuration.
     */
    public function updateSlotSettings(Request $request)
    {
        $validated = $request->validate([
            'working_days' => 'nullable|array',
            'start_time' => 'required',
            'end_time' => 'required',
            'duration_minutes' => 'required|integer|min:10|max:300',
            'buffer_minutes' => 'nullable|integer|min:0|max:60',
            'break_titles' => 'nullable|array',
            'break_starts' => 'nullable|array',
            'break_ends' => 'nullable|array',
            'holiday_titles' => 'nullable|array',
            'holiday_dates' => 'nullable|array',
        ]);

        $workingDays = $request->input('working_days', []);

        $startTime = $request->input('start_time', '09:00');
        $endTime = $request->input('end_time', '18:00');

        $timeToMins = function ($t) {
            $parts = explode(':', trim($t));
            return (int)($parts[0] ?? 0) * 60 + (int)($parts[1] ?? 0);
        };
        $minsToTime = function ($m) {
            $h = floor($m / 60) % 24;
            $min = $m % 60;
            return sprintf('%02d:%02d', $h, $min);
        };

        $startMins = $timeToMins($startTime);
        $endMins = $timeToMins($endTime);

        // Smart PM normalization: e.g. 06:00 PM entered as 06:00 when start is 09:00 AM
        if ($endMins <= $startMins && $endMins < 720) {
            $endMins += 720;
            $endTime = $minsToTime($endMins);
        }

        // Process multiple breaks with smart PM normalization
        $breaks = [];
        $breakStarts = $request->input('break_starts', []);
        $breakEnds = $request->input('break_ends', []);
        $breakTitles = $request->input('break_titles', []);

        for ($i = 0; $i < count($breakStarts); $i++) {
            $start = trim($breakStarts[$i] ?? '');
            $end = trim($breakEnds[$i] ?? '');
            $title = trim($breakTitles[$i] ?? '');
            if (!empty($start) && !empty($end)) {
                $bStartM = $timeToMins($start);
                $bEndM = $timeToMins($end);

                // Auto-adjust 01:00-02:00 lunch break to 13:00-14:00
                if ($bStartM < 720 && $bStartM >= 60 && ($bStartM + 720 >= $startMins && $bStartM + 720 <= $endMins)) {
                    $bStartM += 720;
                    $start = $minsToTime($bStartM);
                }
                if ($bEndM < 720 && $bEndM >= 60 && ($bEndM + 720 >= $startMins && $bEndM + 720 <= $endMins)) {
                    $bEndM += 720;
                    $end = $minsToTime($bEndM);
                }
                if ($bEndM < $bStartM && $bEndM < 720) {
                    $bEndM += 720;
                    $end = $minsToTime($bEndM);
                }

                if ($bEndM > $bStartM) {
                    $breaks[] = [
                        'title' => $title ?: 'Break ' . (count($breaks) + 1),
                        'start' => $start,
                        'end' => $end,
                    ];
                }
            }
        }

        // Process holidays
        $holidays = [];
        $holidayDates = $request->input('holiday_dates', []);
        $holidayTitles = $request->input('holiday_titles', []);

        for ($i = 0; $i < count($holidayDates); $i++) {
            $date = trim($holidayDates[$i] ?? '');
            $title = trim($holidayTitles[$i] ?? '');
            if (!empty($date)) {
                $holidays[] = [
                    'title' => $title ?: 'Holiday',
                    'date' => $date,
                ];
            }
        }

        $dataToSave = [
            'slot_working_days' => json_encode($workingDays),
            'slot_start_time' => $startTime,
            'slot_end_time' => $endTime,
            'slot_breaks' => json_encode($breaks),
            'slot_duration_minutes' => (string)$request->input('duration_minutes', 60),
            'slot_buffer_minutes' => (string)$request->input('buffer_minutes', 0),
            'slot_holidays' => json_encode($holidays),
        ];

        foreach ($dataToSave as $key => $val) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $val]
            );
        }

        return redirect()->back()->with('success', 'Timing, breaks, and slot settings saved successfully!');
    }
}

