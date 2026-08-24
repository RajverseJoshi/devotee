<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Blissfull - Spiritual Connection' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-saffron-50 text-ink-900 font-sans antialiased min-h-screen overflow-x-hidden selection:bg-saffron-200 selection:text-saffron-900">
        
        <!-- Navbar -->
        <nav x-data="{ scrolled: false }" 
             @scroll.window="scrolled = (window.pageYOffset > 20)" 
             :class="{ 'bg-white/80 backdrop-blur-lg shadow-sm border-b border-saffron-200/50': scrolled, 'bg-transparent border-transparent': !scrolled }"
             class="fixed w-full top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer group" onclick="window.scrollTo(0,0)">
                        <div class="w-10 h-10 bg-gradient-to-br from-saffron-500 to-saffron-600 rounded-xl flex items-center justify-center shadow-lg-warm transform group-hover:rotate-12 transition-transform duration-300">
                            <x-lucide-flower-2 class="w-6 h-6 text-white" />
                        </div>
                        <span class="font-serif font-bold text-2xl tracking-tight text-saffron-900">Blissfull</span>
                    </div>
                    
                    <div class="hidden md:flex space-x-8 items-center">
                        <a href="#features" class="text-sm font-semibold text-saffron-800 hover:text-saffron-600 transition">Features</a>
                        <a href="#community" class="text-sm font-semibold text-saffron-800 hover:text-saffron-600 transition">Community</a>
                        <a href="/login" class="text-sm font-semibold text-saffron-800 hover:text-saffron-600 transition">Login</a>
                        <a href="/dashboard" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-saffron-500 to-saffron-600 text-white font-semibold text-sm shadow-lg shadow-saffron-500/30 hover:shadow-xl hover:scale-105 hover:-translate-y-0.5 transition-all duration-300">
                            Get App
                        </a>
                    </div>

                    <div class="md:hidden flex items-center">
                        <a href="/dashboard" class="px-4 py-2 rounded-full bg-saffron-600 text-white font-semibold text-xs shadow-md">
                            Open App
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-ink-900 text-saffron-50 py-12 relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-saffron-600 rounded-full blur-[100px] opacity-20"></div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-saffron-400 via-saffron-600 to-maroon-700"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-saffron-500 rounded-lg flex items-center justify-center">
                            <x-lucide-flower-2 class="w-5 h-5 text-ink-900" />
                        </div>
                        <span class="font-serif font-bold text-xl">Blissfull</span>
                    </div>
                    <div class="flex space-x-6 text-sm opacity-80">
                        <a href="#" class="hover:text-saffron-400 transition">Privacy</a>
                        <a href="#" class="hover:text-saffron-400 transition">Terms</a>
                        <a href="#" class="hover:text-saffron-400 transition">Contact</a>
                    </div>
                    <p class="text-sm opacity-60">© {{ date('Y') }} Blissfull. All rights reserved.</p>
                </div>
            </div>
        </footer>

        @livewireScripts

        <!-- GSAP & Lenis -->
        <script src="https://unpkg.com/lenis@1.0.45/dist/lenis.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
        
        <script>
            // Initialize Lenis for Smooth Scrolling
            const lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                direction: 'vertical',
                gestureDirection: 'vertical',
                smooth: true,
                mouseMultiplier: 1,
                smoothTouch: false,
                touchMultiplier: 2,
            });

            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);

            // Register GSAP ScrollTrigger
            gsap.registerPlugin(ScrollTrigger);

            // Make lenis work with GSAP ScrollTrigger
            lenis.on('scroll', ScrollTrigger.update);

            gsap.ticker.add((time) => {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
        </script>
    </body>
</html>
