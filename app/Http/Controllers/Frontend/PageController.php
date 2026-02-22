<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blogs;
use App\Models\Products;
use App\Models\Enquiry;
use App\Models\Ratting;
use App\Models\Orders;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function privacyPolicy(Request $request)
    {
        return view('frontend.pages.privacy_policy');
    }
    public function returnsPolicy()
    {
        return view('frontend.pages.returns_policy');
    }
    public function termsAndService()
    {
        return view('frontend.pages.terms_and_service');
    }

    public function shippingPolicy()
    {
        return view('frontend.pages.shipping_policy');
    }

    public function aboutUs(Request $request)
    {
        return view('frontend.pages.about_us');
    }

    public function blogsPage()
    {
        $blogs = Blogs::where('is_active', 1)->orderBy('id', 'DESC')->paginate(10);
        return view('frontend.pages.blogs', compact('blogs'));
    }
    public function innerBlog(Request $request, $slug)
    {
        $innerblog = Blogs::where('slug', $slug)->first();
        return view('frontend.pages.blogs_inner_page', compact('innerblog'));
    }

    public function contactUs(Request $request)
    {
        return view('frontend.pages.contact_us');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();

        $orders = Orders::with(['items', 'shipping'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('frontend.pages.dashboard',compact('user', 'orders'));
    }
    public function circulerFreemium(Request $request)
    {
        return view('frontend.pages.cricular_starter');
    }
    public function productDetails(Request $request, $slug)
    {
        $cacheKey = "product_page_" . $slug;

        $data = Cache::rememberForever($cacheKey, function () use ($slug) {

            /*
        |--------------------------------------------------------------------------
        | GET PRODUCT (Indexed Lookup)
        |--------------------------------------------------------------------------
        */

            $product = Products::select(
                'id',
                'product_name',
                'product_name_slug',
                'description',
                'product_type'
            )
                ->with([
                    'mainImage:id,product_id,image_url',
                    'productImage:id,product_id,image_url',
                    'defaultSize:id,product_id,price,final_price,discount',
                    'sizes:id,product_id,label,price,discount,is_default',
                    'productRatting:id,product_id,first_name,last_name,rating,comment'
                ])
                ->where('product_name_slug', $slug) // MUST BE INDEXED
                ->where('status', 'active')
                ->firstOrFail();


            /*
        |--------------------------------------------------------------------------
        | MAX ID (CACHED FOREVER)
        |--------------------------------------------------------------------------
        */

            $maxId = Cache::rememberForever('products_max_id', function () {
                return Products::max('id');
            });

            $rand = rand(1, $maxId);


            /*
        |--------------------------------------------------------------------------
        | ULTRA FAST RELATED PRODUCTS
        | Avoid inRandomOrder() -> table scan
        |--------------------------------------------------------------------------
        */

            $relatedProducts = Products::select(
                'id',
                'product_name',
                'product_name_slug'
            )
                ->with(['mainImage:id,product_id,image_url', 'defaultSize:id,product_id,final_price,price'])
                ->where('status', 'active')
                ->where('id', '!=', $product->id)
                ->where('id', '>=', $rand)
                ->limit(4)
                ->get();


            // ✅ Guarantee 4 products (VERY IMPORTANT)
            if ($relatedProducts->count() < 4) {

                $remaining = 4 - $relatedProducts->count();

                $extra = Products::select(
                    'id',
                    'product_name',
                    'product_name_slug'
                )
                    ->with(['mainImage:id,product_id,image_url', 'defaultSize:id,product_id,final_price,price'])
                    ->where('status', 'active')
                    ->where('id', '!=', $product->id)
                    ->where('id', '<', $rand)
                    ->limit($remaining)
                    ->get();

                $relatedProducts = $relatedProducts->merge($extra);
            }


            /*
        |--------------------------------------------------------------------------
        | REVIEWS (ZERO EXTRA QUERY)
        |--------------------------------------------------------------------------
        */

            $reviews = $product->productRatting;

            if ($reviews->isEmpty()) {

                $reviews = Cache::rememberForever('global_reviews', function () {

                    return Ratting::select(
                        'first_name',
                        'last_name',
                        'rating',
                        'comment'
                    )
                        ->whereNull('product_id')
                        ->limit(6)
                        ->get();
                });
            }


            return [
                'productDtails'   => $product,
                'relatedProducts' => $relatedProducts,
                'reviews'         => $reviews,
                'reviewCount'     => $reviews->count(),
                'avgRating'       => round($reviews->avg('rating'), 1)
            ];
        });

        return view('frontend.pages.product_details', $data);
    }


    public function products(Request $request)
    {
        $baseQuery = Products::select(
            'id',
            'product_name',
            'product_name_slug'
        )
            ->with([
                'mainImage:id,product_id,image_url',
                'defaultSize:id,product_id,price,final_price'
            ])
            ->where('status', 'active');

        $query = clone $baseQuery; // clone original query

        if ($request->has('type')) {

            $type = $request->type;

            if (in_array($type, [
                'birthday',
                'wedding-anniversary',
                'mothers-day',
                'fathers-day',
                'teachers-day'
            ])) {

                $query->where('product_name', 'LIKE', '%' . str_replace('-', ' ', $type) . '%');
            }
            if ($type == 'natural-wooden-slice') {
                $query->where('product_for', 'round');
            }
            if ($type == 'rectangle-wooden-frame') {
                $query->where('product_for', 'square');
            }
            if (!$query->exists()) {
                $query = clone $baseQuery;
            }
        }

        $allProducts = $query
            ->latest('id')
            ->paginate(16);

        return view('frontend.pages.all_products', compact('allProducts'));
    }



    public function contactusSubmit(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'phone'     => 'required|digits:10',
            'message'   => 'required|string',
        ]);

        Enquiry::create([
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'message'   => $request->message,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Thank you! Your enquiry has been submitted successfully.'
        ]);
    }


    public function ajaxSearch(Request $request)
    {
        $search = $request->search;

        $allProducts = Products::query()
            ->when($search, function ($q) use ($search) {
                $q->where('product_name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            })
            ->with(['mainImage', 'defaultSize'])
            ->latest()
            ->take(20)
            ->get();

        $html = '';

        if ($allProducts->isNotEmpty()) {

            foreach ($allProducts as $product) {

                $image = $product->mainImage?->image_url
                    ? asset('storage/' . $product->mainImage->image_url)
                    : asset('img/no-image.png');

                $url = route('frontend.page.productDetails', $product->product_name_slug);

                $html .= '
            <div class="col-6 col-sm-4 col-md-3 col-lg-3">
                <div class="category-item-annivesary">
                    <a href="' . $url . '">
                        <div class="birthday-item">
                            <img src="' . $image . '" class="default-img" alt="' . $product->product_name . '">
                        </div>
                    </a>

                    <div class="artificial-engvraed">
                        <a href="' . $url . '">
                            <p>' . $product->product_name . '</p>

                            <div class="product-price">
                                <h2>₹' . number_format($product->defaultSize->final_price, 2) . '</h2>
                                <h6>₹' . number_format($product->defaultSize->price, 2) . '</h6>
                            </div>
                        </a>
                    </div>
                </div>
            </div>';
            }
        } else {
            $html = "<h4>No products found</h4>";
        }

        return response()->json([
            'html' => $html
        ]);
    }
}
