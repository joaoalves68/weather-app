<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            [
                'name' => 'São Paulo',
                'state' => 'SP',
                'latitude' => -23.5505,
                'longitude' => -46.6333,
            ],
            [
                'name' => 'Rio de Janeiro',
                'state' => 'RJ',
                'latitude' => -22.9068,
                'longitude' => -43.1729,
            ],
            [
                'name' => 'Brasília',
                'state' => 'DF',
                'latitude' => -15.8267,
                'longitude' => -47.9218,
            ],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['name' => $city['name'], 'state' => $city['state']],
                $city
            );
        }
    }
}
