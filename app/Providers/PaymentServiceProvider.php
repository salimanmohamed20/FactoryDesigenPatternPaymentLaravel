<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Payments\PaymentGatewayFactory;
use App\Payments\PaymentService;

class PaymentServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(PaymentGatewayFactory::class);
        $this->app->singleton(PaymentService::class);
    }
}
