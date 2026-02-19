<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $csv = array_map('str_getcsv', file(database_path('data/property-data.csv')));
        $header = array_shift($csv);

        foreach ($csv as $row) {
            Property::create([
                'name'      => $row[0],
                'price'     => (int) $row[1],
                'bedrooms'  => (int) $row[2],
                'bathrooms' => (int) $row[3],
                'storeys'   => (int) $row[4],
                'garages'   => (int) $row[5],
            ]);
        }
    }
}
