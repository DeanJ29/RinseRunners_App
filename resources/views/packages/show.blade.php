<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Choose Your Package') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-title text-dark-text text-center mb-8">{{ __('Choose Your Package') }}</h1>
            <div class="space-y-6">
                @foreach ($packages as $package)
                    <a href="{{ route('bookings.create', ['vehicle' => $vehicle->id, 'package' => $package->id]) }}"
                       class="block bg-white rounded-2xl shadow-md p-5 border border-transparent hover:border-primary-blue hover:shadow-lg transition-all duration-300 transform hover:scale-[1.02] flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">

                        {{-- Package Icon --}}
                        <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center">
                            <x-icons.package-icon class="h-full w-full text-primary-blue" />
                        </div>

                        {{-- Package Details --}}
                        <div class="flex-grow text-center sm:text-left">
                            {{-- Title Row --}}
                            <div class="flex flex-col sm:flex-row justify-between items-center sm:items-start">
                                <h3 class="text-xl font-bold text-dark-text">{{ $package->name }}</h3>
                                <p class="text-xl font-bold text-accent-green mt-2 sm:mt-0">R{{ number_format($package->price, 2) }}</p>
                            </div>

                            {{-- Description --}}
                            <p class="mt-2 text-base text-medium-text leading-relaxed">
                                {{ $package->description }}
                            </p>

                            {{-- Time Estimate --}}
                            <p class="mt-3 text-sm font-medium text-accent-orange">
                                Estimated Time: {{ $package->estimated_time }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
