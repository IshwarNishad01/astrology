<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\ContestPrizeAssignment;
use App\Models\ContestRegistration;
use App\Models\QuizResult;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalGames = ContestRegistration::where('user_id', $user->id)->count();

        $totalWins = QuizResult::where('user_id', $user->id)
            ->where('rank', 1)
            ->count();

        $walletBalance = $user->wallet_balance;

        $totalWithdrawn = Withdrawal::where('user_id', $user->id)
            ->where('status', 'approved')
            ->sum('amount');

        return view('frontend.dashboard.dashboard', compact(
            'totalGames',
            'totalWins',
            'walletBalance',
            'totalWithdrawn'
        ));
    }

    public function profile()
    {
        return view('frontend.dashboard.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate(
            [
                'name'    => 'required|string|max:255',
                'phone'   => 'nullable|string|max:10',
                'gender'  => 'nullable|in:Male,Female,Other',
                // 'dob'     => 'nullable|date',
                'dob'     => 'nullable|date|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),
                'city'    => 'nullable|string|max:255',
                'state'   => 'nullable|string|max:255',
                'pincode' => 'nullable|string|max:6',
                'address' => 'nullable|string|max:500',
                'avatar'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ],
            [
                'dob.before_or_equal' => 'You must be at least 18 years old.',
            ]
        );

        $profileImage = $request->file('avatar') ?? $request->file('image');

        if ($profileImage) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $validated['avatar'] = $profileImage->store('avatars', 'public');
        }

        unset($validated['image']);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }
    public function myGames()
    {
        $games = auth()->user()
            ->contestRegistrations()
            ->with([
                'contest.category',
                'contest',
            ])
            ->latest()
            ->paginate(10);

        return view('frontend.dashboard.my-games', compact('games'));
    }

    public function gameDetails(Contest $contest)
    {
        $registration = auth()->user()
            ->contestRegistrations()
            ->where('contest_id', $contest->id)
            ->first();

        if (! $registration) {
            return redirect()
                ->route('dashboard.my-games')
                ->with('error', 'You have not joined this contest.');
        }

        $contest->loadMissing('category')->loadCount('questions');

        $result = QuizResult::where('contest_id', $contest->id)
            ->where('user_id', auth()->id())
            ->first();

        $prize = ContestPrizeAssignment::where('contest_id', $contest->id)
            ->where('user_id', auth()->id())
            ->first();

        $leaderboard = QuizResult::with([
            'user',
            'prizeAssignment' => function ($query) use ($contest) {
                $query->where('contest_id', $contest->id);
            },
        ])
            ->where('contest_id', $contest->id)
            ->orderByRaw('CASE WHEN rank IS NULL THEN 1 ELSE 0 END')
            ->orderBy('rank')
            ->orderByDesc('score')
            ->orderBy('time_taken')
            ->take(5)
            ->get();

        return view('frontend.dashboard.game-details', compact(
            'contest',
            'result',
            'prize',
            'leaderboard'
        ));
    }

    public function leaderboard()
    {
        $leaderboard = \App\Models\QuizResult::with('user')
            ->selectRaw('user_id, count(contest_id) as contests_count, sum(score) as total_score')
            ->groupBy('user_id')
            ->orderByDesc('total_score')
            ->paginate(20);

        return view('frontend.dashboard.leaderboard', compact('leaderboard'));
    }
    public function wallet()
    {
        $user = auth()->user();
        $wallet_balance = $user->wallet_balance;
        $total_winnings = $user->total_winnings;
        $transactions = $user->walletTransactions()->latest()->paginate(10);
        return view('frontend.dashboard.wallet', compact('wallet_balance', 'total_winnings', 'transactions'));
    }

    public function addMoney(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        try {
            $razorpayKey = config('services.razorpay.key');
            $razorpaySecret = config('services.razorpay.secret');

            if (app()->runningUnitTests()) {
                $order = [
                    'id' => 'order_mock_' . bin2hex(random_bytes(6)),
                    'amount' => $amount * 100,
                    'currency' => 'INR',
                ];
            } else {
                $api = new Api($razorpayKey, $razorpaySecret);

                $order = $api->order->create([
                    'receipt' => 'deposit_' . $user->id . '_' . time(),
                    'amount' => $amount * 100, // in paise
                    'currency' => 'INR',
                ])->toArray();
            }

            return view('frontend.dashboard.wallet_checkout', compact('order', 'amount', 'razorpayKey'));
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to initialize payment gateway: ' . $e->getMessage());
        }
    }

    public function verifyDeposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        try {
            $isMock = (app()->environment('local', 'testing') || config('app.env') === 'local') && str_starts_with($request->razorpay_signature, 'mock_');

            if (!$isMock) {
                $api = new Api(
                    config('services.razorpay.key'),
                    config('services.razorpay.secret')
                );

                $attributes = [
                    'razorpay_order_id'   => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature'  => $request->razorpay_signature,
                ];

                $api->utility->verifyPaymentSignature($attributes);
            }

            \Illuminate\Support\Facades\DB::transaction(function () use ($user, $amount, $request) {
                $user->increment('wallet_balance', $amount);

                \App\Models\WalletTransaction::create([
                    'user_id'        => $user->id,
                    'transaction_id' => $request->razorpay_payment_id,
                    'amount'         => $amount,
                    'type'           => 'credit',
                    'description'    => 'Deposited to wallet via Razorpay',
                    'status'         => 'success',
                ]);
            });

            return redirect()
                ->route('dashboard.wallet')
                ->with('success', 'Money added to wallet successfully.');
        } catch (SignatureVerificationError $e) {
            return redirect()
                ->route('dashboard.wallet')
                ->with('error', 'Payment verification failed.');
        } catch (\Exception $e) {
            return redirect()
                ->route('dashboard.wallet')
                ->with('error', $e->getMessage());
        }
    }

    public function withdrawMoney(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payment_method' => 'required|in:UPI,Bank Transfer',
        ]);


        if ($request->payment_method === 'UPI') {

            $request->validate([
                'upi_id' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'upi_qr' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png',
                    'max:2048',
                ],
            ]);
        } elseif ($request->payment_method === 'Bank Transfer') {

            $request->validate([
                'account_holder_name' => 'required|string|max:255',
                'account_number' => 'required|string|max:50',
                'ifsc' => 'required|string|max:20',
                'branch' => 'required|string|max:255',
            ]);
        }

        $user = auth()->user();
        $amount = $request->amount;



        if ($user->wallet_balance < $amount) {

            return back()
                ->withInput()
                ->with('error', 'Insufficient wallet balance for withdrawal.');
        }

        $paymentDetails = [];

        // upi

        if ($request->payment_method === 'UPI') {

            $qrPath = null;

            if ($request->hasFile('upi_qr')) {

                $qrPath = $request->file('upi_qr')
                    ->store('withdrawals/qr', 'public');
            }

            $paymentDetails = [
                'upi_id' => $request->upi_id,
                'upi_qr' => $qrPath,
            ];
        }

        // Bank Transfer

        if ($request->payment_method === 'Bank Transfer') {

        $passPath = null;
        if($request->hasFile('passbook_image')){
            $passPath = $request->file('passbook_image')
            ->store('bank_passbook/passbook','public');
        }
            $paymentDetails = [
                'account_holder_name' => $request->account_holder_name,
                'account_number' => $request->account_number,
                'ifsc' => strtoupper($request->ifsc),
                'branch' => $request->branch,
                'passbook_image' => $passPath,
            ];
        }

        // database transaction

        \Illuminate\Support\Facades\DB::transaction(function () use (
            $user,
            $amount,
            $request,
            $paymentDetails
        ) {

            // deduct wallet balance

            $user->decrement('wallet_balance', $amount);

            // deduct total winnings 

            // $winningsDeduct = min(
            //     $user->total_winnings,
            //     $amount
            // );

            // if ($winningsDeduct > 0) {

            //     $user->decrement(
            //         'total_winnings',
            //         $winningsDeduct
            //     );
            // }

            // create withdrawals

            \App\Models\Withdrawal::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'payment_method' => $request->payment_method,
                'payment_details' => $paymentDetails,
                'status' => 'pending',
            ]);

            // create wallet transaction
            \App\Models\WalletTransaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'WDR' . strtoupper(uniqid()),
                'amount' => $amount,
                'type' => 'debit',
                'description' => 'Withdrawal request - ' . $request->payment_method,
                'status' => 'pending',
            ]);
        });

        return back()->with(
            'success',
            'Withdrawal request submitted successfully.'
        );
    }

    // public function withdrawMoney(Request $request)
    // {
    //     $request->validate([
    //         'amount'          => 'required|numeric|min:100',
    //         'payment_method'  => 'required|string',
    //         'payment_details' => 'required|string',
    //     ]);

    //     $user   = auth()->user();
    //     $amount = $request->amount;

    //     if ($user->wallet_balance < $amount) {
    //         return back()->with('error', 'Insufficient wallet balance for withdrawal.');
    //     }

    //     \Illuminate\Support\Facades\DB::transaction(function () use ($user, $amount, $request) {
    //         $user->decrement('wallet_balance', $amount);


    //         $winningsDeduct = min($user->total_winnings, $amount);
    //         if ($winningsDeduct > 0) {
    //             $user->decrement('total_winnings', $winningsDeduct);
    //         }

    //         \App\Models\Withdrawal::create([
    //             'user_id'         => $user->id,
    //             'amount'          => $amount,
    //             'payment_method'  => $request->payment_method,
    //             'payment_details' => $request->payment_details,
    //             'status'          => 'pending',
    //         ]);

    //         \App\Models\WalletTransaction::create([
    //             'user_id'        => $user->id,
    //             'transaction_id' => 'WDR' . strtoupper(uniqid()),
    //             'amount'         => $amount,
    //             'type'           => 'debit',
    //             'description'    => 'Withdrawal request - ' . $request->payment_method,
    //             'status'         => 'pending',
    //         ]);
    //     });

    //     return back()->with('success', 'Withdrawal request submitted successfully.');
    // }


    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
