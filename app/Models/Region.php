<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    // Tell Laravel the primary key is NOT 'id'
    protected $primaryKey = 'region_id';
    
    // If you want to use mass assignment
    protected $fillable = ['region_id', 'region_name'];
}