@props([
    'type' => 'text',
    'name' => '',
    'id' => null,
    'label' => null,
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'error' => null,
])

@php
    $id = $id ?? $name;
    $hasError = $error || $errors->has($name);
    $fieldValue = $value ?? old($name);
    
    $baseClasses = 'w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 placeholder:text-gray-400 outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed';
    
    if ($hasError) {
        $baseClasses .= ' border-red-500 focus:ring-red-500';
    }
    
    $classes = \TailwindMerge\Laravel\Facades\TailwindMerge::merge(
        $baseClasses,
        $attributes->get('class'),
    );
@endphp

<div class="mb-4">
    @if($label)
        <label for="{{ $id }}" class="block text-gray-700 text-sm font-semibold mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        {{-- Иконка слева через слот --}}
        @if(isset($icon))
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                {{ $icon }}
            </div>
        @endif
        
        @if($type === 'password')
            @php
                $inputClasses = $classes . (isset($icon) ? ' pl-10' : '') . ' pr-10';
            @endphp
            <div x-data="{ showPassword: false }" class="relative">
                <input 
                    x-bind:type="showPassword ? 'text' : 'password'"
                    name="{{ $name }}"
                    id="{{ $id }}"
                    placeholder="{{ $placeholder }}"
                    value="{{ $fieldValue }}"
                    {{ $attributes->except('class')->merge(['class' => $inputClasses]) }}
                    @if($required) required @endif>
                <button type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors z-10">
                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
        @else
            <input type="{{ $type }}"
                   name="{{ $name }}"
                   id="{{ $id }}"
                   placeholder="{{ $placeholder }}"
                   value="{{ $fieldValue }}"
                   {{ $attributes->except('class')->merge(['class' => $classes . (isset($icon) ? ' pl-10' : '')]) }}
                   @if($required) required @endif>
        @endif
    </div>
    
    @if($hasError)
        <p class="mt-2 text-sm text-red-600">{{ $error ?? $errors->first($name) }}</p>
    @endif
</div>