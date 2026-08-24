@props(['title' => ''])

<div class="bg-saffron-50/80 backdrop-blur-md border-b border-saffron-200/50 sticky top-0 z-40 p-6 flex justify-between items-center">
    <div class="flex items-center gap-3">
        <a href="/" class="p-2 -ml-2 rounded-full hover:bg-white text-saffron-700 transition">
            <x-lucide-arrow-left class="w-5 h-5" />
        </a>
        <h1 class="text-xl font-serif font-bold text-saffron-900">{{ $title }}</h1>
    </div>
    <button class="relative p-2 rounded-full bg-white shadow-sm hover:bg-saffron-50 transition border border-saffron-100">
        <x-lucide-share-2 class="w-5 h-5 text-saffron-700" />
    </button>
</div>
