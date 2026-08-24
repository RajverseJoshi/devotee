@props([
    'title' => "Today's Devotional",
    'subtitle' => 'Morning Aarti & Pravachan',
    'time' => '06:00 AM',
    'location' => 'Main Temple',
])

<div class="relative w-full rounded-3xl overflow-hidden shadow-lg-warm p-6 text-white group cursor-pointer bg-gradient-to-br from-saffron-600 via-saffron-500 to-gold-400">
    <!-- Soft Glow Effect -->
    <div class="absolute -top-20 -right-20 w-48 h-48 bg-white/20 rounded-full blur-3xl group-hover:bg-white/30 transition-colors"></div>
    
    <!-- Temple/Diya Silhouette Icon -->
    <div class="absolute -bottom-4 -right-4 opacity-20 transform -rotate-12 group-hover:scale-110 transition-transform duration-500">
        <svg class="w-32 h-32 text-white" viewBox="0 0 24 24" fill="currentColor">
            <!-- Simplified Temple/Shikhara Silhouette -->
            <path d="M12 2L9 8h6l-3-6zM6 9l-2 6h16l-2-6H6zm-3 7v6h20v-6H3z"/>
        </svg>
    </div>

    <!-- Content -->
    <div class="relative z-10 flex flex-col h-full justify-between gap-6">
        <div class="flex justify-between items-start">
            <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-bold tracking-wider uppercase border border-white/30">
                {{ $title }}
            </span>
            <div class="p-2 bg-white/10 rounded-full backdrop-blur-md">
                <x-lucide-arrow-right class="w-4 h-4 text-white" />
            </div>
        </div>

        <div>
            <h2 class="font-serif text-3xl font-bold leading-tight mb-2 drop-shadow-sm">
                {{ $subtitle }}
            </h2>
            <div class="flex items-center gap-4 text-white/90 text-sm font-medium">
                <div class="flex items-center gap-1.5">
                    <x-lucide-clock class="w-4 h-4 opacity-80" />
                    <span>{{ $time }}</span>
                </div>
                <div class="w-1 h-1 rounded-full bg-white/50"></div>
                <div class="flex items-center gap-1.5">
                    <x-lucide-map-pin class="w-4 h-4 opacity-80" />
                    <span>{{ $location }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
