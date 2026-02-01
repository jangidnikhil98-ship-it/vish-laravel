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
        // Get all products with images
        $allProducts = Products::with('productImage')->where('status', 'active')
            ->orderBy('created_at', 'desc')->with('sizes')
            ->get();

        // 6 Birthday + 6 Anniversary
        // 6 Round first
        $roundProducts = $allProducts
            ->where('product_for', 'round')
            ->take(6);

        // then 6 Square
        $squareProducts = $allProducts
            ->where('product_for', 'square')
            ->take(6);
        // $ourCategory = $allProducts

        // ✅ ROUND will appear first in Blade
        $bestsellers = $roundProducts->merge($squareProducts);


        // Product sections
        $productTypes = [
            'birthdayProducts'     => 'Birthday',
            'weddingProducts'      => 'Wedding',
            'fathersDayProducts'   => 'FathersDay',
            'mothersDayProducts'   => 'MothersDay',
            'teachersDayProducts'  => 'TeachersDay',
            'trendingProducts'     => 'Trending',
            'framesProducts'       => 'Frame',
            'slicesProducts'       => 'Slice',
            'latestProducts'       => 'Latest',
        ];

        $filteredProducts = [];
        foreach ($productTypes as $key => $type) {
            $filteredProducts[$key] = $allProducts
                ->where('product_type', $type)
                ->take(8);
        }

        // ✅ Pass data correctly
        return view('index', array_merge(
            $filteredProducts,
            [
                'bestsellers' => $bestsellers
            ]
        ));
    }



    public function search(Request $request)
    {
        try {
            $searchTerm = $request->input('search');

            if (empty($searchTerm)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search term is required'
                ], 400);
            }

            $results = Products::with(['productImage', 'sizes'])
                ->where(function ($query) use ($searchTerm) {
                    $query->where('product_name', 'like', "%{$searchTerm}%")
                        ->orWhere('description', 'like', "%{$searchTerm}%")
                        ->orWhere('product_type', 'like', "%{$searchTerm}%");
                })
                ->where('status', 'active') // Only search active products
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($product) {
                    $image = optional($product->productImage->first())->image_url;
                    $defaultSize = $product->sizes
                        ->where('is_default', 1)->first()
                        ?? $product->sizes->first();

                    return [
                        'title' => $product->product_name,
                        'url'   => route('frontend.page.productDetails', $product->product_name_slug),
                        'image' => $image ? asset('storage/' . $image) : asset('img/no-image.png'),
                        'price' => $defaultSize
                            ? number_format($defaultSize->final_price, 2)
                            : null,
                        'price_withoutdiscount' => $defaultSize
                            ? number_format($defaultSize->price, 2)
                            : null,
                        'type'  => $product->product_type,
                        'desc'  => \Illuminate\Support\Str::limit(strip_tags($product->description), 60)
                    ];
                });


            return response()->json([
                'success' => true,
                'results' => $results
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error performing search',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
