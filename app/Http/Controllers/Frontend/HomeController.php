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
        // Get all products with their images
        $allProducts = Products::with('productImage')
            ->orderBy('created_at', 'desc')
            ->get();

        // Filter products by category
        $birthdayProducts = $allProducts->where('name', 'Birthday');
        $weddingProducts = $allProducts->where('name', 'Wedding Anniversary');
        $fathersDayProducts = $allProducts->where('name', 'Fathers Day');
        $mothersDayProducts = $allProducts->where('name', 'Mothers Day');
        $teachersDayProducts = $allProducts->where('name', 'Teachers Day');
        $trendingProducts = $allProducts->where('name', 'Trending Products');
        $bestsellers = $allProducts->where('name', 'Bestsellers Products');
        $framesProducts = $allProducts->where('name', 'Frames Products');
        $slicesProducts = $allProducts->where('name', 'Slices Products');
        $latestProducts = $allProducts->where('name', 'Latest Products');

        return view('index', compact(
            'birthdayProducts',
            'weddingProducts',
            'fathersDayProducts',
            'mothersDayProducts',
            'teachersDayProducts',
            'trendingProducts',
            'bestsellers',
            'framesProducts',
            'slicesProducts',
            'latestProducts'
        ));
    }
}
