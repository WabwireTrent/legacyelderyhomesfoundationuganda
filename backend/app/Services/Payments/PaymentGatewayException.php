<?php

namespace App\Services\Payments;

use RuntimeException;

/**
 * Thrown when a payment provider cannot be reached or rejects a
 * request. Message is safe to expose to the donor.
 */
class PaymentGatewayException extends RuntimeException {}
