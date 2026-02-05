<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Basket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use App\Models\ProductSize;

class BasketController extends Controller
{

    public function basketDataSave(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_type' => 'required',
            'quantity' => 'required|integer|min:1',
            'size' => 'required|exists:product_sizes,id',
            'variation' => 'required|in:one_side,both_sides',
            'front_message' => 'required|string|max:255',
            'back_message' => 'nullable|string|max:255',
            'front_image' => 'required|image|mimes:jpeg,png,jpg,gif',
            'back_image' => 'nullable|required_if:variation,both_sides|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {

            $size = ProductSize::findOrFail($validatedData['size']);
            $finalPrice = $size->price;
            if ($size->discount > 0) {
                $finalPrice = $size->price - ($size->price * $size->discount / 100);
            }

            $totalPrice = $finalPrice * $validatedData['quantity'];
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
            $basketItem->price = $finalPrice;
            $basketItem->product_type = $validatedData['product_type'];
            $basketItem->product_size = $size->id;
            $basketItem->front_image_url = $frontImagePath;
            $basketItem->back_image_url = $backImagePath;
            $basketItem->front_print_text = $validatedData['front_message'];
            $basketItem->back_print_text = $validatedData['back_message'] ?? null;
            $basketItem->product_mode = 'basket';
            $basketItem->guest_id = $guest_id;
            $basketItem->user_id = Auth::user()->id ?? null;

            // If you have user authentication, associate with current user
            if (auth()->check()) {
                $basketItem->user_id = auth()->id();
            }

            $basketItem->save();
            $redirectUrl = null;

            if ($request->has('buy_now') && $request->buy_now == 1) {
                $redirectUrl = route('frontend.page.productCheckout');
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to basket successfully',
                'redirect_url' => $redirectUrl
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
            'basket_id' => 'required|exists:basket,id',
            'quantity'  => 'required|integer|min:1',
        ]);

        $basket = Basket::with('product')->findOrFail($request->basket_id);

        // ✅ Update ONLY quantity
        $basket->quantity = $request->quantity;
        $basket->save();

        // ✅ Item total = unit price × quantity
        $itemTotal = $basket->price * $basket->quantity;

        // ✅ Recalculate basket total
        $totalAmount = Basket::where('product_mode', 'basket')
            ->where(function ($query) {
                if (Auth::check()) {
                    $query->where('user_id', Auth::id());
                } else {
                    $query->where('guest_id', Cookie::get('guest_id'));
                }
            })
            ->get()
            ->sum(fn($item) => $item->price * $item->quantity);

        return response()->json([
            'success'       => true,
            'quantity'      => $basket->quantity,
            'item_total'    => number_format($itemTotal, 2),
            'total_amount'  => number_format($totalAmount, 2),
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
