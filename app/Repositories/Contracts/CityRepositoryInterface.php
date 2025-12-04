<?php

namespace App\Repositories\Contracts;

use App\Models\City;
use Illuminate\Database\Eloquent\Collection;

interface CityRepositoryInterface
{
    /**
     * Get all cities.
     *
     * @return Collection<int, City>
     */
    public function all(): Collection;

    /**
     * Find a city by ID.
     *
     * @param int $id
     * @return City|null
     */
    public function findById(int $id): ?City;

    /**
     * Find a city by name and state.
     *
     * @param string $name
     * @param string $state
     * @return City|null
     */
    public function findByNameAndState(string $name, string $state): ?City;
}
