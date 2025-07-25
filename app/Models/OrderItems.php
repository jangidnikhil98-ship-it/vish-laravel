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
        'product_name',
        'price',
        'quantity',
        'variation_option',
        'product_size',
        'gift_wrap',
        'back_image',
        'back_text',
        'front_image',
        'front_text'
    ];
    protected $hidden = [];
    protected $casts = [];
}
