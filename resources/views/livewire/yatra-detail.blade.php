<div class="pb-24 lg:pb-6 relative">
    <x-slot:customHeader>
        <!-- Absolute Header over Hero Image -->
        <div class="absolute top-0 w-full z-40 p-6 flex justify-between items-start">
            <a href="/" class="p-2 bg-black/20 backdrop-blur-md rounded-full text-white hover:bg-black/40 transition border border-white/20">
                <x-lucide-arrow-left class="w-5 h-5" />
            </a>
            <div class="flex gap-2">
                <button class="p-2 bg-black/20 backdrop-blur-md rounded-full text-white hover:bg-black/40 transition border border-white/20">
                    <x-lucide-share-2 class="w-5 h-5" />
                </button>
            </div>
        </div>
    </x-slot>

    <!-- 1. Hero Image Banner with Progress Ring Overlay -->
    <div class="relative w-full h-[450px] lg:h-[500px]">
        <img src="{{ $yatra['image'] }}" alt="{{ $yatra['title'] }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-saffron-50 via-saffron-900/60 to-black/20"></div>
        
        <!-- Hero Content -->
        <div class="absolute bottom-0 w-full p-6 pt-20 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-block px-3 py-1 bg-saffron-500/90 backdrop-blur text-white text-[10px] font-bold tracking-wider uppercase rounded-full border border-saffron-400 shadow-sm">
                        {{ $yatra['category'] }}
                    </span>
                    @if($yatra['status'])
                        <x-badge type="live">{{ $yatra['status'] }}</x-badge>
                    @endif
                </div>
                <h1 class="font-serif font-bold text-4xl lg:text-5xl text-white drop-shadow-sm leading-tight mb-2">
                    {{ $yatra['title'] }}
                </h1>
            </div>
            
            <!-- Progress Ring Overlay -->
            <div class="flex flex-col items-center sm:items-end mb-2 sm:mb-0">
                <div class="bg-black/20 backdrop-blur-md rounded-3xl p-4 border border-white/10 shadow-xl flex items-center gap-4">
                    <x-progress-ring :percentage="$yatra['progress']" size="80" stroke="6" color="text-saffron-400" trackColor="text-white/20">
                        <span class="text-lg font-bold text-white drop-shadow-sm">{{ $yatra['progress'] }}%</span>
                    </x-progress-ring>
                    <div>
                        <p class="text-xs font-bold text-white/70 uppercase tracking-widest">Route Status</p>
                        <p class="text-sm font-semibold text-white">Yatra is in progress</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-6 space-y-10 mt-6 relative z-10 max-w-4xl mx-auto">
        
        <!-- 2. & 3. Route Checkpoints (Vertical Stepper) -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-saffron-200">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-full bg-saffron-50 flex items-center justify-center border border-saffron-100">
                    <x-lucide-map class="w-5 h-5 text-saffron-600" />
                </div>
                <h2 class="font-serif font-bold text-2xl text-ink-900">Live Route</h2>
            </div>
            
            <div class="pl-2">
                @foreach($yatra['checkpoints'] as $idx => $cp)
                    @php
                        // If status is upcoming, line should be dotted. If completed/current, solid.
                        $lineStyle = $cp['status'] === 'upcoming' ? 'dotted' : 'solid';
                    @endphp
                    <x-timeline-item 
                        :time="$cp['time']" 
                        :title="$cp['title']" 
                        :description="$cp['description']"
                        :status="$cp['status']" 
                        :isLast="$loop->last"
                        :isRoute="true"
                        :routeLineStyle="$lineStyle"
                    >
                        @if($cp['status'] === 'current')
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-saffron-50 border border-saffron-200 text-saffron-700 rounded-full text-xs font-bold tracking-wide mt-1">
                                <span class="relative flex h-2 w-2">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-saffron-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-saffron-500"></span>
                                </span>
                                Passing Now
                            </div>
                        @endif
                    </x-timeline-item>
                @endforeach
            </div>
        </div>

        <!-- 5. "Notify me" Card -->
        <div class="bg-gradient-to-br from-cream-50 to-saffron-50 rounded-3xl p-6 shadow-sm border border-saffron-200 flex flex-col sm:flex-row justify-between items-center gap-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center flex-shrink-0 text-saffron-500 mt-1">
                    <x-lucide-bell-ring class="w-6 h-6" />
                </div>
                <div>
                    <h3 class="font-bold text-ink-900 text-lg">Route Alerts</h3>
                    <p class="text-sm text-ink-900/70">Get notified via SMS when the Yatra reaches your preferred checkpoint.</p>
                </div>
            </div>
            
            <div class="w-full sm:w-auto flex flex-col items-end gap-3 min-w-[200px]">
                <!-- Toggle -->
                <button wire:click="toggleNotify" class="w-12 h-6 rounded-full p-1 transition-colors duration-300 {{ $notifyEnabled ? 'bg-saffron-500' : 'bg-saffron-200' }}">
                    <div class="w-4 h-4 rounded-full bg-white shadow-sm transition-transform duration-300 {{ $notifyEnabled ? 'translate-x-6' : 'translate-x-0' }}"></div>
                </button>
                
                @if($notifyEnabled)
                    <select wire:model="notifyCheckpoint" class="w-full text-sm px-3 py-2 bg-white border border-saffron-200 rounded-lg focus:outline-none focus:border-saffron-500 shadow-sm animate-in fade-in slide-in-from-top-2">
                        @foreach($yatra['checkpoints'] as $cp)
                            @if($cp['status'] === 'upcoming')
                                <option value="{{ $cp['id'] }}">{{ $cp['title'] }}</option>
                            @endif
                        @endforeach
                    </select>
                @endif
            </div>
        </div>

        <!-- 4. Parking & Restrictions (Alpine Accordion) -->
        <div x-data="{ expanded: false }" class="bg-white rounded-3xl border border-saffron-200 shadow-sm overflow-hidden">
            <button @click="expanded = !expanded" class="w-full p-6 flex justify-between items-center bg-white hover:bg-saffron-50/50 transition">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-saffron-50 flex items-center justify-center text-saffron-700">
                        <x-lucide-alert-triangle class="w-5 h-5" />
                    </div>
                    <div class="text-left">
                        <h3 class="font-bold text-ink-900">Parking & Road Closures</h3>
                        <p class="text-xs text-ink-900/60">Tap to view important travel advisories</p>
                    </div>
                </div>
                <x-lucide-chevron-down class="w-5 h-5 text-saffron-600 transition-transform duration-300" x-bind:class="expanded ? 'rotate-180' : ''" />
            </button>
            
            <div x-show="expanded" x-collapse x-cloak>
                <div class="p-6 pt-0 space-y-4">
                    @foreach($yatra['restrictions'] as $rest)
                        <div class="p-4 rounded-2xl bg-saffron-50/50 border border-saffron-100 flex gap-4">
                            <x-lucide-shield-alert class="w-5 h-5 text-maroon-700/70 flex-shrink-0 mt-0.5" />
                            <div>
                                <h4 class="font-bold text-ink-900 text-sm">{{ $rest['area'] }}</h4>
                                <p class="text-sm text-ink-900/70 mt-1">{{ $rest['note'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 6. Featured Saints -->
        <div>
            <h3 class="text-sm font-bold text-saffron-800/60 uppercase tracking-widest mb-4">Lead Organizers</h3>
            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide -mx-6 px-6 sm:mx-0 sm:px-0">
                @foreach($yatra['saints'] as $saint)
                    <div class="flex flex-col items-center gap-2 flex-shrink-0 cursor-pointer group w-20">
                        <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-saffron-200 shadow-md group-hover:border-saffron-500 transition-colors relative">
                            <img src="{{ $saint['image'] }}" alt="{{ $saint['name'] }}" class="w-full h-full object-cover">
                        </div>
                        <div class="text-center">
                            <h4 class="text-xs font-bold text-ink-900 leading-tight">{{ $saint['name'] }}</h4>
                            <p class="text-[9px] text-saffron-700 font-medium">{{ $saint['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 7. VIP Viewing Gallery Booking -->
        <div class="bg-gradient-to-br from-saffron-600 to-saffron-700 rounded-3xl p-6 md:p-8 shadow-lg text-white relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
                <x-lucide-camera class="w-48 h-48" />
            </div>
            
            <div class="relative z-10 w-full md:w-2/3">
                <div class="flex items-center gap-2 mb-2">
                    <x-lucide-camera class="w-5 h-5 text-gold-400" />
                    <h3 class="font-serif font-bold text-2xl">VIP Viewing Gallery</h3>
                </div>
                <p class="text-saffron-100 text-sm mb-4">Book exclusive gallery access along the route for a comfortable, elevated darshan experience.</p>
                <div class="flex gap-4 mb-2">
                    <span class="inline-flex items-center gap-1 text-xs font-bold bg-white/10 px-2 py-1 rounded border border-white/20"><x-lucide-coffee class="w-3 h-3" /> Refreshments</span>
                    <span class="inline-flex items-center gap-1 text-xs font-bold bg-white/10 px-2 py-1 rounded border border-white/20"><x-lucide-chair class="w-3 h-3" /> Seated</span>
                </div>
            </div>
            
            <div class="relative z-10 w-full md:w-1/3 flex flex-col items-end gap-4">
                <div class="text-right w-full">
                    <span class="block text-xs font-bold uppercase tracking-wider text-saffron-200 mb-1">Pass Price</span>
                    <span class="text-3xl font-bold">₹1100 <span class="text-sm font-normal opacity-80">/ person</span></span>
                </div>
                <button wire:click="toggleVipModal" class="w-full py-3.5 bg-white text-saffron-700 font-bold rounded-2xl shadow-md hover:bg-saffron-50 transition active:scale-95 flex justify-center items-center gap-2">
                    Book Passes
                </button>
            </div>
        </div>
        
    </div>

    <!-- VIP Booking Modal (Reused Logic) -->
    @if($showVipModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center px-4" x-data x-cloak>
            <div class="absolute inset-0 bg-ink-900/40 backdrop-blur-sm" wire:click="toggleVipModal"></div>
            <div class="bg-white w-full max-w-sm rounded-3xl p-6 shadow-2xl relative z-10 animate-in zoom-in-95 duration-200">
                <button wire:click="toggleVipModal" class="absolute top-4 right-4 p-2 bg-saffron-50 text-saffron-800 rounded-full hover:bg-saffron-100">
                    <x-lucide-x class="w-4 h-4" />
                </button>
                
                <h3 class="font-serif font-bold text-2xl text-ink-900 mb-2">Gallery Passes</h3>
                <p class="text-sm text-ink-900/60 mb-6">Select number of passes</p>
                
                <div class="flex items-center justify-between bg-saffron-50 rounded-2xl p-4 border border-saffron-200 mb-6">
                    <button wire:click="decrementSeats" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl shadow-sm text-saffron-800 font-bold text-xl active:scale-95 border border-saffron-100 disabled:opacity-50" @if($vipSeats <= 1) disabled @endif>-</button>
                    <div class="text-2xl font-bold text-ink-900">{{ $vipSeats }}</div>
                    <button wire:click="incrementSeats" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl shadow-sm text-saffron-800 font-bold text-xl active:scale-95 border border-saffron-100 disabled:opacity-50" @if($vipSeats >= 10) disabled @endif>+</button>
                </div>
                
                <div class="flex justify-between items-center mb-6 px-2">
                    <span class="text-ink-900 font-medium">Total Amount</span>
                    <span class="font-bold text-2xl text-saffron-700">₹{{ $vipSeats * 1100 }}</span>
                </div>
                
                @if(session()->has('vip_success'))
                    <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 rounded-xl">
                        {{ session('vip_success') }}
                    </div>
                @else
                    <button wire:click="processVipPayment" class="w-full py-3.5 bg-gradient-to-r from-saffron-500 to-saffron-600 text-white font-bold rounded-2xl shadow-md hover:shadow-lg transition active:scale-95 flex justify-center items-center gap-2">
                        Proceed to Payment
                        <x-lucide-arrow-right class="w-4 h-4" />
                    </button>
                @endif
            </div>
        </div>
    @endif

    <style>
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        [x-cloak] {
            display: none !important;
        }
    </style>
</div>
