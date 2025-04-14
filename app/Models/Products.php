<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Products extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'products';
    protected $fillable = [
        'user_id',
        'company_name',
        'pc_id',
        'sku',
        'lca_carbon',
        'lca_water',
        'material_type',
        'lca_chemical',
        'product_type',
        'fabric_name',
        'product_name',
        'fabric_type',
        'fabric_formation',
        'fabric_pattern',
        'yarn_name',
        'fibre_type',
        'fibre_name_1',
        'fibre_1_percentage',
        'fibre_name_2',
        'fibre_2_percentage',
        'fibre_name_3',
        'fibre_3_percentage',
        'fibre_name_4',
        'fibre_4_percentage',
        'fibre_name_5',
        'fibre_5_percentage',
        'weight',
        'price',
        'trade_price',
        'discount',
        'currency',
        'colour',
        'dyed',
        'depth_of_shade',
        'country_of_origin',
        'material_certification_1',
        'material_certification_2',
        'material_certification_3',
        'minimum_order_quantity',
        'stock_quantity',
        'sample_offering',
        'sample_order_quantity',
        'sample_price',
        'wash_dry_clean',
        'tumble_dry',
        'iron_temperature',
        'bleaching',
        'additional_cleaning_instructions',
        'location_country',
        'location_city_region',
        'comment_for_approval',
        'status',
        'location_countrylatlag',
        'location_city_regionlatlang',
        'width',
        'description',
        'stretch'
    ];
    protected $hidden = [];
    protected $casts = [];

    public function productImage()
    {
       return $this->hasMany(ProductImages::class, 'product_id', 'id');
    }

    public function favouriteProduct()
    {
        return $this->hasOne(FavouritesProducts::class, 'product_id', 'id')
                ->where('user_id', auth()->id());
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
