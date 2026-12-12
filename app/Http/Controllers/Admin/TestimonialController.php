<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationReview;

class TestimonialController extends Controller
{
    public function index()
    {
        $reviews = ConsultationReview::with('consultation')->latest()->get();
        return view('admin.testimonials.index', compact('reviews'));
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
}
