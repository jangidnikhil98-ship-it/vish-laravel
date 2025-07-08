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

    // Define the types you want to filter and their variable names
    $productTypes = [
        'birthdayProducts' => 'Birthday',
        'weddingProducts' => 'Birthday',
        'fathersDayProducts' => 'Birthday',
        'mothersDayProducts' => 'Birthday',
        'teachersDayProducts' => 'Birthday',
        'trendingProducts' => 'Birthday',
        'bestsellers' => 'Birthday',
        'framesProducts' => 'Birthday',
        'slicesProducts' => 'Birthday',
        'latestProducts' => 'Birthday',
    ];

    // Filter and limit the products
    $filteredProducts = [];
    foreach ($productTypes as $key => $type) {
        $filteredProducts[$key] = $allProducts->where('product_type', $type)->take(8);
    }

    // Pass all filtered products to the view
    return view('index', $filteredProducts);
}

}
