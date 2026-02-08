<?php

namespace App\Payments;

use App\Contracts\PaymentGateway;
use Exception;

class PaymentGatewayFactory
{
    public function make(?string $gateway = null): PaymentGateway
    {
        $gateway = $gateway ?? config('payments.default');

        $class = config("payments.gateways.$gateway");

        if (! $class) {
            throw new Exception("Unsupported payment gateway: {$gateway}");
        }

        return app($class);
    }
}
