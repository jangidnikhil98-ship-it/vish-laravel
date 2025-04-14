<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderList;
use App\Repositories\Backend\OrdersRepository;

class OrdersController extends Controller
{

    public function __construct(OrdersRepository $ordersRepository)
    {
        $this->ordersRepository = $ordersRepository;
    }


    /**
     * Method index
     * @param Request null
     * Desc - Get all Order list
     *  return view
     */
    public function index()
    {
       return view('backend.orders.index')
       ->withordersList($this->ordersRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    /**
     * Method view
     * @param Request id
     * Desc - Get details of single Order
     *  return view
     */
    public function view($id)
    {

        $order = OrderList::with(['orderItemsAdmin', 'billingAddress', 'user'])->find($id);

        if (!$order) {
            return redirect()->route('admin.orders.index')->with('error', 'Orders not found.');
        }
        // $product->productImage->map(function ($image) {
        //     $image->url = asset('storage/' . $image->image_url);
        //     return $image;
        // });
        return view('backend.orders.view', compact('order'));

    }

    public function changeStatus(Request $request){
        $order = OrderList::find($request->id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.']);
        }

        $order->order_status = $request->status;
        $order->save();

        return response()->json(['success' => true, 'message' => 'Order status updated successfully.']);
    }

    public function deleteProduct($id)
    {
        $order = OrderList::find($id);

        if (!$order) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $order->delete();
        return redirect()->back()->with('success', 'Order deleted successfully.');
    }
}
