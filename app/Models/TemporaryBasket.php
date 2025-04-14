<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporaryBasket extends Model
{
    use HasFactory;
    protected $table = 'temporary_basket';
    protected $fillable = [
        'product_id',
        'quantity',
        'amount',
        'guest_id',
        'trade_amount',
    ];
    protected $hidden = [];
    protected $casts = [];


    public function order()
    {
        return $this->belongsTo(OrderList::class, 'order_id', 'id');
    }

}