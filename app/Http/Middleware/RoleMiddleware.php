<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('frontend.auth.loginForm')->with('error', 'Please log in to access this page.');
        }
        if ($role === 'buyer' && !in_array($user->role, ['buyer', 'both'])) {
            Auth::logout();
            return redirect()->route('frontend.auth.loginForm')->with('error', 'Unauthorized access.');
        }

        if ($role === 'supplier' && !in_array($user->role, ['supplier', 'both'])) {
            Auth::logout();
            return redirect()->route('frontend.auth.loginForm')->with('error', 'Unauthorized access.');
        }

        return $next($request);
    }
}
