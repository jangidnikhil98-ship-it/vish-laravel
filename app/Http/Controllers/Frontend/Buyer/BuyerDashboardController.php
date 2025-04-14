<?php

namespace App\Http\Controllers\Frontend\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SearchHistory;
use App\Models\Inspirations;
use App\Models\News;
use App\Models\OrderList;
use App\Models\RequestToMarketPlace;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;

class BuyerDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Method dashboard
     * @param Request null
     * Desc - view the dashboard page
     *  return view
     */
    public function dashboard()
    {
        $searchHistory = SearchHistory::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->limit(20)->get();
        $inspirations = Inspirations::where('is_active', 1)->orderBy('created_at', 'desc')->limit(1)->get();;
        $newsData = News::where('is_active', 1)->latest()->take(3)->get();
        $resentOrderData = OrderList::where('user_id', Auth::user()->id)
            ->with('orderItems.products.ProductImage', 'orderItems.favouriteProduct')
            ->latest()
            ->take(6)
            ->get();

        $requestProduct = RequestToMarketPlace::where('user_id', Auth::user()->id)
            ->latest()
            ->take(6)
            ->get();
        return view('frontend.buyer.dashboard', compact('searchHistory', 'inspirations', 'newsData', 'resentOrderData', 'requestProduct'));
    }

    public function buyerProductDetails(Request $request)
    {
        $productDetail = Products::with(['productImage', 'favouriteProduct'])->findOrFail($request['id']);
        $images = $productDetail->productImage; // Assuming productImage returns a collection of images

        $similarProducts = Products::with(['productImage', 'favouriteProduct'])
                                ->where('material_type', $productDetail->material_type)
                                ->where('id', '!=', $productDetail->id)
                                ->take(5)
                                ->get();
        $inspiration = Inspirations::orderBy('created_at', 'desc')->first();

        return view('frontend.buyer.product_details', compact('productDetail', 'images','similarProducts','inspiration'));
    }

}
