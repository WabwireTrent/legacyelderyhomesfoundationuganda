<?php

namespace App\Services\Payments;

use App\Enums\PaymentGateway as PaymentGatewayEnum;
use App\Models\Donation;
use InvalidArgumentException;

/**
 * Resolves the concrete gateway implementation for a donation.
 * Gateways are resolved lazily so an unconfigured provider never
 * breaks unrelated flows.
 */
class PaymentGatewayFactory
{
    public function for(Donation $donation): PaymentGateway
    {
        return $this->resolve(PaymentGatewayEnum::from($donation->payment_gateway));
    }

    public function byName(string $name): PaymentGateway
    {
        return match ($name) {
            'manual' => $this->resolve(PaymentGatewayEnum::Manual),
            'flutterwave' => $this->resolve(PaymentGatewayEnum::Flutterwave),
            'pesapal' => throw new InvalidArgumentException('Pesapal gateway is not implemented yet.'),
            default => throw new InvalidArgumentException("Unknown payment gateway: {$name}"),
        };
    }

    protected function resolve(PaymentGatewayEnum $gateway): PaymentGateway
    {
        return match ($gateway) {
            PaymentGatewayEnum::Manual => app(ManualGateway::class),
            PaymentGatewayEnum::Flutterwave => app(FlutterwaveGateway::class),
            PaymentGatewayEnum::Pesapal => throw new InvalidArgumentException('Pesapal gateway is not implemented yet.'),
        };
    }
}
