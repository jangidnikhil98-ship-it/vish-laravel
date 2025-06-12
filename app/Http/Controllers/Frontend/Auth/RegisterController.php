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
        return view('frontend.auth.register');
    }

    public function create(StoreRegistrationRequest $request)
    {   
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'password' => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ]);
        }

        $user = new User([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'is_email_verify' => 0,
            'is_active' => 1,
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


        // $user->notify(new RegistraionEmail($registrationArr));
        // $user->notify(new RegistraionVerifyEmail($emilArr));
        // Notification::route('mail', env('ADMIN_EMAIL'))
        //     ->notify(new RegistraionEmailAdmin($registrationArrAdmin));
        // return response()->json([
        //     'status' => 'success',
        //     'redirect' => route('frontend.auth.loginForm')
        // ]);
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
}
