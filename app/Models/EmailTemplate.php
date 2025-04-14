<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class EmailTemplate extends Model
{
    public $table = "email_template";
    
   
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name','subject', 'content','type','is_active'];
    
    /**
     * @return bool
     */
    public function isActive()
    {
        return $this->status;
    } 
   
}
