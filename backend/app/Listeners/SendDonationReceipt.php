<?php

namespace App\Listeners;

use App\Events\DonationCompleted;
use App\Mail\DonationReceiptMail;
use Illuminate\Support\Facades\Mail;

class SendDonationReceipt
{
    /**
     * Queue the receipt email for a settled donation and append to
     * the audit trail. Never throws — a mail failure must not break
     * the settlement flow.
     */
    public function handle(DonationCompleted $event): void
    {
        try {
            Mail::to($event->donation->donor_email)
                ->queue(new DonationReceiptMail($event->donation));
        } catch (\Throwable $e) {
            report($e);
        }

        activity('donations')
            ->causedBy($event->donation->donor_user_id)
            ->performedOn($event->donation)
            ->withProperties([
                'receipt_no' => $event->donation->receipt_no,
                'amount' => $event->donation->amount,
                'currency' => $event->donation->currency,
            ])
            ->log('donation_completed');
    }
}
