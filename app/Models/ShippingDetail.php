<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingDetail extends Model
{
    use HasFactory;

    protected $table = 'shipping_details';

    protected $fillable = [
        'order_id',
        'user_id',
        'guest_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'apartment',
        'city',
        'state',
        'pincode',
        'is_save',
    ];

    public $timestamps = true;

    /* =====================
     | Relationships
     ===================== */

    public function order()
    {
        return $this->belongsTo(Orders::class, 'order_id');
    }
}
