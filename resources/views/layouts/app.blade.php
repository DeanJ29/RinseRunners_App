<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-soft-grey">
        <div class="min-h-screen pb-20">
            {{-- The navbar is now a self-contained element --}}
            <x-top-navbar />

            <!-- Page Content -->
            {{-- The pt-16 class adds top padding to push the content below the fixed navbar --}}
            <main class="pt-16">
                {{ $slot }}
            </main>
        </div>

        {{-- The bottom navbar remains at the end --}}
        <x-bottom-nav />

        @stack('scripts')
    </body>
</html>
