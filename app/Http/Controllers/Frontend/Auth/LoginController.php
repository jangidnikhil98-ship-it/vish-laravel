<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function loginForm()
    {
        return view('frontend.auth.loginForm');
    }
    public function loginCheck(Request $request)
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

            return response()->json([
                'success' => true,
                'redirect' => route('frontend.page.dashboard'),
            ]);
        }

        // If authentication fails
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
