@props([
    'imageUrl' => 'https://images.unsplash.com/photo-1582697843328-98444fc121ce?auto=format&fit=crop&q=80&w=400',
    'title' => 'Divine Event',
    'subtitle' => 'दिव्य आयोजन',
    'category' => null, // e.g., 'Katha', 'Jagran'
    'attendees' => '245',
    'status' => null, // 'Live', 'Soon', etc.
    'chatBadge' => false // true for Q&A thread
])

<div class="relative w-full aspect-[4/5] rounded-3xl overflow-hidden shadow-lg-warm group cursor-pointer">
    <!-- Background Image -->
    <img src="{{ $imageUrl }}" alt="{{ $title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
    
    <!-- Gradient Overlay (Warm Saffron to Transparent) -->
    <div class="absolute inset-0 bg-gradient-to-t from-saffron-900/90 via-saffron-900/40 to-transparent opacity-90 transition-opacity group-hover:opacity-100"></div>
    
    <!-- Top Tags -->
    <div class="absolute top-3 left-3 right-3 flex justify-between items-start">
        @if($status || $chatBadge)
            <div class="flex flex-col gap-2">
                @if($status)
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase backdrop-blur-md border {{ $status === 'Live' ? 'bg-maroon-700/80 text-white border-maroon-700' : 'bg-white/20 text-white border-white/30' }}">
                        @if($status === 'Live') <span class="inline-block w-1.5 h-1.5 rounded-full bg-red-400 mr-1 animate-pulse"></span> @endif
                        {{ $status }}
                    </span>
                @endif
                @if($chatBadge)
                    <div class="px-2 py-1 bg-white/90 backdrop-blur-md text-saffron-800 rounded-full text-[10px] font-bold tracking-wide shadow-sm flex items-center gap-1 border border-saffron-100 self-start">
                        <x-lucide-message-circle class="w-3 h-3 text-saffron-600" /> Chat
                    </div>
                @endif
            </div>
        @else
            <div></div> <!-- empty spacer -->
        @endif
        
        <div class="flex items-center gap-1 bg-black/40 backdrop-blur-md px-2 py-1 rounded-full border border-white/20 text-white/90">
            <x-lucide-users class="w-3 h-3" />
            <span class="text-[10px] font-medium">{{ $attendees }}</span>
        </div>
    </div>
    
    <!-- Bottom Content -->
    <div class="absolute bottom-0 left-0 right-0 p-4">
        @if($category)
            <span class="inline-block px-2 py-0.5 bg-saffron-500/90 backdrop-blur text-white text-[10px] font-bold tracking-wider uppercase rounded mb-1.5 border border-saffron-400">
                {{ $category }}
            </span>
        @endif
        <h3 class="font-serif font-bold text-white text-xl leading-tight drop-shadow-md">
            {{ $title }}
        </h3>
        @if($subtitle)
            <p class="text-gold-400/90 text-sm mt-0.5 drop-shadow-sm font-medium">{{ $subtitle }}</p>
        @endif
    </div>
</div>
