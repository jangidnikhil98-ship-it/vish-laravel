<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillingAddress extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'billing_address';
    protected $dates = ['deleted_at'];

     protected $fillable = [
        'user_id',
        'tax_vat_id',
        'company_name',
        'contact_person',
        'street_name',
        'address_info',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'country',
        'country_code',
        'postal_code',
        'phone_number',
        'address_type',
        'landmark',
        'is_primary',
        'is_active',
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
