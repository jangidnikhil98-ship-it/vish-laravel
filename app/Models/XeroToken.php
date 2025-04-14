<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class XeroToken extends Model
{
    use HasFactory;
    protected $table = 'xero_tokens';
    protected $fillable = [
        'access_token',
        'refresh_token',
        'user_id',
        'tenant_id',
        'expires_at'
    ];
    protected $hidden = [];
    protected $casts = [];
}
