<?php

namespace App\Repositories;

use App\Models\City;
use App\Repositories\Contracts\CityRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CityRepository implements CityRepositoryInterface
{
    /**
     * Get all cities.
     *
     * @return Collection<int, City>
     */
    public function all(): Collection
    {
        return City::all();
    }

    /**
     * Find a city by ID.
     *
     * @param int $id
     * @return City|null
     */
    public function findById(int $id): ?City
    {
        return City::find($id);
    }

    /**
     * Find a city by name and state.
     *
     * @param string $name
     * @param string $state
     * @return City|null
     */
    public function findByNameAndState(string $name, string $state): ?City
    {
        return City::where('name', $name)
            ->where('state', $state)
            ->first();
    }
}
