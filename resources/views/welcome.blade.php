<x-landing-layout>
    <!-- Hero Section (Fullscreen, Cinematic) -->
    <section class="relative h-screen w-full overflow-hidden flex items-center justify-center perspective-1000" id="hero-section">
        <!-- 3D Parallax Background Orbs -->
        <div class="absolute inset-0 pointer-events-none transform-style-3d z-0" id="hero-bg-orbs">
            <div class="absolute top-1/4 left-1/4 w-[40vw] h-[40vw] bg-saffron-300 rounded-full mix-blend-multiply filter blur-[100px] opacity-40"></div>
            <div class="absolute top-1/3 right-1/4 w-[30vw] h-[30vw] bg-gold-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-30"></div>
            <div class="absolute bottom-0 left-1/3 w-[50vw] h-[50vw] bg-maroon-700/20 rounded-full mix-blend-multiply filter blur-[120px] opacity-40"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center flex flex-col items-center">
            
            <div class="gsap-hero-badge gsap-hidden mb-8">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/40 backdrop-blur-md border border-white/50 text-saffron-900 text-xs font-bold tracking-[0.2em] uppercase shadow-lg">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-saffron-500 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-saffron-600"></span>
                    </span>
                    The Ultimate Spiritual Companion
                </span>
            </div>
            
            <h1 class="font-serif text-6xl md:text-8xl lg:text-[7rem] font-extrabold text-ink-900 tracking-tight leading-[1.1] mb-6 flex flex-wrap justify-center gap-x-4">
                <span class="gsap-hero-word gsap-hidden inline-block">Discover</span>
                <span class="gsap-hero-word gsap-hidden inline-block">Your</span>
                <span class="gsap-hero-word gsap-hidden inline-block text-transparent bg-clip-text bg-gradient-to-r from-saffron-500 via-saffron-600 to-maroon-700">Inner</span>
                <span class="gsap-hero-word gsap-hidden inline-block text-transparent bg-clip-text bg-gradient-to-r from-saffron-500 via-saffron-600 to-maroon-700">Peace</span>
                <span class="gsap-hero-word gsap-hidden inline-block">Daily.</span>
            </h1>
            
            <p class="gsap-hero-text gsap-hidden max-w-2xl mx-auto text-xl md:text-2xl text-ink-900/70 font-light mb-12">
                Join thousands of devotees on a beautifully crafted journey of mindfulness, devotion, and daily sankalps.
            </p>
            
            <div class="gsap-hero-cta gsap-hidden flex flex-col sm:flex-row justify-center items-center gap-6">
                <a href="/dashboard" class="group relative px-10 py-5 bg-ink-900 text-saffron-50 rounded-full font-bold text-lg shadow-2xl hover:shadow-[0_0_40px_rgba(43,22,8,0.4)] transition-all duration-500 overflow-hidden">
                    <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out"></span>
                    <span class="relative flex items-center gap-3">
                        Start Your Journey
                        <x-lucide-arrow-right class="w-5 h-5 group-hover:translate-x-2 transition-transform duration-500 ease-out" />
                    </span>
                </a>
            </div>
        </div>

        <!-- 3D Floating Image -->
        <div class="absolute bottom-[-10vh] right-[10vw] z-0 hidden lg:block gsap-hero-image gsap-hidden transform-style-3d pointer-events-none" id="hero-floating-img">
            <div class="relative w-[30vw] h-[40vh] rounded-3xl overflow-hidden shadow-2xl border border-white/40">
                <div class="absolute inset-0 bg-ink-900/20 mix-blend-overlay z-10"></div>
                <img src="https://images.unsplash.com/photo-1580136608260-4eb11f4b24fe?auto=format&fit=crop&w=1200&q=80" alt="Divine Temple" class="w-full h-full object-cover scale-110" id="hero-parallax-img" />
            </div>
            <!-- Floating Badge -->
            <div class="absolute -left-12 top-20 bg-white/90 backdrop-blur-md p-5 rounded-2xl shadow-2xl border border-white/50 flex items-center gap-4" id="hero-floating-badge">
                <div class="w-12 h-12 bg-saffron-100 rounded-full flex items-center justify-center text-saffron-600 shadow-inner">
                    <x-lucide-flame class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-sm font-bold text-ink-900">12 Day Streak</p>
                    <p class="text-xs text-ink-900/60 font-medium">Sankalp Maintained</p>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 gsap-hero-scroll gsap-hidden flex flex-col items-center gap-2 opacity-50">
            <span class="text-xs uppercase tracking-widest font-bold">Scroll to explore</span>
            <div class="w-px h-12 bg-ink-900 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full bg-saffron-500 origin-top animate-[scale-y_2s_infinite]"></div>
            </div>
        </div>
    </section>

    <!-- Features Bento Grid -->
    <section id="features" class="py-32 bg-white relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="gsap-section-title gsap-hidden font-serif text-5xl md:text-6xl font-bold text-ink-900 tracking-tight">Everything for your devotion</h2>
                <p class="gsap-section-subtitle gsap-hidden mt-6 text-xl text-ink-900/60 font-light">A carefully curated, premium set of tools to bring you closer to your spiritual goals.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="gsap-bento-card gsap-hidden md:col-span-2 group relative overflow-hidden rounded-[2.5rem] bg-saffron-50 p-10 border border-saffron-100 transition-all duration-700 hover:shadow-[0_20px_60px_-15px_rgba(242,118,26,0.15)]">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-saffron-200 rounded-full blur-[100px] group-hover:bg-saffron-300 transition-colors duration-700 -mr-20 -mt-20 opacity-50"></div>
                    <div class="relative z-10 flex flex-col h-full justify-between">
                        <div>
                            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm text-saffron-600 mb-8 group-hover:scale-110 transition-transform duration-500 ease-out">
                                <x-lucide-book-open class="w-8 h-8" />
                            </div>
                            <h3 class="font-serif text-4xl font-bold text-ink-900 mb-4">Daily Sankalp</h3>
                            <p class="text-ink-900/70 text-lg max-w-md font-light leading-relaxed">Set your daily spiritual goals. Whether it's reading the Ramcharitmanas or attending a virtual Satsang, we help you stay on track gracefully.</p>
                        </div>
                    </div>
                    <div class="mt-12 relative h-64 w-full rounded-2xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1542642135-24328323aeb2?auto=format&fit=crop&q=80&w=800" alt="Katha" class="gsap-parallax-img absolute inset-0 w-full h-[120%] object-cover top-[-10%]" />
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="gsap-bento-card gsap-hidden group relative overflow-hidden rounded-[2.5rem] bg-cream-50 p-10 border border-saffron-100 transition-all duration-700 hover:shadow-[0_20px_60px_-15px_rgba(242,118,26,0.1)]">
                    <div class="relative z-10 h-full flex flex-col">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm text-saffron-600 mb-8 group-hover:scale-110 group-hover:rotate-[15deg] transition-transform duration-500 ease-out">
                            <x-lucide-calendar class="w-8 h-8" />
                        </div>
                        <h3 class="font-serif text-3xl font-bold text-ink-900 mb-4">Panchang</h3>
                        <p class="text-ink-900/70 text-lg font-light leading-relaxed mb-10">Accurate daily timings, muhurat, and tithi to perfectly plan your auspicious activities.</p>
                        
                        <div class="mt-auto">
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-saffron-100 group-hover:-translate-y-2 transition-transform duration-500 ease-out">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm font-bold text-saffron-800 tracking-wide">Shubh Muhurat</span>
                                    <span class="text-[10px] uppercase tracking-widest font-bold text-saffron-600 bg-saffron-100 px-3 py-1.5 rounded-full flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 bg-saffron-500 rounded-full animate-pulse"></span> Live
                                    </span>
                                </div>
                                <div class="text-2xl font-serif font-bold text-ink-900">10:30 AM <span class="text-lg text-ink-900/40 mx-1">-</span> 12:15 PM</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="gsap-bento-card gsap-hidden group relative overflow-hidden rounded-[2.5rem] bg-ink-900 p-10 border border-ink-800 transition-all duration-700 hover:shadow-2xl text-white">
                    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1514222287235-962635bc59cc?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center opacity-30 group-hover:opacity-40 transition-opacity duration-700 mix-blend-overlay"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-900 via-ink-900/60 to-transparent"></div>
                    <div class="relative z-10 h-full flex flex-col justify-between min-h-[300px]">
                        <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center shadow-sm text-saffron-400 mb-8 group-hover:scale-110 transition-transform duration-500 ease-out border border-white/10">
                            <x-lucide-headphones class="w-8 h-8" />
                        </div>
                        <div>
                            <h3 class="font-serif text-3xl font-bold mb-3">Spiritual Vault</h3>
                            <p class="text-white/60 text-lg font-light leading-relaxed">A vast library of Bhajans, Kathas, and Aarti audio. Listen ad-free, deeply immersed.</p>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="gsap-bento-card gsap-hidden md:col-span-2 group relative overflow-hidden rounded-[2.5rem] bg-saffron-600 p-10 border border-saffron-500 transition-all duration-700 hover:shadow-2xl text-white">
                    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
                        <div class="absolute -right-20 -top-20 w-[600px] h-[600px] bg-saffron-500 rounded-full blur-[100px] opacity-50"></div>
                    </div>
                    <div class="relative z-10 flex flex-col lg:flex-row items-center gap-12 h-full">
                        <div class="flex-1">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center shadow-sm text-white mb-8 group-hover:scale-110 transition-transform duration-500 ease-out border border-white/20">
                                <x-lucide-map class="w-8 h-8" />
                            </div>
                            <h3 class="font-serif text-4xl font-bold mb-4">Live Yatras</h3>
                            <p class="text-white/80 text-lg font-light leading-relaxed mb-8 max-w-md">Join spiritual journeys and live events from sacred temples across India, experiencing the divine from anywhere.</p>
                            <a href="/dashboard" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-saffron-700 font-bold rounded-full text-sm hover:bg-saffron-50 transition shadow-lg group-hover:shadow-xl hover:scale-105 ease-out duration-300">
                                Explore Events <x-lucide-arrow-right class="w-4 h-4" />
                            </a>
                        </div>
                        <div class="w-full lg:w-[45%] h-64 bg-white/10 backdrop-blur-xl rounded-[2rem] border border-white/20 p-5 relative overflow-hidden group-hover:scale-[1.02] transition-transform duration-700 ease-out shadow-2xl">
                            <img src="https://images.unsplash.com/photo-1590396446342-cb36e65b7965?auto=format&fit=crop&q=80&w=600" alt="Yatra" class="gsap-parallax-img absolute inset-0 w-full h-[120%] object-cover opacity-80 mix-blend-luminosity group-hover:mix-blend-normal transition-all duration-700 top-[-10%]" />
                            <div class="absolute bottom-5 left-5 right-5 bg-ink-900/90 backdrop-blur-xl p-4 rounded-2xl border border-white/10 flex justify-between items-center transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500 ease-out">
                                <div>
                                    <div class="text-white font-bold text-sm">Vrindavan Darshan</div>
                                    <div class="text-saffron-300 text-xs flex items-center gap-1.5 mt-1 font-semibold uppercase tracking-widest"><span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span> Live</div>
                                </div>
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center hover:bg-white/30 transition cursor-pointer">
                                    <x-lucide-play class="w-4 h-4 text-white ml-1" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section (Cinematic Reveal) -->
    <section class="py-32 bg-ink-900 relative overflow-hidden text-white">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1514222287235-962635bc59cc?auto=format&fit=crop&q=80&w=1200')] bg-cover bg-center opacity-5 mix-blend-overlay"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center divide-x divide-white/10">
                <div class="gsap-stat-item gsap-hidden px-4">
                    <div class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold text-saffron-500 mb-3"><span class="gsap-counter" data-target="50">0</span>k+</div>
                    <div class="text-xs font-bold text-white/50 uppercase tracking-[0.2em]">Active Devotees</div>
                </div>
                <div class="gsap-stat-item gsap-hidden px-4">
                    <div class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold text-saffron-500 mb-3"><span class="gsap-counter" data-target="1">0</span>M+</div>
                    <div class="text-xs font-bold text-white/50 uppercase tracking-[0.2em]">Sankalps Done</div>
                </div>
                <div class="gsap-stat-item gsap-hidden px-4">
                    <div class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold text-saffron-500 mb-3"><span class="gsap-counter" data-target="500">0</span>+</div>
                    <div class="text-xs font-bold text-white/50 uppercase tracking-[0.2em]">Temples</div>
                </div>
                <div class="gsap-stat-item gsap-hidden px-4">
                    <div class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold text-saffron-500 mb-3"><span class="gsap-counter" data-target="4.9" data-decimals="1">0</span></div>
                    <div class="text-xs font-bold text-white/50 uppercase tracking-[0.2em]">App Rating</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive CTA Section -->
    <section class="py-32 relative overflow-hidden bg-white">
        <div class="max-w-5xl mx-auto px-4 relative z-10 text-center">
            <div class="gsap-cta-box gsap-hidden bg-gradient-to-br from-saffron-500 to-saffron-700 rounded-[3rem] p-16 md:p-24 text-white shadow-[0_30px_100px_-20px_rgba(242,118,26,0.4)] relative overflow-hidden transform-style-3d">
                <div class="absolute -top-32 -right-32 w-96 h-96 bg-gold-400 rounded-full blur-[100px] opacity-40 mix-blend-overlay"></div>
                
                <h2 class="font-serif text-5xl md:text-7xl font-bold mb-8 relative z-10 tracking-tight">Begin Your Journey</h2>
                <p class="text-xl md:text-2xl text-white/80 mb-12 max-w-2xl mx-auto relative z-10 font-light">Experience true bliss with daily Kathas, live Yatras, and personalized Sankalps designed for modern life.</p>
                
                <div class="relative z-10">
                    <a href="/dashboard" class="inline-flex px-10 py-5 bg-ink-900 text-white rounded-full font-bold text-lg shadow-2xl hover:shadow-[0_0_40px_rgba(43,22,8,0.5)] transition-all duration-500 hover:scale-110 active:scale-95 items-center justify-center gap-3 group">
                        Get Started Free
                        <x-lucide-arrow-right class="w-6 h-6 group-hover:translate-x-2 transition-transform duration-500 ease-out" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes scale-y {
            0%, 100% { transform: scaleY(0); transform-origin: top; }
            50% { transform: scaleY(1); transform-origin: top; }
            50.1% { transform: scaleY(1); transform-origin: bottom; }
            99.9% { transform: scaleY(0); transform-origin: bottom; }
        }
    </style>

    <!-- Cinematic GSAP Animations Script -->
    <script>
        document.addEventListener("DOMContentLoaded", (event) => {
            // Ensure GSAP is loaded
            if (typeof gsap === 'undefined') return;

            // 1. Hero Reveal Timeline (Cinematic entrance)
            const tl = gsap.timeline({ defaults: { ease: "power4.out" } });

            // Ensure elements are hidden before animation starts
            gsap.set(".gsap-hero-word", { y: 100, autoAlpha: 0, rotationX: -30, transformOrigin: "0% 50% -50" });
            gsap.set([".gsap-hero-badge", ".gsap-hero-text", ".gsap-hero-cta", ".gsap-hero-image"], { autoAlpha: 0, y: 50 });
            
            // Only animate the main headline on load
            tl.to(".gsap-hero-word", { 
                  autoAlpha: 1, 
                  y: 0, 
                  rotationX: 0,
                  duration: 1.5, 
                  stagger: 0.1,
                  ease: "expo.out"
              }, 0.2)
              .to(".gsap-hero-scroll", { autoAlpha: 0.5, duration: 1 }, 1.2);

            // Trigger the rest of the hero elements on scroll
            ScrollTrigger.create({
                trigger: "#hero-section",
                start: "top -10px", // triggers when user scrolls down slightly
                once: true,
                onEnter: () => {
                    gsap.to([".gsap-hero-badge", ".gsap-hero-text", ".gsap-hero-cta", ".gsap-hero-image"], {
                        autoAlpha: 1,
                        y: 0,
                        duration: 1.5,
                        stagger: 0.15,
                        ease: "power3.out"
                    });
                    gsap.to(".gsap-hero-scroll", { autoAlpha: 0, duration: 0.5 }); // Hide scroll indicator
                }
            });

            // 2. 3D Mouse Parallax Effect on Hero
            const heroSection = document.getElementById('hero-section');
            const floatingImg = document.getElementById('hero-floating-img');
            const bgOrbs = document.getElementById('hero-bg-orbs');
            
            heroSection.addEventListener('mousemove', (e) => {
                const xPos = (e.clientX / window.innerWidth) - 0.5;
                const yPos = (e.clientY / window.innerHeight) - 0.5;

                // Move floating image slightly
                if(floatingImg) {
                    gsap.to(floatingImg, {
                        rotationY: -10 + (xPos * 15),
                        rotationX: (yPos * 15),
                        x: xPos * 40,
                        y: yPos * 40,
                        duration: 1,
                        ease: "power2.out"
                    });
                }
                
                // Move background orbs in opposite direction
                if(bgOrbs) {
                    gsap.to(bgOrbs, {
                        x: -xPos * 60,
                        y: -yPos * 60,
                        duration: 1.5,
                        ease: "power2.out"
                    });
                }
            });

            // 3. Scroll-triggered Cinematic Reveals (Bento Grid)
            gsap.set(".gsap-section-title, .gsap-section-subtitle", { y: 50, autoAlpha: 0 });
            ScrollTrigger.create({
                trigger: "#features",
                start: "top 75%",
                onEnter: () => {
                    gsap.to([".gsap-section-title", ".gsap-section-subtitle"], {
                        y: 0,
                        autoAlpha: 1,
                        duration: 1.2,
                        stagger: 0.2,
                        ease: "power3.out"
                    });
                }
            });

            // Bento Cards Blur-to-Focus & Scale-up Stagger
            gsap.set(".gsap-bento-card", { y: 100, scale: 0.95, autoAlpha: 0, filter: "blur(10px)" });
            ScrollTrigger.batch(".gsap-bento-card", {
                start: "top 80%",
                onEnter: (elements) => {
                    gsap.to(elements, {
                        y: 0,
                        scale: 1,
                        autoAlpha: 1,
                        filter: "blur(0px)",
                        duration: 1.5,
                        stagger: 0.15,
                        ease: "expo.out"
                    });
                }
            });

            // 4. Image Parallax inside Bento Cards
            gsap.utils.toArray(".gsap-parallax-img").forEach(img => {
                gsap.to(img, {
                    y: "20%",
                    ease: "none",
                    scrollTrigger: {
                        trigger: img.parentElement,
                        start: "top bottom",
                        end: "bottom top",
                        scrub: true
                    }
                });
            });

            // 5. Stats Counters Cinematic Reveal
            gsap.set(".gsap-stat-item", { y: 50, autoAlpha: 0 });
            ScrollTrigger.create({
                trigger: ".gsap-stat-item",
                start: "top 85%",
                onEnter: () => {
                    gsap.to(".gsap-stat-item", {
                        y: 0,
                        autoAlpha: 1,
                        duration: 1,
                        stagger: 0.1,
                        ease: "power3.out"
                    });
                    
                    // Animate counters
                    const counters = document.querySelectorAll('.gsap-counter');
                    counters.forEach(counter => {
                        const target = parseFloat(counter.getAttribute('data-target'));
                        const isDecimals = counter.hasAttribute('data-decimals');
                        
                        gsap.to(counter, {
                            innerHTML: target,
                            duration: 2,
                            ease: "power2.out",
                            snap: { innerHTML: isDecimals ? 0.1 : 1 },
                            onUpdate: function() {
                                counter.innerHTML = isDecimals ? 
                                    Number(this.targets()[0].innerHTML).toFixed(1) : 
                                    Math.round(this.targets()[0].innerHTML);
                            }
                        });
                    });
                }
            });

            // 6. Interactive CTA Reveal
            gsap.set(".gsap-cta-box", { y: 100, scale: 0.9, autoAlpha: 0, rotationX: 10 });
            ScrollTrigger.create({
                trigger: ".gsap-cta-box",
                start: "top 80%",
                onEnter: () => {
                    gsap.to(".gsap-cta-box", {
                        y: 0,
                        scale: 1,
                        autoAlpha: 1,
                        rotationX: 0,
                        duration: 1.5,
                        ease: "expo.out"
                    });
                }
            });
            
            // Subtle parallax on the CTA itself
            const ctaBox = document.querySelector('.gsap-cta-box');
            if(ctaBox) {
                gsap.to(ctaBox, {
                    y: "-10%",
                    ease: "none",
                    scrollTrigger: {
                        trigger: ctaBox.parentElement,
                        start: "top bottom",
                        end: "bottom top",
                        scrub: true
                    }
                });
            }
        });
    </script>
</x-landing-layout>
