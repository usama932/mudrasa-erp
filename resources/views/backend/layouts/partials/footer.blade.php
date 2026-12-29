@php
    $footerName = config('settings.app_name') ?: config('app.name');
    $footerText = config('settings.footer_text');
@endphp

<footer class="mt-auto border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
    <div class="px-4 py-3 sm:px-6">
        <p class="flex flex-col items-center justify-center gap-1 text-center text-xs text-gray-500 sm:flex-row sm:gap-2 dark:text-gray-400">
            <span>&copy; {{ now()->year }} <strong class="font-medium text-gray-700 dark:text-gray-300">{{ $footerName }}</strong></span>
            @if ($footerText)
                <span class="hidden text-gray-300 sm:inline dark:text-gray-600" aria-hidden="true">|</span>
                <span>{{ $footerText }}</span>
            @endif
        </p>
    </div>
</footer>
