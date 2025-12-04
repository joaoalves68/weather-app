<?php

namespace App\Livewire;

use App\Models\WeatherRecord;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class WeatherRecordsTable extends DataTableComponent
{
    public ?int $selectedRecordId = null;

    /**
     * Configure the datatable.
     */
    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('recorded_at', 'desc')
            ->setSearchEnabled()
            ->setSearchDebounce(500)
            ->setSearchPlaceholder('Buscar cidade, condição, temperatura, data...')
            ->setPaginationEnabled()
            ->setPerPageAccepted([10, 25, 50])
            ->setPerPage(25)
            ->setFiltersEnabled()
            ->setFilterPillsEnabled()
            ->setEagerLoadAllRelationsEnabled();

        // Desabilitar column select (já que temos poucas colunas)
        $this->setColumnSelectDisabled();

        $this->setConfigurableAreas([
            'toolbar-left-start' => [
                'livewire.weather-records-table-toolbar', [],
            ],
            'before-wrapper' => [
                'livewire.weather-records-table-header', [],
            ],
            'after-wrapper' => [
                'livewire.components.weather-modal', [],
            ],
        ]);
    }

    /**
     * Define the query builder.
     */
    public function builder(): Builder
    {
        return WeatherRecord::query()
            ->select('weather_records.*') // Selecionar todos os campos da tabela
            ->orderBy('recorded_at', 'DESC')
            ->with('city');
    }

    /**
     * Define the columns.
     */
    public function columns(): array
    {
        return [
            Column::make('Cidade', 'city.name')
                ->sortable()
                ->searchable()
                ->format(function($value, $row) {
                    return view('livewire.partials.city-column', [
                        'city' => (object)[
                            'name' => $row->{'city.name'},
                            'state' => $row->{'city.state'},
                        ],
                        'record' => $row,
                    ])->render();
                })
                ->html(),

            Column::make('Temperatura', 'temperature')
                ->sortable()
                ->searchable()
                ->format(function($value, $row) {
                    return view('livewire.partials.temperature-column', [
                        'temperature' => $value,
                        'emoji' => $row->weather_emoji,
                    ])->render();
                })
                ->html(),

            Column::make('Condição', 'weather_main')
                ->sortable()
                ->searchable(function(Builder $query, string $search) {
                    // Mapa de traduções (pt-BR => EN)
                    $translations = [
                        'limpo' => 'Clear',
                        'nublado' => 'Clouds',
                        'chuva' => 'Rain',
                        'garoa' => 'Drizzle',
                        'tempestade' => 'Thunderstorm',
                        'neve' => 'Snow',
                        'névoa' => 'Mist',
                        'neblina' => 'Fog',
                    ];

                    $searchLower = mb_strtolower($search, 'UTF-8');

                    // Se a busca corresponde a uma tradução, buscar pelo valor em inglês
                    if (isset($translations[$searchLower])) {
                        $query->where('weather_main', $translations[$searchLower]);
                    } else {
                        // Senão, buscar normalmente (permite buscar "Clear", "Clouds", etc)
                        $query->where('weather_main', 'LIKE', '%' . $search . '%');
                    }
                })
                ->format(function($value, $row) {
                    return $row->weather_main_translated;
                }),

            Column::make('Data/Hora', 'recorded_at')
                ->sortable()
                ->searchable()
                ->format(function($value, $row) {
                    return view('livewire.partials.datetime-column', [
                        'datetime' => $value,
                        'period' => $row->period,
                    ])->render();
                })
                ->html(),

            Column::make('Ações', 'id')
                ->format(fn($value, $row) => view('livewire.partials.actions-column', ['recordId' => $row->id])->render())
                ->html(),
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

    /**
     * Abre o modal de detalhes.
     */
    public function openModal(int $recordId): void
    {
        $this->selectedRecordId = $recordId;
    }

    /**
     * Fecha o modal.
     */
    public function closeModal(): void
    {
        $this->selectedRecordId = null;
    }

    /**
     * Obtém o registro selecionado.
     */
    public function getSelectedRecordProperty(): ?WeatherRecord
    {
        if ($this->selectedRecordId) {
            return WeatherRecord::with('city')->find($this->selectedRecordId);
        }
        return null;
    }
}
