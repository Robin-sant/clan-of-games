<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    protected $table = 'business_settings';
    protected $fillable = [
        'business_name',
        'logo_path',
        'phone',
        'address',
    ];
}
