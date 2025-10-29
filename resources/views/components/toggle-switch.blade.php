{{-- Toggle Switch Component --}}
@props([
    'name' => 'toggle',
    'value' => false,
    'id' => null,
    'label' => '',
    'size' => 'md', // sm, md, lg
    'color' => 'green', // green, blue, red, purple
    'disabled' => false
])

@php
    $id = $id ?? $name;
    $sizeClasses = [
        'sm' => 'w-8 h-4',
        'md' => 'w-12 h-6', 
        'lg' => 'w-16 h-8'
    ];
    $thumbSizeClasses = [
        'sm' => 'w-3 h-3',
        'md' => 'w-5 h-5',
        'lg' => 'w-7 h-7'
    ];
    $colorClasses = [
        'green' => 'peer-checked:bg-green-500',
        'blue' => 'peer-checked:bg-blue-500',
        'red' => 'peer-checked:bg-red-500',
        'purple' => 'peer-checked:bg-purple-500'
    ];
@endphp

<div class="inline-flex items-center">
    @if($label)
        <label for="{{ $id }}" class="mr-3 text-sm font-medium text-gray-700 cursor-pointer">
            {{ $label }}
        </label>
    @endif
    
    <label class="inline-flex items-center cursor-pointer select-none {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }}">
        <input 
            type="checkbox" 
            name="{{ $name }}"
            id="{{ $id }}"
            value="1"
            {{ $value ? 'checked' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            class="sr-only peer"
        >
        <span class="relative {{ $sizeClasses[$size] }} bg-gray-300 rounded-full
                     transition-colors duration-200 ease-in-out
                     {{ $colorClasses[$color] }}
                     {{ $disabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
            <span class="absolute top-0.5 left-0.5 {{ $thumbSizeClasses[$size] }} bg-white rounded-full shadow
                         transition-transform duration-200 ease-in-out
                         peer-checked:translate-x-6
                         {{ $size === 'lg' ? 'peer-checked:translate-x-8' : '' }}
                         {{ $size === 'sm' ? 'peer-checked:translate-x-4' : '' }}"></span>
        </span>
    </label>
</div>

