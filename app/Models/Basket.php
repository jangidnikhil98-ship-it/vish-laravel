<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Basket extends Model
{
    use HasFactory;
    protected $table = 'basket';
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'amount',
        'trade_amount',
        'address_id'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function productsItems()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id', 'id');
    }
}
