<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HomeController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | SUPER FAST HOMEPAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $html = Cache::remember('homepage_html', 3600, function () {

            // ONE MASTER QUERY
            $products = Products::select(
                    'id',
                    'product_name',
                    'product_name_slug',
                    'product_type',
                    'product_for'
                )
                ->with([
                    'mainImage:id,product_id,image_url',
                    'defaultSize:id,product_id,price,final_price'
                ])
                ->where('status','active')
                ->latest()
                ->take(120) // enough for homepage sections
                ->get();


            /*
            |--------------------------------------------------------------------------
            | Slice Collections (NO DB HIT)
            |--------------------------------------------------------------------------
            */

            $bestsellers = $products
                ->whereIn('product_for', ['round','square'])
                ->take(12)
                ->values();

            $sections = [

                'birthdayProducts' => $products
                    ->where('product_type','Birthday')
                    ->take(8)
                    ->values(),

                'weddingProducts' => $products
                    ->where('product_type','Wedding')
                    ->take(8)
                    ->values(),

                'fathersDayProducts' => $products
                    ->where('product_type','FathersDay')
                    ->take(8)
                    ->values(),

                'mothersDayProducts' => $products
                    ->where('product_type','MothersDay')
                    ->take(8)
                    ->values(),

                'teachersDayProducts' => $products
                    ->where('product_type','TeachersDay')
                    ->take(8)
                    ->values(),

                'trendingProducts' => $products
                    ->where('product_type','Trending')
                    ->take(8)
                    ->values(),

                'framesProducts' => $products
                    ->where('product_type','Frame')
                    ->take(8)
                    ->values(),

                'slicesProducts' => $products
                    ->where('product_type','Slice')
                    ->take(8)
                    ->values(),

                'latestProducts' => $products
                    ->take(8)
                    ->values(),
            ];

            $data = array_merge(
                $sections,
                ['bestsellers' => $bestsellers]
            );

            // CACHE FINAL HTML (VERY FAST)
            return view('index', $data)->render();
        });

        return response($html);
    }



    /*
    |--------------------------------------------------------------------------
    | ULTRA FAST SEARCH (Optimized)
    |--------------------------------------------------------------------------
    */

    public function search(Request $request)
    {
        $searchTerm = trim($request->input('search'));

        if (!$searchTerm) {
            return response()->json([
                'success' => false,
                'message' => 'Search term is required'
            ], 400);
        }

        $products = Products::select(
                'id',
                'product_name',
                'product_name_slug',
                'description',
                'product_type'
            )
            ->with([
                'mainImage:id,product_id,image_url',
                'defaultSize:id,product_id,price,final_price'
            ])
            ->where('status','active')
            ->where(function ($query) use ($searchTerm) {

                // indexed search fields
                $query->where('product_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('product_type', 'LIKE', "%{$searchTerm}%");
            })
            ->latest()
            ->limit(10)
            ->get();


        $results = $products->map(function ($product) {

            return [
                'title' => $product->product_name,

                'url' => route(
                    'frontend.page.productDetails',
                    $product->product_name_slug
                ),

                'image' => $product->mainImage
                    ? asset('storage/'.$product->mainImage->image_url)
                    : asset('img/no-image.png'),

                'price' => $product->defaultSize?->final_price
                    ? number_format($product->defaultSize->final_price,2)
                    : null,

                'price_withoutdiscount' => $product->defaultSize?->price
                    ? number_format($product->defaultSize->price,2)
                    : null,

                'type' => $product->product_type,

                'desc' => Str::limit(
                    strip_tags($product->description),
                    60
                ),
            ];
        });

        return response()->json([
            'success' => true,
            'results' => $results
        ]);
    }
}
