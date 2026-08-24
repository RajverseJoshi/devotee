@props(['active' => 'home'])

@php
$items = [
    'home' => ['label' => 'Home', 'icon' => 'lucide-home'],
    'explore' => ['label' => 'Explore', 'icon' => 'lucide-compass'],
    'yatras' => ['label' => 'Yatras', 'icon' => 'lucide-map'],
    'saints' => ['label' => 'Saints', 'icon' => 'lucide-users'],
    'profile' => ['label' => 'Profile', 'icon' => 'lucide-user'],
];
@endphp

<aside class="w-64 fixed h-screen bg-gradient-to-b from-saffron-600 via-saffron-500 to-saffron-700 shadow-xl z-50 text-white flex flex-col">
    <!-- Logo area -->
    <div class="p-6 pt-10 flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center border border-white/30 shadow-inner">
            <x-lucide-flame class="w-6 h-6 text-gold-400" />
        </div>
        <div>
            <h2 class="font-serif font-bold text-2xl tracking-wide">DevoteConnect</h2>
            <p class="text-saffron-100 text-xs tracking-widest uppercase opacity-80">Divine Hub</p>
        </div>
    </div>

    <!-- Nav Items -->
    <nav class="flex-1 px-4 py-8 space-y-2">
        @foreach($items as $key => $item)
            @php 
                $isActive = $active === $key; 
                $href = $key === 'home' ? '/' : ($key === 'explore' ? '/discover' : ($key === 'calendar' ? '/panchang' : '#'));
            @endphp
            <a href="{{ $href }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ $isActive ? 'bg-white/15 shadow-inner backdrop-blur-md border border-white/20 font-medium' : 'hover:bg-white/5 opacity-80 hover:opacity-100' }}">
                <div class="{{ $isActive ? 'text-gold-400' : 'text-saffron-100' }}">
                    <x-dynamic-component :component="$item['icon']" class="w-5 h-5 {{ $isActive ? 'stroke-2' : 'stroke-[1.5]' }}" />
                </div>
                <span class="text-sm tracking-wide">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
    
    <!-- Bottom User area -->
    <div class="p-6 mt-auto">
        <div class="flex items-center gap-3 bg-black/10 p-3 rounded-2xl border border-white/10 backdrop-blur-sm cursor-pointer hover:bg-black/20 transition">
            <div class="w-10 h-10 rounded-full bg-white/20 overflow-hidden flex items-center justify-center">
                <x-lucide-user class="w-5 h-5 text-saffron-100" />
            </div>
            <div>
                <p class="text-sm font-medium">Devotee</p>
                <p class="text-xs text-saffron-200">View Profile</p>
            </div>
        </div>
    </div>
</aside>
