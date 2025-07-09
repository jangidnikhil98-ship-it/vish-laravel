<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    public function productCheckout(Request $request)
    {
        return view('frontend.pages.cart');
    }

    public function create()
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        dd($api);
        $order = $api->order->create([
            'receipt' => 'ORDER_' . rand(1000, 9999),
            'amount' => 50000, // 500.00 INR in paise
            'currency' => 'INR',
            'payment_capture' => 1,
        ]);

        return view('payment', ['order' => $order]);
    }

    public function paymentSuccess(Request $request)
    {
        // You can store $request->all() in DB for verification/logging
        return response()->json(['message' => 'Payment was successful!', 'data' => $request->all()]);
    }
}
