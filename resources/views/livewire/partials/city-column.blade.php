<div class="flex items-center gap-3">
    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 dark:from-blue-600 dark:to-indigo-700 flex items-center justify-center text-white font-bold text-sm shadow-md">
        {{ mb_strtoupper(mb_substr($city->name, 0, 2, 'UTF-8'), 'UTF-8') }}
    </div>
    <div>
        <div class="font-semibold text-sm text-gray-900 dark:text-gray-100">
            {{ $city->name }}
        </div>
        <div class="text-xs text-gray-500 dark:text-gray-400">
            {{ $city->state }}
        </div>
    </div>
</div>
