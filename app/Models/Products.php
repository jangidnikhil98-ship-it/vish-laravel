<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Products extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'products';
    protected $fillable = [
        'sku',
        'product_type',
        'product_name',
        'product_name_slug',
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


    protected static function booted()
    {
        static::saved(fn() => Cache::forget('homepage_html'));
        static::deleted(fn() => Cache::forget('homepage_html'));
    }


    public function productImage()
    {
        return $this->hasMany(ProductImages::class, 'product_id', 'id')->select('id', 'product_id', 'image_url')->where('image_type', 2);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImages::class, 'product_id', 'id')
            ->select('id', 'product_id', 'image_url','image_type')
            ->where('image_type', 1);
    }


    public function productRatting()
    {
        return $this->hasMany(Ratting::class, 'product_id', 'id');
    }
    public function sizes()
    {
        return $this->hasMany(ProductSize::class, 'product_id');
    }

    public function defaultSize()
    {
        return $this->hasOne(ProductSize::class, 'product_id', 'id')
            ->select('id', 'product_id', 'price', 'final_price')
            ->where('is_default', 1);
    }
}
