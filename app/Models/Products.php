<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Products extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'products';
    protected $fillable = [
        'sku',
        'product_type',
        'product_name',
        'description',
        'weight',
        'price',
        'discount',
        'width',
        'height',
        'stock_quantity',
        'status',
        'product_type',
        'product_for',
    ];
    protected $hidden = [];
    protected $casts = [];

    public function productImage()
    {
        return $this->hasMany(ProductImages::class, 'product_id', 'id');
    }

    public function favouriteProduct()
    {
        return $this->hasOne(FavouritesProducts::class, 'product_id', 'id')
            ->where('user_id', auth()->id());
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function mainImage()
    {
        return $this->hasOne(ProductImages::class, 'product_id')->where('image_type', 1);
    }
}
