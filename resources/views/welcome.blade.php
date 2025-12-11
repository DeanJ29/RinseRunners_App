<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-soft-grey">
        <div class="relative min-h-screen pb-24"> {{-- Padding for bottom nav --}}
            <main>
                <div class="text-center pt-12 px-4 sm:px-6 lg:px-8">
                    <h1 class="text-title text-dark-text">WELCOME</h1>
                </div>

                <div class="mt-8 flex items-center justify-center px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row space-y-6 sm:space-y-0 sm:space-x-8 w-full sm:w-auto">

                        <!-- Book Now Card -->
                        <a href="{{ route('vehicles.index') }}"
                           class="bg-white rounded-lg shadow-lg p-8 w-full sm:w-60 h-60 flex flex-col items-center justify-center text-center
                                  border-4 border-card-border/50 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                            <div class="w-24 h-24 flex items-center justify-center">
                                <x-icons.rr-icon class="h-full w-full text-primary-blue" />
                            </div>
                            <span class="mt-4 text-xl text-dark-text font-bold tracking-wide">BOOK NOW</span>
                        </a>

                        <!-- Add Vehicle Card -->
                        <a href="{{ route('vehicles.create') }}"
                           class="bg-white rounded-lg shadow-lg p-8 w-full sm:w-60 h-60 flex flex-col items-center justify-center text-center
                                  border-4 border-card-border/50 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                            <div class="w-24 h-24 flex items-center justify-center">
                                <x-icons.vehicle-icon class="h-full w-full text-primary-blue" />
                            </div>
                            <span class="mt-4 text-xl text-dark-text font-bold tracking-wide">ADD VEHICLE</span>
                        </a>

                    </div>
                </div>
            </main>
            <x-bottom-nav />
        </div>
    </body>
</html>
