<x-layout>
    <x-slot:title>Design System - DevoteConnect</x-slot>
    <x-slot:header>Design System Gallery</x-slot>

    <div class="space-y-12 max-w-5xl mx-auto pb-20">
        
        <!-- 1. Typography & Colors -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold border-b border-saffron-200 pb-2">1. Typography & Colors</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <h1 class="font-serif text-4xl font-bold text-saffron-900">Heading 1 (Serif)</h1>
                    <h2 class="font-serif text-3xl font-bold text-saffron-800">Heading 2 (Serif)</h2>
                    <h3 class="font-serif text-2xl font-semibold text-saffron-700">Heading 3 (Serif)</h3>
                    <p class="font-sans text-ink-900">Body text (Sans-serif) - DevoteConnect is a platform for devotional events. <span class="font-bold">Bold text</span> and <span class="italic">italic text</span>.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <div class="w-12 h-12 rounded-lg bg-saffron-50 border border-saffron-200" title="saffron-50"></div>
                    <div class="w-12 h-12 rounded-lg bg-saffron-100" title="saffron-100"></div>
                    <div class="w-12 h-12 rounded-lg bg-saffron-300" title="saffron-300"></div>
                    <div class="w-12 h-12 rounded-lg bg-saffron-500" title="saffron-500 (Primary)"></div>
                    <div class="w-12 h-12 rounded-lg bg-saffron-700" title="saffron-700"></div>
                    <div class="w-12 h-12 rounded-lg bg-saffron-900" title="saffron-900"></div>
                    <div class="w-12 h-12 rounded-lg bg-maroon-700" title="maroon-700"></div>
                    <div class="w-12 h-12 rounded-lg bg-gold-400" title="gold-400"></div>
                    <div class="w-12 h-12 rounded-lg bg-cream-50 border border-saffron-200" title="cream-50"></div>
                    <div class="w-12 h-12 rounded-lg bg-ink-900" title="ink-900"></div>
                </div>
            </div>
        </section>

        <!-- 2. Badges & Buttons -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold border-b border-saffron-200 pb-2">2. Badges & Buttons</h2>
            <div class="flex flex-wrap items-center gap-4">
                <x-badge type="live">Live Now</x-badge>
                <x-badge type="soon">Starting Soon</x-badge>
                <x-badge type="vip">VIP Available</x-badge>
                <x-badge type="full">House Full</x-badge>
                <x-badge type="default">Standard</x-badge>
            </div>
            <div class="flex flex-wrap gap-4 pt-4">
                <x-button-primary icon="lucide-calendar">Book Ticket</x-button-primary>
                <x-button-outline icon="lucide-share-2">Share Event</x-button-outline>
            </div>
        </section>

        <!-- 3. Category Chips -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold border-b border-saffron-200 pb-2">3. Category Chips</h2>
            <div class="flex gap-4 overflow-x-auto pb-4 px-2 -mx-2">
                <x-category-chip label="Katha" icon="lucide-book-open" :active="true" />
                <x-category-chip label="Jagran" icon="lucide-moon" />
                <x-category-chip label="Kirtan" icon="lucide-music" />
                <x-category-chip label="Satsang" icon="lucide-users" />
                <x-category-chip label="Yatra" icon="lucide-map" />
                <x-category-chip label="Mahotsav" icon="lucide-party-popper" />
            </div>
        </section>

        <!-- 4. Hero Card -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold border-b border-saffron-200 pb-2">4. Hero Card</h2>
            <div class="max-w-md">
                <x-hero-card 
                    title="Featured Yatra" 
                    subtitle="Shri Jagannath Rath Yatra" 
                    time="08:00 AM" 
                    location="Puri Main Temple" 
                />
            </div>
        </section>

        <!-- 5. Event Cards Grid -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold border-b border-saffron-200 pb-2">5. Event Cards Grid (Discover)</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <x-event-card 
                    title="Bhagwat Katha" 
                    subtitle="भागवत कथा" 
                    attendees="1,204" 
                    status="Live" 
                    imageUrl="https://images.unsplash.com/photo-1604928135859-994df558110b?auto=format&fit=crop&q=80&w=400"
                />
                <x-event-card 
                    title="Mata ki Chowki" 
                    subtitle="माता की चौकी" 
                    attendees="845" 
                    status="Soon" 
                    imageUrl="https://images.unsplash.com/photo-1605806616949-1e87b487cb2a?auto=format&fit=crop&q=80&w=400"
                />
                <x-event-card 
                    title="Satsang Samroh" 
                    subtitle="सत्संग समारोह" 
                    attendees="320" 
                    imageUrl="https://images.unsplash.com/photo-1542642135-24328323aeb2?auto=format&fit=crop&q=80&w=400"
                />
            </div>
        </section>

        <!-- 6. Progress Ring & Timeline -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold border-b border-saffron-200 pb-2">6. Progress & Timeline (Yatras)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Progress -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-saffron-100 flex flex-col items-center justify-center">
                    <h3 class="font-serif font-bold text-lg mb-4 text-saffron-900">Yatra Progress</h3>
                    <x-progress-ring percentage="65" size="140" stroke="10">
                        <span class="text-2xl font-bold text-saffron-600">65%</span>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-saffron-800/60">Completed</span>
                    </x-progress-ring>
                </div>
                
                <!-- Timeline -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-saffron-100">
                    <h3 class="font-serif font-bold text-lg mb-6 text-saffron-900">Route Checkpoints</h3>
                    <x-timeline-item time="06:00 AM" title="Temple Departure" description="Starting from main gate." status="completed" />
                    <x-timeline-item time="09:30 AM" title="City Square" description="Aarti and flower shower by devotees." status="current" />
                    <x-timeline-item time="02:00 PM" title="River Ghat" description="Holy bath and rest period." status="upcoming" />
                    <x-timeline-item time="07:00 PM" title="Final Destination" description="Maha Aarti at the destination temple." status="upcoming" :isLast="true" />
                </div>
            </div>
        </section>

    </div>
</x-layout>
