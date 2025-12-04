<div class="w-full max-w-full space-y-6">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                    <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                    </svg>
                    Registros Meteorológicos
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">
                    Histórico de dados climáticos das cidades monitoradas
                </p>
            </div>
        </div>
    </div>

    <!-- Tabela -->
    <div class="w-full bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="w-full overflow-x-auto">
            {{ $this->table }}
        </div>
    </div>

    <!-- Modal -->
    @include('livewire.components.weather-modal')
</div>
