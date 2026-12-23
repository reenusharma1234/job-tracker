<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'user_id', 'company_name', 'job_title', 'location', 'job_link',
        'status', 'applied_date', 'interview_date', 'notes',
    ];
}