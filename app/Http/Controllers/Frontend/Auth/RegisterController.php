<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StaticPage;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\Frontend\StoreRegistrationRequest;
use Illuminate\Support\Facades\Hash;
use App\Notifications\RegistraionVerifyEmail;
use App\Notifications\RegistraionEmail;
use App\Notifications\RegistraionEmailAdmin;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;


use Illuminate\Support\Facades\DB;


class RegisterController extends Controller
{
    public function registration(Request $request)
    {
        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();

        $terms = StaticPage::where('slug', 'terms-and-conditions')->first();
        $privacy = StaticPage::where('slug', 'privacy-policy')->first();

        return view('frontend.auth.register', compact('countryList','terms','privacy'));
    }

    public function create(StoreRegistrationRequest $request)
    {
        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'jobTitle' => 'required',
            'companyName' => 'required',
            'phone' => 'required',
            'countryId' => 'required',
            'city' => 'required',
            'password' => 'required',
            'userType' => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ]);
        }

        $countryName = DB::table('countries')->where('id', $request->input('countryId'))->value('name');
        $cityName = DB::table('cities')->where('id', $request->input('city'))->where('country_id', $request->input('countryId'))->value('name');
        if (empty($cityName)) {
            $cityName =  $countryName;
        }

        $countryLatLng = json_encode(getLatLong($countryName));
        $cityLatLng = json_encode(getLatLong($cityName));

        $user = new User([
            'first_name' => $request->input('firstName'),
            'last_name' => $request->input('lastName'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'job_title' => $request->input('jobTitle'),
            'company_name' => $request->input('companyName'),
            'country' => $request->input('countryId'),
            'country_latlng'=>$countryLatLng,
            'city' => $request->input('city'),
            'city_latlng'=>$cityLatLng,
            'phone' => $request->input('phone'),
            'role' => $request->input('userType'),
            'country_code' => $request->input('countryCode'),
            'agreed_to_terms' => $request->input('agreedToTerms') === 'true' ? 1 : 0,
            'agreed_to_marketing' => $request->input('agreedToMarketing') === 'true' ? 1 : 0,
        ]);
        $user->save();
        $token = base64_encode($user->id);
        $name =  $user->first_name . ' ' . $user->last_name;
        $emilArr = array(
            'email' => $request->email,
            'name' => $name,
            'link' => env('APP_URL') . 'account-verify/' . $token,
        );

        $registrationArr = array(
            'email' => $request->email,
            'name' => $name,
            'login_link' => env('APP_URL') . 'login',
            'support_link' => env('APP_URL') . 'contact-us',
        );

        $registrationArrAdmin = array(
            'email' => $request->email,
            'name' => $name,
            'registration_date' => now()->format('Y-m-d'),
            'subscription_plan' => 'Free',
        );


        $user->notify(new RegistraionEmail($registrationArr));
        $user->notify(new RegistraionVerifyEmail($emilArr));

        //$user->notify(new RegistraionEmailAdmin($registrationArrAdmin));

        Notification::route('mail', env('ADMIN_EMAIL'))
        ->notify(new RegistraionEmailAdmin($registrationArrAdmin));
       

        session()->flash('signUpMessage', "Sign-up successful! A verification link has been sent to your email. Please verify your account.");
        return response()->json([
            'status' => 'success',
            'redirect' => route('frontend.auth.loginForm')
        ]);
    }
    public function accountVerify($token)
    {
        if ($token) {
            $uid = base64_decode($token);
            $user = User::find($uid);
            if ($user && !$user->confirmed) {
                $user->update([
                    'is_email_verify' => 1,
                    'email_verified_at' => now(),
                ]);
                return view('frontend.auth.emailVerifySuccessPage')->with('success', "Your account has been verified successfully.");
            }
            return view('frontend.auth.account-verify')->with('error', "Account already verified or invalid token.");
        } else {
            return view('frontend.auth.account-verify')->with('error', "Token mismatch, please try again.");
        }
    }

    /****
     *
     * get cities by country ID
     * getCitiesByCountry
     *
     */

     public function getCitiesByCountry($countryId)
     {
         $mappedCities = DB::table('cities')
             ->where('country_id', $countryId)
             ->select('id', 'name')
             ->get();

         if ($mappedCities->isNotEmpty()) {
             $cities = $mappedCities->map(function ($city) {
                 return [
                     'id' => $city->id,
                     'name' => $city->name,
                 ];
             })->toArray();

             $cities = array_values(array_reduce($cities, function ($carry, $city) {
                 if (!in_array($city['name'], array_column($carry, 'name'))) {
                     $carry[] = $city;
                 }
                 return $carry;
             }, []));

             usort($cities, function ($a, $b) {
                 return strcmp($a['name'], $b['name']);
             });
         } else {
             $countryName = DB::table('countries')->where('id', $countryId)->value('name');

             if ($countryName) {
                 $cities = [
                     [
                         'id' => $countryId,
                         'name' => $countryName,
                     ]
                 ];
             } else {
                 $cities = [];
             }
         }
         return response()->json($cities);
     }

      public function getRegionsByCountry($countryId)
     {
         $mappedRegions = DB::table('states')
             ->where('country_id', $countryId)
             ->select('id', 'name')
             ->get();

         if ($mappedRegions->isNotEmpty()) {
             $regions = $mappedRegions->map(function ($region) {
                 return [
                     'id' => $region->id,
                     'name' => $region->name,
                 ];
             })->toArray();

             $regions = array_values(array_reduce($regions, function ($carry, $region) {
                 if (!in_array($region['name'], array_column($carry, 'name'))) {
                     $carry[] = $region;
                 }
                 return $carry;
             }, []));

             usort($regions, function ($a, $b) {
                 return strcmp($a['name'], $b['name']);
             });
         } else {
             $countryName = DB::table('countries')->where('id', $countryId)->value('name');

             if ($countryName) {
                 $regions = [
                     [
                         'id' => $countryId,
                         'name' => $countryName,
                     ]
                 ];
             } else {
                 $regions = [];
             }
         }
         return response()->json($regions);
     }

}
