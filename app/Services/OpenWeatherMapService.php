<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class OpenWeatherMapService
{
    private Client $client;
    private string $apiKey;
    private string $baseUrl;

    /**
     * Create a new service instance.
     */
    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 10,
            'connect_timeout' => 5,
        ]);

        $this->apiKey = config('services.openweathermap.api_key');
        $this->baseUrl = config('services.openweathermap.base_url');
    }

    /**
     * Get current weather data for a specific location.
     *
     * @param float $lat
     * @param float $lon
     * @return array<string, mixed>
     * @throws \Exception
     */
    public function getCurrentWeather(float $lat, float $lon): array
    {
        try {
            $url = "{$this->baseUrl}/weather";

            Log::info("Fetching weather data", [
                'latitude' => $lat,
                'longitude' => $lon,
                'url' => $url,
            ]);

            $response = $this->client->get($url, [
                'query' => [
                    'lat' => $lat,
                    'lon' => $lon,
                    'appid' => $this->apiKey,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            Log::info("Weather data fetched successfully", [
                'latitude' => $lat,
                'longitude' => $lon,
                'temperature' => $data['main']['temp'] ?? null,
            ]);

            return $data;

        } catch (GuzzleException $e) {
            Log::error("Failed to fetch weather data from API", [
                'latitude' => $lat,
                'longitude' => $lon,
                'error' => $e->getMessage(),
            ]);

            throw new \Exception("Failed to fetch weather data: " . $e->getMessage(), 0, $e);
        }
    }
}
