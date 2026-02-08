<?php

namespace App\Http\Controllers;

use App\Payments\PaymentService;

class PaymentController extends Controller
{
    public function pay(PaymentService $paymentService)
    {
        $success = $paymentService->pay(100, [
            'order_id' => 123,
            'user_id' => "11",
        ]);

        if ($success) {
            return response()->json(['status' => 'paid']);
        }

        return response()->json(['status' => 'failed'], 400);
    }
}
