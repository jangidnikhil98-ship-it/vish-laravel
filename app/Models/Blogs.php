<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    use HasFactory;
    protected $table = 'blogs';
    protected $fillable = [
        'title',
        'description',
        'author',
        'image',
        'published_at',
        'date',
        'is_active',
    ];
    protected $hidden = [];
    protected $casts = [];
}
