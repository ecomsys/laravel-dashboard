@props([
    'showLabel' => true,
    'iconOnly' => false,
])

<div class="relative" x-data="{ open: false, currentLocale: '{{ app()->getLocale() }}' }">
    <button @click="open = !open" class="flex items-center gap-2 px-2 py-2 rounded-lg hover:bg-gray-100 transition">
        <!-- Флаг текущего языка -->
        <img x-show="currentLocale === 'ru'" src="{{ asset('images/flags/ru.svg') }}" alt="RU" class="w-5 h-4 rounded-sm">
        <img x-show="currentLocale === 'en'" src="{{ asset('images/flags/gb.svg') }}" alt="EN" class="w-5 h-4 rounded-sm">
        
        @if($showLabel)
            <span class="text-sm font-medium text-gray-700" x-text="currentLocale === 'ru' ? 'RU' : 'EN'"></span>
            <x-lucide-chevron-down class="w-3 h-3 text-gray-400" />
        @endif
    </button>

    <div x-show="open" @click.away="open = false"
        class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50 py-1"
        x-cloak>
        <a href="{{ route('lang.switch', 'ru') }}"
            @click="currentLocale = 'ru'"
            class="flex items-center justify-between px-3 py-2 text-sm hover:bg-gray-50 transition"
            :class="{ 'text-blue-600 bg-blue-50': currentLocale === 'ru' }">
            <span class="flex items-center gap-2">
                <img src="{{ asset('images/flags/ru.svg') }}" alt="RU" class="w-5 h-4 rounded-sm">
                <span>{{ __('Russian') }}</span>
            </span>
            <x-lucide-check class="w-4 h-4" x-show="currentLocale === 'ru'" />
        </a>
        <a href="{{ route('lang.switch', 'en') }}"
            @click="currentLocale = 'en'"
            class="flex items-center justify-between px-3 py-2 text-sm hover:bg-gray-50 transition"
            :class="{ 'text-blue-600 bg-blue-50': currentLocale === 'en' }">
            <span class="flex items-center gap-2">
                <img src="{{ asset('images/flags/gb.svg') }}" alt="EN" class="w-5 h-4 rounded-sm">
                <span>{{ __('English') }}</span>
            </span>
            <x-lucide-check class="w-4 h-4" x-show="currentLocale === 'en'" />
        </a>
    </div>
</div>