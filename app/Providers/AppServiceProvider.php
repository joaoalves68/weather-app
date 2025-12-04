<?php

namespace App\Providers;

use App\Repositories\CityRepository;
use App\Repositories\Contracts\CityRepositoryInterface;
use App\Repositories\Contracts\WeatherRecordRepositoryInterface;
use App\Repositories\WeatherRecordRepository;
use App\Services\OpenWeatherMapService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind Repository Interfaces to Implementations
        $this->app->bind(CityRepositoryInterface::class, CityRepository::class);
        $this->app->bind(WeatherRecordRepositoryInterface::class, WeatherRecordRepository::class);

        $this->app->singleton(OpenWeatherMapService::class);
    }

    public function boot(): void
    {
        //
    }
}
