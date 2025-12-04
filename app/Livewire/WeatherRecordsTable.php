<?php

namespace App\Livewire;

use App\Models\WeatherRecord;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class WeatherRecordsTable extends DataTableComponent
{
    /**
     * Configure the datatable.
     */
    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('recorded_at', 'desc')
            ->setSearchEnabled()
            ->setSearchDebounce(500)
            ->setSearchPlaceholder('Buscar registros...')
            ->setPaginationEnabled()
            ->setPerPageAccepted([10, 25, 50, 100])
            ->setPerPage(25)
            ->setFiltersEnabled()
            ->setColumnSelectEnabled()
            ->setEagerLoadAllRelationsEnabled()
            ->setSortingPillsEnabled()
            ->setFilterPillsEnabled();

        // Configurar exportação
        $this->setConfigurableAreas([
            'toolbar-left-start' => [
                'livewire.weather-records-table-toolbar', [],
            ],
        ]);
    }

    /**
     * Define the query builder.
     */
    public function builder(): Builder
    {
        return WeatherRecord::query()
            ->with('city');
    }

    /**
     * Define the columns.
     */
    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->sortable()
                ->searchable(),

            Column::make('Cidade', 'city.name')
                ->sortable()
                ->searchable(),

            Column::make('Estado', 'city.state')
                ->sortable()
                ->searchable(),

            Column::make('Temperatura', 'temperature')
                ->sortable()
                ->searchable()
                ->format(fn($value) => number_format($value, 1, ',', '.') . ' °C'),

            Column::make('Sensação Térmica', 'feels_like')
                ->sortable()
                ->searchable()
                ->format(fn($value) => number_format($value, 1, ',', '.') . ' °C'),

            Column::make('Temp. Mín', 'temp_min')
                ->sortable()
                ->format(fn($value) => number_format($value, 1, ',', '.') . ' °C'),

            Column::make('Temp. Máx', 'temp_max')
                ->sortable()
                ->format(fn($value) => number_format($value, 1, ',', '.') . ' °C'),

            Column::make('Pressão', 'pressure')
                ->sortable()
                ->searchable()
                ->format(fn($value) => $value . ' hPa'),

            Column::make('Umidade', 'humidity')
                ->sortable()
                ->searchable()
                ->format(fn($value) => $value . '%'),

            Column::make('Condição', 'weather_main')
                ->sortable()
                ->searchable(),

            Column::make('Descrição', 'weather_description')
                ->sortable()
                ->searchable(),

            Column::make('Vel. Vento', 'wind_speed')
                ->sortable()
                ->format(fn($value) => number_format($value, 1, ',', '.') . ' m/s'),

            Column::make('Direção Vento', 'wind_deg')
                ->sortable()
                ->format(fn($value) => $value . '°'),

            Column::make('Nuvens', 'clouds')
                ->sortable()
                ->format(fn($value) => $value . '%'),

            Column::make('Data/Hora', 'recorded_at')
                ->sortable()
                ->searchable()
                ->format(fn($value) => $value->format('d/m/Y H:i:s')),

            Column::make('Criado em', 'created_at')
                ->sortable()
                ->format(fn($value) => $value->format('d/m/Y H:i:s'))
                ->hideIf(true), // Ocultar por padrão
        ];
    }

    /**
     * Define the filters.
     */
    public function filters(): array
    {
        return [
            SelectFilter::make('Cidade', 'city_id')
                ->options([
                    '' => 'Todas as cidades',
                    1 => 'São Paulo',
                    2 => 'Rio de Janeiro',
                    3 => 'Brasília',
                ])
                ->filter(function(Builder $builder, string $value) {
                    if ($value !== '') {
                        $builder->where('city_id', $value);
                    }
                }),
        ];
    }

    /**
     * Export to CSV.
     */
    public function export()
    {
        $records = $this->getRows();

        $filename = 'weather-records-' . now()->format('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($records) {
            $file = fopen('php://output', 'w');

            // Header
            fputcsv($file, [
                'ID',
                'Cidade',
                'Estado',
                'Temperatura (°C)',
                'Sensação Térmica (°C)',
                'Temp. Mín (°C)',
                'Temp. Máx (°C)',
                'Pressão (hPa)',
                'Umidade (%)',
                'Condição',
                'Descrição',
                'Vel. Vento (m/s)',
                'Dir. Vento (°)',
                'Nuvens (%)',
                'Data/Hora Registro',
            ]);

            // Data
            foreach ($records as $record) {
                fputcsv($file, [
                    $record->id,
                    $record->{'city.name'},
                    $record->{'city.state'},
                    number_format($record->temperature, 2, ',', '.'),
                    number_format($record->feels_like, 2, ',', '.'),
                    number_format($record->temp_min, 2, ',', '.'),
                    number_format($record->temp_max, 2, ',', '.'),
                    $record->pressure,
                    $record->humidity,
                    $record->weather_main,
                    $record->weather_description,
                    number_format($record->wind_speed, 2, ',', '.'),
                    $record->wind_deg,
                    $record->clouds,
                    $record->recorded_at->format('d/m/Y H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
