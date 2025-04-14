<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspirations extends Model
{
    use HasFactory;
    protected $table = 'inspirations';
    protected $fillable = [
        'title',
        'description',
        'author',
        'image',
        'is_active',
    ];
    protected $hidden = [];
    protected $casts = [];
}
