<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    // Tell Laravel the primary key is NOT 'id'
    protected $primaryKey = 'country_id';
    
    // Set to false if the ID is not an auto-incrementing integer
    public $incrementing = false;

    // The data that can be mass-assigned
    protected $fillable = ['country_id', 'country_name', 'region_id'];
}