<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Basket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class BasketController extends Controller
{

    public function basketDataSave(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_type' => 'required|in:frame,slice', // Adjust based on your product types
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'size' => 'required|string',
            'variation' => 'required|in:one_side,both_sides',
            'gift_wrapping' => 'required|in:yes,no',
            'front_message' => 'required|string|max:255',
            'back_message' => 'nullable|string|max:255',
            'front_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'back_image' => 'nullable|required_if:variation,both_sides|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle file uploads
            $frontImagePath = $request->file('front_image')->store('product_customizations', 'public');

            $backImagePath = null;
            if ($request->hasFile('back_image')) {
                $backImagePath = $request->file('back_image')->store('product_customizations', 'public');
            }

            // Create new basket item
            $basketItem = new Basket(); // Replace with your actual model name

            $guest_id = Cookie::get('guest_id');
            if (!$guest_id) {
                $guest_id = Str::uuid();
                Cookie::queue('guest_id', $guest_id, 60 * 24 * 7);
            }
            if (Auth::check()) {
                $guest_id = null;
            }
            $basketItem->product_id = $validatedData['product_id'];
            $basketItem->quantity = $validatedData['quantity'];
            $basketItem->price = $validatedData['price'];
            $basketItem->product_type = $validatedData['product_type'];
            $basketItem->product_size = $validatedData['size'];
            $basketItem->front_image_url = $frontImagePath;
            $basketItem->back_image_url = $backImagePath;
            $basketItem->front_print_text = $validatedData['front_message'];
            $basketItem->back_print_text = $validatedData['back_message'] ?? null;
            $basketItem->product_mode = 'basket';
            $basketItem->guest_id = $guest_id;
            $basketItem->user_id = Auth::user()->id ?? null;
            $basketItem->variation_option = $validatedData['variation'];
            $basketItem->gift_wrap = $validatedData['gift_wrapping'];

            // If you have user authentication, associate with current user
            if (auth()->check()) {
                $basketItem->user_id = auth()->id();
            }

            $basketItem->save();

            return response()->json([
                'success' => true,
                'message' => 'Product added to basket successfully',
                'cart_count' => auth()->check() ? auth()->user()->basketItems()->count() : 0
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add product to basket: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'basket_id' => 'required|integer|exists:basket,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $basket = Basket::find($request->basket_id);
        $basket->quantity = $request->quantity;
        $basket->price = $basket->productsItems->price * $request->quantity;
        $basket->save();

        // Recalculate total basket amount
        $totalAmount = Basket::where(function ($query) {
            Auth::check()
                ? $query->where('user_id', Auth::id())
                : $query->where('guest_id', Cookie::get('guest_id'));
        })->sum(\DB::raw('price'));

        return response()->json([
            'success' => true,
            'quantity' => $basket->quantity,
            'item_total' => number_format($basket->price, 2),
            'total_amount' => number_format($totalAmount, 2),
        ]);
    }

    public function delete(Request $request)
    {
        $basket = Basket::where('id', $request->basket_id)
            ->where(function ($query) {
                if (Auth::check()) {
                    $query->where('user_id', Auth::id());
                } else {
                    $query->where('guest_id', Cookie::get('guest_id'));
                }
            })
            ->first();

        if ($basket) {
            $basket->delete();

            // Calculate new total amount
            $totalAmount = Basket::with('productsItems')
                ->where(function ($query) {
                    if (Auth::check()) {
                        $query->where('user_id', Auth::id());
                    } else {
                        $query->where('guest_id', Cookie::get('guest_id'));
                    }
                })
                ->get()
                ->sum(function ($item) {
                    return ($item->productsItems->price ?? 0) * ($item->quantity ?? 1);
                });

            // Get updated basket count
            $basketCount = Basket::where('product_mode', 'basket')
                ->where(function ($query) {
                    if (Auth::check()) {
                        $query->where('user_id', Auth::id());
                    } else {
                        $query->where('guest_id', Cookie::get('guest_id'));
                    }
                })
                ->count();

            return response()->json([
                'success' => true,
                'total_amount' => number_format($totalAmount, 2),
                'basket_count' => $basketCount
            ]);
        }

        return response()->json(['success' => false]);
    }
}
