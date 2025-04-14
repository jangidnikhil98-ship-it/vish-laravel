<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'supplier_id',
        'buyer_id',
        'available_material',
        'offer_amount',
        'delivery_from',
        'price',
        'delivery_cost',
        'status',
        'sendBy'
    ];

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }


}
