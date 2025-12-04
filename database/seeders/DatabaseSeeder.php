<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@app.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'two_factor_confirmed_at' => null
            ]
        );

        $this->call(CitySeeder::class);
        // $this->call(WeatherRecordsSeeder::class);
    }
}
