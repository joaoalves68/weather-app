@if($selectedRecord)
<div
    x-data="{ show: @entangle('selectedRecordId') }"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="modal-title"
    role="dialog"
    aria-modal="true"
>
    <!-- Backdrop -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/75 dark:bg-black/90 backdrop-blur-sm transition-opacity"
        wire:click="closeModal"
    ></div>

    <!-- Modal Content -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div
            x-show="show"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-800 shadow-2xl transition-all w-full max-w-2xl"
        >
            <!-- Header com Gradiente -->
            <div class="relative bg-gradient-to-br {{ $selectedRecord->background_gradient }} p-8 text-white">
                <!-- Botão Fechar -->
                <button
                    wire:click="closeModal"
                    class="absolute top-4 right-4 p-2 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-sm transition-colors"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Cidade e Data -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold">{{ $selectedRecord->city->name }}</h2>
                    <p class="text-white/80 mt-1 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                        </svg>
                        {{ $selectedRecord->recorded_at->format('d/m/Y') }}
                        -
                        {{ $selectedRecord->recorded_at->format('H:i') }}
                        ({{ $selectedRecord->period }})
                    </p>
                </div>

                <!-- Temperatura Principal -->
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-7xl font-bold">
                            {{ number_format($selectedRecord->temperature, 1, ',', '.') }}°C
                        </div>
                        <div class="text-xl mt-2 text-white/90">
                            Sensação: {{ number_format($selectedRecord->feels_like, 1, ',', '.') }}°C
                        </div>
                    </div>

                    <!-- Ícone Grande -->
                    <div class="text-8xl drop-shadow-2xl">
                        {{ $selectedRecord->weather_emoji }}
                    </div>
                </div>

                <!-- Condição -->
                <div class="mt-4">
                    <p class="text-2xl font-semibold">{{ $selectedRecord->weather_main_translated }}</p>
                    <p class="text-white/80 capitalize">{{ $selectedRecord->weather_description }}</p>
                </div>
            </div>

            <!-- Body - Detalhes -->
            <div class="p-6 bg-white dark:bg-gray-800">
                <!-- Grid de Informações -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Temp Min/Max -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                        <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400 text-sm mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                            Variação
                        </div>
                        <div class="text-gray-900 dark:text-gray-100">
                            <span class="text-blue-600 dark:text-blue-400 font-semibold">
                                ↓ {{ number_format($selectedRecord->temp_min, 1, ',', '.') }}°C
                            </span>
                            <br>
                            <span class="text-red-600 dark:text-red-400 font-semibold">
                                ↑ {{ number_format($selectedRecord->temp_max, 1, ',', '.') }}°C
                            </span>
                        </div>
                    </div>

                    <!-- Umidade -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                        <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400 text-sm mb-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                            Umidade
                        </div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $selectedRecord->humidity }}%
                        </div>
                    </div>

                    <!-- Pressão -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                        <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400 text-sm mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            Pressão
                        </div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $selectedRecord->pressure }} <span class="text-sm font-normal">hPa</span>
                        </div>
                    </div>

                    <!-- Vento -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                        <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400 text-sm mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                            Vento
                        </div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ number_format($selectedRecord->wind_speed, 1, ',', '.') }} <span class="text-sm font-normal">m/s</span>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ $selectedRecord->wind_direction_name }} ({{ $selectedRecord->wind_deg }}°)
                        </div>
                    </div>

                    <!-- Nuvens -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                        <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400 text-sm mb-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z" />
                            </svg>
                            Nebulosidade
                        </div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $selectedRecord->clouds }}%
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 flex justify-end">
                <button
                    wire:click="closeModal"
                    class="px-6 py-2 bg-gray-600 hover:bg-gray-700 dark:bg-gray-500 dark:hover:bg-gray-400 text-white rounded-lg transition-colors font-medium"
                >
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>
@endif
