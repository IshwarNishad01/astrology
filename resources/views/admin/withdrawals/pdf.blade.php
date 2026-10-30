<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Withdrawals Report</title>

    <style>
        @page {
            margin: 20px 15px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
        }

        .header p {
            margin: 0;
            color: #666;
            font-size: 10px;
        }

        .summary {
            width: 100%;
            margin-bottom: 15px;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        .summary-title {
            color: #666;
            font-size: 9px;
        }

        .summary-value {
            font-size: 13px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        th {
            background-color: #343a40;
            color: #fff;
            font-weight: bold;
            padding: 7px 5px;
            border: 1px solid #222;
            text-align: left;
        }

        td {
            padding: 7px 5px;
            border: 1px solid #ccc;
            vertical-align: top;
            word-wrap: break-word;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .amount {
            color: #198754;
            font-weight: bold;
        }

        .user-name {
            font-weight: bold;
            margin-bottom: 3px;
        }

        .email {
            color: #777;
            font-size: 8px;
        }

        .method {
            font-weight: bold;
        }

        .upi {
            color: #0dcaf0;
        }

        .bank {
            color: #0d6efd;
        }

        .details {
            line-height: 1.5;
        }

        .details strong {
            font-weight: bold;
        }

        .muted {
            color: #777;
        }

        .status {
            font-weight: bold;
        }

        .pending {
            color: #d39e00;
        }

        .approved {
            color: #198754;
        }

        .paid {
            color: #0d6efd;
            font-weight: bold;
        }

        .rejected {
            color: #dc3545;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            color: #777;
            font-size: 8px;
        }
    </style>

</head>

<body>
    {{-- Header --}}
    <div class="header">

        <h2>Withdrawals Report</h2>

        <p>
            Generated on {{ now()->format('d M Y, h:i A') }}
        </p>

    </div>


    {{-- Summary --}}
    @php
        $totalWithdrawals = $withdrawals->count();
        $totalAmount = $withdrawals->sum('amount');
        $pendingCount = $withdrawals->where('status', 'pending')->count();
        $approvedCount = $withdrawals->where('status', 'approved')->count();
        $paidCount = $withdrawals->where('status', 'paid')->count();
        $rejectedCount = $withdrawals->where('status', 'rejected')->count();

    @endphp

    <table class="summary">

        <tr>

            <td width="16.66%">
                <div class="summary-title">
                    Total Withdrawals
                </div>

                <div class="summary-value">
                    {{ $totalWithdrawals }}
                </div>
            </td>

            <td width="16.66%">
                <div class="summary-title">
                    Total Amount
                </div>

                <div class="summary-value">
                    ₹{{ number_format($totalAmount, 2) }}
                </div>
            </td>

            <td width="16.66%">
                <div class="summary-title">
                    Pending
                </div>

                <div class="summary-value pending">
                    {{ $pendingCount }}
                </div>
            </td>

            <td width="16.66%">
                <div class="summary-title">
                    Approved
                </div>

                <div class="summary-value approved">
                    {{ $approvedCount }}
                </div>
            </td>

            <td width="16.66%">
                <div class="summary-title">
                    Paid
                </div>

                <div class="summary-value paid">
                    {{ $paidCount }}
                </div>
            </td>

            <td width="16.66%">
                <div class="summary-title">
                    Rejected
                </div>

                <div class="summary-value rejected">
                    {{ $rejectedCount }}
                </div>
            </td>

        </tr>

    </table>



    {{-- Withdrawals Table --}}
    <table>

        <thead>

            <tr>

                <th width="4%" class="text-center">
                    #
                </th>

                <th width="16%">
                    User
                </th>

                <th width="11%">
                    Amount
                </th>

                <th width="10%">
                    Method
                </th>

                <th width="29%">
                    Payment Details
                </th>

                <th width="13%">
                    Requested On
                </th>

                <th width="9%">
                    Status
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse ($withdrawals as $index => $withdrawal)

                @php
                    $details = $withdrawal->payment_details ?? [];
                @endphp

                <tr>

                    {{-- # --}}
                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>


                    {{-- User --}}
                    <td>

                        <div class="user-name">
                            {{ $withdrawal->user->name ?? 'Unknown' }}
                        </div>

                        <div class="email">
                            {{ $withdrawal->user->email ?? '' }}
                        </div>

                    </td>


                    {{-- Amount --}}
                    <td>

                        <span class="amount">
                            ₹{{ number_format($withdrawal->amount, 2) }}
                        </span>

                    </td>


                    {{-- Payment Method --}}
                    <td>

                        @if ($withdrawal->payment_method === 'UPI')
                            <span class="method upi">
                                UPI
                            </span>
                        @elseif ($withdrawal->payment_method === 'Bank Transfer')
                            <span class="method bank">
                                Bank Transfer
                            </span>
                        @else
                            <span class="muted">
                                {{ $withdrawal->payment_method ?? 'N/A' }}
                            </span>
                        @endif

                    </td>


                    {{-- Payment Details --}}
                    <td>

                        @if ($withdrawal->payment_method === 'UPI')
                            <div class="details">

                                <strong>UPI ID:</strong>

                                {{ $details['upi_id'] ?? 'N/A' }}

                            </div>

                            @if (!empty($details['upi_qr']))
                                <div class="muted">
                                    QR Code: Available
                                </div>
                            @else
                                <div class="muted">
                                    QR Code: Not available
                                </div>
                            @endif
                        @elseif ($withdrawal->payment_method === 'Bank Transfer')
                            <div class="details">

                                <div>
                                    <strong>Holder:</strong>
                                    {{ $details['account_holder_name'] ?? 'N/A' }}
                                </div>

                                <div>
                                    <strong>Account:</strong>
                                    {{ $details['account_number'] ?? 'N/A' }}
                                </div>

                                <div>
                                    <strong>IFSC:</strong>
                                    {{ $details['ifsc'] ?? 'N/A' }}
                                </div>

                                <div>
                                    <strong>Branch:</strong>
                                    {{ $details['branch'] ?? 'N/A' }}
                                </div>

                            </div>

                            @if (!empty($details['passbook_image']))
                                <div class="muted">
                                    Passbook: Available
                                </div>
                            @else
                                <div class="muted">
                                    Passbook: Not available
                                </div>
                            @endif
                        @else
                            <span class="muted">
                                No payment details available.
                            </span>
                        @endif

                    </td>


                    {{-- Requested On --}}
                    <td>

                        {{ $withdrawal->created_at->format('d M Y') }}

                        <br>

                        <span class="muted">
                            {{ $withdrawal->created_at->format('h:i A') }}
                        </span>

                    </td>


                    {{-- Status --}}
                    <td>

                        @if ($withdrawal->status === 'pending')
                            <span class="status pending">
                                Pending
                            </span>
                        @elseif ($withdrawal->status === 'approved')
                            <span class="status approved">
                                Approved
                            </span>
                        @elseif ($withdrawal->status === 'paid')
                            <span class="status paid">
                                Paid
                            </span>
                        @elseif ($withdrawal->status === 'rejected')
                            <span class="status rejected">
                                Rejected
                            </span>
                        @else
                            <span class="muted">
                                {{ ucfirst($withdrawal->status) }}
                            </span>
                        @endif


                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">

                        No withdrawals requested yet.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="footer">

        Withdrawals Report

    </div>

</body>

</html>
