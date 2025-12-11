<x-app-layout>
    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto text-center">
            <div class="bg-white rounded-lg shadow-lg p-10">
                <h1 class="text-title text-dark-text mb-4">Request Confirmed!</h1>
                <p class="text-body text-medium-text mb-8">
                    You will be notified when a Runner is on its way.
                </p>

                <div class="text-left">
                    <!-- Vehicle Details -->
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-dark-text mb-3">Your Vehicle</h3>
                        <div class="bg-soft-grey rounded-lg p-4 flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                            @if ($booking->vehicle->image_path)
                                <img src="{{ Illuminate\Support\Facades\Storage::url($booking->vehicle->image_path) }}" alt="{{ $booking->vehicle->make }} {{ $booking->vehicle->model }}" class="w-full sm:w-32 h-48 sm:h-20 object-cover rounded-lg">
                            @else
                                <div class="w-full sm:w-32 h-48 sm:h-20 bg-light-grey rounded-lg flex items-center justify-center">
                                    <svg class="w-12 h-12 text-medium-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            @endif
                            <div class="text-center sm:text-left">
                                <h4 class="text-lg font-bold text-dark-text">{{ $booking->vehicle->make }} {{ $booking->vehicle->model }}</h4>
                                <p class="text-medium-text font-mono">{{ $booking->vehicle->number_plate }}</p>
                                <p class="text-medium-text">{{ $booking->vehicle->color }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Package Details -->
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-dark-text mb-3">Selected Package</h3>
                        <div class="bg-soft-grey rounded-lg p-4">
                            <div class="flex flex-col sm:flex-row justify-between items-center sm:items-start space-y-2 sm:space-y-0">
                                <div class="text-center sm:text-left">
                                    <h4 class="text-lg font-bold text-dark-text">{{ $booking->package->name }} - <span class="text-accent-green">R{{ number_format($booking->price, 2) }}</span></h4>
                                    <p class="text-medium-text mt-1">{{ $booking->package->description }}</p>
                                </div>
                                <div class="text-center sm:text-right">
                                    <p class="text-dark-text font-semibold">{{ $booking->package->estimated_time }}</p>
                                    <p class="text-sm text-medium-text">minutes</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Details -->
                    @if ($booking->description || $booking->savedAddress || $booking->address)
                        <div class="mb-6">
                            <h3 class="text-xl font-bold text-dark-text mb-3">Additional Notes & Location</h3>
                            <div class="bg-soft-grey rounded-lg p-4 text-left">
                                @if ($booking->description)
                                    <p class="text-medium-text mb-2"><strong>Notes:</strong> {{ $booking->description }}</p>
                                @endif

                                {{-- Corrected Address Logic --}}
                                @if ($booking->savedAddress)
                                    <p class="text-medium-text"><strong>Address:</strong> {{ $booking->savedAddress->address_line_1 }}, {{ $booking->savedAddress->city }}</p>
                                @elseif ($booking->address)
                                    <p class="text-medium-text"><strong>Address:</strong> {{ $booking->address }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-8">
                    <a href="{{ route('dashboard') }}" class="inline-block bg-primary-blue text-white text-button-text font-bold py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
