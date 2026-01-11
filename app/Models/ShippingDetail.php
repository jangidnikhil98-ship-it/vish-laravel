<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingDetail extends Model
{
    use HasFactory;

    protected $table = 'shipping_details';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'order_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'apartment',
        'city',
        'state',
        'state',
        'pincode',
        'is_save',
        'user_id'
    ];

    public $timestamps = true;
}
