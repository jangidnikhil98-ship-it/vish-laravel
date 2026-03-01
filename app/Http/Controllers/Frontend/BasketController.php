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
            'size_id' => 'required|exists:product_sizes,id',
            'variation' => 'required|in:one_side,both_sides',
            'front_message' => 'required|string|max:255',
            'back_message' => 'nullable|string|max:255',
            'front_image_url' => 'required|string',
            'back_image_url' => 'nullable|string',
        ]);

        try {

            $size = ProductSize::where('id', $validatedData['size_id'])
                ->where('product_id', $validatedData['product_id']) // 🔥 VERY IMPORTANT SECURITY FIX
                ->firstOrFail();

            $finalPrice = $size->price;

            if ($size->discount > 0) {
                $finalPrice -= ($size->price * $size->discount / 100);
            }

            // Guest logic
            $guest_id = Cookie::get('guest_id');

            if (!$guest_id) {
                $guest_id = Str::uuid();
                Cookie::queue('guest_id', $guest_id, 60 * 24 * 7);
            }

            if (Auth::check()) {
                $guest_id = null;
            }

            Basket::create([
                'product_id' => $validatedData['product_id'],
                'quantity' => $validatedData['quantity'],
                'price' => $finalPrice,
                'product_type' => $validatedData['product_type'],
                'product_size' => $size->value,
                'front_image_url' => $validatedData['front_image_url'],
                'back_image_url' => $validatedData['back_image_url'] ?? null,
                'front_print_text' => $validatedData['front_message'],
                'back_print_text' => $validatedData['back_message'] ?? null,
                'product_mode' => 'basket',
                'guest_id' => $guest_id,
                'user_id' => Auth::id(),
            ]);

            $redirectUrl = null;

            if ($request->buy_now == 1) {
                $redirectUrl = route('frontend.page.productCheckout');
            }

            // ✅ Recalculate basket
            $basketQuery = Basket::where('product_mode', 'basket')
                ->when(Auth::check(), function ($q) {
                    $q->where('user_id', Auth::id());
                }, function ($q) use ($guest_id) {   // ✅ use variable
                    $q->where('guest_id', $guest_id);
                });


            $basketCount = $basketQuery->count();

            $totalAmount = $basketQuery
                ->selectRaw('SUM(price * quantity) as total')
                ->value('total');

            $latestItem = Basket::with(['product.productImage', 'size'])
                ->where('product_mode', 'basket')
                ->where(function ($q) use ($guest_id) {
                    Auth::check()
                        ? $q->where('user_id', Auth::id())
                        : $q->where('guest_id', $guest_id);
                })
                ->orderByDesc('id')
                ->first();


            return response()->json([
                'success' => true,
                'redirect_url' => $redirectUrl,
                'message' => 'Product added to basket',
                'basketCount' => $basketCount,
                'totalAmount' => number_format($totalAmount, 2),

                // ✅ NEW ITEM DATA
                'item' => [
                    'id' => $latestItem->id,
                    'name' => $latestItem->product->product_name,
                    'price' => number_format($latestItem->price, 2),
                    'quantity' => $latestItem->quantity,
                    'total' => number_format($latestItem->price * $latestItem->quantity, 2),
                    'size' => $latestItem->size->label ?? 'N/A',
                    'image' => optional($latestItem->product->productImage->first())->image_url
                        ? asset('storage/' . $latestItem->product->productImage->first()->image_url)
                        : asset('img/no-image.png')
                ]
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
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
