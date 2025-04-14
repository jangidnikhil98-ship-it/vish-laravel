<?php

namespace App\Http\Controllers\Frontend\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RequestToMarketPlace;
use App\Models\RequestOffer;
use App\Models\RequestOfferMessage;
use Illuminate\Support\Facades\Auth;

use App\Notifications\CounterOfferSubmitted;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use DB;

class SupplierRequestManagementController extends Controller
{
    public function marketplaceRequests()
    {
        return view('frontend.supplier.marketplace_request');
    }

    public function marketplaceRequestsData() {


        $requestItems = RequestToMarketPlace::with(['requestOffers' => function ($query) {
        $query->select('id', 'request_id', 'supplier_id', 'status')
              ->orderByRaw("FIELD(status, 'Accepted', 'Declined', 'Pending')");
                }])
                ->whereIn('status', ['Pending', 'Approved', 'Active', 'InShippement', 'Shipped'])
                ->when(auth()->check(), function ($query) {
                    $query->where(function ($q) {
                        $q->where('approved_by', auth()->id())
                        ->orWhere('status', '=', 'Pending');
                    });
                })
                ->paginate(12);

                //dd($requestItems);


        if ($requestItems->isEmpty()) {
            return response()->json([
                'message' => 'No request found.',
                'status' => false
            ], 200);
        }



        return response()->json([
            'status' => true,
            'requests' => $requestItems->items(),
            'pagination' => [
                'current_page' => $requestItems->currentPage(),
                'total_pages' => $requestItems->lastPage(),
                'next_page_url' => $requestItems->nextPageUrl(),
                'prev_page_url' => $requestItems->previousPageUrl()
            ]
        ]);
    }

    public function marketplaceRequestDetail(Request $request){
        $id = $request->query('request_id');

        // $requestItems = RequestToMarketPlace::where('id', $id)
        //     ->whereIn('status', ['Pending', 'Approved', 'Active', 'InShippement', 'Shipped'])
        //     // ->when(auth()->check(), function ($query) {
        //     //     $query->where(function ($q) {
        //     //         $q->where('status', '!=', 'Approved')
        //     //         ->orWhere('user_id', auth()->id());
        //     //     });
        //     // })
        //     ->with('address')
        // ->first();

        //$id = $request->query('request_id');

        $requestItems = RequestToMarketPlace::with([
                'address',
                'requestOffers' => function ($query) {
                    $query->select('id', 'request_id', 'supplier_id', 'status')
                        ->orderByRaw("FIELD(status, 'Accepted', 'Declined', 'Pending')");
                }
            ])
            ->where('id', $id)
            ->where(function ($query) {
                $query->whereNull('approved_by')
                    ->orWhere('approved_by', auth()->id());
            })
            ->first();




       if($requestItems){
            $countryList = DB::table('countries')->pluck('name', 'id')->toArray();

            $offerItems = RequestOffer::where(function ($query) use ($id) {
                $query->where('request_id', $id)
                      ->where('supplier_id', auth()->id());
            })
            ->with('supplier')
            ->with('buyer')
            ->first();

            // Initialize $chatMessage properly
            $chatMessage = $offerItems ? $this->getChatMessages($offerItems->id) : collect([]);

            return view('frontend.supplier.request_detail', compact('requestItems','countryList','offerItems' ,'chatMessage'));
       }

       return redirect()->route('frontend.supplier.marketplaceRequests')->with('error', 'Request not found.');

    }

    /*
    public function marketplaceRequestsDataStore(Request $request)
    {
        try {

            $userId = Auth::id();
            if ($request->supplier_id != $userId) {
                return response()->json(
                    [
                        'status' =>false,
                        'message' => 'Unauthorized: Supplier ID does not match.'
                    ],
                200);
            }

            $requestExists = RequestToMarketPlace::where('id', $request->request_id)->exists();

            if (!$requestExists) {
                return response()->json(
                    [
                        'status' =>false,
                        'message' => 'Invalid Request ID: No matching record found.'
                    ],
                200);
            }

            // Insert data into the RequestOffer table
            $requestOffer = RequestOffer::create([
                'supplier_id' => $userId,
                'request_id' => $request->request_id,
                'available_material'=> $request->offerMaterial,
                'offer_amount'=> $request->offerAmount,
                'delivery_from'=> $request->deliveryFrom,
                'price'=> $request->offerPrice,
                'delivery_cost'=> $request->deliveryCost,
                'status'=> 'Pending',
                'sendBy'=>'Supplier'
            ]);

            if($requestOffer){
                return response()->json(
                    [
                        'status' =>true,
                        'message' => 'Your offer send to buyer.'
                    ],
                200);
            }else{
                return response()->json(
                    [
                        'status' =>false,
                        'message' => 'Something went wrong! Offer not send.'
                    ],
                200);
            }


        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong!', 'message' => $e->getMessage()], 500);
        }
    }
    */

    public function marketplaceRequestsDataStore(Request $request)
    {
        try {
            $userId = Auth::id();

            // Ensure that the authenticated user is the supplier
            if ($request->supplier_id != $userId) {
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Unauthorized: Supplier ID does not match.'
                    ],
                    200
                );
            }

            // Check if request exists
            $marketplaceRequest = RequestToMarketPlace::find($request->request_id);
            if (!$marketplaceRequest) {
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Invalid Request ID: No matching record found.'
                    ],
                    200
                );
            }

            // Check if this supplier has already made an offer for this request
            $existingOffer = RequestOffer::where('supplier_id', $userId)
                ->where('request_id', $request->request_id)
                ->first();

            if ($existingOffer) {
                // If an offer already exists, treat this as a counter-offer (update the offer and store in messages)
                $existingOffer->update([
                    'available_material' => $request->offerMaterial,
                    'offer_amount' => $request->offerAmount,
                    'delivery_from' => $request->deliveryFrom,
                    'price' => $request->offerPrice,
                    'delivery_cost' => $request->deliveryCost,
                    'status' => 'Pending', // Keep the status pending until accepted/rejected
                ]);

                // Store the counter-offer in RequestOfferMessage
                RequestOfferMessage::create([
                    'offer_id' => $existingOffer->id,
                    'sender_id' => $userId, // Supplier ID
                    'receiver_id' => $marketplaceRequest->user_id, // Buyer ID
                    'message' => json_encode([
                        'available_material' => $request->offerMaterial,
                        'offer_amount' => $request->offerAmount,
                        'delivery_from' => $request->deliveryFrom,
                        'price' => $request->offerPrice,
                        'delivery_cost' => $request->deliveryCost,
                    ]),
                ]);
                $chat =$this->getChatMessages($existingOffer->id);

                $user =User::find($marketplaceRequest->user_id);

                if($user){
                    $name = $user->first_name . ' ' . $user->last_name;
                    $email= $user->email;

                    $supportLink = route('frontend.page.buyerContactUs');
                    $requestLink = route('frontend.buyer.requestManagement');

                    $sender_name= Auth::user()->first_name . ' ' . Auth::user()->last_name;

                    $counterOffer = array(
                        'name'          =>   $name,
                        'request_link'  =>   $requestLink,
                        'support_link'  =>   $supportLink,
                        'request_id'    =>     $request->request_id,
                        'role'          =>   'Supplier',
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

                return response()->json(
                    [
                        'status' => true,
                        'message' => 'Your counter-offer has been sent to the buyer and recorded in chat.',
                        'chat'=>$chat
                    ],
                    200
                );
            } else {
                // If no offer exists, create a new one
                $requestOffer = RequestOffer::create([
                    'supplier_id' => $userId,
                    'request_id' => $request->request_id,
                    'buyer_id' =>$marketplaceRequest->user_id,
                    'available_material' => $request->offerMaterial,
                    'offer_amount' => $request->offerAmount,
                    'delivery_from' => $request->deliveryFrom,
                    'price' => $request->offerPrice,
                    'delivery_cost' => $request->deliveryCost,
                    'status' => 'Pending',
                    //'sendBy' => 'Supplier'
                ]);

                if ($requestOffer) {
                    // Store the initial offer in RequestOfferMessage
                    RequestOfferMessage::create([
                        'offer_id' => $requestOffer->id,
                        'sender_id' => $userId, // Supplier ID
                        'receiver_id' => $marketplaceRequest->user_id, // Buyer ID
                        'message' => json_encode([
                            'available_material' => $request->offerMaterial,
                            'offer_amount' => $request->offerAmount,
                            'delivery_from' => $request->deliveryFrom,
                            'price' => $request->offerPrice,
                            'delivery_cost' => $request->deliveryCost,
                        ]),
                    ]);
                    $chat =$this->getChatMessages($requestOffer->id);

                    $user =User::find($marketplaceRequest->user_id);

                    if($user){
                        $name = $user->first_name . ' ' . $user->last_name;
                        $email= $user->email;

                        $supportLink = route('frontend.page.buyerContactUs');
                        $requestLink = route('frontend.buyer.requestManagement');

                        $sender_name= Auth::user()->first_name . ' ' . Auth::user()->last_name;

                        $counterOffer = array(
                            'name'          =>   $name,
                            'request_link'  =>   $requestLink,
                            'support_link'  =>   $supportLink,
                            'request_id'    =>   $request->request_id,
                            'role'          =>   'Supplier',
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

                    return response()->json(
                        [
                            'status' => true,
                            'message' => 'Your offer has been sent and recorded in the chat.',
                            'chat'=>$chat
                        ],
                        200
                    );
                }
            }

            return response()->json(
                [
                    'status' => false,
                    'message' => 'Something went wrong! Offer not sent.'
                ],
                200
            );

        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong!', 'message' => $e->getMessage()], 500);
        }
    }



    public function getChatMessages($offerId)
    {
        return RequestOfferMessage::where('offer_id', $offerId)
            ->with(['sender:id,first_name,last_name,profile_img,company_name,job_title',
                    'receiver:id,first_name,last_name,profile_img,company_name,job_title'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->each(function ($message) {
                $message->message = json_decode($message->message, true);
                $message->formatted_created_at = $message->created_at->format('Y-m-d H:i:s');
            });
    }


}
