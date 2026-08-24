<div class="pb-28 lg:pb-12 max-w-4xl mx-auto">
    <!-- 1. Tab Switcher -->
    <div class="p-6 pb-2 sticky top-[72px] z-30 bg-saffron-50/90 backdrop-blur-md">
        <div class="bg-saffron-100/50 p-1 rounded-full flex gap-1 shadow-inner border border-saffron-200">
            <button wire:click="setTab('listen')" class="flex-1 py-2.5 rounded-full text-sm font-bold transition-all duration-300 flex items-center justify-center gap-2 {{ $activeTab === 'listen' ? 'bg-saffron-500 text-white shadow-md' : 'text-saffron-700 hover:bg-saffron-100' }}">
                <x-lucide-headphones class="w-4 h-4" /> Listen
            </button>
            <button wire:click="setTab('watch')" class="flex-1 py-2.5 rounded-full text-sm font-bold transition-all duration-300 flex items-center justify-center gap-2 {{ $activeTab === 'watch' ? 'bg-saffron-500 text-white shadow-md' : 'text-saffron-700 hover:bg-saffron-100' }}">
                <x-lucide-play-circle class="w-4 h-4" /> Watch
            </button>
        </div>
    </div>

    <div class="p-6">
        @if($activeTab === 'listen')
            <!-- 2. Listen Tab (Spiritual Sleep & Calm) -->
            <div class="animate-in fade-in slide-in-from-right-4 duration-300 space-y-10">
                
                <!-- Hero Card -->
                <div>
                    <h3 class="font-serif font-bold text-2xl text-ink-900 mb-4">Featured</h3>
                    <div class="bg-gradient-to-br from-ink-900 to-indigo-950 rounded-3xl p-6 text-white shadow-xl relative overflow-hidden group">
                        <!-- Abstract Waveform Graphic -->
                        <div class="absolute inset-0 opacity-20 pointer-events-none flex items-center justify-center gap-1.5">
                            @for($i = 0; $i < 20; $i++)
                                <div class="w-2 bg-saffron-400 rounded-full animate-pulse" style="height: {{ rand(20, 100) }}%; animation-duration: {{ 1 + ($i * 0.1) }}s;"></div>
                            @endfor
                        </div>
                        
                        <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                            <div class="w-full md:w-1/3 aspect-square rounded-2xl overflow-hidden shadow-lg border-2 border-white/10">
                                <img src="{{ $listenData['hero']['image'] }}" alt="{{ $listenData['hero']['title'] }}" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full md:w-2/3 flex flex-col items-start">
                                <span class="text-xs font-bold uppercase tracking-widest text-saffron-400 mb-2 bg-saffron-400/10 px-2 py-1 rounded">Tonight's Calm</span>
                                <h4 class="font-serif font-bold text-3xl mb-1 leading-tight">{{ $listenData['hero']['title'] }}</h4>
                                <p class="text-white/70 mb-6">{{ $listenData['hero']['artist'] }}</p>
                                
                                <button wire:click="playAudio('{{ $listenData['hero']['id'] }}', '{{ addslashes($listenData['hero']['title']) }}', '{{ addslashes($listenData['hero']['artist']) }}', '{{ $listenData['hero']['image'] }}')" class="px-6 py-3 bg-white text-ink-900 font-bold rounded-full shadow-lg hover:scale-105 active:scale-95 transition-transform flex items-center gap-2">
                                    <x-lucide-play class="w-5 h-5 fill-current" /> Play Audio
                                    <span class="text-ink-900/40 text-xs ml-2 font-medium">{{ $listenData['hero']['duration'] }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Rows -->
                @foreach($listenData['categories'] as $category)
                    <div>
                        <div class="flex justify-between items-end mb-4">
                            <h3 class="font-serif font-bold text-2xl text-ink-900">{{ $category['name'] }}</h3>
                            <button class="text-xs font-bold text-saffron-600 hover:text-saffron-700 uppercase tracking-wide">See All</button>
                        </div>
                        <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide -mx-6 px-6 snap-x">
                            @foreach($category['items'] as $track)
                                <div class="w-32 sm:w-40 flex-shrink-0 snap-start cursor-pointer group" wire:click="playAudio('{{ $track['id'] }}', '{{ addslashes($track['title']) }}', '{{ addslashes($track['artist']) }}', '{{ $track['image'] }}')">
                                    <div class="w-full aspect-square rounded-2xl overflow-hidden shadow-sm mb-3 border border-saffron-100 group-hover:border-saffron-400 transition-colors relative">
                                        <img src="{{ $track['image'] }}" alt="{{ $track['title'] }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <div class="w-10 h-10 bg-white/30 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/50">
                                                <x-lucide-play class="w-4 h-4 text-white fill-white ml-0.5" />
                                            </div>
                                        </div>
                                    </div>
                                    <h5 class="font-bold text-sm text-ink-900 leading-tight group-hover:text-saffron-700 transition-colors line-clamp-2">
                                        {{ $track['title'] }}
                                    </h5>
                                    <p class="text-[11px] text-ink-900/60 mt-0.5 truncate">{{ $track['artist'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                
            </div>
        @else
            <!-- 3. Watch Tab (Bhakti Vault) -->
            <div class="animate-in fade-in slide-in-from-left-4 duration-300">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($watchData as $video)
                        <div class="cursor-pointer group">
                            <div class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-sm mb-3 border border-saffron-100 group-hover:border-saffron-400 transition-colors">
                                <img src="{{ $video['image'] }}" alt="{{ $video['title'] }}" class="w-full h-full object-cover">
                                <!-- Overlays -->
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors"></div>
                                
                                <!-- Play Button -->
                                <div class="absolute inset-0 m-auto w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/40 group-hover:scale-110 transition-transform">
                                    <x-lucide-play class="w-5 h-5 text-white fill-white ml-0.5" />
                                </div>
                                
                                <!-- Duration Badge -->
                                <div class="absolute bottom-2 right-2 px-1.5 py-0.5 bg-black/70 backdrop-blur-sm text-white text-[10px] font-bold rounded">
                                    {{ $video['duration'] }}
                                </div>
                            </div>
                            <h4 class="font-bold text-lg text-ink-900 leading-tight group-hover:text-saffron-700 transition-colors line-clamp-2 mb-1">
                                {{ $video['title'] }}
                            </h4>
                            <div class="flex items-center text-xs font-medium text-ink-900/60 gap-2">
                                <span>{{ $video['artist'] }}</span>
                                <span class="w-1 h-1 rounded-full bg-ink-900/30"></span>
                                <span>{{ $video['views'] }} views</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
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
