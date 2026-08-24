@props([
    'label' => 'Category',
    'icon' => 'lucide-sparkles',
    'active' => false
])

<button class="flex flex-col items-center gap-2 group min-w-[70px] transition-transform active:scale-95">
    <div class="relative w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 {{ $active ? 'bg-gradient-to-br from-saffron-600 to-saffron-500 shadow-saffron-500/40 ring-4 ring-saffron-100' : 'bg-white shadow-saffron-200/50 hover:shadow-saffron-300/50 group-hover:-translate-y-1' }}">
        @if($active)
            <div class="absolute inset-0 rounded-full bg-white/10 backdrop-blur-[2px]"></div>
        @endif
        <x-dynamic-component :component="$icon" class="w-7 h-7 relative z-10 transition-colors duration-300 {{ $active ? 'text-white' : 'text-saffron-600 group-hover:text-saffron-700' }}" />
    </div>
    <span class="text-xs font-medium tracking-wide transition-colors {{ $active ? 'text-saffron-900 font-bold' : 'text-ink-900/70 group-hover:text-ink-900' }}">
        {{ $label }}
    </span>
</button>
