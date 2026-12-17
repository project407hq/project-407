<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'business_name',
        'service',
        'message',
        'referral_source',
    ];
}
