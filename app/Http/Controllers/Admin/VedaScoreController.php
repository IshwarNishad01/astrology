<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VedaScore;
use Illuminate\Http\Request;

class VedaScoreController extends Controller
{
    public function index(Request $request)
    {
        $query = VedaScore::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('property_type', 'like', "%{$search}%")
                    ->orWhere('grade', 'like', "%{$search}%");
            });
        }

        if ($request->filled('grade')) {
            match ($request->grade) {
                'excellent' => $query->where('total_score', '>=', 80),
                'good' => $query->whereBetween('total_score', [65, 79]),
                'average' => $query->whereBetween('total_score', [50, 64]),
                'risky' => $query->where('total_score', '<', 50),
                default => null,
            };
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        $vedaScores = $query->latest()->get();
        $propertyTypes = VedaScore::whereNotNull('property_type')
            ->where('property_type', '!=', '')
            ->distinct()
            ->orderBy('property_type')
            ->pluck('property_type');

        $totalChecks = VedaScore::count();
        $todayChecks = VedaScore::whereDate('created_at', today())->count();
        $averageScore = (int) round((float) VedaScore::avg('total_score'));

        VedaScore::where('is_read', false)->update(['is_read' => true]);

        return view('admin.veda-scores.index', compact(
            'vedaScores',
            'propertyTypes',
            'totalChecks',
            'todayChecks',
            'averageScore'
        ));
    }

    public function destroy(VedaScore $vedaScore)
    {
        $vedaScore->delete();

        return redirect()
            ->route('admin.veda-scores.index')
            ->with('success', 'Veda Score entry deleted successfully.');
    }
}
