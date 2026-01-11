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
        'status',
        'grand_total',
        'quantity',
        'payment_status',
        'guest_id'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function items()
    {
        return $this->hasMany(OrderItems::class, 'order_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
