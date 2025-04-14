<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SearchHistory;
use App\Models\Products;
use App\Models\Address;
use App\Models\CompanyDetail;
use App\Models\FavouritesProducts;
use App\Models\BillingAddress;
use App\Models\StaticPage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Stripe\Stripe;
use Stripe\Price;

use App\Notifications\AccountUpdate;
use Illuminate\Support\Facades\Notification;

use DB;

class UserController extends Controller
{
    /**
     * Method supplierHome
     * @param Request null
     * Desc - view home page
     *  return view
     */
    public function supplierHome()
    {
        return view('frontend.supplier.supplier_home');
    }
    /**
     * Method buyerHome
     * @param Request null
     * Desc - view home page
     *  return view
     */
    public function buyerHome()
    {
        return view('frontend.buyer.buyer_home');
    }
    /**
     * Method searchHistory
     * @param Request Request $request
     * Desc - Save search history
     *  return view
     */
    public function searchHistory(Request $request)
    {
        // dd($request->all());

        $userId = Auth::user()->id;
        $request->validate([
            'keyword' => 'required|string|max:255'
        ]);
        $searchHistory = new SearchHistory();
        $searchHistory->user_id = $userId;
        $searchHistory->query = $request->input('keyword');
        $searchHistory->save();
        return response()->json(['success' => true]);
    }
    /**
     * Method clearSearchHistory
     * @param Request Request $request
     * Desc - Clear search history
     *  return view
     */
    public function clearSearchHistory(Request $request)
    {
        $userId = Auth::user()->id;
        SearchHistory::where('user_id', $userId)->delete();
        return response()->json(['success' => true]);
    }
    /**
     * Method favoriteProduct
     * @param Request Request $request
     * Desc - Save and delete the favorite product
     *  return view
     */
    public function favoriteProduct(Request $request)
    {
        $userId = Auth::user()->id;
        $productId = $request->input('product_id');
        $existingFavorite = FavouritesProducts::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingFavorite) {
            $existingFavorite->delete();
            return response()->json([
                'success' => true,
                'action' => 'remove',
                'message' => 'Product removed from favorites.',
                'icon' => 'fa-regular fa-heart'
            ]);
        } else {
            $favoriteProduct = new FavouritesProducts();
            $favoriteProduct->user_id = $userId;
            $favoriteProduct->product_id = $productId;
            $favoriteProduct->save();
            return response()->json([
                'success' => true,
                'action' => 'add',
                'message' => 'Product added to favorites.',
            ]);
        }
    }


    public function searchHistoryPage(Request $request)
    {
        $userId = Auth::user()->id;
        $request->validate([
            'keyword' => 'required|string|max:255'
        ]);
        $searchHistory = new SearchHistory();
        $searchHistory->user_id = $userId;
        $searchHistory->query = $request->input('keyword');
        $searchHistory->save();
        return response()->json(['success' => true]);
    }

    public function searchData(Request $request)
    {
        $userId = Auth::user()->id;

        // Get search history for the logged-in user
        $searchData = SearchHistory::select('query', DB::raw('count(*) as count'))
            ->where('user_id', $userId)
            ->groupBy('query')
            ->get();

        // Get popular searches - count the number of times each query has been searched
        // You can set a limit on how many popular searches you want to return
        $popularSearches = SearchHistory::select('query', DB::raw('count(*) as count'))
            ->groupBy('query')
            ->where('user_id', $userId)
            ->orderByDesc('count')
            ->limit(5) // Limit to top 5 popular searches
            ->get();

        // Return both search history and popular searches as a JSON response
        return response()->json([
            'success' => true,
            'searchData' => $searchData,
            'popularSearches' => $popularSearches
        ]);
    }


    public function getSuggestions(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        // Search for the keyword in multiple fields
        $products = Products::where('product_name', 'like', '%' . $keyword . '%')
            ->orWhere('location_country', 'like', '%' . $keyword . '%')
            ->orWhere('material_type', 'like', '%' . $keyword . '%')
            ->orWhere('use_of_fabrics', 'like', '%' . $keyword . '%')
            ->orWhere('fabric_type', 'like', '%' . $keyword . '%')
            ->orWhere('fabric_name', 'like', '%' . $keyword . '%')
            ->orWhere('colour', 'like', '%' . $keyword . '%')            
            ->orWhere('location_city_region', 'like', '%' . $keyword . '%')
            ->orWhere('pc_id', 'like', '%' . $keyword . '%')
            ->orWhere('sku', 'like', '%' . $keyword . '%')
            ->get();

        $suggestions = collect()
            ->merge($products->pluck('product_name'))
            ->merge($products->pluck('location_country'))
            ->merge($products->pluck('material_type'))
            ->merge($products->pluck('use_of_fabrics'))
            ->merge($products->pluck('fabric_type'))
            ->merge($products->pluck('fabric_name'))
            ->merge($products->pluck('colour'))
            ->merge($products->pluck('location_city_region'))
            ->merge($products->pluck('pc_id'))
            ->merge($products->pluck('sku'))
            ->map(fn ($item) => trim($item))
            ->unique()
            ->sortByDesc(fn ($item) => (
                stripos($item, $keyword) === 0 ? 2 : (stripos($item, $keyword) !== false ? 1 : 0)
            ))
            ->values(); // Re-index the collection

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions
        ]);
    }


    public function favourites()
    {
        $favouritesData = FavouritesProducts::where('user_id', Auth::user()->id)->with('favouritesProducts.productImage')->get();
        return view('frontend.buyer.favourites', compact('favouritesData'));
    }


    public function favouriteProductDelete(Request $request)
    {
        $id = $request->input('id');
        $userId = Auth::user()->id;
        if (!$id) {
            return response()->json(['success' => false, 'message' => 'Invalid ID provided.']);
        }
        $favourite = FavouritesProducts::where('id', $id)->where('user_id', $userId)->first();
        if (!$favourite) {
            return response()->json(['success' => false, 'message' => 'Favourite item not found or does not belong to you.']);
        }
        try {
            $favourite->delete();
            return response()->json(['success' => true, 'message' => 'Favourite item removed successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to remove favourite item.']);
        }
    }

    /**
    * Method profile
    * @param
    * Desc - Get current user deatils with primary address, company details,billings details
    *  return view
    */
    public function profile()
    {
        $terms = StaticPage::where('slug', 'terms-and-conditions')->first();
        $privacy = StaticPage::where('slug', 'privacy-policy')->first();
        $additionalAgreements = StaticPage::where('slug', 'additional-policy')->first();
        $users = Auth::user();
        $user = User::with(['primaryAddress', 'companyDetails','billingDetails'])->find($users->id);
        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
        $cityName = DB::table('cities')->where('id', $user->city)->value('name');


        $stripeCustomerId = $users->stripe_customer_id;

        if ($stripeCustomerId) {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            $customer = \Stripe\Customer::retrieve($stripeCustomerId);
            if ($customer && isset($customer->invoice_settings)) {
                $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method;
                $defaultPaymentMethod = null;
                if ($defaultPaymentMethodId) {
                    $defaultPaymentMethod = \Stripe\PaymentMethod::retrieve($defaultPaymentMethodId);
                }
                $paymentMethods = \Stripe\PaymentMethod::all([
                    'customer' => $stripeCustomerId,
                    'type' => 'card',
                ]);


                $cardDetails = [];
                foreach ($paymentMethods->data as $paymentMethod) {
                    if ($paymentMethod->type === 'card') {
                        $cardDetails[] = [
                            'id' => $paymentMethod->id,
                            'brand' => $paymentMethod->card->brand,
                            'last4' => $paymentMethod->card->last4,
                            'exp_month' => $paymentMethod->card->exp_month,
                            'exp_year' => $paymentMethod->card->exp_year,
                            'is_default' => $paymentMethod->id === $defaultPaymentMethodId,
                        ];
                    }
                }
            }
        }
        $customerId = auth()->user()->stripe_customer_id;
        $defaltCard = [];
        if ($customerId) {
            $customer = \Stripe\Customer::retrieve($customerId);
            if ($customer && isset($customer->invoice_settings)) {
                $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method;
                if ($defaultPaymentMethodId) {
                    if ($defaultPaymentMethod->type === 'card') {
                        $defaltCard = [
                            'id' => $defaultPaymentMethod->id,
                            'brand' => $defaultPaymentMethod->card->brand,
                            'last4' => $defaultPaymentMethod->card->last4,
                            'exp_month' => $defaultPaymentMethod->card->exp_month,
                            'exp_year' => $defaultPaymentMethod->card->exp_year,
                            'default' => true, // Mark as default card
                        ];
                    }
                }
            } else {
                $cardDetails = [];
                $defaltCard = [];
            }
        } else {
            $cardDetails = [];
            $defaltCard = [];
        }

        $countryID=$user->country;
        $cityID =$user->city;
        $cityList = $this->getCitiesByCountry($countryID);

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

        return view('frontend.pages.user_settings',compact('user','countryList','countryID','cityList','cityID','terms','privacy','additionalAgreements', 'cardDetails', 'defaltCard','prices'));
    }

    /**
     * Method updateBuyerProfileUpdate
     * @param $requiest
     * Desc - Update a user profile data
     *  return view
     */

    function updateBuyerProfileUpdate(Request $request){

        $userID = $request->input('userID');
        $user = User::find( $userID);
       if(!$user){
            return response()->json([
                'success' => false,
                'message' => 'Buyer not found.',
            ]);
       }else{

        $countryName = DB::table('countries')->where('id', $request->country)->value('name');
        $cityName = DB::table('cities')->where('id', $request->city)->value('name');

        $countryLatLng = json_encode(getLatLong($countryName));
        $cityLatLng =  json_encode(getLatLong($cityName));

         if ($request->hasFile('profile_img')) {
            if (!Storage::exists('public/profile')) {
                Storage::makeDirectory('public/profile');
            }
            $image = $request->file('profile_img');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('public/profile', $imageName);

            $user->profile_img = $imageName;
            $dataUpdate=[
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'job_title' => $request->profile_job,
                'company_name' => $request->company_name,
                'phone' => $request->phone,
                "country_code" => $request->countryCode,
                'country' => $request->country,
                'country_latlng'=>$countryLatLng,
                'city' => $request->city,
                'city_latlng'=>$cityLatLng,
                'profile_img'=>$imageName
            ];
        }else{
            $dataUpdate=[
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'job_title' => $request->profile_job,
                'company_name' => $request->company_name,
                'phone' => $request->phone,
                "country_code" => $request->countryCode,
                'country' => $request->country,
                'country_latlng'=>$countryLatLng,
                'city' => $request->city,
                'city_latlng'=>$cityLatLng
            ];
        }

        if($user->update($dataUpdate)){

            if($user->role =='buyer'){
                $this->AccountUpdateEmail('frontend.page.buyerContactUs');
            }else{
                $this->AccountUpdateEmail('frontend.page.supplierContactUs');
            }
            return response()->json([
                'success' => true,
                'message' => 'Profile updated Successfully.',
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
            ]);
        }
       }
    }

    /**
     * Method updateBuyerPasswordUpdate
     * @param $requiest
     * Desc - Update a user password
     *  return view
     */

    public function updateBuyerPasswordUpdate(Request $request){
        $userID = $request->input('userID');
        $user = User::find($userID);
        if(!$user){
            return response()->json([
                'success' => false,
                'message' => 'Buyer not found.',
            ]);
        }else{

            if (!Hash::check($request->old_password, $user->password)) {
                return response()->json(['status' => false, 'message' => 'Old password is incorrect']);
            }

            $user->password = Hash::make($request->new_password);
            if($user->save()){

                if($user->role =='buyer'){
                    $this->AccountUpdateEmail('frontend.page.buyerContactUs');
                }else{
                    $this->AccountUpdateEmail('frontend.page.supplierContactUs');
                }

                return response()->json(['status' => true, 'message' => 'Password updated successsfully']);
            }else{
                return response()->json(['status' => false, 'message' => 'Something wentwrong!.']);
            }
        }
    }

    /**
     * Method getCitiesByCountry
     * @param $countryId
     * Desc - Get a city name lsit from country id
     *  return view
     */


    public function getCitiesByCountry($countryId){
        $mappedCities = DB::table('cities')
            ->where('country_id', $countryId)
            ->select('id', 'name')
            ->get();

        if ($mappedCities->isNotEmpty()) {

            $cities = $mappedCities->pluck('name', 'id')->toArray();

            $uniqueCities = [];
            foreach ($cities as $id => $name) {
                if (!in_array($name, $uniqueCities)) {
                    $uniqueCities[$id] = $name;
                }
            }
            asort($uniqueCities);
        } else {

            $countryName = DB::table('countries')->where('id', $countryId)->value('name');
            if ($countryName) {
                $uniqueCities = [$countryId => $countryName];
            } else {
                $uniqueCities = [];
            }
        }

        return $uniqueCities;
    }

    /**
     * Method updateBuyerCompanyUpdate
     * @param $request
     * Desc - Update or create buyer company details
     *  return view
     */
    public function updateBuyerCompanyUpdate(Request $request)
    {
        $userID = $request->input('user-id');
        $user = User::find($userID);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer not found.',
            ]);
        }

        $companyUser = CompanyDetail::where('user_id', $userID)->first();

        $companyData = [           
            'company_name' => $request->input('company_name'),
            'street_name' => $request->input('company_building'),
            'address_info' => $request->input('company_address'),
            'city' => $request->input('company_city'),
            'country' => $request->input('company_country'),
            'country_code' => $request->input('companyCountryCode'),
            'postal_code' => $request->input('company_postal'),
            'phone' => $request->input('company_phone')
        ];

        if ($companyUser) {
            if (!$companyUser->update($companyData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Company details not updated.',
                ]);
            }
        } else {
            $companyUser = CompanyDetail::create(array_merge(['user_id' => $userID], $companyData));
            if (!$companyUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Company details not created.',
                ]);
            }
        }

        // Handling Address Update
        $addressCount = Address::where('user_id', $userID)->count();
        $addressId = $request->input('addressid');

        $shipingData = [
            'contact_person' => $user->first_name . ' ' . $user->last_name,
            'company_name' => $request->input('shiping_company_name'),
            'address_line_1' => $request->input('shiping_building'),
            'address_line_2' => $request->input('shiping_address'),
            'city' => $request->input('shiping_city'),
            'state' => $request->input('shiping_state'),
            'country' => $request->input('shiping_country'),
            'country_code' => $request->input('shipingCountryCode'),
            'postal_code' => $request->input('shiping_postal'),
            'phone_number' => $request->input('shiping_phone'),
            'address_type' => 'Shipping',
            'is_active' => 1,
        ];

        $agreedToTerms = $request->has('agreedToTerms') && $request->input('agreedToTerms') == 1;

        if ($addressCount > 0 && !empty($addressId)) {
            $addressUser = Address::find($addressId);
            if ($addressUser) {
                if ($agreedToTerms) {
                    Address::where('user_id', $userID)->update(['is_primary' => 0]);
                    $addressUser->refresh();
                    $shipingData['is_primary'] = 1;
                } else {
                    Address::where('user_id', $userID)->update(['is_primary' => 0]);

                    $firstBilling = Address::where('user_id', $userID)
                        ->where('id', '!=', $addressId)
                        ->first();

                    if ($firstBilling) {
                        $firstBilling->update(['is_primary' => 1]);
                    }

                    $shipingData['is_primary'] = 0;
                }

                if (!$addressUser->update($shipingData)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Shipping details not updated.',
                    ]);
                }
            }
        } else {
            // Set the first address as primary if no existing addresses
            $shipingData['user_id'] = $userID;
            $shipingData['is_primary'] = ($addressCount == 0) ? 1 : 0;

            if (!Address::create($shipingData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Shipping details not created.',
                ]);
            }
        }

        if ($user->role == 'buyer') {
            $this->AccountUpdateEmail('frontend.page.buyerContactUs');
        } else {
            $this->AccountUpdateEmail('frontend.page.supplierContactUs');
        }

        return response()->json([
            'success' => true,
            'message' => 'Company details successfully updated.',
        ]);
    }


     /**
     * Method updateBuyerBillingUpdate
     * @param $request
     * Desc - Update or create buyer belling details
     *  return view
     */
    public function updateBuyerBillingUpdate(Request $request)
    {
        $userID = $request->input('user-id');
        $user = User::find($userID);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer not found.',
            ]);
        }

        $billingData = [
            'tax_vat_id' => $request->input('billing_vat'),
            'company_name' => $request->input('billing_company'),
            'address_line_1' => $request->input('billing_street'),
            'address_line_2' => $request->input('billing_address'),
            'city' => $request->input('billing_city'),
            'country' => $request->input('billing_country'),
            'postal_code' => $request->input('billing_postal'),
        ];

        $billingUser = BillingAddress::where('id', $request->input('billing_id'))->first();

        $existingBillingCount = BillingAddress::where('user_id', $userID)->count();
        $agreedToActive = $request->has('defaulSetbilling') && $request->input('defaulSetbilling') == 1;

        if ($billingUser) {
            if ($agreedToActive) {
                BillingAddress::where('user_id', $userID)->update(['is_primary' => 0]);
                $billingUser->refresh();
                $billingData['is_primary'] = 1;
            } else {
                BillingAddress::where('user_id', $userID)->update(['is_primary' => 0]);

                $firstBilling = BillingAddress::where('user_id', $userID)
                    ->where('id', '!=', $request->input('billing_id'))
                    ->first();

                if ($firstBilling) {
                    $firstBilling->update(['is_primary' => 1]);
                }

                $billingData['is_primary'] = 0;
            }

            if (!$billingUser->update($billingData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Buyer billing details not updated.',
                ]);
            }
        } else {
            // If it's the first billing address for the user, make it primary
            $billingData['is_primary'] = ($existingBillingCount == 0) ? 1 : 0;

            $billingUser = BillingAddress::create(array_merge(['user_id' => $userID], $billingData));

            if (!$billingUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Buyer billing details not created.',
                ]);
            }
        }

        if($user->role =='buyer'){
            $this->AccountUpdateEmail('frontend.page.buyerContactUs');
        }else{
            $this->AccountUpdateEmail('frontend.page.supplierContactUs');
        }

        return response()->json([
            'success' => true,
            'message' => 'Buyer billing details successfully updated.',
        ]);
    }


    function AccountUpdateEmail($route){
        $name = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $email=Auth::user()->email;

            $contactUS =route($route);

            $profileUpdate = array(
                'name' => $name,
                'support_link' =>$contactUS,
                'support_email' => env('ADMIN_EMAIL'),
            );

            Notification::route('mail', $email)
            ->notify(new AccountUpdate($profileUpdate));
    }


}
