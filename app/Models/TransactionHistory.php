<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionHistory extends Model
{
    use HasFactory;
    protected $table = 'transaction_histories';
    protected $fillable = [
        'order_id',
        'user_id',
        'payment_id',
        'session_id',
        'card_id',
        'amount',
        'trade_amount',
        'currency',
        'payment_method',
        'payment_status',
        'payment_date',
        'payment_for'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
