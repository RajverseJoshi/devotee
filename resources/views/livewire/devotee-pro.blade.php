<div class="bg-cream-50 min-h-screen pb-24 lg:pb-12">
    <!-- 1. Hero Section with Gold-Ray Burst -->
    <div class="relative overflow-hidden bg-gradient-to-b from-saffron-600 via-saffron-500 to-saffron-50 pt-24 pb-16 px-6 text-center">
        <!-- Sun-ray burst CSS effect using repeating-conic-gradient -->
        <div class="absolute inset-0 opacity-20" style="background-image: repeating-conic-gradient(from 0deg at 50% 100%, transparent 0deg 5deg, #fcd34d 5deg 10deg);"></div>
        
        <!-- Silhouette of temple at bottom of hero -->
        <div class="absolute bottom-0 left-0 right-0 h-24 bg-repeat-x opacity-10" style="background-image: url('data:image/svg+xml;utf8,<svg viewBox=\"0 0 100 50\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M10,50 L10,30 L20,10 L30,30 L30,50 Z M40,50 L40,20 L50,0 L60,20 L60,50 Z M70,50 L70,25 L80,5 L90,25 L90,50 Z\" fill=\"%23000\"/></svg>'); background-size: 200px auto; background-position: bottom;"></div>
        
        <div class="relative z-10 max-w-xl mx-auto mt-6">
            <h1 class="font-serif font-bold text-4xl md:text-5xl text-white drop-shadow-md mb-4 leading-tight">
                Unlock Devotee <span class="text-gold-400 font-extrabold italic">Pro</span>
            </h1>
            <p class="text-saffron-50 text-lg font-medium drop-shadow-sm px-4">
                Elevate your spiritual journey with exclusive darshan priority, ad-free viewing, and premium bhakti content.
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 -mt-8 relative z-20">
        
        <!-- 3. Pricing Toggle -->
        <div class="flex justify-center mb-8">
            <div class="bg-white p-1.5 rounded-full shadow-md border border-saffron-100 flex items-center relative">
                <button wire:click="setBillingCycle('monthly')" class="relative z-10 px-6 py-2 rounded-full text-sm font-bold transition-colors duration-300 {{ $billingCycle === 'monthly' ? 'text-white' : 'text-saffron-700 hover:bg-saffron-50' }}">
                    Monthly
                </button>
                <button wire:click="setBillingCycle('yearly')" class="relative z-10 px-6 py-2 rounded-full text-sm font-bold transition-colors duration-300 {{ $billingCycle === 'yearly' ? 'text-white' : 'text-saffron-700 hover:bg-saffron-50' }}">
                    Yearly
                </button>
                
                <!-- Animated Active Pill Background -->
                <div class="absolute top-1.5 bottom-1.5 left-1.5 right-1.5 pointer-events-none">
                    <div class="h-full w-1/2 bg-saffron-500 rounded-full shadow-sm transition-transform duration-300 {{ $billingCycle === 'yearly' ? 'translate-x-full' : 'translate-x-0' }}"></div>
                </div>
                
                <!-- Save Badge (Absolute to Toggle) -->
                <div class="absolute -top-3 -right-6 bg-gold-400 text-saffron-900 text-[10px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full shadow-sm transform rotate-6 border border-white">
                    Save 44%
                </div>
            </div>
        </div>

        <!-- 3. Pricing Cards -->
        <div class="flex flex-col sm:flex-row justify-center gap-6 mb-12">
            <!-- Monthly Card -->
            <div class="bg-white rounded-3xl p-6 border {{ $billingCycle === 'monthly' ? 'border-saffron-400 shadow-lg scale-100' : 'border-saffron-100 shadow-sm scale-95 opacity-80' }} transition-all duration-300 w-full sm:w-64 cursor-pointer flex-shrink-0" wire:click="setBillingCycle('monthly')">
                <h3 class="font-bold text-ink-900 text-lg mb-1">Monthly Plan</h3>
                <p class="text-xs font-bold text-ink-900/50 uppercase tracking-widest mb-4">Pay as you go</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-3xl font-black text-ink-900">₹149</span>
                    <span class="text-sm font-medium text-ink-900/60">/mo</span>
                </div>
            </div>

            <!-- Yearly Card (Emphasized) -->
            <div class="bg-white rounded-3xl p-6 border-2 {{ $billingCycle === 'yearly' ? 'border-gold-400 shadow-xl scale-105' : 'border-saffron-100 shadow-sm scale-100' }} transition-all duration-300 relative w-full sm:w-72 cursor-pointer flex-shrink-0" wire:click="setBillingCycle('yearly')">
                @if($billingCycle === 'yearly')
                    <div class="absolute -top-3.5 left-0 right-0 mx-auto w-32 text-center bg-gradient-to-r from-gold-400 to-yellow-500 text-saffron-900 text-[10px] font-black uppercase tracking-widest py-1 rounded-full shadow-sm border border-white">
                        Most Popular
                    </div>
                @endif
                <h3 class="font-bold text-ink-900 text-lg mb-1">Yearly Plan</h3>
                <p class="text-xs font-bold text-ink-900/50 uppercase tracking-widest mb-4">Best value commitment</p>
                <div class="flex items-baseline gap-1 mb-1">
                    <span class="text-4xl font-black text-ink-900">₹999</span>
                    <span class="text-sm font-medium text-ink-900/60">/yr</span>
                </div>
                <p class="text-xs font-bold text-green-600">You save ₹789 annually</p>
            </div>
        </div>

        <!-- 4. Primary CTA -->
        @if(session()->has('pro_success'))
            <div class="p-4 mb-10 text-center text-sm font-bold text-green-700 bg-green-100 border border-green-200 rounded-2xl shadow-sm animate-in fade-in zoom-in">
                <x-lucide-check-circle class="w-6 h-6 mx-auto mb-2" />
                {{ session('pro_success') }}
            </div>
        @else
            <button wire:click="processSubscription" class="w-full sm:w-2/3 md:w-1/2 mx-auto block py-4 bg-gradient-to-r from-saffron-500 to-saffron-600 text-white text-lg font-bold rounded-2xl shadow-lg hover:shadow-xl hover:from-saffron-600 hover:to-saffron-700 transition-all active:scale-95 mb-10 border border-saffron-400">
                Start Devotee Pro
            </button>
        @endif

        <!-- 2. Feature Comparison Table -->
        <div class="bg-white rounded-3xl border border-saffron-100 shadow-sm overflow-hidden mb-10">
            <div class="p-6 bg-saffron-50/50 border-b border-saffron-100">
                <h3 class="font-serif font-bold text-2xl text-center text-ink-900">Compare Plans</h3>
            </div>
            
            <div class="divide-y divide-saffron-100">
                <!-- Header Row -->
                <div class="grid grid-cols-12 p-4 items-center bg-gray-50/50 text-xs font-bold uppercase tracking-widest text-ink-900/60">
                    <div class="col-span-8">Features</div>
                    <div class="col-span-2 text-center">Free</div>
                    <div class="col-span-2 text-center text-saffron-700">Pro</div>
                </div>
                
                <!-- Data Rows -->
                @foreach($features as $feature)
                    <div class="grid grid-cols-12 p-4 items-center hover:bg-saffron-50/30 transition-colors">
                        <div class="col-span-8 font-medium text-sm text-ink-900 pr-2">
                            {{ $feature['name'] }}
                        </div>
                        <div class="col-span-2 flex justify-center">
                            @if($feature['free'])
                                <x-lucide-check class="w-5 h-5 text-ink-900/30" />
                            @else
                                <x-lucide-minus class="w-5 h-5 text-ink-900/20" />
                            @endif
                        </div>
                        <div class="col-span-2 flex justify-center">
                            @if($feature['pro'])
                                <div class="w-6 h-6 rounded-full bg-saffron-100 flex items-center justify-center">
                                    <x-lucide-check class="w-4 h-4 text-saffron-600 stroke-[3]" />
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 5. Trust Row -->
        <div class="flex flex-col sm:flex-row justify-center items-center gap-6 sm:gap-10 opacity-70">
            <div class="flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-white border border-saffron-200 flex items-center justify-center shadow-sm text-saffron-600">
                    <x-lucide-shield-check class="w-5 h-5" />
                </div>
                <span class="text-xs font-bold text-ink-900 uppercase tracking-wider">Secure Payments</span>
            </div>
            <div class="flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-white border border-saffron-200 flex items-center justify-center shadow-sm text-saffron-600">
                    <x-lucide-refresh-ccw class="w-5 h-5" />
                </div>
                <span class="text-xs font-bold text-ink-900 uppercase tracking-wider">Cancel Anytime</span>
            </div>
            <div class="flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-white border border-saffron-200 flex items-center justify-center shadow-sm text-saffron-600">
                    <x-lucide-heart-handshake class="w-5 h-5" />
                </div>
                <span class="text-xs font-bold text-ink-900 uppercase tracking-wider text-center">Support Local<br>Temples</span>
            </div>
        </div>
        
    </div>
</div>
