<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSize extends Model
{
    use HasFactory;
    protected $table = 'product_sizes';
    protected $fillable = [
        'product_id',
        'label',
        'value',
        'price',
        'discount',
        'price',
        'is_default',
        'final_price'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
