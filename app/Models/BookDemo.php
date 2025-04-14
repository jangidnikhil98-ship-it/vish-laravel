<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookDemo extends Model
{
    use HasFactory;
    protected $table = 'book_demo';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'country_code',
        'phone',
        'company_name',
        'job_position',
        'request_reason',
        'demo_date',
        'demo_time',
        'status'
    ];
    protected $hidden = [];
    protected $casts = [];
}
