<?php

namespace App\Enums;

enum PaymentGateway: string
{
    case Flutterwave = 'flutterwave';
    case Pesapal = 'pesapal';
    case Manual = 'manual';

    public function label(): string
    {
        return match ($this) {
            self::Flutterwave => 'Flutterwave',
            self::Pesapal => 'Pesapal',
            self::Manual => 'Manual',
        };
    }
}
