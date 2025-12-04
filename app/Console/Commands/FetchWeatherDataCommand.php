<?php

namespace App\Console\Commands;

use App\Services\WeatherService;
use Illuminate\Console\Command;

class FetchWeatherDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'weather:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch weather data from OpenWeatherMap API for all registered cities';

    /**
     * Execute the console command.
     */
    public function handle(WeatherService $weatherService): int
    {
        $this->info('Starting weather data fetch...');

        try {
            $recordsCreated = $weatherService->fetchAndStoreWeatherForAllCities();

            if ($recordsCreated > 0) {
                $this->info("✓ Successfully created {$recordsCreated} weather record(s)");
                return Command::SUCCESS;
            }

            $this->warn('No new weather records were created (records may already exist)');
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Failed to fetch weather data: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}