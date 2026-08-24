<x-layout>
    <x-slot:title>Home - DevoteConnect</x-slot>
    <x-slot:noPadding>true</x-slot>

    @php
        // Mock Data
        $user = (object)['first_name' => 'Arjun'];
        $city = 'Varanasi';
        $streak = 12;
        
        // Streak Days (Sun-Sat)
        $days = [
            ['label' => 'S', 'status' => 'checked'],
            ['label' => 'M', 'status' => 'checked'],
            ['label' => 'T', 'status' => 'checked'],
            ['label' => 'W', 'status' => 'today'],
            ['label' => 'T', 'status' => 'future'],
            ['label' => 'F', 'status' => 'future'],
            ['label' => 'S', 'status' => 'future'],
        ];
    @endphp

    <x-slot:customHeader>
        <div class="bg-gradient-to-b from-saffron-600 via-saffron-500 to-transparent pt-6 pb-24 px-6 text-white relative">
            
            <!-- Header Row -->
            <div class="flex items-center justify-between z-10 relative">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-serif font-bold text-white drop-shadow-sm">Namaste, {{ $user->first_name }}</h1>
                    <button class="flex items-center gap-1 bg-white/20 backdrop-blur-sm border border-white/30 rounded-full px-2.5 py-1 text-xs font-medium hover:bg-white/30 transition">
                        <x-lucide-map-pin class="w-3 h-3 text-gold-400" />
                        {{ $city }}
                        <x-lucide-chevron-down class="w-3 h-3 opacity-70" />
                    </button>
                </div>
                <button class="relative p-2 rounded-full bg-white/10 shadow-inner backdrop-blur-sm hover:bg-white/20 transition border border-white/20">
                    <x-lucide-bell class="w-5 h-5 text-white" />
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-maroon-700 rounded-full border border-white"></span>
                </button>
            </div>
            
        </div>
    </x-slot>

    <div class="-mt-20 px-6 pb-6 space-y-8 relative z-20">
        
        <!-- Weekly Streak Strip -->
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-5 shadow-lg-warm border border-saffron-100 relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-saffron-100 rounded-full blur-3xl opacity-50"></div>
            
            <div class="flex justify-between items-center mb-4 relative z-10">
                <h2 class="font-serif font-bold text-ink-900 text-lg">Daily Sankalp Streak</h2>
                <div class="flex items-center gap-1.5 bg-saffron-50 px-2.5 py-1 rounded-full border border-saffron-200">
                    <x-lucide-flame class="w-4 h-4 text-saffron-600" />
                    <span class="text-xs font-bold text-saffron-700">{{ $streak }}</span>
                </div>
            </div>
            
            <div class="flex justify-between items-center relative z-10">
                @foreach($days as $day)
                    <div class="flex flex-col items-center gap-2">
                        <span class="text-[10px] font-bold text-saffron-800/60 uppercase tracking-widest">{{ $day['label'] }}</span>
                        
                        @if($day['status'] === 'checked')
                            <div class="w-8 h-8 rounded-full bg-saffron-500 shadow-sm flex items-center justify-center text-white">
                                <x-lucide-check class="w-4 h-4 stroke-[3]" />
                            </div>
                        @elseif($day['status'] === 'today')
                            <div class="w-8 h-8 rounded-full border-2 border-saffron-500 bg-saffron-50 flex items-center justify-center relative">
                                <div class="w-2 h-2 bg-saffron-500 rounded-full"></div>
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-full bg-saffron-100/50 flex items-center justify-center text-saffron-800/30">
                                <div class="w-1.5 h-1.5 bg-current rounded-full"></div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Today's Sankalp Progress Card -->
        <div class="bg-cream-50 rounded-3xl p-6 shadow-sm border border-saffron-200/60 text-center flex flex-col items-center">
            <h2 class="font-serif font-bold text-xl text-saffron-900 mb-6">Today's Sankalp</h2>
            
            <x-progress-ring percentage="40" size="160" stroke="12" color="text-saffron-500" trackColor="text-saffron-100">
                <span class="text-3xl font-bold text-saffron-600 drop-shadow-sm">40%</span>
                <span class="text-xs font-bold tracking-wide text-saffron-800/70 mt-1">2 OF 5 DONE</span>
            </x-progress-ring>
            
            <div class="flex gap-4 mt-8 w-full">
                <button class="flex-1 flex justify-center items-center gap-2 py-3.5 bg-saffron-50 rounded-2xl text-saffron-800 font-semibold shadow-sm border border-saffron-200 hover:bg-saffron-100 transition active:scale-95">
                    <x-lucide-headphones class="w-5 h-5 text-saffron-600" />
                    Listen
                </button>
                <button class="flex-1 flex justify-center items-center gap-2 py-3.5 bg-saffron-50 rounded-2xl text-saffron-800 font-semibold shadow-sm border border-saffron-200 hover:bg-saffron-100 transition active:scale-95">
                    <x-lucide-book-open class="w-5 h-5 text-saffron-600" />
                    Read
                </button>
            </div>
        </div>

        <!-- Category Chip Row -->
        <div>
            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide -mx-6 px-6">
                <x-category-chip label="Katha" icon="lucide-book-open" :active="true" />
                <x-category-chip label="Jagran" icon="lucide-moon" />
                <x-category-chip label="Kirtan" icon="lucide-music" />
                <x-category-chip label="Satsang" icon="lucide-users" />
                <x-category-chip label="Yatra" icon="lucide-map" />
                <x-category-chip label="Mahotsav" icon="lucide-party-popper" />
            </div>
        </div>

        <!-- Near You Today -->
        <div>
            <div class="flex justify-between items-end mb-4">
                <h2 class="font-serif font-bold text-2xl text-saffron-900">Near You Today</h2>
                <a href="#" class="text-sm font-semibold text-saffron-600 hover:text-saffron-700">View All</a>
            </div>
            
            <div class="flex gap-4 overflow-x-auto pb-6 -mx-6 px-6 scrollbar-hide snap-x">
                <div class="w-64 flex-shrink-0 snap-start">
                    <x-event-card 
                        title="Bhagwat Katha" 
                        subtitle="Kashi Vishwanath" 
                        attendees="1,204" 
                        status="Live" 
                        imageUrl="https://images.unsplash.com/photo-1604928135859-994df558110b?auto=format&fit=crop&q=80&w=400"
                    />
                </div>
                <div class="w-64 flex-shrink-0 snap-start">
                    <x-event-card 
                        title="Ganga Aarti" 
                        subtitle="Dashashwamedh Ghat" 
                        attendees="845" 
                        status="Starts in 2h" 
                        imageUrl="https://images.unsplash.com/photo-1542642135-24328323aeb2?auto=format&fit=crop&q=80&w=400"
                    />
                </div>
            </div>
        </div>

        <!-- Daily Sankalp Checklist -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-saffron-100">
            <h2 class="font-serif font-bold text-xl text-saffron-900 mb-6">Today's Checklist</h2>
            
            <x-timeline-item time="06:00 AM" title="Morning Aarti" description="Attend or watch live Aarti." status="completed">
                <button class="px-4 py-1.5 bg-saffron-100 text-saffron-800 rounded-full text-xs font-bold tracking-wide border border-saffron-200 flex items-center gap-1 opacity-70 cursor-default">
                    <x-lucide-check class="w-3 h-3" /> Done
                </button>
            </x-timeline-item>
            
            <x-timeline-item time="08:00 AM" title="Read Today's Katha Excerpt" description="10 mins reading from Ramcharitmanas." status="completed">
                <button class="px-4 py-1.5 bg-saffron-100 text-saffron-800 rounded-full text-xs font-bold tracking-wide border border-saffron-200 flex items-center gap-1 opacity-70 cursor-default">
                    <x-lucide-check class="w-3 h-3" /> Done
                </button>
            </x-timeline-item>
            
            <x-timeline-item time="Anytime" title="Panchang Check" description="View today's auspicious timings." status="current">
                <button class="px-4 py-1.5 bg-gradient-to-r from-saffron-500 to-saffron-600 text-white rounded-full text-xs font-bold tracking-wide shadow-sm hover:shadow-md transition active:scale-95 flex items-center gap-1">
                    Start <x-lucide-arrow-right class="w-3 h-3" />
                </button>
            </x-timeline-item>
            
            <x-timeline-item time="Evening" title="Satsang Video" description="Listen to 15 mins of Pravachan." status="upcoming" :isLast="true">
                <button class="px-4 py-1.5 bg-white text-saffron-600 rounded-full text-xs font-bold tracking-wide border border-saffron-200 hover:bg-saffron-50 transition active:scale-95 flex items-center gap-1">
                    Start <x-lucide-arrow-right class="w-3 h-3" />
                </button>
            </x-timeline-item>
        </div>
        
    </div>
    
    <!-- Override the bottom nav active state via pushing to a script or just knowing it defaults to 'home' in the component -->
    
    <style>
        /* Hide scrollbar for horizontal scrolling elements */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</x-layout>
