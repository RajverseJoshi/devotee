@props([
    'time' => '10:00 AM',
    'title' => 'Event Title',
    'description' => null,
    'status' => 'upcoming', // 'completed', 'current', 'upcoming'
    'isLast' => false,
    'isRoute' => false,
    'routeLineStyle' => 'solid' // 'solid' or 'dotted'
])

<div class="flex gap-4 group">
    <!-- Timeline Column -->
    <div class="flex flex-col items-center mr-4 mt-1 relative">
        @if($status === 'completed')
            <div class="w-4 h-4 rounded-full bg-saffron-500 flex items-center justify-center text-white z-10 shadow-sm ring-4 ring-white">
                <x-lucide-check class="w-3 h-3 stroke-[3]" />
            </div>
        @elseif($status === 'current')
            <div class="w-4 h-4 rounded-full bg-white border-2 border-saffron-500 flex items-center justify-center z-10 ring-4 ring-white">
                <div class="w-1.5 h-1.5 bg-saffron-500 rounded-full {{ $isRoute ? 'animate-ping opacity-75' : '' }}"></div>
                @if($isRoute)
                    <div class="w-1.5 h-1.5 bg-saffron-500 rounded-full absolute"></div>
                @endif
            </div>
        @else
            <div class="w-4 h-4 rounded-full bg-white border-2 border-saffron-200 flex items-center justify-center z-10 ring-4 ring-white">
            </div>
        @endif
        
        @if(!$isLast)
            @if($isRoute)
                <div class="absolute top-4 bottom-[-1rem] w-0.5 z-0 {{ $routeLineStyle === 'dotted' ? 'border-l-2 border-dotted border-gold-400' : 'bg-saffron-500' }}"></div>
            @else
                <div class="absolute top-4 bottom-[-1rem] w-[1px] bg-saffron-100 z-0"></div>
            @endif
        @endif
    </div>

    <!-- Content -->
    <div class="pb-6 w-full">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1 mb-1">
            <h4 class="font-bold text-ink-900 leading-tight {{ $isRoute ? 'text-lg' : '' }}">{{ $title }}</h4>
            @if($time)
                <span class="text-xs font-bold uppercase tracking-wider {{ $status === 'completed' ? 'text-saffron-800/50' : 'text-saffron-600' }}">
                    {{ $time }}
                </span>
            @endif
        </div>
        
        @if($description)
            <p class="text-sm text-ink-900/70 mb-3">{{ $description }}</p>
        @endif
        
        <!-- Slot for custom content (buttons, extra details) -->
        @if($slot->isNotEmpty())
            <div class="mt-2">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
