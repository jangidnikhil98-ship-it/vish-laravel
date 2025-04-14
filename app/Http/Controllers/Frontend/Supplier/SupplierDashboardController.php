<?php

namespace App\Http\Controllers\Frontend\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inspirations;
use App\Models\News;
use App\Models\OrderList;
use App\Models\OrderItems;
use App\Models\RequestToMarketPlace;
use Illuminate\Support\Facades\Auth;

class SupplierDashboardController extends Controller
{
    public function dashboard()
    {
        $inspirations = Inspirations::where('is_active', 1)->orderBy('created_at', 'desc')->limit(1)->get();
        $newsData = News::where('is_active', 1)->orderBy('created_at', 'desc')->limit(3)->get();

        $requestToMarketPlace = RequestToMarketPlace::whereIn('status', ['Pending', 'Approved', 'Active', 'InShippement', 'Shipped'])
                    ->when(auth()->check(), function ($query) {
                        $query->where(function ($q) {
                            $q->where('status', '!=', 'Approved')
                            ->orWhere('user_id', auth()->id());
                        });
                    })->take(5)->get();

        return view('frontend.supplier.dashboard', compact('inspirations', 'newsData','requestToMarketPlace'));
    }

    public function supplierOrders(Request $request)
    {
        $input = $request->all();
        $perPage = 20;
        $tbody = '';
        $orderItems = null;
        $supplierId = Auth::user()->id;

        $status = $input['tabId'] ?? null;

        $orderIds = OrderItems::where('supplier_id', $supplierId)
            ->pluck('order_id')
            ->toArray();

        // Get the counts from the OrderList model using the collected order IDs
        $counts = [
            'Unconfirmed' => OrderList::whereIn('id', $orderIds)->where('order_status', 'Unconfirmed')->count(),
            'Confirmed' => OrderList::whereIn('id', $orderIds)->where('order_status', 'Confirmed')->count(),
            'InShipment' => OrderList::whereIn('id', $orderIds)->where('order_status', 'In Shipment')->count(),
            'Delivered' => OrderList::whereIn('id', $orderIds)->where('order_status', 'Delivered')->count(),
            'Rejected' => OrderList::whereIn('id', $orderIds)->where('order_status', 'Rejected')->count(),
            'Canceled' => OrderList::whereIn('id', $orderIds)->where('order_status', 'Canceled')->count(),
        ];

        //$exietOrderData = OrderItems::where('supplier_id', $supplierId)->get();

        $query = OrderItems::where('supplier_id', $supplierId)
            ->with(['products', 'products.productImage', 'order']);

        if ($status != 'allTab') {
            if ($status == 'InShipment') {
                $status = 'In Shipment';
            }

            $query->whereHas('order', function ($q) use ($status) {
                $q->where('order_status', $status);
            });
        }

        $orderItems = $query->orderBy('created_at', 'desc')->paginate($perPage);

        switch ($input['tabId']) {
            case 'Unconfirmed':
                $tbody = '#unconfirmedTabListBody';
                break;
            case 'Confirmed':
                $tbody = '#confirmedTabListBody';
                break;
            case 'InShipment':
                $tbody = '#inShipmentTabListBody';
                break;
            case 'Delivered':
                $tbody = '#deliveredTabListBody';
                break;
            case 'Rejected':
                $tbody = '#rejectedTabListBody';
                break;
            case 'Canceled':
                $tbody = '#canceledTabListBody';
                break;
            default:
                $tbody = '#allTabListBody';
                break;
        }

        // Prepare the JSON response
        return response()->json([
            'orders' => collect($orderItems->items())->map(function ($order) {
                return array_merge($order->toArray(), [
                    'order_shipping' => get_order_shipping($order->id),
                    'import_duty' => config('constant.importDuty'),
                ]);
            }),
            'pagination' => [
                'current_page' => $orderItems->currentPage(),
                'total_pages' => $orderItems->lastPage(),
                'next_page_url' => $orderItems->nextPageUrl(),
                'prev_page_url' => $orderItems->previousPageUrl(),
            ],
            'counts' => $counts,
            'tbody' => $tbody,
            'ordersIDs'=>$orderIds
        ]);
    }


    public function supplierProductDetails()
    {
        return view('frontend.supplier.product_details');
    }
}
