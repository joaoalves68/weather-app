<?php

namespace App\Repositories\Contracts;

use App\Models\WeatherRecord;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface WeatherRecordRepositoryInterface
{
    /**
     * Create a new weather record.
     *
     * @param array<string, mixed> $data
     * @return WeatherRecord
     */
    public function create(array $data): WeatherRecord;

    /**
     * Check if a weather record exists for a city at a specific time.
     *
     * @param int $cityId
     * @param Carbon $recordedAt
     * @return bool
     */
    public function exists(int $cityId, Carbon $recordedAt): bool;

    /**
     * Get all weather records paginated.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;

    /**
     * Get weather records by city.
     *
     * @param int $cityId
     * @return Collection<int, WeatherRecord>
     */
    public function getByCity(int $cityId): Collection;

    /**
     * Get weather records by date range.
     *
     * @param Carbon $start
     * @param Carbon $end
     * @return Collection<int, WeatherRecord>
     */
    public function getByDateRange(Carbon $start, Carbon $end): Collection;
}
