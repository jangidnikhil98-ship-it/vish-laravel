<?php

namespace App\Http\Controllers\Frontend\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderList;
use App\Models\OrderItems;
use App\Models\TransactionHistory;
use App\Models\SupplierInvoice;
use App\Models\RequestToMarketPlace;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Notifications\OrderAccept;
use App\Notifications\ApprovalStatusUpdate;
use Illuminate\Support\Facades\Notification;




class SupplierOrderManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function orderManagement()
    {
        return view('frontend.supplier.order_management');
    }



    public function orderManagementData(Request $request)
    {
        $input = $request->all();
        $perPage = 20;
        $tbody = '';
        $orderItems = null;
        $supplierId = Auth::user()->id;

        // Calculate counts for all statuses
        $counts = [
            'Unconfirmed' => OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                $subquery->selectRaw('MIN(id)')
                    ->from('order_items')
                    ->where('supplier_id', $supplierId)
                    ->whereIn('order_id', function ($q) use ($supplierId) {
                        $q->select('order_id')
                            ->from('order_items')
                            ->where('supplier_id', $supplierId)
                            ->where('supplier_status', 'Unconfirmed');
                    })
                    ->groupBy('order_id');
            })->count(),

            'Confirmed' => OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                $subquery->selectRaw('MIN(id)')
                    ->from('order_items')
                    ->where('supplier_id', $supplierId)
                    ->whereIn('order_id', function ($q) use ($supplierId) {
                        $q->select('order_id')
                            ->from('order_items')
                            ->where('supplier_id', $supplierId)
                            ->where('supplier_status', 'Confirmed')
                            ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                $q2->select('order_id')
                                    ->from('order_items')
                                    ->where('supplier_id', $supplierId)
                                    ->where('supplier_status', 'Unconfirmed');
                            });
                    })
                    ->groupBy('order_id');
            })->count(),

            'InShipment' => OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                $subquery->selectRaw('MIN(id)')
                    ->from('order_items')
                    ->where('supplier_id', $supplierId)
                    ->whereIn('order_id', function ($q) use ($supplierId) {
                        $q->select('order_id')
                            ->from('order_items')
                            ->where('supplier_id', $supplierId)
                            ->where('supplier_status', 'In Shipment')
                            ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                $q2->select('order_id')
                                    ->from('order_items')
                                    ->where('supplier_id', $supplierId)
                                    ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed']);
                            });
                    })
                    ->groupBy('order_id');
            })->count(),

            'Delivered' => OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                $subquery->selectRaw('MIN(id)')
                    ->from('order_items')
                    ->where('supplier_id', $supplierId)
                    ->whereIn('order_id', function ($q) use ($supplierId) {
                        $q->select('order_id')
                            ->from('order_items')
                            ->where('supplier_id', $supplierId)
                            ->where('supplier_status', 'Delivered')
                            ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                $q2->select('order_id')
                                    ->from('order_items')
                                    ->where('supplier_id', $supplierId)
                                    ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment']);
                            });
                    })
                    ->groupBy('order_id');
            })->count(),

            'Rejected' => OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                $subquery->selectRaw('MIN(id)')
                    ->from('order_items')
                    ->where('supplier_id', $supplierId)
                    ->whereIn('order_id', function ($q) use ($supplierId) {
                        $q->select('order_id')
                            ->from('order_items')
                            ->where('supplier_id', $supplierId)
                            ->where('supplier_status', 'Declined')
                            ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                $q2->select('order_id')
                                    ->from('order_items')
                                    ->where('supplier_id', $supplierId)
                                    ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered']);
                            });
                    })
                    ->groupBy('order_id');
            })->count(),

            'Canceled' => OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                $subquery->selectRaw('MIN(id)')
                    ->from('order_items')
                    ->where('supplier_id', $supplierId)
                    ->whereIn('order_id', function ($q) use ($supplierId) {
                        $q->select('order_id')
                            ->from('order_items')
                            ->where('supplier_id', $supplierId)
                            ->where('supplier_status', 'Cancelled')
                            ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                $q2->select('order_id')
                                    ->from('order_items')
                                    ->where('supplier_id', $supplierId)
                                    ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered', 'Rejected']);
                            });
                    })
                    ->groupBy('order_id');
            })->count(),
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
                $query = OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                    $subquery->selectRaw('MIN(id)')
                        ->from('order_items')
                        ->where('supplier_id', $supplierId)
                        ->whereIn('order_id', function ($q) use ($supplierId) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->where('supplier_id', $supplierId)
                                ->where('supplier_status', 'Unconfirmed');
                        })
                        ->groupBy('order_id');
                })->with('order');
                break;

            case 'confirmed-orders':
                $tbody = '#confirmedOrdersListBody';
                $query = OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                    $subquery->selectRaw('MIN(id)')
                        ->from('order_items')
                        ->where('supplier_id', $supplierId)
                        ->whereIn('order_id', function ($q) use ($supplierId) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->where('supplier_id', $supplierId)
                                ->where('supplier_status', 'Confirmed')
                                ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                    $q2->select('order_id')
                                        ->from('order_items')
                                        ->where('supplier_id', $supplierId)
                                        ->where('supplier_status', 'Unconfirmed');
                                });
                        })
                        ->groupBy('order_id');
                })->with('order');
                break;

            case 'in-shipment':
                $tbody = '#inShipmentListBody';
                $query = OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                    $subquery->selectRaw('MIN(id)')
                        ->from('order_items')
                        ->where('supplier_id', $supplierId)
                        ->whereIn('order_id', function ($q) use ($supplierId) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->where('supplier_id', $supplierId)
                                ->where('supplier_status', 'In Shipment')
                                ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                    $q2->select('order_id')
                                        ->from('order_items')
                                        ->where('supplier_id', $supplierId)
                                        ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed']);
                                });
                        })
                        ->groupBy('order_id');
                })->with('order');
                break;

            case 'delivered':
                $tbody = '#deliveredListBody';
                $query = OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                    $subquery->selectRaw('MIN(id)')
                        ->from('order_items')
                        ->where('supplier_id', $supplierId)
                        ->whereIn('order_id', function ($q) use ($supplierId) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->where('supplier_id', $supplierId)
                                ->where('supplier_status', 'Delivered')
                                ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                    $q2->select('order_id')
                                        ->from('order_items')
                                        ->where('supplier_id', $supplierId)
                                        ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment']);
                                });
                        })
                        ->groupBy('order_id');
                })->with('order');
                break;

            case 'rejected':
                $tbody = '#rejectedListBody';
                $query = OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                    $subquery->selectRaw('MIN(id)')
                        ->from('order_items')
                        ->where('supplier_id', $supplierId)
                        ->whereIn('order_id', function ($q) use ($supplierId) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->where('supplier_id', $supplierId)
                                ->where('supplier_status', 'Declined')
                                ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                    $q2->select('order_id')
                                        ->from('order_items')
                                        ->where('supplier_id', $supplierId)
                                        ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered']);
                                });
                        })
                        ->groupBy('order_id');
                })->with('order');
                break;

            case 'canceled':
                $tbody = '#canceledListBody';
                $query = OrderItems::whereIn('id', function ($subquery) use ($supplierId) {
                    $subquery->selectRaw('MIN(id)')
                        ->from('order_items')
                        ->where('supplier_id', $supplierId)
                        ->whereIn('order_id', function ($q) use ($supplierId) {
                            $q->select('order_id')
                                ->from('order_items')
                                ->where('supplier_id', $supplierId)
                                ->where('supplier_status', 'Cancelled')
                                ->whereNotIn('order_id', function ($q2) use ($supplierId) {
                                    $q2->select('order_id')
                                        ->from('order_items')
                                        ->where('supplier_id', $supplierId)
                                        ->whereIn('supplier_status', ['Unconfirmed', 'Confirmed', 'In Shipment', 'Delivered', 'Rejected']);
                                });
                        })
                        ->groupBy('order_id');
                })->with('order');
                break;

            default:
                $query = OrderItems::where('supplier_id', $supplierId)->with('order');
                break;
        }

        // Apply the search if order_id is provided
        if ($searchOrderId) {
            $query->whereHas('order', function ($q) use ($searchOrderId) {
                $q->where('order_id', 'like', '%' . $searchOrderId . '%');
            });
        }

        // Apply date filters
        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        } elseif ($fromDate) {
            $query->where('created_at', '>=', $fromDate . ' 00:00:00');
        } elseif ($toDate) {
            $query->where('created_at', '<=', $toDate . ' 23:59:59');
        }

        // Order by latest orders first
        $query->orderBy('created_at', 'desc');

        // Paginate the results
        $orderItems = $query->paginate($perPage);

        // Prepare the JSON response
        return response()->json([
            'orders' => collect($orderItems->items())->map(function ($order) use ($supplierId) {
                // Calculate total trade price for the supplier in this order
                $individualTradePriceSupplier = OrderItems::where('order_id', $order->order_id)
                    ->where('supplier_id', $supplierId)
                    ->sum(DB::raw('trade_price'));

                return array_merge($order->toArray(), [
                    'order_shipping' => get_order_shipping($order->id), // Add shipping cost
                    'import_duty' => config('constant.importDuty'), // Add import duty
                    'individual_trade_price_supplier' => $individualTradePriceSupplier // Supplier-specific total trade price
                ]);
            }),
            'pagination' => [
                'current_page' => $orderItems->currentPage(),
                'total_pages' => $orderItems->lastPage(),
                'next_page_url' => $orderItems->nextPageUrl(),
                'prev_page_url' => $orderItems->previousPageUrl()
            ],
            'counts' => $counts,
            'tbody' => $tbody,
        ]);
    }


    // Function for Confirm a specific order item
    public function ConfirmOrder(Request $request)
    {
        $orderId = $request['id'];
        $supplierId = Auth::user()->id;

        // Get the primary order ID from OrderList
        $orderPrimaryId = OrderList::where('order_id', $orderId)->pluck('id')->first();

        // Get order item data grouped by address_id
        $orderItemData = OrderItems::where('supplier_id', $supplierId)
            ->where('order_id', $orderPrimaryId)
            ->with('products.productImage', 'address')
            ->get()
            ->groupBy('address_id');

        // Get order list data
        $orderListData = OrderList::where('order_id', $orderId)->first();

        // Calculate individual trade price for the supplier in this order
        $individualTradePriceSupplier = OrderItems::where('order_id', $orderPrimaryId)
            ->where('supplier_id', $supplierId)
            ->sum(DB::raw('COALESCE(trade_price, 0)'));

        return view('frontend.supplier.order_management_Confirm_Order', compact('orderItemData', 'orderListData', 'individualTradePriceSupplier'));
    }

    public function uploadInvoice(Request $request)
    {
        if ($request->hasFile('invoice')) {
            $invoice = $request->file('invoice');
            $invoiceName = 'invoice-' . time() . '.' . $invoice->getClientOriginalExtension();
            $invoicePath = 'public/invoices/' . $invoiceName;

            // Store the invoice in 'public/invoices' directory
            $invoice->storeAs('public/invoices', $invoiceName);

            $supplierId = auth()->id();
            $orderId = $request->original_order_id;

            // Check if invoice exists for the given order_id and supplier_id
            $existingInvoice = SupplierInvoice::where('order_id', $orderId)
                ->where('supplier_id', $supplierId)
                ->first();

            if ($existingInvoice) {
                // Delete the old invoice file if it exists
                if ($existingInvoice->invoice_url && file_exists(public_path($existingInvoice->invoice_url))) {
                    unlink(public_path($existingInvoice->invoice_url));
                }

                // Update existing invoice
                $existingInvoice->update(['invoice_url' => 'storage/invoices/' . $invoiceName]);

                return response()->json([
                    'success' => true,
                    'message' => 'Invoice updated successfully',
                    'path' => asset('storage/invoices/' . $invoiceName),
                ]);
            } else {
                // Create new invoice entry
                SupplierInvoice::create([
                    'supplier_id' => $supplierId,
                    'order_id' => $orderId,
                    'invoice_url' => 'storage/invoices/' . $invoiceName,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Invoice uploaded successfully',
                    'path' => asset('storage/invoices/' . $invoiceName),
                ]);
            }
        }

        return response()->json(['success' => false, 'message' => 'No invoice uploaded']);
    }

    // Function to Confirm all order items
    public function ConfirmOrderItem(Request $request)
    {
        $currentOrderId = $request->currentOrderId;
        $orderItemIds = is_array($request->orderItemId) ? $request->orderItemId : explode(',', $request->orderItemId);

        // Fetch all the order items based on the IDs
        $orderItems = OrderItems::whereIn('id', $orderItemIds)->get();

        // Check if any order items were found
        if ($orderItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No order items found for the given IDs.',
            ]);
        }

        // Update each order item status to 'Confirmed'
        foreach ($orderItems as $orderItem) {
            $orderItem->supplier_status = 'Confirmed';
            $orderItem->save();
        }

        // Now check if all items for this order are confirmed
        $totalItems = OrderItems::where('order_id', $currentOrderId)->count();
        $confirmedItems = OrderItems::where('order_id', $currentOrderId)
            ->where('supplier_status', 'Confirmed')
            ->count();

        if ($totalItems > 0 && $totalItems === $confirmedItems) {
            OrderList::where('id', $currentOrderId)->where('order_status', 'Unconfirmed')->update([
                'order_status' => 'Confirmed'
            ]);

            $orderListData = OrderList::where('id', $currentOrderId)->first();

            if ($orderListData) {
                $user = User::find($orderListData->user_id);

                if ($user) {
                    $userData['name'] = $user->first_name . ' ' . $user->last_name;
                    $userData['email'] = $user->email;

                    $productApprove = OrderItems::where('order_id', $currentOrderId)
                        ->with(['products', 'products.productImage'])
                        ->get();




                    if (!$productApprove->isEmpty()) {
                        $tcontent = '';
                        foreach ($productApprove as $pro) {
                            $colorStyle = $pro->supplier_status == 'Declined' ? 'color: red;' : '';

                            $image = $pro->products->productImage->isNotEmpty() ? $pro->products->productImage->first()->image_url : '';

                            if (!empty($image)) {
                                $imgUrl = asset('storage/productMediaLibrary/' . $image);
                            } else {
                                $imgUrl = asset('img/frontend/parod-1.png');
                            }
                            $tcontent .= '<tr>
                                <td style="padding: 8px; border: 1px solid #ddd;"><img src="' . $imgUrl . '" alt="Product" width="50"></td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->product_name . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->fabric_type . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->quantity . 'm</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->products->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd; ' . $colorStyle . '">' . $pro->supplier_status . '</td>
                            </tr>';

                            if ($pro->supplier_status == 'Declined') {
                                $tcontent .= '<tr>
                                    <td colspan="7" style="padding: 8px; border: 1px solid #ddd; color: red;"><strong>Rejection Reason:</strong> ' . $pro->decline_reason . '</td>
                                </tr>';
                            }
                        }

                        $this->orderStatusEmail($userData, $orderListData->order_id, $tcontent, false);
                    }
                }
            }



            return response()->json([
                'success' => true,
                'message' => 'All order items confirmed. Order status updated to Confirmed.',
            ]);
        }

        $orderListData = OrderList::where('id', $currentOrderId)->first();

        if ($orderListData) {
            $user = User::find($orderListData->user_id);

            if ($user) {
                $userData['name'] = $user->first_name . ' ' . $user->last_name;
                $userData['email'] = $user->email;

                $productApprove = OrderItems::where('order_id', $currentOrderId)
                    ->with(['products', 'products.productImage'])
                    ->get();




                if (!$productApprove->isEmpty()) {
                    $tcontent = '';
                    foreach ($productApprove as $pro) {
                        $colorStyle = $pro->supplier_status == 'Declined' ? 'color: red;' : '';

                        $image = $pro->products->productImage->isNotEmpty() ? $pro->products->productImage->first()->image_url : '';

                        if (!empty($image)) {
                            $imgUrl = asset('storage/productMediaLibrary/' . $image);
                        } else {
                            $imgUrl = asset('img/frontend/parod-1.png');
                        }
                        $tcontent .= '<tr>
                                <td style="padding: 8px; border: 1px solid #ddd;"><img src="' . $imgUrl . '" alt="Product" width="50"></td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->product_name . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->fabric_type . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->quantity . 'm</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->products->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd; ' . $colorStyle . '">' . $pro->supplier_status . '</td>
                            </tr>';

                        if ($pro->supplier_status == 'Declined') {
                            $tcontent .= '<tr>
                                    <td colspan="7" style="padding: 8px; border: 1px solid #ddd; color: red;"><strong>Rejection Reason:</strong> ' . $pro->decline_reason . '</td>
                                </tr>';
                        }
                    }

                    $this->orderStatusEmail($userData, $orderListData->order_id, $tcontent, false);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Selected order items confirmed, but the order is not fully confirmed yet.',
        ]);
    }


    // Function for Decline specific order item
    public function DeclineOrderItem(Request $request)
    {
        // Retrieve the order item by its ID
        $orderId = $request->current_order_id;
        $orderItem = OrderItems::find($request->order_item_id);

        // Check if the order item exists
        if ($orderItem) {
            // Update the fields
            $orderItem->supplier_status = 'Declined';
            $orderItem->decline_reason = $request->decline_reason;
            $orderItem->short_description = $request->short_description;

            // Save the updated order item
            $orderItem->save();

            // Check if all items in the order are declined
            $this->checkAndRejectOrder($orderId);
            $orderListData = OrderList::where('id', $orderId)->first();

            if ($orderListData) {
                $user = User::find($orderListData->user_id);

                if ($user) {
                    $userData['name'] = $user->first_name . ' ' . $user->last_name;
                    $userData['email'] = $user->email;

                    $productApprove = OrderItems::where('order_id', $orderId)
                        ->with(['products', 'products.productImage'])
                        ->get();

                    if (!$productApprove->isEmpty()) {
                        $tcontent = '';
                        foreach ($productApprove as $pro) {
                            $colorStyle = $pro->supplier_status == 'Declined' ? 'color: red;' : '';

                            $image = $pro->products->productImage->isNotEmpty() ? $pro->products->productImage->first()->image_url : '';

                            if (!empty($image)) {
                                $imgUrl = asset('storage/productMediaLibrary/' . $image);
                            } else {
                                $imgUrl = asset('img/frontend/parod-1.png');
                            }
                            $tcontent .= '<tr>
                                <td style="padding: 8px; border: 1px solid #ddd;"><img src="' . $imgUrl . '" alt="Product" width="50"></td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->product_name . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->fabric_type . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->quantity . 'm</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->products->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd; ' . $colorStyle . '">' . $pro->supplier_status . '</td>
                            </tr>';

                            if ($pro->supplier_status == 'Declined') {
                                $tcontent .= '<tr>
                                    <td colspan="7" style="padding: 8px; border: 1px solid #ddd; color: red;"><strong>Rejection Reason:</strong> ' . $pro->decline_reason . '</td>
                                </tr>';
                            }
                        }

                        $this->orderStatusEmail($userData, $orderListData->order_id, $tcontent, true);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Order item declined successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Order item not found.',
        ]);
    }

    // Function for Decline all order item
    public function DeclineOrder(Request $request)
    {
        $orderId = $request->current_order_id;

        $orderItemIds = is_array($request->order_item_id) ? $request->order_item_id : explode(',', $request->order_item_id);
        // Fetch all the order items based on the IDs
        $orderItems = OrderItems::whereIn('id', $orderItemIds)->get();

        // Check if any order items were found
        if ($orderItems->isNotEmpty()) {
            // Loop through each order item and update its status to 'Confirmed'
            foreach ($orderItems as $orderItem) {
                $orderItem->supplier_status = 'Declined';
                $orderItem->decline_reason = $request->decline_reason;
                $orderItem->short_description = $request->short_description;
                $orderItem->save();
            }

            // Check if all order items are declined, then reject the order
            $this->checkAndRejectOrder($orderId);

            $orderListData = OrderList::where('id', $orderId)->first();

            if ($orderListData) {
                $user = User::find($orderListData->user_id);

                if ($user) {
                    $userData['name'] = $user->first_name . ' ' . $user->last_name;
                    $userData['email'] = $user->email;

                    $productApprove = OrderItems::where('order_id', $orderId)
                        ->with(['products', 'products.productImage'])
                        ->get();

                    if (!$productApprove->isEmpty()) {
                        $tcontent = '';
                        foreach ($productApprove as $pro) {
                            $colorStyle = $pro->supplier_status == 'Declined' ? 'color: red;' : '';

                            $image = $pro->products->productImage->isNotEmpty() ? $pro->products->productImage->first()->image_url : '';

                            if (!empty($image)) {
                                $imgUrl = asset('storage/productMediaLibrary/' . $image);
                            } else {
                                $imgUrl = asset('img/frontend/parod-1.png');
                            }
                            $tcontent .= '<tr>
                                <td style="padding: 8px; border: 1px solid #ddd;"><img src="' . $imgUrl . '" alt="Product" width="50"></td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->product_name . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->products->fabric_type . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">' . $pro->quantity . 'm</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->products->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">£' . number_format($pro->price, 2) . '</td>
                                <td style="padding: 8px; border: 1px solid #ddd; ' . $colorStyle . '">' . $pro->supplier_status . '</td>
                            </tr>';

                            if ($pro->supplier_status == 'Declined') {
                                $tcontent .= '<tr>
                                    <td colspan="7" style="padding: 8px; border: 1px solid #ddd; color: red;"><strong>Rejection Reason:</strong> ' . $pro->decline_reason . '</td>
                                </tr>';
                            }
                        }

                        $this->orderStatusEmail($userData, $orderListData->order_id, $tcontent, true);
                    }
                }
            }


            return response()->json([
                'success' => true,
                'message' => 'Order item status updated to Declined for selected items.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Order items not found.',
        ]);
    }


    // Function to Check and Update Order Status
    private function checkAndRejectOrder($orderId)
    {
        // Count total items in order
        $totalItems = OrderItems::where('order_id', $orderId)->count();

        // Count declined items
        $declinedItems = OrderItems::where('order_id', $orderId)
            ->where('supplier_status', 'Declined')
            ->count();

        // If all items are declined, update the order status
        if ($totalItems > 0 && $totalItems === $declinedItems) {
            OrderList::where('id', $orderId)->update(['order_status' => 'Rejected']);
        }
    }



    public function shippingCost(Request $request)
    {
        $orderId = $request->id;
        $orderPrimaryId = OrderList::where('order_id', $orderId)->pluck('id')->first();
        $orderItemData = OrderItems::where('supplier_id', Auth::user()->id)
            ->where('order_id', $orderPrimaryId)
            ->with('products', 'address')
            ->get()
            ->groupBy('address_id');

        $orderListData = OrderList::where('id', $orderPrimaryId)->first();
        $totalShippingCost = OrderItems::where('order_id', $orderPrimaryId)->sum('shipping_cost');
        return view('frontend.supplier.order_management_Shipping_Cost', compact('orderItemData', 'orderListData', 'totalShippingCost'));
    }

    public function getShippingDetails(Request $request)
    {
        // Fetch shipping details grouped by address_id
        $shippingDetails = OrderItems::where('order_id', $request->order_id)
            ->where('supplier_id', Auth::user()->id)
            ->where('supplier_status', '!=', 'Declined')
            ->get()
            ->groupBy('address_id'); // Group by address_id in PHP instead of using Eloquent's `groupBy()`

        // Get total shipping cost
        $totalShipping = get_order_shipping($request->order_id);

        // Check if shipping details exist
        if ($shippingDetails->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No shipping details found.',
            ], 404);
        }

        // Format shipping details grouped by address_id
        $groupedCourierData = [];

        foreach ($shippingDetails as $addressId => $items) {
            // Get unique courier details for each address_id
            $uniqueCouriers = collect($items)->unique(function ($item) {
                return $item->tracking_detail . '-' . $item->tracking_number . '-' . $item->shipping_date;
            });

            $couriers = $uniqueCouriers->map(function ($item) {
                return [
                    'courier_name' => $item->tracking_detail ?? 'N/A',
                    'tracking_number' => $item->tracking_number ?? 'N/A',
                    'estimated_delivery' => $item->shipping_date ?? 'N/A',
                ];
            });

            $groupedCourierData[] = [
                'address_id' => $addressId,
                'couriers' => $couriers->values(), // Ensure it's indexed properly
            ];
        }

        // Return response as JSON
        return response()->json([
            'status' => 'success',
            'shipping_details' => $groupedCourierData,
            'total_shipping_cost' => $totalShipping
        ]);
    }



    public function saveShippingDetails(Request $request)
    {
        $validated = $request->validate([
            'tracking_details' => 'required|string|max:255',
            'tracking_number' => 'required|string|max:255',
            'delivery_date' => 'required|date',
            'shipping_cost' => 'required|numeric|min:0',
        ]);

        $currentOrderId = $request->current_order_id;


        $orderItemData = OrderItems::where('address_id', $request->address_id)
            ->where('supplier_status', 'Confirmed')
            ->whereIn('id', $request->item_ids)
            ->get();

        $itemCount = $orderItemData->count();
        if ($orderItemData->isEmpty()) {
            return response()->json(['message' => 'No matching order items found.'], 404);
        }
        foreach ($orderItemData as $orderItem) {
            $orderList = OrderItems::where('id', $orderItem->id)->first();

            if ($orderList) {
                $orderList->update([
                    'tracking_detail' => $request->tracking_details,
                    'tracking_number' => $request->tracking_number,
                    'shipping_date' => $request->delivery_date,
                    'delivery_status' => 'In Shipment',
                    'supplier_status' => 'In Shipment',
                    'shipping_cost' => $request->shipping_cost / $itemCount,
                ]);
            }
        }


        // Check if all order items have a shipping cost and shipping date
        $totalItems = OrderItems::where('order_id', $currentOrderId)->count();
        $shippedItems = OrderItems::where('order_id', $currentOrderId)
            ->whereNotNull('shipping_cost')
            ->whereNotNull('shipping_date')
            ->count();

        if ($totalItems > 0 && $totalItems === $shippedItems) {
            // Update the order status to "In Shipment"
            OrderList::where('id', $currentOrderId)->where('order_status', 'Confirmed')->update([
                'order_status' => 'In Shipment'
            ]);
        }

        $totalShippingCost = OrderItems::where('order_id', $request->order_id)->sum('shipping_cost');

        $orderData = OrderList::where('id', $currentOrderId)->first();

        if ($orderData) {
            $user = User::find($orderData->user_id);
            if ($user) {
                $name = $user->first_name . ' ' . $user->last_name;
                $email = $user->email;

                $orderAccept = [
                    'name' => $name,
                    'email' => $email,
                    'order_number' => $orderData->order_id,
                    'shipping_cost' => $totalShippingCost,
                    'amount' => $orderData->price,
                    'total_amount' => $totalShippingCost + $orderData->price,
                ];

                Notification::route('mail', $email)
                    ->notify(new OrderAccept($orderAccept));
            }
        }

        return response()->json([
            'message' => 'Shipping details saved successfully!',
            'total_shipping_cost' => number_format($totalShippingCost, 2), // formatted to 2 decimal places
        ], 200);
    }



    public function orderDetails(Request $request)
    {
        $orderId = $request->id;
        $orderListData = OrderList::where('order_id', $orderId)->first();
        $orderItemData = OrderItems::where('supplier_id', Auth::user()->id)
            ->where('order_id', $orderListData->id)
            ->with('products', 'address')
            ->get()
            ->groupBy('address_id');
        $billingInfo = OrderList::where('order_id', $orderId)->with('billingAddress')->first();
        $totalShippingCost = OrderItems::where('order_id', $orderListData->id)->where('supplier_id', Auth::user()->id)->sum('shipping_cost');

        $secretKey = env('STRIPE_SECRET_KEY');
        \Stripe\Stripe::setApiKey($secretKey);
        $cardDetails = TransactionHistory::where('order_id', $orderId)->first();
        $cardIdd = $cardDetails->card_id;
        $secretKey = env('STRIPE_SECRET_KEY');
        \Stripe\Stripe::setApiKey($secretKey);
        $paymentMethod = \Stripe\PaymentMethod::retrieve($cardIdd);
        if ($paymentMethod->type === 'card') {
            $cardDetails = $paymentMethod->card;
        } else {
            $cardDetails = null;
        }
        // $cardDetails = null;
        return view('frontend.supplier.order_management_Order_Details', compact('orderItemData', 'billingInfo', 'orderId', 'orderListData', 'totalShippingCost', 'cardDetails'));
    }

    public function orderStatusEmail($userData, $order_id, $tcontet, $rstatus)
    {

        $supportLink = route('frontend.page.buyerContactUs');
        $name = $userData['name'];
        $email = $userData['email'];

        if ($rstatus) {
            $rejectMassage = "Meanwhile,  We are sorry to admit that some items in your order are getting rejected due to the above reasons. If you would like to cancel the entire order anyway, you may proceed to do so  in the order detail page. Otherwise, the supplier will ship the rest fulfilled items to your shipping address inputted earlie.";
        } else {
            $rejectMassage = '';
        }

        $orderAccept = [
            'name' => $name,
            'order_number' => $order_id,
            'support_link' => $supportLink,
            'tbody_content' => $tcontet,
            'reject_message' => $rejectMassage,
        ];

        Notification::route('mail', $email)
            ->notify(new ApprovalStatusUpdate($orderAccept));
    }
}
