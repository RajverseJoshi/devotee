@props([
    'type' => 'button',
    'icon' => null,
])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex justify-center items-center gap-2 px-6 py-3 rounded-2xl bg-white/50 backdrop-blur-sm text-saffron-700 font-sans font-semibold tracking-wide shadow-sm hover:bg-saffron-50 hover:text-saffron-800 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-saffron-200 border-2 border-saffron-200 hover:border-saffron-400']) }}>
    @if($icon)
        <x-dynamic-component :component="$icon" class="w-5 h-5" />
    @endif
    {{ $slot }}
</button>
