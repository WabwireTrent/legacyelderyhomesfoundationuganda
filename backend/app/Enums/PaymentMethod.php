<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case MtnMomo = 'mtn_momo';
    case AirtelMoney = 'airtel_money';
    case Card = 'card';
    case BankTransfer = 'bank_transfer';
    case Cash = 'cash';

    public function label(): string
    {
        return match ($this) {
            self::MtnMomo => 'MTN Mobile Money',
            self::AirtelMoney => 'Airtel Money',
            self::Card => 'Card',
            self::BankTransfer => 'Bank Transfer',
            self::Cash => 'Cash',
        };
    }

    /**
     * Mobile money channels accepted by Flutterwave in Uganda.
     */
    public function isMobileMoney(): bool
    {
        return in_array($this, [self::MtnMomo, self::AirtelMoney], true);
    }
}
