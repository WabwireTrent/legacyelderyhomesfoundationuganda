<?php

namespace App\Enums;

enum DonationStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Failed = 'failed';
    case Refunded = 'refunded';
    case Void = 'void';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Completed => 'Completed',
            self::Failed => 'Failed',
            self::Refunded => 'Refunded',
            self::Void => 'Void',
        };
    }

    /**
     * Statuses that count as "money received" for reporting.
     */
    public function isSuccessful(): bool
    {
        return $this === self::Completed;
    }
}
