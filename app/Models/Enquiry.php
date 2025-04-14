<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;
    protected $table = 'enquiries';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'image_url',
        'reason_for_contact',
        'message',
        'status',
    ];
    protected $hidden = [];
    protected $casts = [];
}
