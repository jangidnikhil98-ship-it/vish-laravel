<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'company_details';
    protected $dates = ['deleted_at'];

     protected $fillable = [
        'user_id',
        'company_name',
        'street_name',
        'address_info',
        'city',
        'country',
        'country_code',
        'postal_code',
        'phone',
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
