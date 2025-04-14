<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavouritesProducts extends Model
{
    use HasFactory;
    protected $table = 'favourites_products';
    protected $fillable = [
        'user_id',
        'product_id',
    ];
    protected $hidden = [];
    protected $casts = [];

    public function favouritesProducts()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }
}
