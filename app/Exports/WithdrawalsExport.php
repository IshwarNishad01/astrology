<?php

namespace App\Exports;

use App\Models\Withdrawal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class WithdrawalsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return Withdrawal::with('user')
            ->latest()
            ->get();
    }

    /* Excel column headings */
    public function headings(): array
    {
        return [
            '#',
            'User',
            'Email',
            'Amount',
            'Payment Method',
            'Payment Details',
            'Requested On',
            'Status',
        ];
    }

    /* Format each withdrawal row */
    public function map($withdrawal): array
    {
        $details = $withdrawal->payment_details ?? [];

        /* Payment Details */

        if ($withdrawal->payment_method === 'UPI') {

            $paymentDetails =
                "UPI ID: " . ($details['upi_id'] ?? 'N/A');

            if (!empty($details['upi_qr'])) {
                $paymentDetails .= " | QR Code: Available";
            } else {
                $paymentDetails .= " | QR Code: Not available";
            }
        } elseif ($withdrawal->payment_method === 'Bank Transfer') {

            $paymentDetails =
                "Holder: " . ($details['account_holder_name'] ?? 'N/A') .
                " | Account: " . ($details['account_number'] ?? 'N/A') .
                " | IFSC: " . ($details['ifsc'] ?? 'N/A') .
                " | Branch: " . ($details['branch'] ?? 'N/A');

            if (!empty($details['passbook_image'])) {
                $paymentDetails .= " | Passbook: Available";
            } else {
                $paymentDetails .= " | Passbook: Not available";
            }
        } else {

            $paymentDetails = 'No payment details available.';
        }


        /* Return Excel Row */

        return [
            $withdrawal->id,

            $withdrawal->user->name ?? 'Unknown',

            $withdrawal->user->email ?? '',

            $withdrawal->amount,

            $withdrawal->payment_method ?? 'N/A',

            $paymentDetails,

            $withdrawal->created_at
                ? $withdrawal->created_at->format('d M Y h:i A')
                : '',

            ucfirst($withdrawal->status),
        ];
    }
}
