@props(['active' => 'home'])

@php
$items = [
    'explore' => ['label' => 'Explore', 'icon' => 'lucide-compass'],
    'yatras' => ['label' => 'Yatras', 'icon' => 'lucide-map'],
    'home' => ['label' => 'Home', 'icon' => 'lucide-home'],
    'saints' => ['label' => 'Saints', 'icon' => 'lucide-users'],
    'profile' => ['label' => 'Profile', 'icon' => 'lucide-user'],
];
@endphp

<nav class="fixed bottom-0 w-full bg-white/90 backdrop-blur-lg border-t border-saffron-100 pb-safe shadow-[0_-4px_20px_rgba(242,118,26,0.05)] z-50">
    <div class="flex justify-around items-center px-2 py-3">
        @foreach($items as $key => $item)
            @php 
                $isActive = $active === $key; 
                $href = $key === 'home' ? '/' : ($key === 'explore' ? '/discover' : ($key === 'calendar' ? '/panchang' : '#'));
            @endphp
            <a href="{{ $href }}" class="flex flex-col items-center justify-center w-16 transition-all duration-300 {{ $isActive ? 'scale-110' : 'opacity-70 hover:opacity-100' }}">
                <div class="{{ $isActive ? 'bg-gradient-to-r from-saffron-500 to-saffron-600 text-white shadow-md shadow-saffron-500/30' : 'text-saffron-700 bg-transparent' }} p-2.5 rounded-2xl mb-1 transition-all duration-300">
                    <x-dynamic-component :component="$item['icon']" class="w-5 h-5 {{ $isActive ? 'stroke-2' : 'stroke-[1.5]' }}" />
                </div>
                <span class="text-[10px] font-medium tracking-wide {{ $isActive ? 'text-saffron-700 font-bold' : 'text-saffron-800/70' }}">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
