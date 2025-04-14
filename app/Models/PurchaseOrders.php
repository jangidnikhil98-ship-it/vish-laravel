<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrders extends Model
{
    use HasFactory;
    protected $table = 'purchase_orders';
    protected $fillable = [
        'supplier_id',
        'purchase_order_no',
        'order_date',
        'total_price',
        'order_id',
    ];
    protected $hidden = [];
    protected $casts = [];
}