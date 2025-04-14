<?php

namespace App\Http\Controllers\Frontend\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Basket;
use App\Models\Products;
use App\Models\Address;
use App\Models\BillingAddress;
use Illuminate\Support\Facades\Auth;
use DB;

class BuyerBasketController extends Controller
{
    public function destroy(Request $request)
    {
        $basket = Basket::findOrFail($request->data);
        $basket->delete();
        $basketCount = Basket::where('user_id', Auth::user()->id)->count();
        return response()->json([
            'success' => true,
            'basketCount' => $basketCount,
            'message' => 'Product removed from the basket.'
        ]);
    }

    public function addToBasket(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity');
        $amount = (float) $request->input('amount');

        $product = Products::find($productId);

        $tradeAmount = $product->trade_price * $quantity;

        $request->validate([
            'quantity' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0',
        ]);

        // Check if the product already exists in the user's basket
        $existingBasket = Basket::where('user_id', Auth::user()->id)
            ->where('product_id', $productId)
            ->where('product_mode', 'basket')
            ->first();

        if ($existingBasket) {
            // Calculate unit price for the existing product in the basket
            $unitPrice = $existingBasket->amount / $existingBasket->quantity;
            $unitTradePrice = $existingBasket->trade_amount / $existingBasket->quantity;

            // Update quantity and amount
            $existingBasket->quantity += $quantity;
            $existingBasket->amount += $unitPrice * $quantity;
            $existingBasket->trade_amount += $unitTradePrice * $quantity;
            $existingBasket->save();
        } else {

            $userDefaultAddress = Address::where('user_id', Auth::user()->id)
                ->where('is_primary', '1')
                ->first();

            // Add a new product to the basket
            $basket = new Basket();
            $basket->product_id = $productId;
            $basket->user_id = Auth::user()->id;
            $basket->address_id = $userDefaultAddress['id'] ?? null;
            $basket->quantity = $quantity;
            $basket->amount = $amount;
            $basket->trade_amount = $tradeAmount;
            $basket->save();
        }

        // Calculate total quantity and amount for the basket
        $basketData = Basket::where('user_id', Auth::user()->id)->get();
        $totalQuantity = $basketData->sum('quantity');
        $subtotalAmount = $basketData->sum('amount');
        $totalAmount = $subtotalAmount;

        $basketCount = Basket::where('user_id', Auth::user()->id)->where('product_mode','basket')->count();

        // Get product details for the basket item (e.g., product image, name, etc.)
        $product = Products::find($productId);
        $productImage = $product->productImage->isNotEmpty() ? asset('storage/productMediaLibrary/' . $product->productImage[0]->image_url) : asset('img/frontend/parod-1.png');

        return response()->json([
            'basket_count' => $basketCount,
            'basket' => $existingBasket ?? $basket,
            'product_name' => $product->product_name,
            'currency' => get_currency_symbol($product->currency),
            'material_type' => $product->material_type,
            'amount' => $existingBasket ? $existingBasket->amount : $amount,
            'quantity' => $existingBasket ? $existingBasket->quantity : $quantity,
            'product_image' => $productImage,
            'total_quantity' => $totalQuantity,
            'subtotal_amount' => $subtotalAmount,
            'total_amount' => $totalAmount,
        ]);
    }

    public function buyNow(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity');
        $amount = (float) $request->input('amount');

        $request->validate([
            'quantity' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0',
        ]);

        // Check if the product already exists in the user's basket
        $existingBasket = Basket::where('user_id', Auth::user()->id)
            ->where('product_mode', 'buy_now')
            ->first();

        if ($existingBasket) {
            // Delete the existing record instead of updating it
            $existingBasket->delete();

            $userDefaultAddress = Address::where('user_id', Auth::user()->id)
                ->where('is_primary', '1')
                ->first();

            // Add a new product to the basket
            $basket = new Basket();
            $basket->product_id = $productId;
            $basket->user_id = Auth::user()->id;
            $basket->address_id = $userDefaultAddress['id'] ?? null;
            $basket->quantity = $quantity;
            $basket->product_mode = 'buy_now';
            $basket->amount = $amount;
            $basket->save();

        } else {

            $userDefaultAddress = Address::where('user_id', Auth::user()->id)
                ->where('is_primary', '1')
                ->first();

            // Add a new product to the basket
            $basket = new Basket();
            $basket->product_id = $productId;
            $basket->user_id = Auth::user()->id;
            $basket->address_id = $userDefaultAddress['id'] ?? null;
            $basket->quantity = $quantity;
            $basket->product_mode = 'buy_now';
            $basket->amount = $amount;
            $basket->save();
        }

        // Calculate total quantity and amount for the basket
        $basketData = Basket::where('user_id', Auth::user()->id)->get();
        $totalQuantity = $basketData->sum('quantity');
        $subtotalAmount = $basketData->sum('amount');
        $totalAmount = $subtotalAmount;

        $basketCount = Basket::where('user_id', Auth::user()->id)->where('product_mode','buy_now')->count();

        // Get product details for the basket item (e.g., product image, name, etc.)
        $product = Products::find($productId);
        $productImage = $product->productImage->isNotEmpty() ? asset('storage/productMediaLibrary/' . $product->productImage[0]->image_url) : asset('img/frontend/parod-1.png');

        return response()->json([
            'basket_count' => $basketCount,
            'basket' => $existingBasket ?? $basket,
            'product_name' => $product->product_name,
            'currency' => get_currency_symbol($product->currency),
            'material_type' => $product->material_type,
            'amount' => $existingBasket ? $existingBasket->amount : $amount,
            'quantity' => $existingBasket ? $existingBasket->quantity : $quantity,
            'product_image' => $productImage,
            'total_quantity' => $totalQuantity,
            'subtotal_amount' => $subtotalAmount,
            'total_amount' => $totalAmount,
        ]);
    }

    public function sampleOrderNow(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Products::find($productId);

        $sampleOrderQty = $product->sample_order_quantity;
        $sampleOrderPrice = (float) $product->sample_price;


        // Check if the product already exists in the user's basket
        $existingBasket = Basket::where('user_id', Auth::user()->id)
            ->where('product_mode', 'sample')
            ->first();

        if ($existingBasket) {
            // Delete the existing record instead of updating it
            $existingBasket->delete();

            $userDefaultAddress = Address::where('user_id', Auth::user()->id)
                ->where('is_primary', '1')
                ->first();

            // Add a new product to the basket
            $basket = new Basket();
            $basket->product_id = $productId;
            $basket->user_id = Auth::user()->id;
            $basket->address_id = $userDefaultAddress['id'] ?? null;
            $basket->quantity = $sampleOrderQty;
            $basket->product_mode = 'sample';
            $basket->amount = $sampleOrderPrice;
            $basket->save();

        } else {

            $userDefaultAddress = Address::where('user_id', Auth::user()->id)
                ->where('is_primary', '1')
                ->first();

            // Add a new product to the basket
            $basket = new Basket();
            $basket->product_id = $productId;
            $basket->user_id = Auth::user()->id;
            $basket->address_id = $userDefaultAddress['id'] ?? null;
            $basket->quantity = $sampleOrderQty;
            $basket->product_mode = 'sample';
            $basket->amount = $sampleOrderPrice;
            $basket->save();
        }

        // Calculate total quantity and amount for the basket
        //
        $totalQuantity = $sampleOrderQty;
        $subtotalAmount = $sampleOrderPrice;
        $totalAmount = $subtotalAmount;

        $basketCount = Basket::where('user_id', Auth::user()->id)->where('product_mode','sample')->count();

        // Get product details for the basket item (e.g., product image, name, etc.)
        $product = Products::find($productId);
        $productImage = $product->productImage->isNotEmpty() ? asset('storage/productMediaLibrary/' . $product->productImage[0]->image_url) : asset('img/frontend/parod-1.png');

        return response()->json([
            'basket_count' => $basketCount,
            'basket' => $existingBasket ?? $basket,
            'product_name' => $product->product_name,
            'currency' => get_currency_symbol($product->currency),
            'material_type' => $product->material_type,
            'amount' => $existingBasket ? $existingBasket->amount : $sampleOrderPrice,
            'quantity' => $existingBasket ? $existingBasket->quantity : $sampleOrderQty,
            'product_image' => $productImage,
            'total_quantity' => $totalQuantity,
            'subtotal_amount' => $subtotalAmount,
            'total_amount' => $totalAmount,
        ]);
    }


    public function updateBasket(Request $request)
    {
        $basketId = $request->basket_id;
        $quantity = $request->quantity;
        $amount = $request->amount;

        $basketItem = Basket::where('id', $basketId)
            ->where('user_id', Auth::user()->id) // Assuming user-specific basket
            ->first();

        if ($basketItem) {
            $basketItem->quantity = $quantity;
            $basketItem->amount = $amount;
            $basketItem->save();

            return response()->json([
                'success' => true,
                'message' => 'Basket updated successfully',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to update basket',
        ]);
    }


    public function removeBasketItem(Request $request)
    {
        $basketId = $request->input('basket_id');
        $basketItem = Basket::find($basketId);
        if ($basketItem) {
            $basketItem->delete();
            $userBasketCount = Basket::where('user_id', auth()->id())->count();
            $isEmpty = $userBasketCount === 0;

            return response()->json([
                'message' => 'Item removed successfully',
                'userBasketCount' => $userBasketCount,
                'isEmpty' => $isEmpty,
            ], 200);
        }

        return response()->json(['message' => 'Item not found'], 404);
    }


    public function getCardDetailsFromPayment($paymentId)
    {
        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentId);
            // Retrieve PaymentMethod details
            $paymentMethodId = $paymentIntent->payment_method;
            $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentMethodId);

            if ($paymentMethod->type === 'card') {
                return [
                    'card' => [
                        'id' => $paymentMethod->id,
                        'brand' => $paymentMethod->card->brand,
                        'exp_month' => $paymentMethod->card->exp_month,
                        'exp_year' => $paymentMethod->card->exp_year,
                        'last4' => $paymentMethod->card->last4,
                    ],
                ];
            } else {
                return ['error' => 'Payment method is not a card'];
            }
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function basketDetail()
    {
        $userId = Auth::user()->id;
        $user = auth()->user();
        $stripeCustomerId = $user->stripe_customer_id;

        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();



        if ($stripeCustomerId) {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            $customer = \Stripe\Customer::retrieve($stripeCustomerId);
            if ($customer && isset($customer->invoice_settings)) {
                $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method;
                $defaultPaymentMethod = null;
                if ($defaultPaymentMethodId) {
                    $defaultPaymentMethod = \Stripe\PaymentMethod::retrieve($defaultPaymentMethodId);
                }
                $paymentMethods = \Stripe\PaymentMethod::all([
                    'customer' => $stripeCustomerId,
                    'type' => 'card',
                ]);


                $cardDetails = [];
                foreach ($paymentMethods->data as $paymentMethod) {
                    if ($paymentMethod->type === 'card') {
                        $cardDetails[] = [
                            'id' => $paymentMethod->id,
                            'brand' => $paymentMethod->card->brand,
                            'last4' => $paymentMethod->card->last4,
                            'exp_month' => $paymentMethod->card->exp_month,
                            'exp_year' => $paymentMethod->card->exp_year,
                            'is_default' => $paymentMethod->id === $defaultPaymentMethodId,
                        ];
                    }
                }
            }
        }
        $customerId = auth()->user()->stripe_customer_id;
        $defaltCard = [];
        if ($customerId) {
            $customer = \Stripe\Customer::retrieve($customerId);
            if ($customer && isset($customer->invoice_settings)) {
                $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method;
                if ($defaultPaymentMethodId) {
                    if ($defaultPaymentMethod->type === 'card') {
                        $defaltCard = [
                            'id' => $defaultPaymentMethod->id,
                            'brand' => $defaultPaymentMethod->card->brand,
                            'last4' => $defaultPaymentMethod->card->last4,
                            'exp_month' => $defaultPaymentMethod->card->exp_month,
                            'exp_year' => $defaultPaymentMethod->card->exp_year,
                            'default' => true, // Mark as default card
                        ];
                    }
                }
            } else {
                $cardDetails = [];
                $defaltCard = [];
            }
        } else {
            $cardDetails = [];
            $defaltCard = [];
        }
        // Determine which URL is being accessed and filter products accordingly
        $routeName = request()->route()->getName();

        if ($routeName === 'frontend.basket.basketDetailBuyNow') {
            // For /buyer/basket-detail-buy-now, fetch only buy_now products
            $basketDetail = Basket::with('productsItems.productImage')
                ->where('user_id', $userId)
                ->where('product_mode', 'buy_now')
                ->get();
        } elseif($routeName === 'frontend.basket.basketDetailSampleOrderNow'){
            // For /buyer/basket-detail-buy-now, fetch only buy_now products
            $basketDetail = Basket::with('productsItems.productImage')
                ->where('user_id', $userId)
                ->where('product_mode', 'sample')
                ->get();
        }
        else {
            // For /buyer/basket-detail, fetch only basket products
            $basketDetail = Basket::with('productsItems.productImage')
                ->where('user_id', $userId)
                ->where('product_mode', 'basket')
                ->get();
        }

        $userDefaultBillingAddress = BillingAddress::where('user_id', $userId)
            ->where('is_primary', 1)
            ->latest('created_at') // Sorts by the latest created record
            ->first();

        // $userMultipleAddress = Address::with(['basket', 'basket.productsItems.productImage'])
        //     ->where('user_id', $userId)
        //     ->where('address_type', 'Shipping')
        //     ->orderByDesc('is_primary')
        //     ->orderByDesc('created_at')
        //     ->get();

        $productMode = match ($routeName) {
            'frontend.basket.basketDetailBuyNow' => 'buy_now',
            'frontend.basket.basketDetailSampleOrderNow' => 'sample',
            default => 'basket',
        };

        $userMultipleAddress = Address::with([
            'basket' => function ($query) use ($productMode) {
                $query->where('product_mode', $productMode)
                    ->with(['productsItems.productImage']);
            }
        ])
        ->where('user_id', $userId)
        ->where('address_type', 'Shipping')
        ->orderByDesc('is_primary')
        ->orderByDesc('created_at')
        ->get();

        $userMultipleBillingAddress = BillingAddress::where('user_id', $userId)
            ->orderByDesc('is_primary')
            ->orderByDesc('created_at')
            ->get();

        // Fetch the user primary billing Address
        $primaryBillingAddress = BillingAddress::where('user_id', $userId)
            ->where('is_primary', true)
            ->first();

        // If no primary address, fetch the first normal address
        if (!$primaryBillingAddress) {
            $primaryBillingAddress = BillingAddress::where('user_id', $userId)
                ->first();
        }

        $totalQuantity = 0;
        $totalAmount = 0;
        $totalTradeAmount = 0;

        foreach ($basketDetail as $item) {
            $totalQuantity += $item->quantity;
            $totalAmount += $item->amount;
            $totalTradeAmount += $item->trade_amount;
        }
        return view('frontend.buyer.basket_detail', compact('basketDetail', 'totalQuantity','countryList','totalAmount','totalTradeAmount', 'userDefaultBillingAddress', 'userMultipleAddress', 'userMultipleBillingAddress', 'primaryBillingAddress', 'cardDetails', 'defaltCard'));
    }

    public function addAddress(Request $request)
    {
        $userId = Auth::user()->id;
        $addressCount = Address::where('user_id', $userId)->count();
        $isPrimary = $addressCount === 0 || $request->input('setAsDefault', false);
        if ($isPrimary && $addressCount > 0) {
            Address::where('user_id', $userId)->update(['is_primary' => 0]);
        }

        // Create the address
        $address = Address::create([
            'user_id' => $userId,
            'contact_person' => $request->input('contactPerson'),
            'phone_number' => $request->input('phone'),
            'country_code' => $request->input('countryCode'),
            'company_name' => $request->input('companyName'),
            'address_line_1' => $request->input('addressLine1'),
            'address_line_2' => $request->input('addressLine2'),
            'city' => $request->input('city'),
            'postal_code' => $request->input('postalCode'),
            'country' => $request->input('country'),
            'is_primary' => $isPrimary,
        ]);

        // Update the basket table with the new address ID if this is the user's first address
        if ($addressCount === 0) {
            Basket::where('user_id', $userId)->update(['address_id' => $address->id]);
        }

        // Return a success response
        return response()->json([
            'success' => true,
            'message' => 'Address added successfully!',
            'data' => $address,
        ]);
    }



    public function addBillingAddress(Request $request)
    {
        $userId = Auth::user()->id;
        $addressCount = BillingAddress::where('user_id', $userId)->count();
        $isPrimary = $addressCount === 0 || $request->input('setAsDefault', false);
        if ($isPrimary && $addressCount > 0) {
            BillingAddress::where('user_id', $userId)->update(['is_primary' => 0]);
        }

        // Create the new billing address
        $address = BillingAddress::create([
            'user_id' => $userId,
            'contact_person' => $request->input('contactPerson'),
            'phone_number' => $request->input('phone'),
            'country_code' => $request->input('countryCodeAddBilling'),
            'company_name' => $request->input('companyName'),
            'address_line_1' => $request->input('addressLine1'),
            'address_line_2' => $request->input('addressLine2'),
            'city' => $request->input('city'),
            'postal_code' => $request->input('postalCode'),
            'country' => $request->input('country'),
            'is_primary' => $isPrimary,
        ]);

        // Return a success response
        return response()->json([
            'success' => true,
            'message' => 'Billing Address added successfully!',
            'data' => $address,
        ]);
    }


    public function deleteAddress(Request $request)
    {
        $address = Address::find($request->id);

        if ($address) {
            $address->delete();

            return response()->json([
                'success' => true,
                'message' => 'Address deleted successfully!',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Address not found!',
        ]);
    }

    public function deleteBillingAddress(Request $request)
    {
        $address = BillingAddress::find($request->id);

        if ($address) {
            $address->delete();

            return response()->json([
                'success' => true,
                'message' => 'Billing Address deleted successfully!',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Billing Address not found!',
        ]);
    }

    public function updateAddress(Request $request)
    {
        $address = Address::find($request->id);

        if ($address) {
            $address->update([
                'contact_person' => $request->input('contactPerson', $address->contact_person),
                'phone_number' => $request->input('phone', $address->phone_number),
                'country_code' => $request->input('countryCode', $address->country_code),
                'company_name' => $request->input('companyName', $address->company_name),
                'address_line_1' => $request->input('address_line_1', $address->address_line_1),
                'address_line_2' => $request->input('address_line_2', $address->address_line_2),
                'city' => $request->input('city', $address->city),
                'postal_code' => $request->input('postal_code', $address->postal_code),
                'country' => $request->input('country', $address->country),
                'is_primary' => $request->input('setAsDefault', $address->is_primary),
            ]);
            $address->is_primary = (bool) $address->is_primary;

            return response()->json([
                'success' => true,
                'message' => 'Address updated successfully!',
                'data' => $address,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Address not found!',
        ]);
    }

    public function updateBillingAddress(Request $request)
    {
        $address = BillingAddress::find($request->id);
        if ($address) {
            $address->update([
                'contact_person' => $request->input('contactPerson', $address->contact_person),
                'phone_number' => $request->input('phone', $address->phone_number),
                'country_code' => $request->input('countryCode', $address->country_code),
                'company_name' => $request->input('companyName', $address->company_name),
                'address_line_1' => $request->input('address_line_1', $address->address_line_1),
                'address_line_2' => $request->input('address_line_2', $address->address_line_2),
                'city' => $request->input('city', $address->city),
                'postal_code' => $request->input('postal_code', $address->postal_code),
                'country' => $request->input('country', $address->country),
                'is_primary' => $request->input('setAsDefault', $address->is_primary),
            ]);
            $address->is_primary = (bool) $address->is_primary;

            return response()->json([
                'success' => true,
                'message' => 'Billing Address updated successfully!',
                'data' => $address,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Billing Address not found!',
        ]);
    }

    public function updateBasketAddress(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:basket,id',
            'address_id' => 'required|exists:address,id',
        ]);

        $product = Basket::find($request->product_id);
        $product->address_id = $request->address_id;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product address updated successfully!',
        ]);
    }

    public function deleteCard(Request $request)
    {
        $cardId = $request->input('card_id');

        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        try {
            // Retrieve the PaymentMethod instance first
            $paymentMethod = \Stripe\PaymentMethod::retrieve($cardId);

            // Then detach it from the customer
            $detachedPaymentMethod = $paymentMethod->detach();

            return response()->json(['success' => true, 'detached' => $detachedPaymentMethod]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getShippingAddress(Request $request)
    {
        $userId = Auth::id(); // Get current user ID
        $shippingAddress = Address::where('user_id', $userId)
                                ->where('is_primary', 1) // Assuming 'is_shipping' marks the shipping address
                                ->first();

        if ($shippingAddress) {
            return response()->json([
                'status' => 'success',
                'address' => $shippingAddress
            ]);
        } else {
            return response()->json(['status' => 'error', 'message' => 'No shipping address found.']);
        }
    }

}
