<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\WeatherRecord;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class WeatherRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = City::all();

        if ($cities->isEmpty()) {
            $this->command->info('No cities found. Please run CitySeeder first.');
            return;
        }

        $weatherConditions = [
            ['main' => 'Clear', 'description' => 'clear sky', 'icon' => '01d'],
            ['main' => 'Clouds', 'description' => 'few clouds', 'icon' => '02d'],
            ['main' => 'Clouds', 'description' => 'scattered clouds', 'icon' => '03d'],
            ['main' => 'Clouds', 'description' => 'broken clouds', 'icon' => '04d'],
            ['main' => 'Rain', 'description' => 'light rain', 'icon' => '10d'],
            ['main' => 'Rain', 'description' => 'moderate rain', 'icon' => '10d'],
            ['main' => 'Drizzle', 'description' => 'light intensity drizzle', 'icon' => '09d'],
            ['main' => 'Thunderstorm', 'description' => 'thunderstorm with light rain', 'icon' => '11d'],
            ['main' => 'Snow', 'description' => 'light snow', 'icon' => '13d'],
            ['main' => 'Mist', 'description' => 'mist', 'icon' => '50d'],
        ];

        for ($i = 0; $i < 34; $i++) {
            foreach ($cities as $city) {
                $recordedAt = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
                $condition = $weatherConditions[array_rand($weatherConditions)];

                WeatherRecord::create([
                    'city_id' => $city->id,
                    'temperature' => rand(150, 350) / 10,
                    'feels_like' => rand(150, 350) / 10,
                    'temp_min' => rand(100, 300) / 10,
                    'temp_max' => rand(200, 400) / 10,
                    'pressure' => rand(990, 1025),
                    'humidity' => rand(30, 95),
                    'weather_main' => $condition['main'],
                    'weather_description' => $condition['description'],
                    'weather_icon' => $condition['icon'],
                    'wind_speed' => rand(0, 150) / 10,
                    'wind_deg' => rand(0, 360),
                    'clouds' => rand(0, 100),
                    'recorded_at' => $recordedAt,
                ]);
            }
        }

        $this->command->info('WeatherRecordsSeeder: ' . WeatherRecord::count() . ' records created.');
    }
}
