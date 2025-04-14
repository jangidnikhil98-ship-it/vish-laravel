<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        if (Auth::check() && (Auth::user()->role === 'both' || Auth::user()->role === 'supplier')) {
            return redirect()->route('frontend.supplier.home');
        } elseif (Auth::check() && Auth::user()->role === 'buyer') {
            return redirect()->route('frontend.buyer.home');
        } else {
            $input = $request->all();
            $products = Products::with('productImage')->paginate(24);
            return view('index', compact('products'));
        }
    }

    // public function indexData(Request $request)
    // {
    //     $query = Products::query();
    //     $query->with('productImage');
    //     switch ($request->sortBy) {
    //         case 'materials-by-a-z':
    //             $query->orderBy('product_name', 'asc');
    //             break;
    //         case 'materials-by-z-a':
    //             $query->orderBy('product_name', 'desc');
    //             break;

    //         case 'price-lowest-to-highest':
    //             $query->orderBy('price', 'asc');
    //             break;

    //         case 'price-highest-to-lowest':
    //             $query->orderBy('price', 'desc');
    //             break;

    //         case 'most-popular':
    //             $query->orderBy('product_name', 'desc');
    //             break;
    //         case 'oldest-to-newest':
    //             $query->orderBy('created_at', 'asc');
    //             break;
    //         case 'newest-to-oldest':
    //             $query->orderBy('created_at', 'desc');
    //             break;

    //         default:
    //             break;
    //     }

    //     if ($request->has('searchTerm') && !empty($request->searchTerm)) {
    //         $searchTerm = $request->searchTerm;
    //         $query->where(function ($q) use ($searchTerm) {
    //             $q->where('product_name', 'like', '%' . $searchTerm . '%');
    //         });
    //     }

    //     $products = $query->paginate(24);


    //     return response()->json([
    //         'products' => $products->items(),
    //         'pagination' => [
    //             'current_page' => $products->currentPage(),
    //             'total_pages' => $products->lastPage(),
    //             'next_page_url' => $products->nextPageUrl(),
    //             'prev_page_url' => $products->previousPageUrl()
    //         ],
    //     ]);
    // }

    // public function indexData(Request $request)
    // {
    //     $query = Products::query();
    //     $query->with('productImage');

    //     // Sorting conditions
    //     switch ($request->sortBy) {
    //         case 'materials-by-a-z':
    //             $query->orderBy('product_name', 'asc');
    //             break;
    //         case 'materials-by-z-a':
    //             $query->orderBy('product_name', 'desc');
    //             break;
    //         case 'price-lowest-to-highest':
    //             $query->orderBy('price', 'asc');
    //             break;
    //         case 'price-highest-to-lowest':
    //             $query->orderBy('price', 'desc');
    //             break;
    //         case 'most-popular':
    //             $query->orderBy('product_name', 'desc');
    //             break;
    //         case 'oldest-to-newest':
    //             $query->orderBy('created_at', 'asc');
    //             break;
    //         case 'newest-to-oldest':
    //             $query->orderBy('created_at', 'desc');
    //             break;
    //         default:
    //             break;
    //     }

    //     // Search condition
    //     if ($request->has('searchTerm') && !empty($request->searchTerm)) {
    //         $searchTerm = $request->searchTerm;
    //         $query->where('product_name', 'like', '%' . $searchTerm . '%');
    //     }

    //     // Get the number of products per page from request (default to 24)
    //     $perPage = $request->input('perPage', 24);
    //     $perPage = in_array($perPage, [10, 20, 30, 50, 100]) ? $perPage : 24; // Allow only specific values

    //     // Paginate with dynamic perPage
    //     $products = $query->paginate($perPage);

    //     return response()->json([
    //         'products' => $products->items(),
    //         'pagination' => [
    //             'current_page' => $products->currentPage(),
    //             'total_pages' => $products->lastPage(),
    //             'next_page_url' => $products->nextPageUrl(),
    //             'prev_page_url' => $products->previousPageUrl(),
    //             'total_items' => $products->total(),
    //             'per_page' => $perPage,
    //             'showing_items' => (($products->currentPage() - 1) * $perPage + 1) . '–' . min($products->total(), $products->currentPage() * $perPage) . ' of ' . $products->total() . ' items',
    //         ],
    //     ]);
    // }

    public function indexData(Request $request)
    {
        $query = Products::query()->with('productImage');

        // Sorting logic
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

        // Search filter
        if ($request->has('searchTerm') && !empty($request->searchTerm)) {
            $searchTerm = $request->searchTerm;
            $query->where('product_name', 'like', '%' . $searchTerm . '%');
        }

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


    public function home()
    {
        return view('index');
    }
    public function circularMarketplace()
    {
        return view('circular_market_place.blade');
    }
}
