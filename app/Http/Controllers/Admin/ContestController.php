<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\ContestRegistration;
use App\Models\ContestPrize;
use App\Models\QuizCategory;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ContestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contests = Contest::latest()->paginate(10);
        return view('admin.contest.index', compact('contests'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $categories = QuizCategory::where('status', 1)->orderBy('name')->get();
        return view('admin.contest.create', compact('categories', 'settings'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                => 'required|string|max:255',
            'banner'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description'          => 'nullable|string',

            'category_id'          => 'required|exists:quiz_categories,id',

            'entry_fee'            => 'required|numeric|min:0',
                    'base_amount'            => 'nullable|numeric',
            'tax_amount'            => 'nullable|numeric',
            'is_tax'            => 'nullable|numeric',
            'is_platform_charge'            => 'nullable|numeric',
            'platform_charge'            => 'nullable|numeric',

            'registration_start'   => 'required|date',
            'registration_end'     => 'required|date|after:registration_start',

            'quiz_start_time'      => 'required|date|after_or_equal:registration_end',
            'quiz_end_time'        => 'required|date|after:quiz_start_time',

            'max_participants'     => 'nullable|integer|min:1',

            'status'               => 'required|boolean',
            'quiz_status'          => 'required|in:0,1,2',

            'rank_start'           => 'required|array|min:1',
            'rank_start.*'         => 'required|integer|min:1',
            'rank_end'             => 'nullable|array',
            'rank_end.*'           => 'nullable|integer|min:1',
            'prize_amount'         => 'required|array|min:1',
            'prize_amount.*'       => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {

            if ($request->hasFile('banner')) {
                $validated['banner'] = $request->file('banner')
                    ->store('contests', 'public');
            }

            unset($validated['rank_start'], $validated['rank_end'], $validated['prize_amount']);

            $contest = Contest::create($validated);

            $this->syncPrizeRanges($contest, $request);

            DB::commit();

            return redirect()
                ->route('admin.contest.index')
                ->with('success', 'Contest created successfully.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contest $contest)
    {
        $categories = QuizCategory::where('status', 1)
            ->orderBy('name')
            ->get();

        $contest->load('prizes');
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.contest.edit', compact('contest', 'categories', 'settings'));
    }
    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Contest $contest)
    {
        $validated = $request->validate([
            'title'                => 'required|string|max:255',
            'banner'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description'          => 'nullable|string',

            'category_id'          => 'required|exists:quiz_categories,id',

            'entry_fee'            => 'required|numeric|min:0',
                    'base_amount'            => 'nullable|numeric',
            'tax_amount'            => 'nullable|numeric',
            'is_tax'            => 'nullable|numeric',
            'is_platform_charge'            => 'nullable|numeric',
            'platform_charge'            => 'nullable|numeric',

            'registration_start'   => 'required|date',
            'registration_end'     => 'required|date|after:registration_start',

            'quiz_start_time'      => 'required|date|after_or_equal:registration_end',
            'quiz_end_time'        => 'required|date|after:quiz_start_time',

            'max_participants'     => 'nullable|integer|min:1',

            'status'               => 'required|boolean',
            'quiz_status'          => 'required|in:0,1,2',

            'rank_start'           => 'required|array|min:1',
            'rank_start.*'         => 'required|integer|min:1',
            'rank_end'             => 'nullable|array',
            'rank_end.*'           => 'nullable|integer|min:1',
            'prize_amount'         => 'required|array|min:1',
            'prize_amount.*'       => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {

            // Banner Update
            if ($request->hasFile('banner')) {

                if ($contest->banner && Storage::disk('public')->exists($contest->banner)) {
                    Storage::disk('public')->delete($contest->banner);
                }

                $validated['banner'] = $request->file('banner')
                    ->store('contests', 'public');
            }

            unset($validated['rank_start'], $validated['rank_end'], $validated['prize_amount']);

            // Contest Update
            $contest->update($validated);

            // Remove Old Prizes
            $contest->prizes()->delete();

            // Add New Prizes
            $this->syncPrizeRanges($contest, $request);

            DB::commit();

            return redirect()
                ->route('admin.contest.index')
                ->with('success', 'Contest updated successfully.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contest $contest)
    {
        try {

            // Delete Banner
            if ($contest->banner && Storage::disk('public')->exists($contest->banner)) {
                Storage::disk('public')->delete($contest->banner);
            }

            $contest->delete();

            return redirect()
                ->route('admin.contest.index')
                ->with('success', 'Contest deleted successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    private function syncPrizeRanges(Contest $contest, Request $request): void
    {
        $starts = $request->input('rank_start', []);
        $ends = $request->input('rank_end', []);
        $amounts = $request->input('prize_amount', []);

        $rows = [];

        foreach ($starts as $index => $start) {
            $start = (int) $start;
            $end = isset($ends[$index]) && $ends[$index] !== null && $ends[$index] !== ''
                ? (int) $ends[$index]
                : $start;
            $amount = $amounts[$index] ?? null;

            if ($end < $start) {
                throw new \InvalidArgumentException("Prize range end cannot be less than start for row " . ($index + 1) . ".");
            }

            $rows[] = [
                'start' => $start,
                'end' => $end,
                'amount' => $amount,
            ];
        }

        usort($rows, fn($a, $b) => $a['start'] <=> $b['start']);

        $previousEnd = 0;

        foreach ($rows as $row) {
            if ($row['start'] <= $previousEnd) {
                throw new \InvalidArgumentException('Prize ranges cannot overlap. Please keep each range separate.');
            }

            ContestPrize::create([
                'contest_id'   => $contest->id,
                'rank'         => $row['start'],
                'end_rank'     => $row['end'],
                'prize_amount' => $row['amount'],
            ]);

            $previousEnd = $row['end'];
        }
    }


    public function transcationHistory()
    {
        $transcations = ContestRegistration::latest()->paginate(20);
        return view('admin.transcation.index', compact('transcations'));
    }
}
