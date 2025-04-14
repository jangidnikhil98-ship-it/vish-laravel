<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMediaLibrary extends Model
{
    use HasFactory;
    protected $table = 'products_media_library';
    protected $fillable = [
        'user_id',
        'image',
        'image_name',
    ];
    protected $hidden = [];
    protected $casts = [];
}
