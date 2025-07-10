<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ratting extends Model
{
    use HasFactory;
    protected $table = 'ratting';
    protected $fillable = [
        'user_id',
        'product_id',
        'last_name',
        'first_name',
        'rating',
        'comment',
    ];
    protected $hidden = [];
    protected $casts = [];
}
