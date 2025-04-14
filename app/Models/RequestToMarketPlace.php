<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestToMarketPlace extends Model
{
    use HasFactory;
    protected $table = 'request_to_market_place';
    protected $fillable = [
        'user_id',
        'address_id',
        'material_type',
        'weight',
        'material_stage',
        'dying_condition',
        'additional_requirements',
        'country',
        'region(city)',
        'material_origin',
        'price_recommendation',
        'adddress_id',
        'approved_by',
        'country_latlng',
        'region_latlng'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function address()
    {
       return $this->belongsTo(Address::class,'address_id', 'id');
    }

    public function requestOffers()
    {
       return $this->hasMany(RequestOffer::class, 'request_id', 'id')
                ->where('supplier_id', auth()->id());
    }

}
