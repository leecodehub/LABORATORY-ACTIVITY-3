<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    // Tell Laravel the primary key is NOT 'id'
    protected $primaryKey = 'location_id';

    // The data that can be mass-assigned
    protected $fillable = [
        'location_id', 
        'street_address', 
        'postal_code', 
        'city', 
        'state_province', 
        'country_id'
    ];
}