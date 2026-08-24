<div class="pb-24 lg:pb-6 animate-in fade-in duration-500 max-w-4xl mx-auto">
    
    <!-- 1. Profile Header -->
    <div class="bg-white px-6 pt-8 pb-6 border-b border-saffron-100 flex flex-col items-center text-center relative overflow-hidden">
        <!-- Decorative Background Element -->
        <div class="absolute top-0 w-full h-32 bg-gradient-to-b from-saffron-100/50 to-transparent"></div>
        
        <div class="relative w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg ring-4 ring-gold-400 mb-4 z-10">
            <img src="{{ $saint['image'] }}" alt="{{ $saint['name'] }}" class="w-full h-full object-cover">
        </div>
        
        <h2 class="font-serif font-bold text-3xl text-ink-900 leading-tight mb-1 relative z-10">{{ $saint['name'] }}</h2>
        <p class="text-sm font-medium text-saffron-700 mb-6 relative z-10">{{ $saint['title'] }}</p>
        
        <button wire:click="toggleFollow" class="relative z-10 px-8 py-2.5 rounded-full font-bold text-sm transition-all duration-300 flex items-center gap-2 {{ $isFollowing ? 'bg-saffron-500 text-white shadow-md border-transparent' : 'bg-white text-saffron-600 border border-saffron-500 hover:bg-saffron-50' }}">
            @if($isFollowing)
                <x-lucide-check class="w-4 h-4" /> Following
            @else
                <x-lucide-bell class="w-4 h-4" /> Follow
            @endif
        </button>
    </div>

    <!-- 2. Stats Row -->
    <div class="bg-saffron-50/50 px-6 py-4 flex justify-around border-b border-saffron-100">
        <div class="flex flex-col items-center">
            <div class="flex items-center gap-1.5 text-ink-900 font-bold mb-0.5">
                <x-lucide-users class="w-4 h-4 text-saffron-500" />
                <span class="text-lg">{{ $saint['followers'] }}</span>
            </div>
            <span class="text-[10px] font-bold text-ink-900/50 uppercase tracking-widest">Followers</span>
        </div>
        <div class="w-px h-8 bg-saffron-200"></div>
        <div class="flex flex-col items-center">
            <div class="flex items-center gap-1.5 text-ink-900 font-bold mb-0.5">
                <x-lucide-calendar-days class="w-4 h-4 text-saffron-500" />
                <span class="text-lg">{{ $saint['events_this_month'] }}</span>
            </div>
            <span class="text-[10px] font-bold text-ink-900/50 uppercase tracking-widest">Events / Mo</span>
        </div>
        <div class="w-px h-8 bg-saffron-200"></div>
        <div class="flex flex-col items-center">
            <div class="flex items-center gap-1.5 text-ink-900 font-bold mb-0.5">
                <x-lucide-award class="w-4 h-4 text-saffron-500" />
                <span class="text-lg">{{ $saint['years_active'] }}</span>
            </div>
            <span class="text-[10px] font-bold text-ink-900/50 uppercase tracking-widest">Yrs Active</span>
        </div>
    </div>

    <div class="p-6 space-y-10">
        
        <!-- 4. About Section -->
        <div>
            <h3 class="font-serif font-bold text-2xl text-ink-900 mb-3">About</h3>
            <p class="text-ink-900/80 leading-relaxed text-sm">
                <span class="float-left text-5xl font-serif text-saffron-400 mr-2 -mt-2 leading-none">{{ substr($saint['bio'], 0, 1) }}</span>
                {{ substr($saint['bio'], 1) }}
            </p>
        </div>

        <!-- 3. Upcoming Itinerary -->
        <div>
            <div class="flex justify-between items-end mb-4">
                <h3 class="font-serif font-bold text-2xl text-ink-900">Upcoming Itinerary</h3>
                <a href="#" class="text-xs font-bold text-saffron-600 hover:text-saffron-700 uppercase tracking-wide">View All</a>
            </div>
            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide -mx-6 px-6 snap-x">
                @foreach($saint['upcoming_events'] as $event)
                    <div class="w-64 flex-shrink-0 snap-start">
                        <x-event-card 
                            title="{{ $event['title'] }}" 
                            subtitle="{{ $event['subtitle'] }}" 
                            category="{{ $event['category'] }}"
                            attendees="{{ number_format($event['attendees']) }}" 
                            status="{{ $event['status'] }}" 
                            imageUrl="{{ $event['image'] }}"
                            :chatBadge="$event['chatBadge']"
                        />
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 5. Bhakti Vault Preview -->
        <div>
            <div class="flex justify-between items-end mb-4">
                <h3 class="font-serif font-bold text-2xl text-ink-900">Bhakti Vault</h3>
                <a href="#" class="text-xs font-bold text-saffron-600 hover:text-saffron-700 uppercase tracking-wide">See Library</a>
            </div>
            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide -mx-6 px-6 snap-x">
                @foreach($saint['vault'] as $video)
                    <div class="w-56 flex-shrink-0 snap-start cursor-pointer group">
                        <div class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-sm mb-2 border border-saffron-100 group-hover:border-saffron-300 transition-colors">
                            <img src="{{ $video['thumbnail'] }}" alt="{{ $video['title'] }}" class="w-full h-full object-cover">
                            <!-- Overlays -->
                            <div class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition-colors"></div>
                            
                            <!-- Play Button -->
                            <div class="absolute inset-0 m-auto w-10 h-10 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/40 group-hover:scale-110 transition-transform">
                                <x-lucide-play class="w-4 h-4 text-white fill-white ml-0.5" />
                            </div>
                            
                            <!-- Duration Badge -->
                            <div class="absolute bottom-2 right-2 px-1.5 py-0.5 bg-black/60 backdrop-blur text-white text-[10px] font-bold rounded">
                                {{ $video['duration'] }}
                            </div>
                        </div>
                        <h4 class="font-bold text-sm text-ink-900 leading-tight group-hover:text-saffron-700 transition-colors line-clamp-2">
                            {{ $video['title'] }}
                        </h4>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 6. Devotional News Mentions -->
        <div>
            <h3 class="font-serif font-bold text-2xl text-ink-900 mb-4">In the News</h3>
            <div class="space-y-4">
                @foreach($saint['news'] as $news)
                    <a href="#" class="flex gap-4 group bg-white p-3 rounded-2xl border border-saffron-100 hover:border-saffron-300 shadow-sm transition-all">
                        <div class="w-20 h-20 flex-shrink-0 rounded-xl overflow-hidden">
                            <img src="{{ $news['image'] }}" alt="News Thumbnail" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex flex-col justify-center">
                            <h4 class="font-bold text-ink-900 text-sm leading-snug mb-2 group-hover:text-saffron-700 transition-colors">
                                {{ $news['headline'] }}
                            </h4>
                            <span class="text-[10px] font-bold text-saffron-800/50 uppercase tracking-widest flex items-center gap-1">
                                <x-lucide-clock class="w-3 h-3" /> {{ $news['date'] }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    </div>

    <style>
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</div>
