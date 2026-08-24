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
                <button class="p-2 bg-black/20 backdrop-blur-md rounded-full text-white hover:bg-black/40 transition border border-white/20">
                    <x-lucide-bookmark class="w-5 h-5" />
                </button>
            </div>
        </div>
    </x-slot>

    <!-- 1. Hero Image Banner -->
    <div class="relative w-full h-[400px] lg:h-[500px]">
        <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-saffron-50 via-saffron-900/40 to-transparent"></div>
        
        <!-- Hero Content (Bottom aligned) -->
        <div class="absolute bottom-0 w-full p-6 pt-20">
            <div class="flex items-center gap-3 mb-3">
                <span class="inline-block px-3 py-1 bg-saffron-500/90 backdrop-blur text-white text-[10px] font-bold tracking-wider uppercase rounded-full border border-saffron-400">
                    {{ $event['category'] }}
                </span>
                @if($event['status'])
                    <x-badge :type="str_contains(strtolower($event['status']), 'live') ? 'live' : 'soon'">{{ $event['status'] }}</x-badge>
                @endif
            </div>
            <h1 class="font-serif font-bold text-4xl lg:text-5xl text-ink-900 drop-shadow-sm leading-tight mb-2">
                {{ $event['title'] }}
            </h1>
        </div>
    </div>

    <div class="px-6 space-y-8 -mt-2 relative z-10">
        
        <!-- 2. Featured Saints -->
        <div>
            <h3 class="text-sm font-bold text-saffron-800/60 uppercase tracking-widest mb-4">Featured Saints</h3>
            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide -mx-6 px-6">
                @foreach($event['saints'] as $saint)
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

        <!-- 3. Key Info Card -->
        <div class="bg-cream-50 rounded-3xl p-6 shadow-sm border border-saffron-200">
            <div class="space-y-4">
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full bg-gold-400/20 flex items-center justify-center flex-shrink-0 text-gold-500">
                        <x-lucide-map-pin class="w-5 h-5" />
                    </div>
                    <div>
                        <h4 class="font-bold text-ink-900">{{ $event['venue'] }}</h4>
                        <p class="text-sm text-ink-900/70">{{ $event['address'] }}</p>
                    </div>
                </div>
                <hr class="border-saffron-100">
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full bg-gold-400/20 flex items-center justify-center flex-shrink-0 text-gold-500">
                        <x-lucide-calendar class="w-5 h-5" />
                    </div>
                    <div>
                        <h4 class="font-bold text-ink-900">{{ $event['date_range'] }}</h4>
                        <p class="text-sm text-ink-900/70">{{ $event['timing'] }}</p>
                    </div>
                </div>
                <hr class="border-saffron-100">
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full bg-gold-400/20 flex items-center justify-center flex-shrink-0 text-gold-500">
                        <x-lucide-car class="w-5 h-5" />
                    </div>
                    <div class="flex items-center">
                        <p class="text-sm text-ink-900">{{ $event['parking'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Schedule (Alpine Accordion) -->
        <div x-data="{ active: 'Day 2' }">
            <h2 class="font-serif font-bold text-2xl text-ink-900 mb-6">Schedule</h2>
            <div class="space-y-4">
                @foreach($event['schedule'] as $day => $items)
                    <div class="bg-white rounded-2xl border border-saffron-100 shadow-sm overflow-hidden transition-all duration-300">
                        <button @click="active = (active === '{{ $day }}' ? '' : '{{ $day }}')" class="w-full px-5 py-4 flex justify-between items-center bg-saffron-50/50 hover:bg-saffron-50 focus:outline-none">
                            <h3 class="font-bold text-ink-900">{{ $day }}</h3>
                            <x-lucide-chevron-down class="w-5 h-5 text-saffron-600 transition-transform duration-300" x-bind:class="active === '{{ $day }}' ? 'rotate-180' : ''" />
                        </button>
                        
                        <div x-show="active === '{{ $day }}'" x-collapse x-cloak>
                            <div class="p-6 pb-2 bg-white">
                                @foreach($items as $idx => $item)
                                    <x-timeline-item 
                                        :time="$item['time']" 
                                        :title="$item['title']" 
                                        :status="$item['status']" 
                                        :isLast="$loop->last"
                                    />
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 5. VIP Booking & Sevadar Callout (Grid on Desktop) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- VIP Booking -->
            <div class="bg-gradient-to-br from-saffron-600 to-saffron-700 rounded-3xl p-6 shadow-lg text-white relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 opacity-10">
                    <x-lucide-star class="w-40 h-40" />
                </div>
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-2">
                        <x-lucide-star class="w-5 h-5 text-gold-400 fill-gold-400" />
                        <h3 class="font-serif font-bold text-2xl">VIP Darshan</h3>
                    </div>
                    <p class="text-saffron-100 text-sm mb-6 max-w-[250px]">Skip the lines with premium seating near the Vyas Peeth.</p>
                    
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 mb-6 flex justify-between items-center">
                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-saffron-200">Price</span>
                            <span class="text-2xl font-bold">₹501 <span class="text-sm font-normal opacity-80">/ seat</span></span>
                        </div>
                        <x-badge type="default" class="text-saffron-800 bg-gold-400 border-none font-bold">Available</x-badge>
                    </div>
                    
                    <button wire:click="toggleVipModal" class="w-full py-3.5 bg-white text-saffron-700 font-bold rounded-2xl shadow-md hover:bg-saffron-50 transition active:scale-95 flex justify-center items-center gap-2">
                        Book VIP Seat
                    </button>
                </div>
            </div>

            <!-- Sevadar Callout -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border-2 border-dashed border-saffron-300 flex flex-col items-center text-center justify-center">
                <div class="w-16 h-16 bg-saffron-50 rounded-full flex items-center justify-center mb-4 border border-saffron-100">
                    <x-lucide-heart-handshake class="w-8 h-8 text-saffron-600" />
                </div>
                <h3 class="font-serif font-bold text-xl text-ink-900 mb-2">Become a Sevadar</h3>
                <p class="text-sm text-ink-900/70 mb-6">Earn spiritual merit by volunteering to help manage crowds or serve Prasad.</p>
                <x-button-outline wire:click="toggleSevadarModal" class="w-full">
                    Register as Sevadar
                </x-button-outline>
            </div>
            
        </div>

        <!-- 7. Live Updates Feed -->
        <div class="pt-4" wire:poll.10s="pollUpdates">
            <div class="flex items-center gap-2 mb-6">
                <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                <h2 class="font-serif font-bold text-2xl text-ink-900">Live Updates</h2>
            </div>
            
            <div class="space-y-4">
                @foreach($updates as $update)
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-saffron-100 relative">
                        <!-- Connecting line for feed -->
                        @if(!$loop->last)
                            <div class="absolute top-12 left-[1.125rem] w-[2px] h-full bg-saffron-100 -z-10"></div>
                        @endif
                        
                        <div class="flex gap-3">
                            <div class="w-2 h-2 mt-2 rounded-full bg-saffron-500 ring-4 ring-saffron-100 flex-shrink-0"></div>
                            <div>
                                <span class="text-[10px] font-bold text-saffron-800/60 uppercase tracking-widest">{{ $update['time'] }}</span>
                                <p class="text-sm text-ink-900 mt-1">{{ $update['message'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 8. Sticky Mobile Bottom Bar -->
    <div class="fixed bottom-0 left-0 right-0 p-4 bg-white/90 backdrop-blur-md border-t border-saffron-200 shadow-[0_-10px_40px_rgba(0,0,0,0.05)] lg:hidden flex gap-3 z-40">
        <button class="flex-1 py-3 bg-saffron-50 text-saffron-800 font-bold rounded-2xl border border-saffron-200 flex justify-center items-center gap-2 text-sm shadow-sm">
            <x-lucide-navigation class="w-4 h-4" /> Directions
        </button>
        <button wire:click="toggleVipModal" class="flex-1 py-3 bg-gradient-to-r from-saffron-500 to-saffron-600 text-white font-bold rounded-2xl shadow-md flex justify-center items-center gap-2 text-sm">
            Book VIP
        </button>
    </div>

    <!-- VIP Booking Modal -->
    @if($showVipModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center px-4" x-data x-cloak>
            <div class="absolute inset-0 bg-ink-900/40 backdrop-blur-sm" wire:click="toggleVipModal"></div>
            <div class="bg-white w-full max-w-sm rounded-3xl p-6 shadow-2xl relative z-10 animate-in zoom-in-95 duration-200">
                <button wire:click="toggleVipModal" class="absolute top-4 right-4 p-2 bg-saffron-50 text-saffron-800 rounded-full hover:bg-saffron-100">
                    <x-lucide-x class="w-4 h-4" />
                </button>
                
                <h3 class="font-serif font-bold text-2xl text-ink-900 mb-2">Book VIP Darshan</h3>
                <p class="text-sm text-ink-900/60 mb-6">Select number of seats</p>
                
                <div class="flex items-center justify-between bg-saffron-50 rounded-2xl p-4 border border-saffron-200 mb-6">
                    <button wire:click="decrementSeats" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl shadow-sm text-saffron-800 font-bold text-xl active:scale-95 border border-saffron-100 disabled:opacity-50" @if($vipSeats <= 1) disabled @endif>-</button>
                    <div class="text-2xl font-bold text-ink-900">{{ $vipSeats }}</div>
                    <button wire:click="incrementSeats" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl shadow-sm text-saffron-800 font-bold text-xl active:scale-95 border border-saffron-100 disabled:opacity-50" @if($vipSeats >= 10) disabled @endif>+</button>
                </div>
                
                <div class="flex justify-between items-center mb-6 px-2">
                    <span class="text-ink-900 font-medium">Total Amount</span>
                    <span class="font-bold text-2xl text-saffron-700">₹{{ $vipSeats * 501 }}</span>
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

    <!-- Sevadar Modal -->
    @if($showSevadarModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center px-4" x-data x-cloak>
            <div class="absolute inset-0 bg-ink-900/40 backdrop-blur-sm" wire:click="toggleSevadarModal"></div>
            <div class="bg-white w-full max-w-sm rounded-3xl p-6 shadow-2xl relative z-10 animate-in zoom-in-95 duration-200">
                <button wire:click="toggleSevadarModal" class="absolute top-4 right-4 p-2 bg-saffron-50 text-saffron-800 rounded-full hover:bg-saffron-100">
                    <x-lucide-x class="w-4 h-4" />
                </button>
                
                <h3 class="font-serif font-bold text-2xl text-ink-900 mb-2">Sevadar Registration</h3>
                <p class="text-sm text-ink-900/60 mb-6">Volunteer for this event.</p>
                
                @if(session()->has('sevadar_success'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl text-center">
                        <x-lucide-check-circle class="w-8 h-8 mx-auto mb-2 text-green-500" />
                        {{ session('sevadar_success') }}
                    </div>
                    <button wire:click="toggleSevadarModal" class="w-full py-3 bg-saffron-100 text-saffron-800 font-bold rounded-xl">Close</button>
                @else
                    <form wire:submit.prevent="registerSevadar" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-ink-900/70 uppercase tracking-wider mb-1">Full Name</label>
                            <input type="text" wire:model="sevadarName" required class="w-full px-4 py-3 bg-saffron-50 border border-saffron-200 rounded-xl text-ink-900 focus:outline-none focus:ring-2 focus:ring-saffron-400">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-ink-900/70 uppercase tracking-wider mb-1">Phone Number</label>
                            <input type="tel" wire:model="sevadarPhone" required class="w-full px-4 py-3 bg-saffron-50 border border-saffron-200 rounded-xl text-ink-900 focus:outline-none focus:ring-2 focus:ring-saffron-400">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-ink-900/70 uppercase tracking-wider mb-1">Availability Slot</label>
                            <select wire:model="sevadarSlot" class="w-full px-4 py-3 bg-saffron-50 border border-saffron-200 rounded-xl text-ink-900 focus:outline-none focus:ring-2 focus:ring-saffron-400">
                                <option value="morning">Morning (8 AM - 2 PM)</option>
                                <option value="evening">Evening (4 PM - 9 PM)</option>
                                <option value="fullday">Full Day</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full py-3.5 mt-2 bg-gradient-to-r from-saffron-500 to-saffron-600 text-white font-bold rounded-2xl shadow-md hover:shadow-lg transition active:scale-95">
                            Submit Registration
                        </button>
                    </form>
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
