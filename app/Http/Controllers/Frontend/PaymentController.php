<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe;
use Illuminate\Support\Facades\Auth;
use App\Models\TransactionHistory;
use App\Models\OrderList;
use App\Models\OrderItems;
use App\Models\Basket;
use App\Models\Products;
use Stripe\Customer;
use Stripe\PaymentMethod;
use App\Models\BillingAddress;
use App\Models\PurchaseOrders;
use App\Services\XeroService;

class PaymentController extends Controller
{
    private $stripe;
    protected $purchaseOrderService;

    public function __construct(XeroService $purchaseOrderService)
    {
        $this->purchaseOrderService = $purchaseOrderService;
        $this->stripe = config('stripe.api_keys.secret_key');
    }


    public function processPayment(Request $request)
    {
        $userDefaultBillingAddressId = BillingAddress::where('user_id', Auth::user()->id)->where('is_primary', 1)->pluck('id')->first();
        $amountInCents = $request->input('amount');
        $tradeAmountInCents = $request->input('trade_amount');

        $productMode = $request->input('product_mode');
        $cardId = $request->card_id;

        // Generate a unique order ID
        $orderId = 'ORD' . time() . rand(1000, 9999);
        $amountPaid = $amountInCents;
        $currency = $request->input('currency');
        $paymentStatus = 'pending';

        // Save transaction history
        $transactionHistoryData = new TransactionHistory([
            'order_id' => $orderId,
            'user_id' => Auth::user()->id,
            'amount' => $amountPaid,
            'trade_amount' => $tradeAmountInCents,
            'currency' => $currency,
            'payment_method' => 'card',
            'card_id' => $cardId,
            'payment_status' => $paymentStatus,
            'payment_for' => 'initial_cost',
        ]);
        $transactionHistoryData->save();

        $orderListData = new OrderList([
            'order_id' => $orderId,
            'user_id' => Auth::user()->id,
            'price' => $amountPaid,
            'trade_price' => $tradeAmountInCents,
            'billing_address_id' => $userDefaultBillingAddressId,
            'order_status' => 'Unconfirmed',
            'payment_status' => 'Paid',
        ]);
        $orderListData->save();

        $basketData = Basket::where('user_id', Auth::user()->id)->with('productsItems')->get();
        $lineItems = [];
        foreach ($basketData as $data) {
            OrderItems::create([
                'order_id' => $orderListData->id,
                'product_id' => $data->product_id,
                'supplier_id' => $data->productsItems->user_id,
                'address_id' => $data->address_id,
                'quantity' => $data->quantity,
                'price' => $data->amount,
                'trade_price' => $data->trade_amount,
                'delivery_status' => 'pending',
                'supplier_status' => 'Unconfirmed',
            ]);

            $lineItems[] = [
                'Description' => $data->productsItems->product_name ?? 'Product', // Replace with product name
                'Quantity' => $data->quantity,
                'UnitAmount' => $data->productsItems->price, // Replace with the unit price of the product
                'AccountCode' => '400', // Replace with your account code
            ];
        }

        $supplierItems = $basketData->groupBy(function ($item) {
            return $item->productsItems->user_id;
        });

        foreach ($supplierItems as $supplierId => $items) {
            $lineItems = [];
            $totalPrice = 0;

            foreach ($items as $data) {
                $lineItems[] = [
                    'Description' => $data->productsItems->product_name ?? 'Product',
                    'Quantity' => $data->quantity,
                    'UnitAmount' => $data->productsItems->trade_price ?? $data->productsItems->price,
                    'AccountCode' => '400',
                ];
                $totalPrice += $data->quantity * ($data->productsItems->trade_price ?? $data->productsItems->price);
            }

 
            // Access the purchase order number
            // Save the purchase order details to the database

        }
        // Delete basket items based on product mode
        if ($productMode === 'buy_now' || $productMode === 'basket' || $productMode === 'sample') {
            Basket::where('user_id', Auth::user()->id)
                ->where('product_mode', $productMode)
                ->delete();
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('frontend.thankYouPage', ['order_id' => $orderId]),
        ]);
    }

    public function failedForProduct()
    {
        return redirect()->route('frontend.basket.basketDetail', ['tab' => 'order-review']);
    }


    /**
     * Get last 5 products from order_items or products table.
     */
    private function getLastFiveProducts($userId)
    {
        $lastOrderItems = OrderItems::whereHas('order', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->select('product_id', \DB::raw('MAX(created_at) as latest_created_at')) // Use MAX for created_at
            ->groupBy('product_id')
            ->orderBy('latest_created_at', 'desc')
            ->limit(5)
            ->pluck('product_id');

        if ($lastOrderItems->isEmpty()) {
            return Products::with(['productImage', 'favouriteProduct'])->orderBy('created_at', 'desc')->limit(5)->get();
        }

        return Products::with(['productImage', 'favouriteProduct'])->whereIn('id', $lastOrderItems)->get();
    }

    public function addCard(Request $request)
    {
        $request->validate([
            'payment_method_id' => 'required|string',
        ]);

        try {
            Stripe\Stripe::setApiKey($this->stripe);

            // Assume `user` model has `stripe_customer_id` attribute
            $user = auth()->user();

            if (!$user->stripe_customer_id) {
                // Create a new Stripe customer if one doesn't exist
                $customer = Customer::create([
                    'email' => $user->email,
                    'name' => $user->name,
                ]);
                $user->stripe_customer_id = $customer->id;
                $user->save();
            }

            // Attach the payment method to the customer
            $paymentMethod = PaymentMethod::retrieve($request->payment_method_id);
            $paymentMethod->attach(['customer' => $user->stripe_customer_id]);

            // Set the payment method as default
            Customer::update($user->stripe_customer_id, [
                'invoice_settings' => ['default_payment_method' => $request->payment_method_id],
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Card added successfully.',
                'card' => [
                    'id' => $paymentMethod->id,
                    'brand' => $paymentMethod->card->brand,
                    'last4' => $paymentMethod->card->last4,
                    'exp_month' => $paymentMethod->card->exp_month,
                    'exp_year' => $paymentMethod->card->exp_year,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }


    public function selectCard(Request $request)
    {
        $cardId = $request->input('card_id');

        if (!$cardId) {
            return response()->json(['success' => false, 'message' => 'Card ID is required']);
        }

        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            $customerId = Auth::user()->stripe_customer_id;

            if (!$customerId) {
                return response()->json(['success' => false, 'message' => 'No Stripe customer found for the user']);
            }
            $paymentMethod = \Stripe\PaymentMethod::retrieve($cardId);
            $paymentMethod->attach(['customer' => $customerId]);
            \Stripe\Customer::update($customerId, [
                'invoice_settings' => [
                    'default_payment_method' => $cardId,
                ],
            ]);

            return response()->json(['success' => true, 'message' => 'Card successfully set as default']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function thankYouPage(Request $request)
    {
        $orderId = $request->query('order_id');
        $orderItems = $this->getLastFiveProducts(Auth::user()->id);
        return view('frontend.buyer.thank_you', compact('orderId', 'orderItems'));
    }

    public function thankYouPageBuyer(Request $request)
    {
        $orderId = $request->query('order_id');
        $orderItems = $this->getLastFiveProducts(Auth::user()->id);
        return view('frontend.buyer.thank_you_buyer', compact('orderId', 'orderItems'));
    }
}
