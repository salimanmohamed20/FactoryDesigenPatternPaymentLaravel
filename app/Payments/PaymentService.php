<?php

namespace App\Payments;

class PaymentService
{
    public function __construct(
        private PaymentGatewayFactory $factory
    ) {}

    public function pay(float $amount, array $data = []): bool
    {
        $gateway = $this->factory->make();

        return $gateway->charge($amount, $data);
    }
}
