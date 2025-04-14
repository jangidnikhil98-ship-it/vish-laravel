<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'address';
    protected $dates = ['deleted_at'];

     protected $fillable = [
        'user_id',
        'contact_person',
        'company_name',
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

    public function basket()
    {
        return $this->hasMany(Basket::class, 'address_id', 'id');
    }
}
