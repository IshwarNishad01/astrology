<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationReview;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $reviews = ConsultationReview::with('consultation')->latest()->get();
        return view('admin.testimonials.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'service_name' => 'nullable|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'is_approved' => 'nullable|boolean',
        ]);

        ConsultationReview::create([
            'consultation_request_id' => null,
            'user_id' => null,
            'name' => $validated['name'],
            'service_name' => $validated['service_name'] ?? null,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => $request->boolean('is_approved'),
        ]);

        return back()->with('success', 'Testimonial added successfully.');
    }

    public function toggle(ConsultationReview $review)
    {
        $review->update(['is_approved' => !$review->is_approved]);

        if (request()->expectsJson()) {
            return response()->json([
                'ok' => true,
                'is_approved' => (bool) $review->is_approved,
            ]);
        }

        return back()->with('success', $review->is_approved ? 'Review approved.' : 'Review hidden.');
    }

    public function destroy(ConsultationReview $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }
}
