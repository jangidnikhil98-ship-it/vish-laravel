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
        $validatedData = $request->validate([

            'product_id' => 'required|exists:products,id',
            'product_type' => 'required',
            'quantity' => 'required|integer|min:1',
            'size' => 'required|exists:product_sizes,id',

            'variation' => 'required|in:one_side,both_sides',

            'front_message' => 'required|string|max:255',
            'back_message' => 'nullable|string|max:255',

            // ✅ Use URL instead of file
            'front_image_url' => 'required|string',
            'back_image_url' => 'nullable|string',
        ]);

        try {

            $size = ProductSize::findOrFail($validatedData['size']);

            // Price calculation
            $finalPrice = $size->price;

            if ($size->discount > 0) {
                $finalPrice -= ($size->price * $size->discount / 100);
            }

            $totalPrice = $finalPrice * $validatedData['quantity'];

            // Guest ID
            $guest_id = Cookie::get('guest_id');

            if (!$guest_id) {
                $guest_id = Str::uuid();
                Cookie::queue('guest_id', $guest_id, 60 * 24 * 7);
            }

            if (Auth::check()) {
                $guest_id = null;
            }

            // Create basket
            $basketItem = new Basket();

            $basketItem->product_id = $validatedData['product_id'];
            $basketItem->quantity = $validatedData['quantity'];
            $basketItem->price = $finalPrice;

            $basketItem->product_type = $validatedData['product_type'];
            $basketItem->product_size = $size->id;

            // ✅ Store path/URL only
            $basketItem->front_image_url = $validatedData['front_image_url'];
            $basketItem->back_image_url = $validatedData['back_image_url'] ?? null;

            $basketItem->front_print_text = $validatedData['front_message'];
            $basketItem->back_print_text = $validatedData['back_message'] ?? null;

            $basketItem->product_mode = 'basket';
            $basketItem->guest_id = $guest_id;
            $basketItem->user_id = Auth::id();

            $basketItem->save();

            $redirectUrl = null;

            if ($request->buy_now == 1) {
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
                'message' => 'Error: ' . $e->getMessage()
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

    public function productcastImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:512'
        ]);

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $name = time() . '_' . uniqid() . '.jpg';

            $path = $image->storeAs('product_customizations', $name, 'public');

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Upload failed'
        ]);
    }
}
