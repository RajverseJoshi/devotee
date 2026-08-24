<div>
    <x-slot:customHeader>
        <div class="bg-white sticky top-0 z-40 border-b border-saffron-100 shadow-sm">
            <!-- Top Bar -->
            <div class="p-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Mobile Back Button -->
                    <a href="/" class="lg:hidden p-2 -ml-2 rounded-full hover:bg-saffron-50 text-saffron-700 transition">
                        <x-lucide-arrow-left class="w-5 h-5" />
                    </a>
                    <h1 class="text-2xl font-serif font-bold text-saffron-900">Discover</h1>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-saffron-50 rounded-full border border-saffron-200">
                    <x-lucide-clock class="w-4 h-4 text-saffron-600" />
                    <span class="text-xs font-bold text-saffron-800 tracking-wide uppercase">{{ now()->format('h:i A') }}</span>
                </div>
            </div>

            <!-- Sticky Filter Bar -->
            <div class="px-6 pb-4 space-y-4">
                <!-- Search Input -->
                <div class="relative">
                    <x-lucide-search class="w-5 h-5 text-saffron-400 absolute left-4 top-1/2 -translate-y-1/2" />
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search Kathas, Jagrans, Yatras..." class="w-full pl-12 pr-4 py-3 bg-saffron-50/50 border border-saffron-200 rounded-full text-ink-900 placeholder-saffron-800/40 focus:outline-none focus:ring-2 focus:ring-saffron-400 focus:bg-white transition-all shadow-inner">
                    @if($search)
                        <button wire:click="$set('search', '')" class="absolute right-4 top-1/2 -translate-y-1/2 text-saffron-400 hover:text-saffron-600 transition">
                            <x-lucide-x class="w-5 h-5" />
                        </button>
                    @endif
                </div>

                <!-- Filters -->
                <div class="space-y-3">
                    <!-- Categories -->
                    <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide -mx-6 px-6">
                        @foreach(['Katha', 'Jagran', 'Yatra', 'Kirtan', 'Satsang', 'Mahotsav'] as $cat)
                            <button wire:click="setCategory('{{ $cat }}')" class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide transition-colors border {{ $category === $cat ? 'bg-saffron-500 text-white border-saffron-600 shadow-sm' : 'bg-white text-saffron-800 border-saffron-200 hover:bg-saffron-50' }}">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                    <!-- Cities -->
                    <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide -mx-6 px-6">
                        @foreach(['Varanasi', 'Ayodhya', 'Mathura', 'Vrindavan', 'Rishikesh', 'Delhi', 'Indore', 'Ujjain'] as $c)
                            <button wire:click="setCity('{{ $c }}')" class="flex-shrink-0 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition-colors border {{ $city === $c ? 'bg-ink-900 text-white border-black' : 'bg-transparent text-ink-900/60 border-saffron-200 hover:border-saffron-400 hover:text-ink-900' }}">
                                <x-lucide-map-pin class="w-3 h-3 inline-block -mt-0.5 mr-0.5 opacity-70" /> {{ $c }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Main Content Grid -->
    <div class="p-6 relative">
        @if(count($this->events) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($this->events as $event)
                    <div wire:key="event-{{ $event['id'] }}" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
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

            @if($this->totalCount > $visibleCount)
                <div class="mt-8 text-center">
                    <button wire:click="loadMore" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-saffron-100 text-saffron-800 font-semibold text-sm hover:bg-saffron-200 transition">
                        <x-lucide-loader-2 class="w-4 h-4 animate-spin hidden" wire:loading.class.remove="hidden" wire:target="loadMore" />
                        Load More Events
                    </button>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="py-20 flex flex-col items-center justify-center text-center animate-in zoom-in-95 duration-300">
                <div class="w-24 h-24 mb-6 relative">
                    <div class="absolute inset-0 bg-saffron-100 rounded-full blur-xl opacity-50"></div>
                    <div class="relative bg-white rounded-full p-4 shadow-sm border border-saffron-100">
                        <x-lucide-flame class="w-full h-full text-saffron-300" />
                    </div>
                </div>
                <h3 class="font-serif font-bold text-2xl text-ink-900 mb-2">No events found</h3>
                <p class="text-ink-900/60 max-w-xs mb-8">We couldn't find any events matching your current filters. Try selecting a different city or category.</p>
                <x-button-outline wire:click="clearFilters">
                    Clear all filters
                </x-button-outline>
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
