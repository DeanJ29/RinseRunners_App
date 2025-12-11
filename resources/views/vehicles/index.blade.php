@php
use Illuminate\Support\Facades\Storage;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Choose Your Vehicle') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-title text-dark-text text-center mb-8">{{ __('Choose Your Vehicle') }}</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- User's Vehicle Cards --}}
                @foreach ($vehicles as $vehicle)
                    <a href="{{ route('packages.show', $vehicle) }}" class="block bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                        @if ($vehicle->image_path)
                            <img src="{{ Storage::url($vehicle->image_path) }}" alt="{{ $vehicle->make }} {{ $vehicle->model }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xl font-bold text-dark-text truncate">{{ $vehicle->make }} {{ $vehicle->model }}</h3>
                                <span class="px-3 py-1 text-sm font-semibold text-white rounded-full {{ strtolower($vehicle->color) === 'red' ? 'bg-secondary-red' : 'bg-primary-blue' }}">
                                    {{ $vehicle->color }}
                                </span>
                            </div>
                            <p class="mt-2 text-medium-text font-mono">{{ $vehicle->number_plate }}</p>
                        </div>
                    </a>
                @endforeach

                {{-- Add Vehicle Card --}}
                <a href="{{ route('vehicles.create') }}" class="bg-white rounded-lg shadow-lg flex flex-col items-center justify-center p-6 text-medium-text hover:text-primary-blue transition duration-300 transform hover:scale-105">
                    <div class="w-16 h-16 bg-soft-grey rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <span class="mt-4 text-lg font-semibold">Add your personal vehicle</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
