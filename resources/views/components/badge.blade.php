@props([
    'type' => 'default', // 'live', 'soon', 'vip', 'full', 'default'
])

@php
    $classes = [
        'live' => 'bg-maroon-700 text-white border-maroon-800',
        'soon' => 'bg-saffron-500 text-white border-saffron-600',
        'vip' => 'bg-gold-400 text-ink-900 border-gold-500',
        'full' => 'bg-ink-900 text-white border-black',
        'default' => 'bg-white text-saffron-800 border-saffron-200'
    ][$type] ?? $classes['default'];
@endphp

<span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase border shadow-sm {{ $classes }}">
    @if($type === 'live')
        <span class="inline-block w-1.5 h-1.5 rounded-full bg-red-400 mr-1.5 animate-pulse"></span>
    @elseif($type === 'vip')
        <x-lucide-star class="w-3 h-3 mr-1" />
    @elseif($type === 'soon')
        <x-lucide-clock class="w-3 h-3 mr-1" />
    @endif
    {{ $slot }}
</span>
