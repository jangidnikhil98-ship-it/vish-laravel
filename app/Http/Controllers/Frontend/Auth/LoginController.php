<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Services\XeroService;
use Illuminate\Support\Facades\Cookie;
use App\Models\TemporaryBasket;
use App\Models\Basket;
use App\Models\Address;

class LoginController extends Controller
{
    protected $xeroService;

    public function __construct(XeroService $xeroService)
    {
        $this->xeroService = $xeroService;
    }

    public function loginForm()
    {
        return view('frontend.auth.loginForm');
    }
    public function loginCheck(Request $request, XeroService $xeroService)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->is_email_verify == 0) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is not verified yet. Please verify your email.'
                ], 403);
            }
            if ($user->is_active == 0) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is inactive. Please contact support.'
                ], 404);
            }
            $user->update(['last_login_at' => now()]);
            // if (empty(Auth::user()->xero_contact_id)) {
            //     try {
            //         if (Auth::user()->role === 'both' || Auth::user()->role === 'supplier') {
            //             $contactData = [
            //                 'Contacts' => [
            //                     [
            //                         'Name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
            //                         'EmailAddress' => Auth::user()->email,
            //                     ]
            //                 ]
            //             ];
            //         } elseif (Auth::user()->role === 'buyer')
            //             $contactData = [
            //                 'Contacts' => [
            //                     [
            //                         'Name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
            //                         'EmailAddress' => Auth::user()->email,
            //                         'IsCustomer' => true,
            //                     ]
            //                 ]
            //             ];
            //         $newContact = $xeroService->createContact($contactData);
            //         if (null !== $newContact->getContacts()[0]->getContactId()) {
            //             $contactId = $newContact->getContacts()[0]->getContactId();
            //             $user = Auth::user();
            //             $user->xero_contact_id = $contactId;
            //             $user->save();
            //         }
            //     } catch (\Exception $e) {
            //         return response()->json([
            //             'success' => false,
            //             'message' => 'Error syncing with Xero: ' . $e->getMessage()
            //         ], 500);
            //     }
            // }

            $guest_id = Cookie::get('guest_id');
            if ($guest_id) {
                $guestItems = TemporaryBasket::where('guest_id', $guest_id)->get();
                if ($guestItems && $guestItems->isNotEmpty() && Auth::check()) {
                $userDefaultAddress = Address::where('user_id', Auth::user()->id)
                ->where('is_primary', '1')
                ->first();

                foreach ($guestItems as $item) {
                Basket::create([
                    'user_id' => Auth::user()->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'amount' => $item->amount,
                    'trade_amount' => $item->trade_amount,
                    'product_mode' => 'buy_now',
                    'address_id' => $userDefaultAddress['id'] ?? null,
                ]);
                    $item->delete();
                     
                }
            }
        }


            session()->flash('loginScucessMessage', "Login successful!");
            if ($user->role === 'buyer') {
                return response()->json([
                    'success' => true,
                    'redirect' => route('frontend.buyer.home'),
                ]);
            } else if ($user->role === 'supplier') {
                return response()->json([
                    'success' => true,
                    'redirect' => route('frontend.supplier.home'),
                ]);
            } else if ($user->role === 'both') {
                return response()->json([
                    'success' => true,
                    'redirect' => route('frontend.supplier.home'),
                ]);
            }
        }
        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials, please try again.'
        ], 401);
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect()
            ->route('frontend.auth.loginForm')
            ->with('status', 'User has been logged out!');
    }
}
