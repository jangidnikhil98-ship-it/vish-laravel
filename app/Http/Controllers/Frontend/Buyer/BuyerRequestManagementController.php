<?php

namespace App\Http\Controllers\Frontend\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RequestToMarketPlace;
use App\Models\Address;
use App\Models\BillingAddress;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\RequestOffer;
use App\Models\RequestOfferMessage;
use App\Models\User;


use App\Notifications\BuyerRequestAcknowledgement;
use App\Notifications\CounterOfferSubmitted;
use App\Notifications\RequestedOfferAccept;


use Illuminate\Support\Facades\Notification;


class BuyerRequestManagementController extends Controller
{
    public function requestManagement()
    {
        //$requests = RequestToMarketPlace::where('user_id',auth()->id())->where('status','Pending')->get();
        $requests = RequestToMarketPlace::where('user_id',auth()->id())->get();


        return view('frontend.buyer.request_management',compact('requests'));
    }

    public function createRequest()
    {

        $defaultShippingAddress = Address::where('user_id', auth()->id())
                                ->where('is_primary', 1)
                                ->where('is_active', 1)
                                ->first();

        $defaultBillingAddress = BillingAddress::where('user_id', auth()->id())
                                ->where('is_primary', 1)
                                ->where('is_active', 1)
                                ->first();

        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();

        return view('frontend.buyer.create_request', compact('defaultShippingAddress','defaultBillingAddress','countryList'));
    }

    public function storeRequest(Request $request)
    {
        // Handle image upload if provided
        $imageName = null;
        if ($request->hasFile('request_image')) {
            $image = $request->file('request_image');
            $imageName = 'request-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/requests', $imageName);
        }

        $countryLatLng = json_encode(getLatLong($request->input('country')));
        $cityLatLng =  json_encode(getLatLong($request->input('region')));


        $summary = new RequestToMarketPlace();

        $summary->user_id = auth()->id();
        $summary->address_id = $request->input('address_id');
        $summary->billing_address_id = $request->input('billing_address_id');
        $summary->material_type = $request->input('material_type');
        $summary->weight = $request->input('weight');
        $summary->material_stage = $request->input('material_stage');
        $summary->dying_condition = $request->input('dying_condition');
        $summary->additional_requirements = $request->input('additional_requirements');
        $summary->country = $request->input('country');
        $summary->country_latlng =$countryLatLng;
        $summary->region = $request->input('region');
        $summary->region_latlng = $cityLatLng;
        $summary->material_origin = $request->input('material_origin');
        $summary->price_recommendation = $request->input('price_recommendation');
        $summary->approved_by = $request->input('approved_by');
        $summary->status ='Pending';
       $summary->image =$imageName;

        if($summary->save()){
                $name = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                $email=Auth::user()->email;
                $supportLink = route('frontend.page.buyerContactUs');
                $requestLink = route('frontend.buyer.requestManagement');

                $orderPayment = array(
                    'name' => $name,
                    'request_link' =>$requestLink,
                    'support_link'=>$supportLink,
                    'request_number'=>$summary->id,
                    'submitted_at'=>$summary->created_at,
                    'fabric_type'=>$summary->material_type,
                    'qty_needed'=>$summary->weight .'kg'
                );

                Notification::route('mail', $email)
                ->notify(new BuyerRequestAcknowledgement($orderPayment));
        }

        return response()->json([
            'message' => 'Request stored successfully!',
            'data' => $summary
        ], 200);

    }

    public function marketplaceRequestData(Request $request)
    {
        $input = $request->all();
        $perPage = 20;
        $tbody = '';
        $requestItems = null;
        $buyerId = auth()->id();

        $counts = [
            'Pending' => RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Pending')->count(),
            'Approved' => RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Approved')->count(),
            'Active' => RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Active')->count(),
            'InShippement' => RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'InShippement')->count(),
            'Shipped' => RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Shipped')->count(),
        ];

        // Search filter (request_id)
        $searchRequestd = isset($input['requestId']) ? $input['requestId'] : null;


        // Handle the specific tab logic
        // Check if tabId exists
        if (isset($input['tabId']) && !empty($input['tabId'])) {
            switch ($input['tabId']) {
                case 'pending-request':
                    $tbody = '#pendingRequestBody';
                    $query = RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Pending');
                    break;

                case 'approved-request':
                    $tbody = '#approvedRequestBody';
                    $query = RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Approved');
                    break;

                case 'active-request':
                    $tbody = '#activeRequestBody';
                    $query = RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Active');
                    break;

                case 'shippement-request':
                    $tbody = '#shippementRequestBody';
                    $query = RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'InShipment'); // Fixed typo
                    break;

                case 'shipped-request':
                    $tbody = '#shippedRequestBody';
                    $query = RequestToMarketPlace::where('user_id', $buyerId)->where('status', 'Shipped');
                    break;

                default:
                    $query = RequestToMarketPlace::where('user_id', $buyerId);
                    break;
            }

            // Apply search only within the selected tab's results
            if (!empty($searchRequestd)) {
                $query->where(function ($q) use ($searchRequestd) {
                    $q->where('id', 'like', '%' . $searchRequestd . '%')
                    ->orWhere('material_type', 'like', '%' . $searchRequestd . '%');
                });
            }
        } else {
            // If tabId is not provided, search across all user requests
            $query = RequestToMarketPlace::where('user_id', $buyerId);

            if (!empty($searchRequestd)) {
                $query->where(function ($q) use ($searchRequestd) {
                    $q->where('id', 'like', '%' . $searchRequestd . '%')
                    ->orWhere('material_type', 'like', '%' . $searchRequestd . '%');
                });
            }
        }


        // Paginate the results
        $requestItems = $query->paginate($perPage);

        // // Prepare the JSON response
        return response()->json([
            'requests' => $requestItems->items(),
            'pagination' => [
                'current_page' => $requestItems->currentPage(),
                'total_pages' => $requestItems->lastPage(),
                'next_page_url' => $requestItems->nextPageUrl(),
                'prev_page_url' => $requestItems->previousPageUrl()
            ],
            'counts' => $counts, // Include all counts here
            'tbody' => $tbody,
        ]);
    }

    public function marketplaceRequestDetail(Request $request)
    {
        $requestDetail = RequestToMarketPlace::where('id', $request->id)->first();

        if ($requestDetail) {
            $offerItems = RequestOffer::where('request_id', $requestDetail->id)
                ->with(['supplier', 'buyer'])
                ->get();
                $countsOfferItems = [
                    'Pending' => RequestOffer::where('request_id', $requestDetail->id)->where('status', 'Pending')->count(),
                    'Approved' => RequestOffer::where('request_id', $requestDetail->id)->where('status', 'Approved')->count(),
                    'Rejected' => RequestOffer::where('request_id', $requestDetail->id)->where('status', 'Rejected')->count()
                ];

            return view('frontend.buyer.request_detail', compact('requestDetail', 'offerItems','countsOfferItems'));
        }

        return redirect()->route('frontend.buyer.marketplaceRequests')->with('error', 'Request not found.');
    }




    public function shippingBillingAddress(Request $request){

            $userId = Auth::user()->id;
            $addressCount = Address::where('user_id', $userId)->count();
            $isPrimary = $addressCount === 0 || $request->input('setAsDefault', false);
            if ($isPrimary && $addressCount > 0) {
                Address::where('user_id', $userId)->update(['is_primary' => 0]);
            }

            // Create the address
            $address = Address::create([
                'user_id' => $userId,
                'phone_number' => $request->input('shippingPhone'),
                'country_code' => $request->input('shippingCountryCode'),
                'company_name' => $request->input('shippingCompanyName'),
                'address_line_1' => $request->input('shippingAddOne'),
                'address_line_2' => $request->input('shippingAddTwo'),
                'city' => $request->input('shippingCity'),
                'postal_code' => $request->input('shippingPostal'),
                'country' => $request->input('shippingCountry'),
                'is_primary' => $isPrimary,
            ]);

            if($address){

                // Create the new billing address
                $addressBilling = BillingAddress::create([
                    'user_id' => $userId,
                    'tax_vat_id'=>$request->input('taxVatId'),
                    'phone_number' => $request->input('billilingPhone'),
                    'country_code' => $request->input('billilingCountryCode'),
                    'company_name' => $request->input('billilingCompanyName'),
                    'address_line_1' => $request->input('billilingAddOne'),
                    'address_line_2' => $request->input('billilingAddTwo'),
                    'city' => $request->input('billilingCity'),
                    'postal_code' => $request->input('billilingPostal'),
                    'country' => $request->input('billilingCountry'),
                    'is_primary' => $isPrimary,
                ]);

                if($addressBilling){
                    return response()->json([
                        'success' => true,
                        'shippingID'=>$address->id,
                        'billingID'=>$addressBilling->id
                    ]);

                }else{
                    return response()->json([
                        'success' => false,
                        'message' => 'Shipping address created but Billing address not created Please refresh a page.',
                        'shippingID'=>$address->id,
                    ]);
                }

            }else{
                // Return a success response
                return response()->json([
                    'success' => false,
                    'message' => 'Shipping address not created',
                ]);
            }

    }


    public function shippingAddress(Request $request){

        $userId = Auth::user()->id;
        $addressCount = Address::where('user_id', $userId)->count();
        $isPrimary = $addressCount === 0 || $request->input('setAsDefault', false);
        if ($isPrimary && $addressCount > 0) {
            Address::where('user_id', $userId)->update(['is_primary' => 0]);
        }

        // Create the address
        $address = Address::create([
            'user_id' => $userId,
            'phone_number' => $request->input('shippingPhone'),
            'country_code' => $request->input('shippingCountryCode'),
            'company_name' => $request->input('shippingCompanyName'),
            'address_line_1' => $request->input('shippingAddOne'),
            'address_line_2' => $request->input('shippingAddTwo'),
            'city' => $request->input('shippingCity'),
            'postal_code' => $request->input('shippingPostal'),
            'country' => $request->input('shippingCountry'),
            'is_primary' => $isPrimary,
        ]);

        if($address){
            return response()->json([
                'success' => true,
                'shippingID'=>$address->id,
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => 'Shipping address not created',
            ]);
        }

    }


    public function billingAddress(Request $request){

            $userId = Auth::user()->id;

            // Create the new billing address
            $addressBilling = BillingAddress::create([
                'user_id' => $userId,
                'tax_vat_id'=>$request->input('taxVatId'),
                'phone_number' => $request->input('billilingPhone'),
                'country_code' => $request->input('billilingCountryCode'),
                'company_name' => $request->input('billilingCompanyName'),
                'address_line_1' => $request->input('billilingAddOne'),
                'address_line_2' => $request->input('billilingAddTwo'),
                'city' => $request->input('billilingCity'),
                'postal_code' => $request->input('billilingPostal'),
                'country' => $request->input('billilingCountry'),
                'is_primary' => 1,
            ]);

            if($addressBilling){
                return response()->json([
                    'success' => true,
                    'billingID'=>$addressBilling->id
                ]);

            }else{

                return response()->json([
                    'success' => false,
                    'message' => 'Billing address not created Please refresh a page.',
                ]);
            }
    }

    public function addShippingAddress(Request $request)
    {
        $userId = Auth::user()->id;
        $addressCount = Address::where('user_id', $userId)->count();
        $isPrimary = $addressCount === 0 || $request->input('setAsAddDefault', false);
        if ($isPrimary && $addressCount > 0) {
            Address::where('user_id', $userId)->update(['is_primary' => 0]);
        }

        // Create the address
        $address = Address::create([
            'user_id' => $userId,
            'contact_person' => $request->input('contactAddPerson'),
            'phone_number' => $request->input('phone'),
            'country_code' => $request->input('countryCodeAddBilling'),
            'company_name' => $request->input('companyAddName'),
            'address_line_1' => $request->input('addressAddLine1'),
            'address_line_2' => $request->input('addressAddLine2'),
            'city' => $request->input('cityAdd'),
            'postal_code' => $request->input('postalAddCode'),
            'country' => $request->input('sipping_add_country'),
            'is_primary' => $isPrimary,
        ]);

        if($address){
            // Return a success response
            return response()->json([
                'success' => true,
                'message' => 'Address added successfully!',
                'data' => $address,
                'is_primary'=>$isPrimary
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => 'Something wentwrong!',
            ]);
        }


    }


    public function marketplaceRequestDetailOffer(Request $request){

        $id = $request->query('id');

        $offerItems = RequestOffer::where('id', $id)
        ->first();
        if($offerItems){
            $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
            $chatMessage =$this->getChatMessages($offerItems->id);
            //dd($chatMessage);
            return view('frontend.buyer.request_offer_log',compact('offerItems','countryList','chatMessage'));
        }

        return redirect()->route('frontend.buyer.requestManagement')->with('error', 'Request not found.');

    }

    /*
    public function offerStatusUpdate(Request $request)
    {
        try {
            $offerID = $request->input('offerID');
            $offerStatus = $request->input('offerStatus');

            $offerUpdate = RequestOffer::find($offerID);



            if ($offerUpdate) {
                $updateRequest = RequestOffer::where('request_id',$offerUpdate->request_id)->get();

                $updateRequest->status ='Rejected';
                $updateRequest->save();

                $offerUpdate->status = $offerStatus;

                if ($offerUpdate->save()) {
                    if($offerStatus=='Approved'){
                        $requestMarket =  RequestToMarketPlace::find($offerUpdate->request_id);

                        if($requestMarket){
                            $requestMarket->status = $offerStatus;
                            $requestMarket->approved_by = $offerUpdate->supplier_id;
                            $requestMarket->save();
                        }
                    }

                    return response()->json([
                        'success' => true,
                        'data' => $offerUpdate
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Something went wrong while updating!',
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Offer not found!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    */

    public function offerStatusUpdate(Request $request)
    {
       // dd($request->all());
        try {
            $offerID = $request->input('offerID');
            $offerStatus = $request->input('offerStatus');

            // Validate Offer ID
            $offerUpdate = RequestOffer::find($offerID);
            if (!$offerUpdate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Offer not found!',
                ], 404);
            }

            if($offerStatus === 'Approved'){
                // Reject all other offers related to the same request
                RequestOffer::where('request_id', $offerUpdate->request_id)
                ->where('id', '!=', $offerID)
                ->update(['status' => 'Rejected']);

                // Update the current offer with the new status
                $offerUpdate->status = $offerStatus;

                if ($offerUpdate->save()) {
                    // If offer is Approved, update marketplace request
                   // if ($offerStatus === 'Approved') {
                        $requestMarket = RequestToMarketPlace::find($offerUpdate->request_id);
                        if ($requestMarket) {
                            $requestMarket->status = $offerStatus;
                            $requestMarket->approved_by = $offerUpdate->supplier_id;
                            $requestMarket->save();
                        }
                   // }


                   $user =User::find($offerUpdate->supplier_id);

                    if($user){
                        $name = $user->first_name . ' ' . $user->last_name;
                        $email= $user->email;

                        $supportLink = route('frontend.page.supplierContactUs');
                        $requestLink = route('frontend.supplier.marketplaceRequests');

                        $sender_name= Auth::user()->first_name . ' ' . Auth::user()->last_name;

                        $counterOffer = array(
                            'name'          =>   $name,
                            'request_link'  =>   $requestLink,
                            'support_link'  =>   $supportLink,
                            'request_id'    =>    $offerUpdate->request_id,
                            'sender_name'   =>   $sender_name,
                            'materila_type' =>  $offerUpdate->available_material,
                            'offer_price'   =>   $offerUpdate->price,
                            'offer_amount'  =>   $offerUpdate->offer_amount .'kg',
                            'delivered_from' =>  $offerUpdate->delivery_from,
                            'delivery_cost'  =>  $offerUpdate->delivery_cost
                        );

                        Notification::route('mail', $email)
                        ->notify(new RequestedOfferAccept($counterOffer));
                    }

                    return response()->json([
                        'success' => true,
                        'data' => $offerUpdate
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong while updating!',
                ]);
            }else{
                $offerUpdate->status = $offerStatus;

                if ($offerUpdate->save()) {
                    return response()->json([
                        'success' => true,
                        'data' => $offerUpdate
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong while updating!',
                ]);
            }



        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred!',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function buyerCounterOffer(Request $request)
    {
        try {
            $userId = Auth::id();

            $requestOffer = RequestOffer::find($request->offer_id);
            // dd($requestOffer);
            if (!$requestOffer) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid Offer ID: No matching record found.'
                ], 200);
            }

            if ($requestOffer->buyer_id != $userId) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized: You are not the buyer for this offer.'
                ], 200);
            }

            // Store buyer's counter-offer in RequestOfferMessage (acts as a chat message)
            RequestOfferMessage::create([
                'offer_id' => $requestOffer->id,
                'sender_id' => $userId,
                'receiver_id' => $requestOffer->supplier_id,
                'message' => json_encode([
                    'available_material' => $request->offerMaterial,
                    'offer_amount' => $request->offerAmount,
                    'delivery_from' => $request->deliveryFrom,
                    'price' => $request->offerPrice,
                    'delivery_cost' => $request->deliveryCost,
                ]),
            ]);

           $chatMessage =$this->getChatMessages($requestOffer->id);

            $user =User::find($requestOffer->supplier_id);

            if($user){
                $name = $user->first_name . ' ' . $user->last_name;
                $email= $user->email;

                $supportLink = route('frontend.page.supplierContactUs');
                $requestLink = route('frontend.supplier.marketplaceRequests');

                $sender_name= Auth::user()->first_name . ' ' . Auth::user()->last_name;

                $counterOffer = array(
                    'name'          =>   $name,
                    'request_link'  =>   $requestLink,
                    'support_link'  =>   $supportLink,
                    'request_id'    =>    $request->request_id,
                    'role'          =>   'Buyer',
                    'sender_name'   =>   $sender_name,
                    'materila_type' =>   $request->offerMaterial,
                    'offer_price'   =>   $request->offerPrice,
                    'offer_amount'  =>   $request->offerAmount .'kg',
                    'delivered_from' =>  $request->deliveryFrom,
                    'delivery_cost'  =>  $request->deliveryCost
                );

                Notification::route('mail', $email)
                ->notify(new CounterOfferSubmitted($counterOffer));
            }

            return response()->json([
                'status' => true,
                'message' => 'Your counter-offer has been sent to the supplier.',
                'chat'=>$chatMessage
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Something went wrong!',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function getChatMessages($offerId)
    {
        $messages = RequestOfferMessage::where('offer_id', $offerId)
            ->with(['sender:id,first_name,last_name,profile_img,company_name,job_title', 'receiver:id,first_name,last_name,profile_img,company_name,job_title'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'sender_id' => $message->sender_id,
                    'sender' => $message->sender,
                    'receiver_id' => $message->receiver_id,
                    'receiver' => $message->receiver,
                    'message' => json_decode($message->message, true),
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return $messages;
    }



}
