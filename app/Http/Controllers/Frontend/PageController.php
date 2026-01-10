<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blogs;
use App\Models\Products;
use App\Models\Enquiry;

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
    public function productDetails(Request $request, $id)
    {
        $productDtails = Products::with('productImage', 'productRatting')->where('product_name_slug', $id)->first();
        return view('frontend.pages.product_details', compact('productDtails'));
    }
    public function products(Request $request)
    {
        $allProducts = Products::with('productImage')
            ->orderBy('created_at', 'desc')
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
}
