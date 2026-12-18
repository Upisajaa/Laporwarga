<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageSetting extends Model
{
    protected $fillable = [
        'village_name',
        'village_code',
        'district',
        'regency',
        'province',
        'office_address',
        'phone',
        'email',
        'logo',
    ];
}
