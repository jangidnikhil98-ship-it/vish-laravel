<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductDetailController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function productDetailPage()
    {
        return view('frontend.buyer.product_details');
    }

    public function searchPage()
    {
        return view('frontend.search');
    }
}
