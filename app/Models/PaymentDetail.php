<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasFactory;
    protected $table = 'payment_details';
    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'razorpay_order_id',
        'razorpay_payment_id',
        'status',
        'payment_details'
    ];
    protected $hidden = [];
    protected $casts = [];
}
