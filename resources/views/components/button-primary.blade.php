@props([
    'type' => 'button',
    'icon' => null,
])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex justify-center items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-saffron-500 to-saffron-600 text-white font-sans font-semibold tracking-wide shadow-lg shadow-saffron-500/30 hover:shadow-saffron-500/50 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-saffron-200 border border-saffron-400/50']) }}>
    @if($icon)
        <x-dynamic-component :component="$icon" class="w-5 h-5" />
    @endif
    {{ $slot }}
</button>
