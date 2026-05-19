@props([
    'name' => '',
    'id' => null,
    'label' => null,
    'checked' => false,
    'required' => false,
    'error' => null,
])

@php
    $id = $id ?? $name;
    $hasError = $error || $errors->has($name);
@endphp


    <label for="{{ $id }}" class="flex items-center cursor-pointer">
        <div class="relative">
            <input type="checkbox"
                   name="{{ $name }}"
                   id="{{ $id }}"
                   value="1"
                   class="peer sr-only"
                   @if($checked) checked @endif
                   @if($required) required @endif>

            {{-- Кастомный чекбокс --}}
            <div class="w-5 h-5 border-2 rounded flex items-center justify-center
                        {{ $hasError
                            ? 'border-red-500'
                            : 'border-gray-300 hover:border-gray-400' }}
                        peer-checked:bg-blue-600 peer-checked:border-blue-600
                        peer-disabled:bg-gray-100 peer-disabled:cursor-not-allowed
                        transition-all duration-200">
            </div>

            {{-- Галочка (отдельный элемент, соседний с input) --}}
            <svg class="absolute top-0 left-0 w-5 h-5 text-white pointer-events-none
                        opacity-0 peer-checked:opacity-100 transition-opacity duration-200"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        @if($label)
            <span class="ml-3 text-sm text-gray-700 select-none">
                {{ $label }}
            </span>
        @endif
    </label>

    @if($hasError)
        <p class="mt-1 text-sm text-red-600">{{ $error ?? $errors->first($name) }}</p>
    @endif
