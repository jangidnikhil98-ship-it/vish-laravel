<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderList extends Model
{
    use HasFactory;
    protected $table = 'orders_list';
    protected $fillable = [
        'order_id',
        'user_id',
        'price',
        'trade_price',
        'order_status',
        'payment_status',
        'billing_address_id',
        'delivery_date',
        'receiver_name'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function orderItems()
    {
        return $this->belongsTo(OrderItems::class, 'id','order_id');
    }

    public function orderItemsAdmin()
    {
        return $this->hasMany(OrderItems::class, 'order_id', 'id');
    }

    public function billingAddress()
    {
        return $this->belongsTo(BillingAddress::class, 'billing_address_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function transaction()
    {
        return $this->hasOne(TransactionHistory::class, 'order_id', 'order_id');
    }

}
