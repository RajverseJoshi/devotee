<div>
@if($isVisible)
<div class="fixed bottom-[72px] lg:bottom-0 left-0 right-0 z-50 animate-in slide-in-from-bottom-full duration-300">
    <div class="max-w-4xl mx-auto px-2 pb-2">
        <div class="bg-ink-900 text-white rounded-2xl shadow-xl overflow-hidden border border-white/10 backdrop-blur-lg flex flex-col">
            
            <!-- Progress Bar (Top edge of player) -->
            <div class="w-full h-1 bg-white/10 relative cursor-pointer group">
                <div class="absolute top-0 left-0 h-full bg-saffron-500 rounded-r transition-all duration-1000 ease-linear" style="width: {{ $progress }}%;"></div>
                <!-- Playhead (visible on hover) -->
                <div class="absolute top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow opacity-0 group-hover:opacity-100 transition-opacity" style="left: calc({{ $progress }}% - 6px);"></div>
            </div>
            
            <div class="p-3 px-4 flex items-center justify-between gap-4">
                
                <!-- Track Info -->
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 bg-white/10 relative">
                        @if($currentTrack['image'])
                            <img src="{{ $currentTrack['image'] }}" alt="{{ $currentTrack['title'] }}" class="w-full h-full object-cover">
                        @endif
                        @if($isPlaying)
                            <!-- Mini equalizer animation overlay -->
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center gap-0.5">
                                <div class="w-1 bg-white rounded-full h-2 animate-[bounce_1s_infinite]"></div>
                                <div class="w-1 bg-white rounded-full h-4 animate-[bounce_1s_infinite_0.2s]"></div>
                                <div class="w-1 bg-white rounded-full h-2 animate-[bounce_1s_infinite_0.4s]"></div>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="font-bold text-sm truncate leading-tight">{{ $currentTrack['title'] }}</h4>
                        <p class="text-xs text-white/60 truncate">{{ $currentTrack['artist'] }}</p>
                    </div>
                </div>
                
                <!-- Controls -->
                <div class="flex items-center gap-3 flex-shrink-0">
                    <!-- Play/Pause Button -->
                    <button wire:click="togglePlay" class="w-10 h-10 rounded-full bg-white text-ink-900 flex items-center justify-center hover:scale-105 active:scale-95 transition-all focus:outline-none">
                        @if($isPlaying)
                            <x-lucide-pause class="w-5 h-5 fill-current" />
                        @else
                            <x-lucide-play class="w-5 h-5 fill-current ml-0.5" />
                        @endif
                    </button>
                    
                    <!-- Close Button -->
                    <button wire:click="closePlayer" class="p-2 text-white/60 hover:text-white transition-colors focus:outline-none">
                        <x-lucide-x class="w-5 h-5" />
                    </button>
                </div>
                
            </div>
        </div>
    </div>
    
    <!-- Simulation script to advance progress bar -->
    @if($isPlaying)
        <script>
            let progressInterval;
            document.addEventListener('livewire:initialized', () => {
                progressInterval = setInterval(() => {
                    if(@this.isPlaying && @this.progress < 100) {
                        @this.progress += 1;
                    }
                }, 1000);
            });
            document.addEventListener('livewire:navigating', () => {
                clearInterval(progressInterval);
            });
        </script>
    @endif
</div>
@endif
</div>
