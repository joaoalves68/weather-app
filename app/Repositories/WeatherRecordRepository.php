<?php

namespace App\Repositories;

use App\Models\WeatherRecord;
use App\Repositories\Contracts\WeatherRecordRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class WeatherRecordRepository implements WeatherRecordRepositoryInterface
{
    /**
     * Create a new weather record.
     *
     * @param array<string, mixed> $data
     * @return WeatherRecord
     */
    public function create(array $data): WeatherRecord
    {
        return WeatherRecord::create($data);
    }

    /**
     * Check if a weather record exists for a city at a specific time.
     *
     * @param int $cityId
     * @param Carbon $recordedAt
     * @return bool
     */
    public function exists(int $cityId, Carbon $recordedAt): bool
    {
        return WeatherRecord::where('city_id', $cityId)
            ->where('recorded_at', $recordedAt)
            ->exists();
    }

    /**
     * Get all weather records paginated.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return WeatherRecord::with('city')
            ->recent()
            ->paginate($perPage);
    }

    /**
     * Get weather records by city.
     *
     * @param int $cityId
     * @return Collection<int, WeatherRecord>
     */
    public function getByCity(int $cityId): Collection
    {
        return WeatherRecord::byCity($cityId)
            ->recent()
            ->get();
    }

    /**
     * Get weather records by date range.
     *
     * @param Carbon $start
     * @param Carbon $end
     * @return Collection<int, WeatherRecord>
     */
    public function getByDateRange(Carbon $start, Carbon $end): Collection
    {
        return WeatherRecord::with('city')
            ->whereBetween('recorded_at', [$start, $end])
            ->recent()
            ->get();
    }
}
