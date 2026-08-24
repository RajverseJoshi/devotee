<div class="min-h-screen bg-gradient-to-b from-saffron-500 to-saffron-100 flex flex-col justify-center items-center relative overflow-hidden selection:bg-saffron-900 selection:text-white">
    <!-- Abstract Mandala/Temple Background Silhouette -->
    <div class="absolute inset-0 z-0 flex items-center justify-center opacity-10 pointer-events-none">
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="w-full h-full max-w-3xl animate-[spin_120s_linear_infinite]">
            <!-- A simple geometric mandala shape for ambient texture -->
            <path d="M50 0 L55 45 L100 50 L55 55 L50 100 L45 55 L0 50 L45 45 Z" fill="currentColor"/>
            <circle cx="50" cy="50" r="35" stroke="currentColor" stroke-width="2" fill="none" stroke-dasharray="4 4"/>
            <path d="M50 15 L60 40 L85 50 L60 60 L50 85 L40 60 L15 50 L40 40 Z" fill="currentColor"/>
        </svg>
    </div>

    <div class="w-full max-w-md p-6 relative z-10">
        
        <!-- STEP 1: WELCOME -->
        @if($step === 'welcome')
            <div class="flex flex-col items-center text-center animate-in fade-in slide-in-from-bottom-4 duration-500">
                <!-- App Logo/Icon -->
                <div class="w-24 h-24 bg-white/20 backdrop-blur-md rounded-3xl border border-white/30 shadow-2xl flex items-center justify-center mb-8 rotate-3">
                    <x-lucide-flower-2 class="w-12 h-12 text-white drop-shadow-md" />
                </div>
                
                <h1 class="font-serif font-bold text-5xl text-white drop-shadow-md mb-2">DevoteConnect</h1>
                <p class="text-saffron-50 font-medium mb-12 drop-shadow-sm text-lg">Your spiritual journey, simplified.</p>
                
                <div class="w-full space-y-4">
                    <button wire:click="setStep('phone')" class="w-full py-4 bg-white text-saffron-700 font-bold rounded-2xl shadow-xl hover:bg-saffron-50 transition-all active:scale-95 flex items-center justify-center gap-2">
                        <x-lucide-smartphone class="w-5 h-5" /> Continue with Mobile
                    </button>
                    <button class="w-full py-4 bg-transparent border-2 border-white/60 text-white font-bold rounded-2xl hover:bg-white/10 transition-all active:scale-95 flex items-center justify-center gap-2">
                        <x-lucide-mail class="w-5 h-5" /> Continue with Email
                    </button>
                </div>
                
                <p class="text-white/60 text-xs mt-8 font-medium">By continuing, you agree to our Terms and Privacy Policy.</p>
            </div>
        @endif

        <!-- STEP 2: PHONE INPUT -->
        @if($step === 'phone')
            <div class="bg-white rounded-3xl p-8 shadow-2xl animate-in zoom-in-95 duration-300">
                <button wire:click="setStep('welcome')" class="w-10 h-10 rounded-full bg-saffron-50 flex items-center justify-center text-saffron-700 mb-6 hover:bg-saffron-100 transition-colors">
                    <x-lucide-arrow-left class="w-5 h-5" />
                </button>
                
                <h2 class="font-serif font-bold text-3xl text-ink-900 mb-2">Enter your mobile number</h2>
                <p class="text-sm text-ink-900/60 mb-8">We'll send you a 6-digit verification code.</p>
                
                <form wire:submit="sendOtp">
                    <div class="flex gap-3 mb-6">
                        <div class="w-20 bg-saffron-50 rounded-2xl border border-saffron-200 flex items-center justify-center font-bold text-ink-900 shadow-inner">
                            +91
                        </div>
                        <input type="tel" wire:model="phone" placeholder="Enter number" class="flex-1 bg-saffron-50 rounded-2xl border border-saffron-200 px-4 py-4 font-bold text-ink-900 text-lg shadow-inner focus:outline-none focus:ring-2 focus:ring-saffron-400 focus:bg-white transition-all" autofocus>
                    </div>
                    
                    @error('phone') <span class="text-red-500 text-xs mb-4 block -mt-4">{{ $message }}</span> @enderror
                    
                    <button type="submit" class="w-full py-4 bg-saffron-600 text-white font-bold rounded-2xl shadow-lg hover:bg-saffron-700 transition-all active:scale-95">
                        Send OTP
                    </button>
                </form>
            </div>
        @endif

        <!-- STEP 3: OTP VERIFICATION -->
        @if($step === 'otp')
            <div class="bg-white rounded-3xl p-8 shadow-2xl animate-in slide-in-from-right-8 duration-300">
                <button wire:click="setStep('phone')" class="w-10 h-10 rounded-full bg-saffron-50 flex items-center justify-center text-saffron-700 mb-6 hover:bg-saffron-100 transition-colors">
                    <x-lucide-arrow-left class="w-5 h-5" />
                </button>
                
                <h2 class="font-serif font-bold text-3xl text-ink-900 mb-2">Verify number</h2>
                <p class="text-sm text-ink-900/60 mb-8">Code sent to +91 {{ $phone }}</p>
                
                <div x-data="{
                    otp: ['', '', '', '', '', ''],
                    handleInput(e, index) {
                        const val = e.target.value;
                        if(val.length > 0) {
                            this.otp[index] = val.slice(-1); // Only take last char
                            // Auto advance
                            if(index < 5) {
                                $refs['otp' + (index + 1)].focus();
                            }
                        } else {
                            this.otp[index] = '';
                        }
                        $wire.set('otp', this.otp.join(''));
                    },
                    handleKeydown(e, index) {
                        if(e.key === 'Backspace' && this.otp[index] === '' && index > 0) {
                            $refs['otp' + (index - 1)].focus();
                        }
                    }
                }" class="mb-8">
                    <div class="flex justify-between gap-2">
                        <template x-for="(digit, index) in otp" :key="index">
                            <input type="text" inputmode="numeric" maxlength="1"
                                x-bind:value="otp[index]"
                                x-on:input="handleInput($event, index)"
                                x-on:keydown="handleKeydown($event, index)"
                                x-ref="'otp' + index"
                                class="w-12 h-14 text-center text-2xl font-bold bg-saffron-50 border border-saffron-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-saffron-500 focus:bg-white transition-all shadow-inner"
                            >
                        </template>
                    </div>
                </div>
                
                <button wire:click="verifyOtp" class="w-full py-4 bg-saffron-600 text-white font-bold rounded-2xl shadow-lg hover:bg-saffron-700 transition-all active:scale-95 mb-4">
                    Verify
                </button>
                
                <p class="text-center text-sm font-medium text-ink-900/60">
                    Didn't receive code? <span class="text-saffron-600 font-bold ml-1">Resend in 00:30</span>
                </p>
            </div>
        @endif

        <!-- STEP 4: FIRST-TIME PROFILE SETUP -->
        @if($step === 'profile')
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-2xl animate-in fade-in zoom-in-95 duration-500">
                <div class="text-center mb-8">
                    <h2 class="font-serif font-bold text-3xl text-ink-900 mb-2">Create Profile</h2>
                    <p class="text-sm text-ink-900/60">Personalize your spiritual journey.</p>
                </div>
                
                <form wire:submit="completeProfile">
                    
                    <!-- Photo Upload Placeholder -->
                    <div class="flex justify-center mb-6">
                        <div class="w-24 h-24 rounded-full bg-saffron-50 border-2 border-dashed border-saffron-300 flex flex-col items-center justify-center text-saffron-600 cursor-pointer hover:bg-saffron-100 transition-colors">
                            <x-lucide-camera class="w-6 h-6 mb-1" />
                            <span class="text-[10px] font-bold uppercase tracking-wider">Add Photo</span>
                        </div>
                    </div>
                    
                    <div class="space-y-4 mb-8">
                        <div>
                            <input type="text" wire:model="name" placeholder="Full Name" class="w-full bg-saffron-50 rounded-2xl border border-saffron-200 px-4 py-4 font-bold text-ink-900 shadow-inner focus:outline-none focus:ring-2 focus:ring-saffron-400 focus:bg-white transition-all">
                            @error('name') <span class="text-red-500 text-xs mt-1 ml-2 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <input type="text" wire:model="city" placeholder="City (e.g. Varanasi, Mathura)" class="w-full bg-saffron-50 rounded-2xl border border-saffron-200 px-4 py-4 font-bold text-ink-900 shadow-inner focus:outline-none focus:ring-2 focus:ring-saffron-400 focus:bg-white transition-all">
                            @error('city') <span class="text-red-500 text-xs mt-1 ml-2 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-ink-900 mb-3">What are you interested in?</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($availableCategories as $cat)
                                <button type="button" wire:click="toggleCategory('{{ $cat }}')" class="px-4 py-2 rounded-full border text-sm font-bold transition-all duration-300 {{ in_array($cat, $categories) ? 'bg-saffron-500 text-white border-saffron-500 shadow-md' : 'bg-white text-ink-900/70 border-saffron-200 hover:border-saffron-400' }}">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full py-4 bg-saffron-600 text-white font-bold rounded-2xl shadow-lg hover:bg-saffron-700 transition-all active:scale-95 flex items-center justify-center gap-2">
                        Complete Setup <x-lucide-check-circle class="w-5 h-5" />
                    </button>
                </form>
            </div>
        @endif
        
    </div>
</div>
