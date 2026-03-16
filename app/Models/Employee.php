<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Tell Laravel the primary key is NOT 'id'
    protected $primaryKey = 'employee_id';
    
    // The data that can be mass-assigned
    protected $fillable = [
        'employee_id', 
        'first_name', 
        'last_name', 
        'email', 
        'phone_number', 
        'hire_date', 
        'job_id', 
        'salary', 
        'manager_id', 
        'department_id'
    ];
}