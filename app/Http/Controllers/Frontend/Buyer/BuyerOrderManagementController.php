<?php

namespace App\Http\Controllers\Frontend\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderList;
use App\Models\OrderItems;
use App\Models\Invoices;
use App\Models\Products;
use App\Models\Basket;
use App\Models\TransactionHistory;
use Stripe;
use App\Services\XeroService;
use App\Models\BillingAddress;
use App\Models\Address;
use App\Notifications\OrderConfimationEmail;
use App\Notifications\OrderDelivered;
use App\Notifications\BuyerPaymentReceipt;

use Illuminate\Support\Facades\Notification;



class BuyerOrderManagementController extends Controller
{
    private $stripe;
    protected $invoiceCreate;
    public function __construct(XeroService $invoiceCreate)
    {
        $this->middleware('auth');
        $this->stripe = config('stripe.api_keys.secret_key');
        $this->invoiceCreate = $invoiceCreate;
    }

    /**
     * Method orderManagement
     * @param Request null
     * Desc - order management page
     *  return view
     */
    public function orderManagement()
    {
        return view('frontend.buyer.order_management');
    }

    public function orderManagementData(Request $request)
    {

        $input = $request->all();
        $perPage = 20;
        $tbody = '';
        $orderItems = null;
        $buyerId = Auth::user()->id;

        $counts = [
            'Unconfirmed' => OrderList::where('user_id', $buyerId)
                ->whereIn('id', function ($subQuery) {
                    $subQuery->select('order_id')
                        ->from('order_items')
                        ->where('supplier_status', 'Unconfirmed')
                        ->groupBy('order_id');
                })
                ->count(),

            'Confirmed' => OrderList::where('user_id', $buyerId)
                ->whereIn('id', function ($subQuery) {
                    $subQuery->select('order_id')
                        ->from('order_items')
                        ->where(function ($q) {
                            $q->where('supplier_status', 'Confirmed');
                        })
                        ->groupBy('order_id');
                })
                ->whereNotIn('id', function ($q) {
                    $q->select('order_id')
                        ->from('order_items')
                        ->where('supplier_status', 'Unconfirmed');
                })
                ->count(),

            'InShipment' => OrderList::where('user_id', $buyerId)
                ->whereHas('orderItems', function ($q) {
                    $q->where('supplier_status', 'In Shipment');
                })
                ->whereDoesntHave('orderItems', function ($q) {
                    $q->whereIn('supplier_status', ['Unconfirmed', 'Confirmed']);
                })
                ->count(),

            'Delivered' => OrderList::where('user_id', $buyerId)
                ->whereIn('id', function ($subQuery) {
                    $subQuery->select('order_id')
                        ->from('order_items')
                        ->where('supplier_status', 'Delivered')
                        ->whereNotIn('order_id', function ($q) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment']);
                        })
                        ->groupBy('order_id');
                })
                ->count(),

            'Rejected' => OrderList::where('user_id', $buyerId)
                ->whereIn('id', function ($subQuery) {
                    $subQuery->select('order_id')
                        ->from('order_items')
                        ->where('supplier_status', 'Declined')
                        ->whereNotIn('order_id', function ($q) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered']);
                        })
                        ->groupBy('order_id');
                })
                ->count(),

            'Canceled' => OrderList::where('user_id', $buyerId)
                ->whereIn('id', function ($subQuery) {
                    $subQuery->select('order_id')
                        ->from('order_items')
                        ->where('supplier_status', 'Cancelled')
                        ->whereNotIn('order_id', function ($q) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered', 'Rejected']);
                        })
                        ->groupBy('order_id');
                })
                ->count(),
        ];

        // Search filter (order_id)
        $searchOrderId = isset($input['orderId']) ? $input['orderId'] : null;

        // Date filters
        $fromDate = isset($input['fromDate']) ? $input['fromDate'] : null;
        $toDate = isset($input['toDate']) ? $input['toDate'] : null;


        // Handle the specific tab logic
        switch ($input['tabId']) {
            case 'unconfirmed-orders':
                $tbody = '#unconfirmedOrdersListBody';
                $query = OrderList::where('user_id', $buyerId)
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->select('order_id')
                            ->from('order_items')
                            ->where('supplier_status', 'Unconfirmed')
                            ->whereNotIn('id', function ($q) {
                                $q->select('order_id')
                                    ->from('order_items')
                                    ->whereIn('supplier_status', ['Confirmed', 'Declined']);
                            })
                            ->groupBy('order_id');  // Grouping in order_items
                    })
                    ->with(['orderItems' => function ($query) {
                        $query->where('supplier_status', 'Unconfirmed');
                    }]);
                break;

            case 'confirmed-orders':
                $tbody = '#confirmedOrdersListBody';
                $query = OrderList::where('user_id', $buyerId)
                    ->whereHas('orderItems', function ($q) {
                        $q->where('supplier_status', 'Confirmed');
                    })
                    ->whereDoesntHave('orderItems', function ($q) {
                        $q->where('supplier_status', 'Unconfirmed');
                    })
                    ->with(['orderItems' => function ($query) {
                        $query->where('supplier_status', 'Confirmed');
                    }]);
                break;

            case 'in-shipment':
                $tbody = '#inShipmentListBody';
                $query = OrderList::where('user_id', $buyerId)
                    ->whereHas('orderItems', function ($q) {
                        $q->where('supplier_status', 'In Shipment');
                    })
                    ->whereDoesntHave('orderItems', function ($q) {
                        $q->whereIn('supplier_status', ['Unconfirmed', 'Confirmed']);
                    })
                    ->with(['orderItems' => function ($query) {
                        $query->where('supplier_status', 'In Shipment');
                    }]);
                break;

            case 'delivered':
                $tbody = '#deliveredListBody';
                $query = OrderList::where('user_id', $buyerId)
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->select('order_id')
                            ->from('order_items')
                            ->where('supplier_status', 'delivered')
                            ->whereNotIn('order_id', function ($q) {
                                $q->select('order_id')
                                    ->from('order_items')
                                    ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment']);
                            })
                            ->groupBy('order_id');
                    })
                    ->with(['orderItems' => function ($query) {
                        $query->where('supplier_status', 'Delivered');
                    }]);
                break;

            case 'rejected':
                $tbody = '#rejectedListBody';
                $query = OrderList::where('user_id', $buyerId)
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->select('order_id')
                            ->from('order_items')
                            ->where('supplier_status', 'Declined')
                            ->whereNotIn('order_id', function ($q) {
                                $q->select('order_id')
                                    ->from('order_items')
                                    ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered']);
                            })
                            ->groupBy('order_id');
                    })
                    ->with(['orderItems' => function ($query) {
                        $query->where('supplier_status', 'Declined');
                    }]);
                break;

            case 'canceled':
                $tbody = '#canceledListBody';
                $query = OrderList::where('user_id', $buyerId)
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->select('order_id')
                            ->from('order_items')
                            ->where('supplier_status', 'Cancelled')
                            ->whereNotIn('order_id', function ($q) {
                                $q->select('order_id')
                                    ->from('order_items')
                                    ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered', 'Rejected']);
                            })
                            ->groupBy('order_id');
                    })
                    ->with(['orderItems' => function ($query) {
                        $query->where('supplier_status', 'Cancelled');
                    }]);
                break;

            default:
                $query = OrderList::where('user_id', $buyerId);
                break;
        }

        if ($searchOrderId) {
            $query->where('order_id', 'like', '%' . $searchOrderId . '%');
        }

        // Apply date filters
        if ($fromDate && $toDate) {
            // Filter between from_date and to_date
            $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        } elseif ($fromDate) {
            // Filter from from_date onwards
            $query->where('created_at', '>=', $fromDate . ' 00:00:00');
        } elseif ($toDate) {
            // Filter up to to_date
            $query->where('created_at', '<=', $toDate . ' 23:59:59');
        }

        // Order by latest orders first
        $query->orderBy('created_at', 'desc');
        $query->with('transaction');

        // Paginate the results
        $orderItems = $query->paginate($perPage);

        // // Prepare the JSON response
        return response()->json([
            'orders' => collect($orderItems->items())->map(function ($order) {
                return array_merge($order->toArray(), [
                    'order_shipping' => get_order_shipping($order->id), // Add shipping cost
                    'import_duty' => config('constant.importDuty') // Add import duty
                ]);
            }),
            'pagination' => [
                'current_page' => $orderItems->currentPage(),
                'total_pages' => $orderItems->lastPage(),
                'next_page_url' => $orderItems->nextPageUrl(),
                'prev_page_url' => $orderItems->previousPageUrl()
            ],
            'counts' => $counts, // Include all counts here
            'tbody' => $tbody,
        ]);
    }

    public function orderManagementStatusUpdate(Request  $request)
    {
        $input = $request->all();
        $orderId = $input['order_id'];

        $orderItem = OrderList::where('order_id', $orderId)->first();

        if ($orderItem) {
            $orderItem->order_status = 'Delivered';
            $orderItem->delivery_date = $input['deliveryDate'];
            $orderItem->receiver_name = $input['recipentPerson'];

            if ($orderItem->save()) {
                // ✅ Update all OrderItems in the order to Delivered
                OrderItems::where('order_id', $orderItem->id)->update(['supplier_status' => 'Delivered']);

                $name = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                $email = Auth::user()->email;

                $buyerAddress = Address::where('user_id', Auth::user()->id)->first();

                $buyerAdd = trim(
                    ($buyerAddress->address_line_1 ?? '') . ' ' .
                        ($buyerAddress->address_line_2 ?? '') . ' ' .
                        ($buyerAddress->city ?? '') . ' ' .
                        ($buyerAddress->country ?? '') . ' ' .
                        ($buyerAddress->postal_code ?? '')
                );

                $supportLink = route('frontend.page.buyerContactUs');

                $orderConfirm = array(
                    'name' => $name,
                    'order_number' => $orderItem->order_id,
                    'buyer_address' => $buyerAdd,
                    'support_link' => $supportLink,
                );

                Notification::route('mail', $email)
                    ->notify(new OrderDelivered($orderConfirm));

                return response()->json([
                    'success' => true,
                    'message' => 'Order status confirmed.',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Order not status confirm.',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ]);
        }
    }

    public function orderDetails(Request $request)
    {
        $orderId = $request->id;
        $orderPrimaryId = OrderList::where('order_id', $orderId)->pluck('id')->first();
        if (!$orderPrimaryId) {
            return redirect()->route('frontend.buyer.orderManagement')
                ->with('message', 'Record not found!');
        }
        $orderItemData = OrderItems::where('order_id', $orderPrimaryId)
            ->with('products', 'address')
            ->get()
            ->groupBy('address_id');

        $cardDetails = TransactionHistory::where('user_id', Auth::user()->id)->where('order_id', $orderId)->first();
        $cardIdd = $cardDetails->card_id;
        $secretKey = env('STRIPE_SECRET_KEY');
        \Stripe\Stripe::setApiKey($secretKey);
        $paymentMethod = \Stripe\PaymentMethod::retrieve($cardIdd);
        if ($paymentMethod->type === 'card') {
            $cardDetails = $paymentMethod->card;
        } else {
            $cardDetails = null;
        }
        $orderListData = OrderList::where('id', $orderPrimaryId)->with('billingAddress', 'transaction')->first();
        $orderTotalPrice = OrderItems::where('order_id', $orderPrimaryId)
                            ->where('supplier_status', '!=', 'Declined')
                            ->sum('price');
        return view('frontend.buyer.order_management_Order_Details', compact('orderItemData', 'orderListData', 'cardDetails','orderTotalPrice'));
    }

    public function cancelOrder(Request $request)
    {
        $orderDetail = OrderList::find($request->order_id);
        if (!$orderDetail) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found!',
            ], 404);
        }
        $orderDetail->order_status = 'Cancelled';
        if ($orderDetail->save()) {
            $orderItems = OrderItems::where('order_id', $orderDetail->id)->get();
            foreach ($orderItems as $item) {
                $item->supplier_status = 'Cancelled';
                $item->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Order Cancelled successfully!',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel the order.',
            ], 500);
        }
    }

    public function payShipingCost(Request $request)
    {
        try {
            $secretKey = env('STRIPE_SECRET_KEY');
            \Stripe\Stripe::setApiKey($secretKey);
            $user = auth()->user();
            $stripeCustomerId = $user->stripe_customer_id;

            $productPrice = TransactionHistory::where('user_id', Auth::user()->id)->where('order_id', $request->orderId)->where('payment_status', 'pending')->where('payment_for', 'initial_cost')->first();
            $orderPrimaryId = OrderList::where('order_id', $request->orderId)->value('id');
            $totalShippingCost = OrderItems::where('order_id', $orderPrimaryId)->sum('shipping_cost');
            $amountInCents = $totalShippingCost + $productPrice->amount + config('constant.importDuty');
            $paymentMethod = null;
            $cardIdd = $productPrice->card_id;
            if (!empty($cardIdd)) {
                $paymentfinalMethod = $cardIdd;
            } else {
                if ($stripeCustomerId) {
                    $customer = \Stripe\Customer::retrieve($stripeCustomerId);
                    $paymentMethod = $customer->invoice_settings->default_payment_method ?? null;

                    if ($paymentMethod) {
                        $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentMethod);
                        $paymentfinalMethod = $paymentMethod->id;
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'No default payment method found for the customer.',
                        ], 400);
                    }
                }
            }

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $amountInCents * 100,
                'currency' => $request->input('currency'),
                'payment_method' => $paymentfinalMethod,
                'confirmation_method' => 'manual',
                'confirm' => true,
                'customer' => $stripeCustomerId,
                'return_url' =>  url('/payment-cancelled'),
            ]);
            if ($paymentIntent->status === 'succeeded') {

                $name = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                $email = Auth::user()->email;
                $transactionDate = date('Y-m-d H:i:s', $paymentIntent->created);
                $paidAmount = $paymentIntent->amount / 100;

                $orderPayment = array(
                    'name' => $name,
                    'email' => $email,
                    'order_number' => $request->orderId,
                    'receipt_number' => $paymentIntent->id,
                    'amount' => $paidAmount,
                    'transaction_date' => $transactionDate,
                    'receipt_link' => '',
                );

                Notification::route('mail', $email)
                    ->notify(new BuyerPaymentReceipt($orderPayment));

                return redirect()->route('frontend.successForProductshippingCost', [
                    'payment_intent_id' => $paymentIntent->id,
                    'order_id' => $request->orderId
                ]);
            }

            if ($paymentIntent->status === 'requires_action') {
                return response()->json([
                    'success' => false,
                    'requires_action' => true,
                    'client_secret' => $paymentIntent->client_secret,
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'Payment failed.',
            ], 400);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Stripe Error: ' . $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function successForProductshippingCost(Request $request)
    {
        $paymentIntentId = $request->query('payment_intent_id');
        $orderId = $request->query('order_id');
        try {
            Stripe\Stripe::setApiKey($this->stripe);
            $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);
            if ($paymentIntent->status == 'succeeded') {
                $existingTransaction = TransactionHistory::where('payment_id', $paymentIntent->id)->first();
                if ($existingTransaction) {
                    return redirect()->route('frontend.basket.basketDetail', ['tab' => 'order-review']);
                }

                // Retrieve OrderList primary ID
                $orderList = OrderList::where('order_id', $orderId)->where('user_id', Auth::user()->id)->first();
                if (!$orderList) {
                    return response()->json(['success' => false, 'message' => 'Order not found'], 404);
                }

                $orderListId = $orderList->id; // Primary key of OrderList

                // Generate a unique order ID
                $amountPaid = $paymentIntent->amount_received / 100;
                $currency = $paymentIntent->currency;
                $paymentStatus = $paymentIntent->status;

                // Save transaction history
                TransactionHistory::where('user_id', Auth::user()->id)->where('order_id', $orderId)->where('payment_status', 'pending')->where('payment_for', 'initial_cost')->update([
                    'order_id' => $orderId,
                    'user_id' => Auth::user()->id,
                    'payment_id' => $paymentIntent->id,
                    'amount' => $amountPaid,
                    'currency' => $currency,
                    'payment_method' => 'card',
                    'payment_status' => $paymentStatus,
                    'payment_for' => 'total_cost',
                ]);

                $orderListData = OrderList::where('order_id', $orderId)->where('user_id', Auth::user()->id)->with('billingAddress')->first();
                if ($orderListData) {
                    $orderListData->order_status = 'In Shipment';
                    $orderListData->save();

                    $orderCount = OrderList::where('order_id', $orderId)->count();

                    $orderItemsData = OrderItems::where('order_id', $orderListData->id)->first();

                    $name = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                    $email = Auth::user()->email;

                    $supportLink = route('frontend.page.buyerContactUs');
                    $orderManagement = '<a href="' . route('frontend.buyer.orderManagement') . '">' . $orderListData->order_id . '</a>';
                    $amount = number_format($amountPaid, 2);

                    $orderConfirmSupplier = array(
                        'name' => $name,
                        'email' => $email,
                        'order_number' => $orderManagement,
                        'item_list' => $orderCount,
                        'total_amount' => $amount,
                        'estimated_delivery_date' => $orderItemsData->shipping_date,
                        'suport_link' => $supportLink,
                        'subject_order' => $orderListData->order_id
                    );

                    Notification::route('mail', $email)
                        ->notify(new OrderConfimationEmail($orderConfirmSupplier));
                }

                $billingAddress = [
                    'AddressType' => 'POBOX', // 'POBOX' or 'STREET' depending on the address type
                    'AddressLine1' => $orderListData->billingAddress->address_line_1,
                    'AddressLine2' => $orderListData->billingAddress->address_line_2,
                    'City' => $orderListData->billingAddress->city,
                    'Region' => 'Example State', // Replace with actual state/region
                    'PostalCode' => $orderListData->billingAddress->postal_code, // Replace with actual postal code
                    'Country' => $orderListData->billingAddress->country, // Replace with actual country name
                ];

                $getPrimryKey = $orderListData->id;
                $orderiteamData = OrderItems::where('order_id', $getPrimryKey)->with('products')->get();
                $totalShippingCost = OrderItems::where('order_id', $getPrimryKey)->sum('shipping_cost');
                foreach ($orderiteamData as $item) {
                    $lineItems[] = [
                        'Description' => $item->products->product_name,
                        'Quantity' => $item->quantity,
                        'UnitAmount' => $item->products->price,
                        'AccountCode' => '200',
                    ];
                }
                $lineItems[] = [
                    'Description' => 'Shipping Cost',
                    'UnitAmount' => $totalShippingCost,
                    'AccountCode' => '310',
                ];

                $ContactID = Auth::user()->xero_contact_id;
                $invoiceData = [
                    'Type' => 'ACCREC', // Ensure Type is valid
                    'Contact' => [
                        'ContactID' => $ContactID,
                        'Addresses' => [$billingAddress],
                    ],
                    'LineItems' => $lineItems,
                    'Date' => (new \DateTime())->format('Y-m-d'),
                    'DueDate' => (new \DateTime('+7 days'))->format('Y-m-d'),
                    'Reference' => 'INV-1234',
                    'Status' => 'AUTHORISED',
                ];

                $xeroResponse = $this->invoiceCreate->createInvoice($invoiceData);
                $invoiceDetails = $xeroResponse->getInvoices()[0];


                Invoices::create([
                    'buyer_id' => Auth::user()->id,
                    'order_id' => $orderId,
                    'invoice_no' => $invoiceDetails->getInvoiceNumber(),
                    'invoice_date' => date('Y-m-d'),
                    'total_price' => $amountPaid,
                    'status' => $invoiceDetails->getStatus(),

                ]);
                // **Reduce Product Quantity**
                $orderItems = OrderItems::where('order_id', $orderListId)->get(); // Fetch by order_list_id
                foreach ($orderItems as $orderItem) {
                    $product = Products::find($orderItem->product_id);
                    if ($product) {
                        $product->stock_quantity = max(0, $product->stock_quantity - $orderItem->quantity); // Ensure quantity doesn't go below 0
                        $product->save();
                    }
                }

                return response()->json([
                    'success' => true,
                    'redirect_url' => route('frontend.thankYouPageBuyer', ['order_id' => $orderId]),
                ]);
            } else {
                return redirect()->route('frontend.buyer.orderDetails', [
                    'id' => $orderId,
                ]);
            }
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'success' => true,
                'redirect_url' => route('frontend.thankYouPageBuyer', ['order_id' => $orderId]),
            ]);
        }
    }

    public function repeatOrder(Request $request)
    {
        $orderId = $request->order_id;

        // Fetch order items
        $orderItems = OrderItems::where('order_id', $orderId)->get();

        if ($orderItems->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No items found for this order.']);
        }



        foreach ($orderItems as $item) {
            // Check if the product is already in the basket
            $existingBasket = Basket::where('user_id', Auth::id())
                ->where('product_id', $item->product_id)
                ->where('product_mode', 'basket')
                ->first();

            if ($existingBasket) {
                // Update quantity
                $existingBasket->quantity += $item->quantity;

                // Update amount and trade amount correctly
                $existingBasket->amount +=  $item->price;
                $existingBasket->trade_amount +=  $item->trade_price;

                $existingBasket->save();
            } else {
                // Get default user address
                $userDefaultAddress = Address::where('user_id', Auth::id())->where('is_primary', 1)->first();

                // Add new product to basket
                Basket::create([
                    'user_id' => Auth::id(),
                    'product_id' => $item->product_id,
                    'supplier_id' => $item->supplier_id,
                    'address_id' => $userDefaultAddress->id ?? $item->address_id,
                    'quantity' => $item->quantity,
                    'amount' => $item->price,
                    'trade_amount' => $item->trade_price,
                ]);
            }
        }


        return response()->json([
            'success' => true,
            'message' => 'Order items added to the basket successfully!',
        ]);
    }

    public function failedForProduct()
    {
        return redirect()->route('frontend.basket.basketDetail', ['tab' => 'order-review']);
    }
}
