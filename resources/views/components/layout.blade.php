<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'DevoteConnect' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-saffron-50 text-ink-900 font-sans antialiased min-h-screen">
        
        <!-- Desktop Sidebar -->
        <div class="hidden lg:flex">
            <x-nav-sidebar />
        </div>

        <!-- Main Content -->
        <main class="lg:ml-64 pb-20 lg:pb-0 min-h-screen">
            @if(isset($customHeader))
                {{ $customHeader }}
            @else
                <header class="p-6 flex items-center justify-between sticky top-0 z-40 bg-saffron-50/80 backdrop-blur-md border-b border-saffron-200/50">
                    <h1 class="text-2xl font-serif font-bold text-saffron-900">{{ $header ?? 'DevoteConnect' }}</h1>
                    <button class="relative p-2 rounded-full bg-white shadow-sm hover:bg-saffron-50 transition border border-saffron-100">
                        <x-lucide-bell class="w-5 h-5 text-saffron-700" />
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-maroon-700 rounded-full border border-white"></span>
                    </button>
                </header>
            @endif

            <div class="{{ isset($noPadding) && $noPadding ? '' : 'p-6' }}">
                {{ $slot }}
            </div>
        </main>

        <!-- Mobile Bottom Navigation -->
    <x-nav-bottom :active="$active ?? 'home'" class="lg:hidden" />
    
    <!-- Global Sticky Mini-Player -->
    <livewire:global-player />

    @livewireScripts
    
    <!-- Optional: Initialize Alpine.js plugins here if needed -->
</body>
</html>
