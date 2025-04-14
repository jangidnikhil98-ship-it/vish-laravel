<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use App\Models\TemporaryBasket;
use App\Models\Products;


class TemporaryBasketController extends Controller
{

    public function basketDataSave(Request $request)
    {
        $product_id = $request->product_id;
        $quantity = $request->quantity;
        $guest_id = Cookie::get('guest_id');
        $amount = $request->amount;
        $product = Products::find($product_id);
        $tradeAmount = $product->trade_price * $quantity;

        if (!$guest_id) {
            $guest_id = Str::uuid();
            Cookie::queue('guest_id', $guest_id, 60 * 24 * 7);
        }

        if (auth()->check()) {
            TemporaryBasket::updateOrCreate(
                ['user_id' => auth()->id(), 'product_id' => $product_id],
                [
                    'quantity' => $quantity,
                    'ip_address' => request()->ip(),
                    'amount' => $amount,
                    'trade_amount' => $tradeAmount,
                ]
            );
        } else {
            TemporaryBasket::updateOrCreate(
                ['guest_id' => $guest_id, 'product_id' => $product_id],
                [
                    'quantity' => $quantity,
                    'ip_address' => request()->ip(),
                    'amount' => $amount,
                    'trade_amount' => $tradeAmount,
                ]
            );
        }
        return response()->json(['success' => 'Item added to basket!']);
    }
}
