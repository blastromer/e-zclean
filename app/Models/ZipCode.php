<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZipCode extends Model
{
    protected $fillable = [
        'id',
        'area',
        'state',
        'county',
        'zip_code',
        'type',
        'decommissioned',
        'primary_city',
        'acceptable_cities',
        'unacceptable_cities',
        'timezone',
        'area_codes',
        'world_region',
        'country',
        'latitude',
        'longitude',
        'irs_estimated_population',
        'created_at',
        'updated_at'
    ];
}
