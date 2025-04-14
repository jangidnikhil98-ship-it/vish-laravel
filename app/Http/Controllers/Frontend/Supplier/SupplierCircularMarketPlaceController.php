<?php

namespace App\Http\Controllers\Frontend\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;

class SupplierCircularMarketPlaceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function circularMarketPlace()
    {
        $products = Products::where('user_id', Auth::user()->id)->with('productImage', 'favouriteProduct')->paginate(24);
        return view('frontend.supplier.circular_market_place', compact('products'));
    }

    public function circularMarketPlaceData(Request $request)
    {
        $query = Products::query();
        $query->where('user_id', Auth::user()->id);
        $query->with('productImage');
        $query->with('favouriteProduct');
        switch ($request->sortBy) {
            case 'materials-by-a-z':
                $query->orderBy('product_name', 'asc');
                break;
            case 'materials-by-z-a':
                $query->orderBy('product_name', 'desc');
                break;
            case 'price-lowest-to-highest':
                $query->orderBy('price', 'asc');
                break;

            case 'price-highest-to-lowest':
                $query->orderBy('price', 'desc');
                break;

            case 'most-popular':
                $query->orderBy('product_name', 'desc');
                break;
            case 'oldest-to-newest':
                $query->orderBy('created_at', 'asc');
                break;

            case 'newest-to-oldest':
                $query->orderBy('created_at', 'desc');
                break;

            default:
                break;
        }
        // Paginate the results
        // $products = $query->paginate(24);
        // return response()->json([
        //     'products' => $products->items(),
        //     'pagination' => [
        //         'current_page' => $products->currentPage(),
        //         'total_pages' => $products->lastPage(),
        //         'next_page_url' => $products->nextPageUrl(),
        //         'prev_page_url' => $products->previousPageUrl()
        //     ],
        // ]);
        $perPage = $request->has('perPage') ? (int) $request->perPage :24;

        $products = $query->paginate($perPage);

        return response()->json([
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'total_pages' => $products->lastPage(),
                'next_page_url' => $products->nextPageUrl(),
                'prev_page_url' => $products->previousPageUrl(),
                'total_items' => $products->total(),
                'per_page' => $perPage,
                'showing_items' => (($products->currentPage() - 1) * $perPage + 1) . ' – ' . min($products->total(), $products->currentPage() * $perPage) . ' of ' . $products->total() . ' items',
            ],
        ]);
    }

    public function productDetails(Request $request)
    {
        $productDetail = Products::with(['productImage', 'favouriteProduct'])->where('user_id', Auth::user()->id)->findOrFail($request['id']);
        $images = $productDetail->productImage;
        return view('frontend.supplier.product_details', compact('productDetail', 'images'));
    }
}
