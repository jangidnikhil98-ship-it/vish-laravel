<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blogs;
use App\Models\Products;
use App\Models\Enquiry;
use App\Models\Ratting;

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
        return view('frontend.pages.dashboard');
    }
    public function circulerFreemium(Request $request)
    {
        return view('frontend.pages.cricular_starter');
    }
    public function productDetails(Request $request, $slug)
    {
        $productDtails = Products::with(['productImage', 'sizes', 'productRatting'])
            ->where('product_name_slug', $slug)
            ->firstOrFail();

        // 🔹 Fetch 4 random products (exclude current)
        $relatedProducts = Products::with('productImage')
            ->where('id', '!=', $productDtails->id)
            ->where('status', 'active')
            ->inRandomOrder()
            ->limit(4)
            ->get();

        if ($productDtails->productRatting->count() > 0) {

            $reviews = $productDtails->productRatting;
            $reviewCount = $reviews->count();
            $avgRating = round($reviews->avg('rating'), 1);
        } else {

            // ✅ Fallback: random global reviews
            $reviews = Ratting::whereNull('product_id')
                ->inRandomOrder()
                ->limit(rand(6, 7))
                ->get();

            $reviewCount = $reviews->count();
            $avgRating = round($reviews->avg('rating'), 1);
        }


        return view('frontend.pages.product_details', compact(
            'productDtails',
            'relatedProducts',
            'reviews',
            'avgRating',
            'reviewCount'
        ));
    }

    public function products(Request $request)
    {
        $query = Products::with('productImage', 'sizes')->with('sizes')
            ->where('status', 'active');

        // Category filter
        // if ($request->filled('category')) {
        //     $query->where('product_type', $request->category);
        // }

        // // Bestseller filter
        // if ($request->filled('type') && $request->type === 'bestseller') {
        //     $query->where('product_type', 1);
        // }

        // // Shape filter
        // if ($request->filled('shape')) {
        //     $query->where('shape', $request->shape);
        // }

        $allProducts = $query->orderBy('created_at', 'desc')
            ->paginate(16)
            ->withQueryString(); // 🔥 keep filters on pagination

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
}
