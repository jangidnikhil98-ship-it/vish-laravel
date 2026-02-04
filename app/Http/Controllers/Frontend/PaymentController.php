<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Auth;
use App\Models\Basket;
use App\Models\Orders;
use App\Models\OrderList;
use App\Models\ShippingDetail;
use App\Models\PaymentDetail;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;

class PaymentController extends Controller
{
    public function productCheckout(Request $request)
    {
        $basketData = Basket::with('productsItems.productImage')
            ->where(function ($query) {
                if (Auth::check()) {
                    $query->where('user_id', Auth::id());
                } else {
                    $query->where('guest_id', Cookie::get('guest_id'));
                }
            })
            ->get();

        $lastShipping = ShippingDetail::where(function ($query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            } else {
                $query->where('guest_id', Cookie::get('guest_id'));
            }
        })
            ->latest()
            ->first();

        $indianStates = [
            'Andhra Pradesh',
            'Arunachal Pradesh',
            'Assam',
            'Bihar',
            'Chhattisgarh',
            'Goa',
            'Gujarat',
            'Haryana',
            'Himachal Pradesh',
            'Jharkhand',
            'Karnataka',
            'Kerala',
            'Madhya Pradesh',
            'Maharashtra',
            'Manipur',
            'Meghalaya',
            'Mizoram',
            'Nagaland',
            'Odisha',
            'Punjab',
            'Rajasthan',
            'Sikkim',
            'Tamil Nadu',
            'Telangana',
            'Tripura',
            'Uttar Pradesh',
            'Uttarakhand',
            'West Bengal',
            'Andaman and Nicobar Islands',
            'Chandigarh',
            'Dadra and Nagar Haveli and Daman and Diu',
            'Delhi',
            'Jammu and Kashmir',
            'Ladakh',
            'Lakshadweep',
            'Puducherry'
        ];

        return view('frontend.pages.cart', compact('basketData', 'indianStates', 'lastShipping'));
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'email'      => 'required|email',
            'first_name' => 'required',
            'last_name'  => 'required',
            'address'    => 'required',
            'city'       => 'required',
            'state'      => 'required',
            'pincode'    => 'required|digits:6',
            'phone'      => 'required',
        ]);

        // Basket
        $basketItems = Basket::where(function ($query) {
            Auth::check()
                ? $query->where('user_id', Auth::id())
                : $query->where('guest_id', Cookie::get('guest_id'));
        })->get();

        if ($basketItems->isEmpty()) {
            return response()->json(['success' => false]);
        }

        $amountInPaise = 0;

        foreach ($basketItems as $item) {

            $price = (float) $item->price; // force numeric
            
            $amountInPaise += (int) ($price * 100) * $item->quantity;
        }


        DB::beginTransaction();

        try {


            // Create DB Order
            $order = Orders::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'status' => 'pending',
                'grand_total' => $amountInPaise,
                'payment_status' => 'pending',
            ]);

            // ✅ SAVE SHIPPING DETAILS (THIS WAS MISSING)
            ShippingDetail::create([
                'order_id'   => $order->id,
                'user_id'    => Auth::id(),
                'guest_id'   => Auth::check() ? null : Cookie::get('guest_id'),

                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'email'      => $request->email,     // 🔥 THIS EMAIL
                'phone'      => $request->phone,
                'address'    => $request->address,
                'apartment'  => $request->apartment,
                'city'       => $request->city,
                'state'      => $request->state,
                'pincode'    => $request->pincode,
                'is_save'    => $request->has('is_save') ? 1 : 0,
            ]);

            // ✅ CREATE RAZORPAY ORDER
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $razorpayOrder = $api->order->create([
                'receipt'  => $order->order_number,
               'amount' => $amountInPaise,
                'currency' => 'INR',
            ]);


            // Save Payment Detail
            PaymentDetail::create([
                'order_id' => $order->id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'status' => 'completed',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $razorpayOrder['id'],
                'amount' => $amountInPaise,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }



    public function success(Request $request)
    {
        $paymentId = $request->query('payment_id');
        $razorpayOrderId = $request->query('order_id');


        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $payment = $api->payment->fetch($paymentId);

            // ✅ Accept both authorized & captured
            if (!in_array($payment->status, ['authorized', 'captured'])) {
                throw new \Exception('Payment not successful');
            }


            // ✅ Find payment detail by payment_id (NOT order_id)
            $paymentDetail = PaymentDetail::where('razorpay_order_id', $razorpayOrderId)
                ->latest()
                ->first();

            if (!$paymentDetail) {
                throw new \Exception('Payment record not found');
            }

            $order = Orders::with('shipping')->findOrFail($paymentDetail->order_id);

            // ✅ Update payment
            $paymentDetail->update([
                'razorpay_payment_id' => $paymentId,
                'status' => 'completed',
                'payment_details' => json_encode($payment->toArray()),
            ]);

            // ✅ Update order
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);

            // ✅ Clear basket AFTER success

            Basket::where(function ($query) {
                if (Auth::check()) {
                    $query->where('user_id', Auth::id());
                } else {
                    $query->where('guest_id', Cookie::get('guest_id'));
                }
            })->delete();

            Mail::to($order->shipping->email)
                ->send(new OrderConfirmationMail($order));
            return view('frontend.pages.success', [
                'order' => $order,
                'payment' => $paymentDetail,
            ]);
        } catch (\Exception $e) {
            \Log::error('Payment verification failed: ' . $e->getMessage());

            dd($e->getMessage());
            return redirect()->route('frontend.checkout')
                ->with('error', 'Payment verification failed');
        }
    }


    public function webhook(Request $request)
    {
        // Verify Razorpay signature
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET');
        $webhookSignature = $request->header('X-Razorpay-Signature');

        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $api->utility->verifyWebhookSignature(
                $request->getContent(),
                $webhookSignature,
                $webhookSecret
            );

            $payload = $request->all();

            // Handle different webhook events
            switch ($payload['event']) {
                case 'payment.captured':
                    $this->handlePaymentCaptured($payload);
                    break;
                case 'payment.failed':
                    $this->handlePaymentFailed($payload);
                    break;
                    // Add other cases as needed
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    protected function handlePaymentCaptured($payload)
    {
        $paymentId = $payload['payload']['payment']['entity']['id'];
        $orderId = $payload['payload']['payment']['entity']['order_id'];

        $paymentDetail = PaymentDetail::where('razorpay_order_id', $orderId)->first();

        if ($paymentDetail) {
            $paymentDetail->update([
                'razorpay_payment_id' => $paymentId,
                'status' => 'completed',
                'payment_details' => json_encode($payload['payload']['payment']['entity']),
            ]);

            $paymentDetail->order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);
        }
    }

    protected function handlePaymentFailed($payload)
    {
        $orderId = $payload['payload']['payment']['entity']['order_id'];

        $paymentDetail = PaymentDetail::where('razorpay_order_id', $orderId)->first();

        if ($paymentDetail) {
            $paymentDetail->update([
                'status' => 'failed',
                'payment_details' => json_encode($payload['payload']['payment']['entity']),
            ]);

            $paymentDetail->order->update([
                'payment_status' => 'failed',
            ]);
        }
    }

    private function calculateOrderAmount($request)
    {
        // Calculate order amount in paise (₹1 = 100 paise)
        // Here you can calculate subtotal + shipping + taxes etc.

        $subtotal = 0;
        // Example: You can fetch basket data from session or DB and calculate total
        // For simplicity, let's assume 100 INR for now
        $subtotal = 100 * 100; // 100 INR in paise

        return $subtotal;
    }

    public function paymentSuccess(Request $request)
    {
        // You can store $request->all() in DB for verification/logging
        return response()->json(['message' => 'Payment was successful!', 'data' => $request->all()]);
    }
}
