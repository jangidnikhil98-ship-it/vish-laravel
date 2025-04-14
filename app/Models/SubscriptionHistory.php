<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionHistory extends Model
{
    use HasFactory;
    protected $table = 'subscription_history';
    protected $fillable = [
        'user_id',
        'amount',
        'plan_name',
        'customer_session_id',
        'subscription_ID',
        'payment_method',
        'payment_status',
        'expire_date',
        'next_payment_date',
        'canceled_date'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
