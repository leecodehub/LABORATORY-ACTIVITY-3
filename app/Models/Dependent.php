<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dependent extends Model
{
    // Tell Laravel the primary key is NOT 'id'
    protected $primaryKey = 'dependent_id';
    
    // The data that can be mass-assigned
    protected $fillable = [
        'dependent_id', 
        'first_name', 
        'last_name', 
        'relationship', 
        'employee_id'
    ];
}