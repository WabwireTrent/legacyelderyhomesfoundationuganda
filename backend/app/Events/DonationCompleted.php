<?php

namespace App\Events;

use App\Models\Donation;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Dispatched once a donation is confirmed as settled. The listener
 * queues the receipt email and records the audit trail.
 */
class DonationCompleted
{
    use Dispatchable;

    public function __construct(public Donation $donation) {}
}
