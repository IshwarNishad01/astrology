<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\WithdrawalsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WithdrawalController extends Controller
{
    public function excel()
    {
        return Excel::download(
            new WithdrawalsExport,
            'withdrawals-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function pdf()
    {
        $withdrawals = Withdrawal::with('user')->latest()->get();
        $pdf = Pdf::loadView('admin.withdrawals.pdf', compact('withdrawals'));
        return $pdf->download('withdrawals.pdf');
    }

    public function ajax(Request $request)
    {
        $withdrawalId = (int) $request->withdrawal_id;

        if ($withdrawalId <= 0) {

            return response()->json([
                'success' => false,
                'message' => 'Withdrawal ID is required'
            ], 422);
        }



        $withdrawal = DB::table('withdrawals')
            ->where('id', $withdrawalId)
            ->first();


        if (!$withdrawal) {

            return response()->json([
                'success' => false,
                'message' => 'Withdrawal not found'
            ], 404);
        }


        $actions = DB::table('withdrawal_actions')
            ->where('withdrawal_id', $withdrawalId)
            ->orderBy('id', 'DESC')
            ->get();


        $html = '';

        $html .= '
        <div class="card border-0 shadow-sm mb-3">

            <div class="card-header bg-light">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <strong>
                            Withdrawal #' . e($withdrawal->id) . '
                        </strong>
                    </div>

                    <div>
                        <span class="badge bg-primary">
                            ₹' . number_format($withdrawal->amount, 2) . '
                        </span>
                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="row mb-3">

                    <div class="col-md-4">

                         <strong>Status</strong>

                         <br>

                         <select
                             class="form-select form-select-sm mt-1 withdrawal-status"
                             data-withdrawal-id="' . e($withdrawal->id) . '"
                             data-old-status="' . e($withdrawal->status) . '"
                             style="max-width: 160px;">

                             <option value="pending" ' .
            ($withdrawal->status === 'pending' ? 'selected' : '') . '>
                                 Pending
                             </option>

                             <option value="approved" ' .
            ($withdrawal->status === 'approved' ? 'selected' : '') . '>
                                 Approved
                             </option>

                             <option value="paid" ' .
            ($withdrawal->status === 'paid' ? 'selected' : '') . '>
                                 Paid
                             </option>

                             <option value="rejected" ' .
            ($withdrawal->status === 'rejected' ? 'selected' : '') . '>
                                 Rejected
                             </option>

                         </select>

                    </div>


                    <div class="col-md-4">
                        <strong>Payment Method</strong>
                        <br>
                        ' . e($withdrawal->payment_method ?? '-') . '
                    </div>

                    <div class="col-md-4">
                        <strong>Requested On</strong>
                        <br>
                        ' . e($withdrawal->created_at ?? '-') . '
                    </div>

                </div>


                <hr>


                <h6 class="fw-bold mb-3">
                    Admin Actions
                </h6>


                <div class="table-responsive">

                    <table class="table table-bordered table-sm align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>Message</th>
                                <th>Document</th>
                                <th>Date</th>
                            </tr>

                        </thead>

                        <tbody>
    ';


        if ($actions->count() > 0) {

            foreach ($actions as $index => $action) {

                $document = '-';


                if (!empty($action->document)) {

                    $document = '
        <a href="' . asset('storage/' . $action->document) . '"
           target="_blank"
           class="btn btn-sm btn-primary">

            <i class="mdi mdi-file-document-outline me-1"></i>
            View Document
        </a>
    ';
                }

                $html .= '

                <tr>

                    <td>
                        ' . ($index + 1) . '
                    </td>

                    <td>
                        ' . e($action->message ?? '-') . '
                    </td>

                    <td>
                        ' . $document . '
                    </td>

                    <td>
                        ' . e($action->created_at ?? '-') . '
                    </td>

                </tr>

            ';
            }
        } else {

            $html .= '

            <tr>

                <td colspan="5"
                    class="text-center text-muted py-4">

                    <i class="mdi mdi-information-outline me-1"></i>

                    No actions found for this withdrawal.

                </td>

            </tr>

        ';
        }


        $html .= '

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    ';


        return response()->json([

            'success' => true,

            'html' => $html

        ]);
    }

    public function updateStatus(Request $request, Withdrawal $withdrawal)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'approved',
                    'rejected',
                    'paid',
                ]),
            ],
        ]);

        $withdrawal->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal status updated successfully.',
            'status' => $withdrawal->status,
        ]);
    }

    public function index()
    {
        $withdrawals = Withdrawal::with('user')->latest()->paginate(20);
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function storeWithdrawalAction(Request $request, $id)
    {
        $request->validate([
            'message' => 'nullable|string|max:5000',

            'document' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ]);

        $withdrawal = \App\Models\Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'approved') {
            return back()->with(
                'error',
                'Action can only be added to an approved withdrawal.'
            );
        }

        if (!$request->filled('message') && !$request->hasFile('document')) {
            return back()->with(
                'error',
                'Please enter a remark or upload a document.'
            );
        }

        $documentPath = null;

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')
                ->store('withdrawals/actions', 'public');
        }

        \App\Models\WithdrawalAction::create([
            'withdrawal_id' => $withdrawal->id,
            'admin_id' => auth()->id(),
            'message' => $request->message,
            'document' => $documentPath,
        ]);

        return back()->with(
            'success',
            'Withdrawal action added successfully.'
        );
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $withdrawal = Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'This withdrawal request has already been processed.');
        }

        $user = $withdrawal->user;

        DB::transaction(function () use ($withdrawal, $user, $request) {
            $withdrawal->update([
                'status' => $request->status,
                'admin_notes' => $request->admin_notes,
            ]);

            // Find the corresponding debit transaction and update its status
            $tx = WalletTransaction::where('user_id', $user->id)
                ->where('amount', $withdrawal->amount)
                ->where('type', 'debit')
                ->where('status', 'pending')
                ->first();

            if ($request->status === 'approved') {
                if ($tx) {
                    $tx->update(['status' => 'success']);
                }
            } else {
                // If rejected, refund the money to user's wallet
                $user->increment('wallet_balance', $withdrawal->amount);
                // $user->increment('total_winnings', $withdrawal->amount);

                if ($tx) {
                    $tx->update(['status' => 'failed', 'description' => $tx->description . ' (Rejected)']);
                }

                // Create a refund credit transaction
                WalletTransaction::create([
                    'user_id' => $user->id,
                    'transaction_id' => 'REF' . strtoupper(uniqid()),
                    'amount' => $withdrawal->amount,
                    'type' => 'credit',
                    'description' => 'Refund - Withdrawal Rejected',
                    'status' => 'success',
                ]);
            }
        });

        return back()->with('success', 'Withdrawal request updated successfully.');
    }
}
