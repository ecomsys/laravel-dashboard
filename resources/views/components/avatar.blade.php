@props([
    'src' => null,
    'name' => null,
    'size' => 'md', // sm, md, lg, xl
    'class' => '',
])

@php
    $sizes = [
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-12 h-12 text-base',
        'xl' => 'w-24 h-24 text-2xl',
    ];
    
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    
    // Получаем инициалы (максимум 2 буквы)
    $initials = '';
    if ($name) {
        $parts = explode(' ', trim($name));
        if (count($parts) >= 2) {
            $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        } else {
            $initials = strtoupper(substr($name, 0, 2));
        }
    }
    
    // Генерируем цвет на основе имени (детерминированный)
    $colors = [
        'from-red-400 to-red-600',
        'from-blue-400 to-blue-600',
        'from-green-400 to-green-600',
        'from-yellow-400 to-yellow-600',
        'from-purple-400 to-purple-600',
        'from-pink-400 to-pink-600',
        'from-indigo-400 to-indigo-600',
        'from-teal-400 to-teal-600',
        'from-orange-400 to-orange-600',
        'from-cyan-400 to-cyan-600',
    ];
    
    $colorIndex = $name ? abs(crc32($name)) % count($colors) : 0;
    $gradientClass = $colors[$colorIndex];
@endphp

@if($src)
    <img src="{{ $src }}" 
         alt="{{ $name ?? 'Avatar' }}" 
         class="{{ $sizeClass }} border border-slate-300 rounded-full object-cover {{ $class }}">
@else
    <div class="{{ $sizeClass }} border border-slate-300 rounded-full bg-gradient-to-br {{ $gradientClass }} flex items-center justify-center text-white font-bold {{ $class }}">
        {{ $initials ?: '?' }}
    </div>
@endif