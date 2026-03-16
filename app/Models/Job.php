<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    // Tell Laravel the primary key is NOT 'id'
    protected $primaryKey = 'job_id';
    
    // The data that can be mass-assigned
    protected $fillable = ['job_id', 'job_title', 'min_salary', 'max_salary'];
}