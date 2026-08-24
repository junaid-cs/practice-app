<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'company_name',
        'role',
        'applied_at',
        'status',
        'job_url',
        'salary_range',
        'notes',
    ];
}
