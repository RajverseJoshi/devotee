@props([
    'percentage' => 0,
    'size' => 120,
    'stroke' => 8,
    'color' => 'text-saffron-500',
    'trackColor' => 'text-saffron-100'
])

@php
    $radius = ($size / 2) - ($stroke * 2);
    $circumference = $radius * 2 * pi();
    $offset = $circumference - ($percentage / 100) * $circumference;
@endphp

<div class="relative inline-flex items-center justify-center">
    <!-- SVG Ring -->
    <svg class="transform -rotate-90" width="{{ $size }}" height="{{ $size }}">
        <!-- Track -->
        <circle 
            class="{{ $trackColor }}" 
            stroke-width="{{ $stroke }}" 
            stroke="currentColor" 
            fill="transparent" 
            r="{{ $radius }}" 
            cx="{{ $size / 2 }}" 
            cy="{{ $size / 2 }}" 
        />
        <!-- Progress -->
        <circle 
            class="{{ $color }} transition-all duration-1000 ease-out" 
            stroke-width="{{ $stroke }}" 
            stroke-dasharray="{{ $circumference }}" 
            stroke-dashoffset="{{ $offset }}" 
            stroke-linecap="round" 
            stroke="currentColor" 
            fill="transparent" 
            r="{{ $radius }}" 
            cx="{{ $size / 2 }}" 
            cy="{{ $size / 2 }}" 
        />
    </svg>
    
    <!-- Inner Content -->
    <div class="absolute flex flex-col items-center justify-center text-center">
        {{ $slot }}
    </div>
</div>
