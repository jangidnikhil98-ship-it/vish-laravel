<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Inspirations;
use App\Models\Enquiry;
use App\Models\Faq;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ContactUs;
use Illuminate\Support\Facades\Notification;
use Stripe\Stripe;
use Stripe\Price;

class PageController extends Controller
{
    /**
     * Method productDetailWithoutLogin
     * @param Request null
     * Desc - view the product detail page without login
     *  return view
     */
    public function productDetailWithoutLogin(Request $request)
    {
        $productDetail = Products::with('productImage')->findOrFail($request['id']);
        $images = $productDetail->productImage; // Assuming productImage returns a collection of images


        $similarProducts = Products::with('productImage')
            ->where('material_type', $productDetail->material_type)
            ->where('id', '!=', $productDetail->id)
            ->take(5)
            ->get();

        $inspiration = Inspirations::orderBy('created_at', 'desc')->first();


        return view('frontend.pages.product_details', compact('productDetail', 'images', 'similarProducts', 'inspiration'));
    }
    /**
     * Method contactUs
     * @param Request null
     * Desc - view the Contact Us page
     *  return view
     */
    public function supplierContactUs()
    {
        $faqs = Faq::where('is_active', 1)->get();

        $address = 'Sustainable Ventures, County Hall, Belvedere Road, London.SE1 7PB';

        $addLatLong = getLatLong($address);
        return view('frontend.pages.contact_us', compact('faqs', 'addLatLong', 'address'));
    }
    public function buyerContactUs()
    {
        $faqs = Faq::where('is_active', 1)->get();

        $address = 'Sustainable Ventures, County Hall, Belvedere Road, London.SE1 7PB';

        $addLatLong = getLatLong($address);


        return view('frontend.pages.contact_us', compact('faqs', 'addLatLong', 'address'));
    }

    public function contactUs()
    {
        $faqs = Faq::where('is_active', 1)->get();

        $address = 'Sustainable Ventures, County Hall, Belvedere Road, London.SE1 7PB';

        $addLatLong = getLatLong($address);


        return view('frontend.pages.contact_us_without_login', compact('faqs', 'addLatLong', 'address'));
    }


    public function submitEnquiry(Request $request)
    {
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = 'enquiry-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/enquiry', $imageName);
            $data = $request->all();
            $data['image'] = 'storage/enquiry/' . $imageName;
        }

        $enquiry = Enquiry::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone') ?? null,
            'reason_for_contact' => $request->input('reason_for_contact'),
            'image_url' => $data['image'] ?? null,
            'message' => $request->input('message'),
            'status' => 'pending', // Default status
        ]);

        if ($enquiry) {
            $role = Auth::user()->role;
            $name = $enquiry->first_name . ' ' . $enquiry->last_name;
            $email = $enquiry->email;
            $phone = $enquiry->phone;
            $subject = $enquiry->reason_for_contact;
            $message = $enquiry->message;

            $contactData = array(
                'fullName'  => $name,
                'email'     => $email,
                'phone'     => $phone,
                'request_reason' => $subject,
                'message'       => $message,
                'role'          => $role
            );

            Notification::route('mail', env('ADMIN_EMAIL'))
                ->notify(new ContactUs($contactData));
        }

        // Return a success response
        return response()->json([
            'success' => true,
            'message' => 'Enquiry submitted successfully!',
            'data' => $enquiry,
        ]);
    }

    public function plansDetails()
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            $plans = [
                'buyerPlanStarterMonthly' => config('stripe.BuyerPlan.starter_monthly_plan_key'),
                'buyerPlanStarterYearly' => config('stripe.BuyerPlan.starter_yearly_plan_key'),
                'supplierStarterMonthly' => config('stripe.SupplierPlan.starter_monthly_plan_key'),
                'supplierStarterYearly' => config('stripe.SupplierPlan.starter_yearly_plan_key'),
                'supplierAcceleratorMonthly' => config('stripe.SupplierPlan.accelerator_monthly_plan_key'),
                'supplierAcceleratorYearly' => config('stripe.SupplierPlan.accelerator_yearly_plan_key'),
            ];
            $prices = [];
            foreach ($plans as $key => $priceId) {
                if (!empty($priceId)) {
                    $price = Price::retrieve($priceId);
                    $prices[$key] = [
                        'amount' => $price->unit_amount / 100,
                    ];
                }
            }

            return view('frontend.pages.subscription_without_login', compact('prices'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function circularMarketplace(Request $request)
    {
        if (Auth::check() && (Auth::user()->role === 'both' || Auth::user()->role === 'supplier')) {
            return redirect()->route('frontend.supplier.home');
        } elseif (Auth::check() && Auth::user()->role === 'buyer') {
            return redirect()->route('frontend.buyer.home');
        } else {
            $input = $request->all();
            $products = Products::with('productImage')->paginate(24);
            return view('frontend.pages.circular_market_place', compact('products'));
        }
    }

    public function lca(Request $request)
    {
        return view('frontend.pages.lca_product');
    }

    public function joinSupplier(Request $request)
    {
        return view('frontend.pages.join_supplier');
    }
    public function circulerFreemium(Request $request)
    {
        return view('frontend.pages.cricular_starter');
    }
    public function circulermarketplacee(Request $request)
    {
        if (Auth::check() && (Auth::user()->role === 'both' || Auth::user()->role === 'supplier')) {
            return redirect()->route('frontend.supplier.home');
        } elseif (Auth::check() && Auth::user()->role === 'buyer') {
            return redirect()->route('frontend.buyer.home');
        } else {
            $input = $request->all();
            $products = Products::with('productImage')->paginate(24);
            return view('frontend.pages.circular_market_place_befor_login', compact('products'));
        }
    }
    public function esg(Request $request)
    {
        return view('frontend.pages.esg');
    }


    public function whyProcure(Request $request)
    {
        return view('frontend.pages.why_procure');
    }
}
