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
        'guest_id',
        'product_id',
        'quantity',
        'price',
        'product_type',
        'product_size',
        'front_image_url',
        'back_image_url',
        'front_print_text',
        'back_print_text',
        'product_mode',
    ];
    protected $hidden = [];
    protected $casts = [];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }
    public function productsItems()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id', 'id');
    }

    public function size()
    {
        return $this->belongsTo(ProductSize::class, 'product_size', 'id');
    }
}
