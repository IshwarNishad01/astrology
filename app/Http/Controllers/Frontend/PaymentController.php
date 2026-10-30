<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contest;
use Razorpay\Api\Api;
use Exception;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Errors\SignatureVerificationError;
use App\Models\ContestRegistration;

class PaymentController extends Controller
{
    public function checkout(Contest $contest)
    {

        // dd(
        //     env('RAZORPAY_KEY_ID'),
        //     env('RAZORPAY_KEY_SECRET'),
        //     config('services.razorpay.key'),
        //     config('services.razorpay.secret')
        // );
        if ($contest->entry_fee <= 0) {
            return redirect()->route('contest.details', $contest->id);
        }

        $razorpayKey = config('services.razorpay.key');
        $razorpaySecret = config('services.razorpay.secret');

        if (app()->runningUnitTests()) {
            $order = [
                'id' => 'order_mock_' . bin2hex(random_bytes(6)),
                'amount' => $contest->entry_fee * 100,
                'currency' => 'INR',
            ];
        } else {
            $api = new Api($razorpayKey, $razorpaySecret);

            $order = $api->order->create([
                'receipt' => 'contest_' . $contest->id . '_' . time(),
                'amount' => $contest->entry_fee * 100, // paisa
                'currency' => 'INR',
            ])->toArray();
        }

        return view('frontend.pages.checkout', compact(
            'contest',
            'order'
        ));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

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

            DB::transaction(function () use ($request) {

                $contest = Contest::findOrFail($request->contest_id);

                $alreadyRegistered = ContestRegistration::where('contest_id', $contest->id)
                    ->where('user_id', auth()->id())
                    ->exists();

                if ($alreadyRegistered) {
                    throw new \Exception('Already registered.');
                }

                ContestRegistration::create([
                    'contest_id'      => $contest->id,
                    'user_id'         => auth()->id(),
                    'entry_fee'       => $contest->entry_fee,
                    'payment_method'  => 'online',
                    'payment_status'  => 'paid',
                    'status'          => 'registered',
                    'transaction_id'  => $request->razorpay_payment_id,
                ]);
            });

            return redirect()
                ->route('contest.details', $request->contest_id)
                ->with('success', 'Payment successful. Contest registered successfully.');
        } catch (SignatureVerificationError $e) {

            return redirect()
                ->route('contest.details', $request->contest_id)
                ->with('error', 'Payment verification failed.');
        } catch (\Exception $e) {

            return redirect()
                ->route('contest.details', $request->contest_id)
                ->with('error', $e->getMessage());
        }
    }

    public function payWallet(Contest $contest)
    {
        $user = auth()->user();

        if ($user->wallet_balance < $contest->entry_fee) {
            return redirect()
                ->route('contest.payment', $contest->id)
                ->with('error', 'Insufficient wallet balance.');
        }

        try {
            DB::transaction(function () use ($contest, $user) {
                $alreadyRegistered = ContestRegistration::where('contest_id', $contest->id)
                    ->where('user_id', $user->id)
                    ->exists();

                if ($alreadyRegistered) {
                    throw new \Exception('Already registered.');
                }

                $user->decrement('wallet_balance', $contest->entry_fee);

                \App\Models\WalletTransaction::create([
                    'user_id' => $user->id,
                    'transaction_id' => 'CON' . strtoupper(uniqid()),
                    'amount' => $contest->entry_fee,
                    'type' => 'debit',
                    'description' => 'Contest Entry Fee - ' . $contest->title,
                    'status' => 'success',
                ]);

                ContestRegistration::create([
                    'contest_id'      => $contest->id,
                    'user_id'         => $user->id,
                    'entry_fee'       => $contest->entry_fee,
                    'payment_method'  => 'wallet',
                    'payment_status'  => 'paid',
                    'status'          => 'registered',
                    'transaction_id'  => 'WTXN_' . strtoupper(uniqid()),
                ]);
            });

            return redirect()
                ->route('contest.details', $contest->id)
                ->with('success', 'Contest registered successfully using wallet balance.');
        } catch (\Exception $e) {
            return redirect()
                ->route('contest.payment', $contest->id)
                ->with('error', $e->getMessage());
        }
    }
}
