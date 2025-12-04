<div class="flex items-center gap-2">
    <span class="text-2xl">{{ $emoji }}</span>
    <span class="text-lg font-bold text-gray-900 dark:text-gray-100">
        {{ number_format($temperature, 1, ',', '.') }}°C
    </span>
</div>