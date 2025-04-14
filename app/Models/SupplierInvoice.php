<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierInvoice extends Model
{
    use HasFactory;
    protected $table = 'supplier_invoice';
    protected $fillable = [
        'order_id',
        'supplier_id',
        'invoice_url',
    ];
    protected $hidden = [];
    protected $casts = [];


    public function order()
    {
        return $this->belongsTo(OrderList::class, 'order_id', 'id');
    }

}
