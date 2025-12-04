<?php

namespace App\Services;

use App\DTOs\WeatherDataDTO;
use App\Models\City;
use App\Models\WeatherRecord;
use App\Repositories\Contracts\CityRepositoryInterface;
use App\Repositories\Contracts\WeatherRecordRepositoryInterface;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        private readonly CityRepositoryInterface $cityRepository,
        private readonly WeatherRecordRepositoryInterface $weatherRecordRepository,
        private readonly OpenWeatherMapService $openWeatherMapService,
    ) {}

    /**
     * Fetch and store weather data for all cities.
     *
     * @return int Number of records created
     */
    public function fetchAndStoreWeatherForAllCities(): int
    {
        $cities = $this->cityRepository->all();
        $recordsCreated = 0;

        Log::info("Starting weather data fetch for all cities", [
            'total_cities' => $cities->count(),
        ]);

        foreach ($cities as $city) {
            try {
                $record = $this->fetchAndStoreWeatherForCity($city);

                if ($record !== null) {
                    $recordsCreated++;
                }
            } catch (\Exception $e) {
                Log::error("Failed to fetch weather for city", [
                    'city' => $city->name,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        Log::info("Finished weather data fetch", [
            'records_created' => $recordsCreated,
        ]);

        return $recordsCreated;
    }

    /**
     * Fetch and store weather data for a specific city.
     *
     * @param City $city
     * @return WeatherRecord|null
     */
    public function fetchAndStoreWeatherForCity(City $city): ?WeatherRecord
    {
        try {
            $apiData = $this->openWeatherMapService->getCurrentWeather(
                $city->latitude,
                $city->longitude
            );

            $weatherDto = WeatherDataDTO::fromApiResponse($apiData, $city->id);

            if ($this->weatherRecordRepository->exists($city->id, $weatherDto->recordedAt)) {
                Log::info("Weather record already exists, skipping", [
                    'city' => $city->name,
                    'recorded_at' => $weatherDto->recordedAt->toDateTimeString(),
                ]);

                return null;
            }

            $record = $this->weatherRecordRepository->create($weatherDto->toArray());

            Log::info("Weather record created successfully", [
                'city' => $city->name,
                'record_id' => $record->id,
                'temperature' => $record->temperature,
            ]);

            return $record;

        } catch (\Exception $e) {
            Log::error("Error processing weather data for city", [
                'city' => $city->name,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
