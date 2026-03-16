<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    // Tell Laravel the primary key is NOT 'id'
    protected $primaryKey = 'department_id';
    
    // The data that can be mass-assigned
    protected $fillable = ['department_id', 'department_name', 'location_id'];
}