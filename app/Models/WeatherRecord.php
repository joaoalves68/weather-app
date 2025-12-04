<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class WeatherRecord extends Model
{
    protected $fillable = [
        'city_id',
        'temperature',
        'feels_like',
        'temp_min',
        'temp_max',
        'pressure',
        'humidity',
        'weather_main',
        'weather_description',
        'weather_icon',
        'wind_speed',
        'wind_deg',
        'clouds',
        'recorded_at',
    ];

    protected $appends = [
        'is_day',
        'period',
        'wind_direction_name',
        'weather_emoji',
        'background_gradient',
        'weather_main_translated',
    ];

    protected function casts(): array
    {
        return [
            'temperature' => 'float',
            'feels_like' => 'float',
            'temp_min' => 'float',
            'temp_max' => 'float',
            'wind_speed' => 'float',
            'recorded_at' => 'datetime',
        ];
    }

    /**
     * Determina se é dia ou noite baseado no ícone da API.
     * Ícones terminam com 'd' (day) ou 'n' (night)
     */
    public function getIsDayAttribute(): bool
    {
        return str_ends_with($this->weather_icon, 'd');
    }

    /**
     * Retorna o período do dia em português.
     */
    public function getPeriodAttribute(): string
    {
        return $this->is_day ? 'Dia' : 'Noite';
    }

    /**
     * Retorna a direção do vento por extenso.
     */
    public function getWindDirectionNameAttribute(): string
    {
        $directions = [
            'N' => [337.5, 22.5],
            'NE' => [22.5, 67.5],
            'L' => [67.5, 112.5],
            'SE' => [112.5, 157.5],
            'S' => [157.5, 202.5],
            'SO' => [202.5, 247.5],
            'O' => [247.5, 292.5],
            'NO' => [292.5, 337.5],
        ];

        foreach ($directions as $name => [$min, $max]) {
            if ($this->wind_deg >= $min && $this->wind_deg < $max) {
                return $name;
            }
        }

        return 'N';
    }

    /**
     * Retorna o emoji/ícone baseado na condição climática.
     */
    public function getWeatherEmojiAttribute(): string
    {
        return match($this->weather_main) {
            'Clear' => $this->is_day ? '☀️' : '🌙',
            'Clouds' => '☁️',
            'Rain' => '🌧️',
            'Drizzle' => '🌦️',
            'Thunderstorm' => '⛈️',
            'Snow' => '❄️',
            'Mist', 'Fog', 'Haze' => '🌫️',
            default => '🌡️',
        };
    }

    /**
     * Retorna a classe de gradiente para o background do modal.
     */
    public function getBackgroundGradientAttribute(): string
    {
        if ($this->is_day) {
            return match($this->weather_main) {
                'Clear' => 'from-blue-400 via-blue-300 to-blue-200',
                'Clouds' => 'from-gray-400 via-gray-300 to-gray-200',
                'Rain', 'Drizzle' => 'from-gray-600 via-gray-500 to-gray-400',
                'Thunderstorm' => 'from-gray-800 via-gray-700 to-gray-600',
                'Snow' => 'from-blue-200 via-white to-blue-100',
                default => 'from-blue-400 via-blue-300 to-blue-200',
            };
        } else {
            return match($this->weather_main) {
                'Clear' => 'from-indigo-900 via-indigo-800 to-indigo-700',
                'Clouds' => 'from-gray-800 via-gray-700 to-gray-600',
                'Rain', 'Drizzle' => 'from-gray-900 via-gray-800 to-gray-700',
                'Thunderstorm' => 'from-black via-gray-900 to-gray-800',
                'Snow' => 'from-blue-900 via-blue-800 to-blue-700',
                default => 'from-indigo-900 via-indigo-800 to-indigo-700',
            };
        }
    }

    /**
     * Retorna a tradução da condição climática.
     */
    public function getWeatherMainTranslatedAttribute(): string
    {
        return match($this->weather_main) {
            'Clear' => 'Limpo',
            'Clouds' => 'Nublado',
            'Rain' => 'Chuva',
            'Drizzle' => 'Garoa',
            'Thunderstorm' => 'Tempestade',
            'Snow' => 'Neve',
            'Mist' => 'Névoa',
            'Fog' => 'Neblina',
            'Haze' => 'Neblina',
            default => $this->weather_main,
        };
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function scopeRecent(Builder $query): void
    {
        $query->orderBy('recorded_at', 'desc');
    }

    public function scopeByCity(Builder $query, int $cityId): void
    {
        $query->where('city_id', $cityId);
    }
}
