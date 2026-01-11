<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'user_id',
        'guest_id',
        'status',
        'grand_total',
        'payment_status',
    ];

    /* =====================
     | Relationships
     ===================== */

    public function items()
    {
        return $this->hasMany(OrderItems::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shipping()
    {
        return $this->hasOne(ShippingDetail::class, 'order_id');
    }

    public function payment()
    {
        return $this->hasOne(PaymentDetail::class, 'order_id');
    }
}
