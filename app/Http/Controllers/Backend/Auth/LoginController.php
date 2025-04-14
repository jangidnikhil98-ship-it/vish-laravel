<?php

namespace App\Http\Controllers\Backend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('backend.auth.login');
    }

    public function login(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            // Add other fields like 'captcha' or 'image' if needed
        ]);

        // Attempt to authenticate the user
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            // Check if the user role is admin (role 1)
            if ($user->role == 'super_admin') {
                return response()->json([
                    'success' => true,
                    'redirect_url' => route('admin.dashboard'),
                    'message' => 'You are logged in as Admin!'
                ]);
            }

            // Handle other roles or logic if needed
            return response()->json([
                'success' => false,
                'message' => 'Access restricted to administrators.'
            ]);
        }

        // If authentication fails, return an error message
        return response()->json([
            'success' => false,
            'message' => 'Incorrect email or password.'
        ]);
    }


    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect()
            ->route('admin.auth.showLoginForm')
            ->with('status', 'User has been logged out!');
    }
}
