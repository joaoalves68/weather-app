<?php

namespace App\DTOs;

use Carbon\Carbon;

class WeatherDataDTO
{
    /**
     * Create a new DTO instance.
     */
    public function __construct(
        public readonly int $cityId,
        public readonly float $temperature,
        public readonly float $feelsLike,
        public readonly float $tempMin,
        public readonly float $tempMax,
        public readonly int $pressure,
        public readonly int $humidity,
        public readonly string $weatherMain,
        public readonly string $weatherDescription,
        public readonly string $weatherIcon,
        public readonly float $windSpeed,
        public readonly int $windDeg,
        public readonly int $clouds,
        public readonly Carbon $recordedAt,
    ) {}

    /**
     * Create DTO from OpenWeatherMap API response.
     *
     * @param array<string, mixed> $data
     * @param int $cityId
     * @return self
     */
    public static function fromApiResponse(array $data, int $cityId): self
    {
        return new self(
            cityId: $cityId,
            temperature: $data['main']['temp'] - 273.15,
            feelsLike: $data['main']['feels_like'] - 273.15,
            tempMin: $data['main']['temp_min'] - 273.15,
            tempMax: $data['main']['temp_max'] - 273.15,
            pressure: $data['main']['pressure'],
            humidity: $data['main']['humidity'],
            weatherMain: $data['weather'][0]['main'],
            weatherDescription: $data['weather'][0]['description'],
            weatherIcon: $data['weather'][0]['icon'],
            windSpeed: $data['wind']['speed'] ?? 0.0,
            windDeg: $data['wind']['deg'] ?? 0,
            clouds: $data['clouds']['all'] ?? 0,
            recordedAt: Carbon::createFromTimestamp($data['dt'])->setTimezone('America/Sao_Paulo'),
        );
    }

    /**
     * Convert DTO to array for database insertion.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'city_id' => $this->cityId,
            'temperature' => round($this->temperature, 2),
            'feels_like' => round($this->feelsLike, 2),
            'temp_min' => round($this->tempMin, 2),
            'temp_max' => round($this->tempMax, 2),
            'pressure' => $this->pressure,
            'humidity' => $this->humidity,
            'weather_main' => $this->weatherMain,
            'weather_description' => $this->weatherDescription,
            'weather_icon' => $this->weatherIcon,
            'wind_speed' => round($this->windSpeed, 2),
            'wind_deg' => $this->windDeg,
            'clouds' => $this->clouds,
            'recorded_at' => $this->recordedAt,
        ];
    }
}
