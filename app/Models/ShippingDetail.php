<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShippingDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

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
        'pincode'
    ];

    public $timestamps = true;
}
