<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    use HasFactory;
    protected $table = 'order_items';
    protected $fillable = [
        'order_id',
        'product_id',
        'address_id',
        'quantity',
        'price',
        'decline_reason',
        'short_description',
        'trade_price',
        'delivery_status',
        'supplier_id',
        'supplier_status',
        'tracking_detail',
        'tracking_number',
        'shipping_date',
        'shipping_cost'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function products()
    {
        return $this->belongsTo(Products::class, 'product_id','id');
    }
    public function favouriteProduct()
    {
        return $this->belongsTo(FavouritesProducts::class, 'product_id','product_id');
    }

    public function order()
    {
        return $this->belongsTo(OrderList::class, 'order_id');
    }
    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id', 'id');
    }

}
