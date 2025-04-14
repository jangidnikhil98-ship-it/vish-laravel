<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaticPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'slug',
        'content',
        'is_active',
    ];

    // Automatically create a slug if it's not provided
    public static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            if (!$page->slug) {
                $page->slug = str_slug($page->title);
            }
        });
    }
}
