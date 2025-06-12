<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        $products = Products::with('productImage')
            ->orderBy('created_at', 'desc')->get();
        return view('index', compact('products'));
    }
}
