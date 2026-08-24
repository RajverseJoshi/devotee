<div class="pb-28 lg:pb-6 relative max-w-4xl mx-auto">
    <!-- Main Content -->
    <div class="p-6 space-y-10">
        
        <!-- 1. Date & Panchang Header -->
        <div class="text-center pt-2">
            @php
                $parsedDate = \Carbon\Carbon::parse($selectedDateStr);
            @endphp
            <h2 class="font-serif font-bold text-4xl text-saffron-900 mb-1">
                {{ $parsedDate->format('j M, Y') }}
            </h2>
            <p class="text-sm font-bold text-saffron-700/80 uppercase tracking-widest mb-4">
                {{ $parsedDate->format('l') }}
            </p>
            
            <div class="bg-saffron-50 rounded-2xl p-4 border border-saffron-200 inline-block text-left shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-white border-2 border-saffron-200 flex items-center justify-center shadow-inner">
                        <x-lucide-moon class="w-6 h-6 text-saffron-500" />
                    </div>
                    <div>
                        <p class="font-bold text-ink-900 text-lg leading-tight">{{ $this->selectedDayData['tithi'] ?? 'Tithi Unavailable' }}</p>
                        <p class="text-sm text-saffron-700 font-medium">Nakshatra: {{ $this->selectedDayData['nakshatra'] ?? '-' }}</p>
                    </div>
                </div>
                @if($this->selectedDayData['festival'])
                    <div class="mt-3 px-3 py-1.5 bg-gradient-to-r from-saffron-500 to-saffron-600 rounded-lg flex items-center gap-2">
                        <x-lucide-sparkles class="w-4 h-4 text-white" />
                        <span class="text-xs font-bold text-white tracking-wide">{{ $this->selectedDayData['festival'] }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- 2. Muhurat Info-Card Grid -->
        <div>
            <h3 class="font-serif font-bold text-2xl text-ink-900 mb-4">Key Timings</h3>
            @if(isset($this->selectedDayData['muhurats']) && count($this->selectedDayData['muhurats']) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($this->selectedDayData['muhurats'] as $muhurat)
                        <div class="bg-white rounded-2xl p-4 border {{ $muhurat['type'] === 'good' ? 'border-saffron-200 hover:border-saffron-400' : 'border-ink-900/10 hover:border-ink-900/30' }} shadow-sm transition-colors flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full {{ $muhurat['type'] === 'good' ? 'bg-saffron-50 text-saffron-600' : 'bg-ink-900/5 text-ink-900/60' }} flex items-center justify-center flex-shrink-0">
                                <x-dynamic-component :component="$muhurat['icon']" class="w-5 h-5" />
                            </div>
                            <div>
                                <h4 class="font-bold text-ink-900 text-sm">{{ $muhurat['label'] }}</h4>
                                <p class="text-xs font-bold uppercase tracking-wider {{ $muhurat['type'] === 'good' ? 'text-saffron-700' : 'text-ink-900/50' }} mt-0.5">
                                    {{ $muhurat['time'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-ink-900/50 text-sm bg-white rounded-2xl border border-saffron-100">
                    No major timings listed for this day.
                </div>
            @endif
        </div>

        <!-- 3. Aarti Alarms Section -->
        <div>
            <div class="flex items-center gap-2 mb-4">
                <x-lucide-bell-ring class="w-6 h-6 text-saffron-500" />
                <h3 class="font-serif font-bold text-2xl text-ink-900">Aarti Alarms</h3>
            </div>
            
            <div class="bg-white rounded-3xl border border-saffron-200 shadow-sm overflow-hidden">
                @foreach($alarms as $key => $alarm)
                    <div class="p-5 flex justify-between items-center {{ !$loop->last ? 'border-b border-saffron-100' : '' }}">
                        <div class="flex flex-col">
                            <span class="font-bold text-ink-900 text-lg">{{ $alarm['label'] }}</span>
                            <button wire:click="openTimePicker('{{ $key }}')" class="text-left mt-1">
                                <span class="text-sm font-bold text-saffron-600 bg-saffron-50 px-2.5 py-1 rounded-md border border-saffron-200 hover:bg-saffron-100 transition active:scale-95 inline-block">
                                    {{ $alarm['time'] }}
                                </span>
                            </button>
                        </div>
                        
                        <!-- Toggle Switch -->
                        <button wire:click="toggleAlarm('{{ $key }}')" class="w-14 h-8 rounded-full p-1 transition-colors duration-300 {{ $alarm['enabled'] ? 'bg-saffron-500' : 'bg-saffron-200' }}">
                            <div class="w-6 h-6 rounded-full bg-white shadow-sm transition-transform duration-300 {{ $alarm['enabled'] ? 'translate-x-6' : 'translate-x-0' }}"></div>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
        
    </div>

    <!-- 4. Week-Ahead Strip (Fixed at bottom on mobile, inline on desktop) -->
    <div class="fixed bottom-[72px] lg:bottom-0 lg:relative left-0 right-0 bg-white/95 backdrop-blur-md border-t border-saffron-200 shadow-[0_-10px_20px_rgba(242,118,26,0.05)] z-30">
        <div class="max-w-4xl mx-auto px-4 py-3">
            <div class="flex justify-between items-center mb-2 px-2">
                <h4 class="text-xs font-bold uppercase tracking-widest text-saffron-800/60">7-Day View</h4>
            </div>
            <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide snap-x">
                @foreach($this->weekStrip as $dateStr => $day)
                    @php
                        $isSelected = $dateStr === $selectedDateStr;
                    @endphp
                    <button wire:click="selectDate('{{ $dateStr }}')" class="flex-shrink-0 snap-start flex flex-col items-center justify-center w-[4.5rem] py-2 rounded-2xl transition-all border {{ $isSelected ? 'bg-gradient-to-b from-saffron-500 to-saffron-600 text-white border-transparent shadow-md transform -translate-y-1' : 'bg-white text-ink-900 border-saffron-100 hover:bg-saffron-50 hover:border-saffron-300' }}">
                        <span class="text-[10px] font-bold uppercase tracking-wider mb-1 {{ $isSelected ? 'text-saffron-100' : 'text-saffron-700/70' }}">{{ $day['dayLabel'] }}</span>
                        <span class="text-xl font-bold font-serif">{{ $day['date'] }}</span>
                        @if($day['festival'])
                            <div class="w-1.5 h-1.5 rounded-full mt-1.5 {{ $isSelected ? 'bg-white' : 'bg-saffron-500' }}"></div>
                        @else
                            <div class="w-1.5 h-1.5 mt-1.5"></div> <!-- spacer -->
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 5. Mock Time Picker Modal (Bottom Sheet) -->
    @if($showTimePickerFor)
        <div class="fixed inset-0 z-50 flex flex-col justify-end" x-data x-cloak>
            <div class="absolute inset-0 bg-ink-900/40 backdrop-blur-sm transition-opacity" wire:click="closeTimePicker"></div>
            
            <div class="bg-white w-full rounded-t-3xl shadow-2xl relative z-10 animate-in slide-in-from-bottom-full duration-300 max-w-md mx-auto">
                <div class="w-12 h-1.5 bg-saffron-200 rounded-full mx-auto mt-4 mb-2"></div>
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-serif font-bold text-2xl text-ink-900">Set Time</h3>
                        <button wire:click="closeTimePicker" class="p-2 bg-saffron-50 text-saffron-800 rounded-full hover:bg-saffron-100">
                            <x-lucide-x class="w-4 h-4" />
                        </button>
                    </div>
                    
                    <p class="text-sm text-ink-900/60 mb-4">Select a common time for {{ $alarms[$showTimePickerFor]['label'] ?? 'Alarm' }}:</p>
                    
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        @foreach(['05:00 AM', '05:30 AM', '06:00 AM', '06:30 AM', '06:00 PM', '06:30 PM', '07:00 PM', '07:30 PM'] as $mockTime)
                            <button wire:click="setAlarmTime('{{ $mockTime }}')" class="py-3 bg-white border border-saffron-200 rounded-xl text-saffron-800 font-bold hover:bg-saffron-50 hover:border-saffron-400 transition active:scale-95 text-sm">
                                {{ $mockTime }}
                            </button>
                        @endforeach
                    </div>
                    
                    <p class="text-xs text-center text-ink-900/40 font-medium">In Phase 2, this will open the native device time picker.</p>
                </div>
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
