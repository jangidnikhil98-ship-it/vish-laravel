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

        return view('frontend.pages.cart', compact('basketData', 'indianStates'));
    }

    public function create(Request $request)
    {
        // dd($request->all());
        // Validate the request
        $validated = $request->validate([
            'email' => 'required|email',
            'first_name' => 'required',
            'last_name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required|digits:6',
            'phone' => 'required',
        ]);

        // Calculate order total from basket
        // $basketItems = Basket::where('user_id', auth()->id() ?? null)->get();
        $basketItems = Basket::with('productsItems.productImage')
            ->where(function ($query) {
                if (Auth::check()) {
                    $query->where('user_id', Auth::id());
                } else {
                    $query->where('guest_id', Cookie::get('guest_id'));
                }
            })
            ->get();
            // dd($basketItems);
        $subtotal = $basketItems->sum(function ($item) {
            return ($item->price ?? 0) * $item->quantity;
        });

        // Start database transaction
        DB::beginTransaction();

        try {
            // Create order
            $order = Orders::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'status' => 'pending',
                'grand_total' => $subtotal,
                'item_count' => $basketItems->count(),
                'payment_status' => 'pending',
            ]);

            // Save shipping details
            $shipping = ShippingDetail::create([
                'order_id' => $order->id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'apartment' => $request->apartment,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
            ]);

            // Initialize Razorpay
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            // Create Razorpay order (amount in paise)
            $razorpayOrder = $api->order->create([
                'amount' => $subtotal * 100,
                'currency' => 'INR',
                'receipt' => $order->order_number,
                'payment_capture' => 1 // auto capture
            ]);

            // Save payment details
            $payment = PaymentDetail::create([
                'order_id' => $order->id,
                'payment_method' => 'razorpay',
                'amount' => $subtotal,
                'currency' => 'INR',
                'razorpay_order_id' => $razorpayOrder->id,
                'status' => 'created',
            ]);

            // Transfer basket items to order items (if you have an order_items table)
            foreach ($basketItems as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'variation_option' => $item->variation_option,
                    'product_size' => $item->product_size,
                    'gift_wrap' => $item->gift_wrap,
                ]);
            }

            // Clear the basket
            Basket::where('user_id', auth()->id() ?? null)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $razorpayOrder->id,
                'amount' => $subtotal * 100, // in paise
                'order_number' => $order->order_number,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error processing order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function success(Request $request)
    {
        $paymentId = $request->query('payment_id');

        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $payment = $api->payment->fetch($paymentId);

            // Find the payment in our database
            $paymentDetail = PaymentDetail::where('razorpay_order_id', $payment->order_id)->firstOrFail();

            $order = Orders::where('id', $paymentDetail->order_id)->firstOrFail();

            if ($payment->status === 'captured') {
                // Update payment details
                $paymentDetail->update([
                    'razorpay_payment_id' => $paymentId,
                    'status' => 'completed',
                    'payment_details' => json_encode($payment->toArray()),
                ]);

                // Update order status
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                ]);

                // Send order confirmation email
                // Mail::to($order->shipping->email)->send(new OrderConfirmation($order));

                return view('frontend.pages.success', [
                    'order' => $order,
                    'payment' => $paymentDetail,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Payment verification failed: ' . $e->getMessage());
        }

        return redirect()->route('frontend.checkout')->with('error', 'Payment verification failed');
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
