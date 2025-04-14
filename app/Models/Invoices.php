<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoices extends Model
{
    use HasFactory;
    protected $table = 'invoices';
    protected $fillable = [
        'supplier_id',
        'buyer_id',
        'invoice_no',
        'invoice_date',
        'total_price',
        'status',
        'order_id'
    ];
    protected $hidden = [];
    protected $casts = [];
}
