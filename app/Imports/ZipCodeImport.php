<?php

namespace App\Imports;

use App\Models\ZipCode;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ZipCodeImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return ZipCode|null
     */
    public function model(array $row)
    {
        // dd($row);

        return new ZipCode([
           'area' => 3,
           'state' => $row['state'],
           'county' => $row['county'],
           'zip_code' => $row['zip'],
           'type' => $row['type'],
           'decommissioned' => $row['decommissioned'],
           'primary_city' => $row['primary_city'],
           'acceptable_cities' => $row['acceptable_cities'],
           'unacceptable_cities' => $row['unacceptable_cities'],
           'timezone' => $row['timezone'],
           'area_codes' => $row['area_codes'],
           'world_region' => $row['world_region'],
           'country' => $row['country'],
           'latitude' => $row['latitude'],
           'longitude' => $row['longitude'],
           'irs_estimated_population' => $row['irs_estimated_population']
        ]);
    }

}