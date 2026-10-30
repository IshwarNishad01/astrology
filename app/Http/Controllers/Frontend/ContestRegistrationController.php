<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\ContestRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContestRegistrationController extends Controller
{
    public function store(Contest $contest)
    {
        if (!auth()->check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Please login first to register.');
        }

        $now = now();

        if ($now->lt($contest->registration_start)) {
            return back()->with('error', 'Registration has not started yet.');
        }

        if ($now->gt($contest->registration_end)) {
            return back()->with('error', 'Registration has already ended.');
        }

        $alreadyRegistered = ContestRegistration::where('contest_id', $contest->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('error', 'You have already registered.');
        }

        if ($contest->max_participants) {
            $registeredCount = ContestRegistration::where('contest_id', $contest->id)->count();

            if ($registeredCount >= $contest->max_participants) {
                return back()->with('error', 'This contest is already full.');
            }
        }

        if ($contest->entry_fee > 0) {
            return redirect()->route('contest.payment', $contest);
        }

        DB::transaction(function () use ($contest) {
            ContestRegistration::create([
                'contest_id' => $contest->id,
                'user_id' => auth()->id(),
                'entry_fee' => $contest->entry_fee,
                'payment_method' => 'free',
                'payment_status' => 'paid',
                'status' => 'registered',
            ]);
        });

        return back()->with('success', 'Registration Successful.');
    }
}
