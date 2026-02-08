<?php

namespace App\Payments;

use App\Contracts\PaymentGateway;

class PaymobGateway implements PaymentGateway
{
    public function charge(float $amount, array $data): bool
    {
        logger("Paymob charging {$amount}");

        return true;
    }
}
