<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
        <title>{{ $title ?? 'Login - DevoteConnect' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-saffron-50 text-ink-900 font-sans antialiased min-h-screen relative selection:bg-saffron-500 selection:text-white">
        
        <main class="min-h-screen">
            {{ $slot }}
        </main>

        @livewireScripts
    </body>
</html>
