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
