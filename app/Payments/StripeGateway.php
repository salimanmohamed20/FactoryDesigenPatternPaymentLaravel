<?php

namespace App\Payments;

use App\Contracts\PaymentGateway;

class StripeGateway implements PaymentGateway
{
    public function charge(float $amount, array $data): bool
    {
    
        logger("Stripe charging {$amount}");

        return true;
    }
}
