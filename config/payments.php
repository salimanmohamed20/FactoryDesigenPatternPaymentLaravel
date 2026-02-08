<?php

use App\Payments\StripeGateway;
use App\Payments\PaymobGateway;

return [

    'default' => env('PAYMENT_GATEWAY', 'stripe'),

    'gateways' => [
        'stripe' => StripeGateway::class,
        'paymob' => PaymobGateway::class,
    ],

];
