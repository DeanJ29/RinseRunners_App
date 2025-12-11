<section x-data="{ open: false }">
    <header>
        <h2 class="text-lg font-medium text-dark-text">
            {{ __('Past Bookings') }}
        </h2>

        <p class="mt-1 text-sm text-medium-text">
            {{ __("Here is a list of your past bookings.") }}
        </p>
    </header>

    <div class="mt-6">
        <form method="GET" action="{{ route('profile.edit') }}" class="flex items-end space-x-4 mb-6">
            <div>
                <label for="package_id" class="block text-sm font-medium text-dark-text">Filter by Package:</label>
                <select id="package_id" name="package_id" onchange="this.form.submit()" class="block w-full mt-1 rounded-md border-2 border-dark-blue bg-soft-grey text-dark-text focus:border-primary-blue focus:ring-primary-blue">
                    <option value="">All Packages</option>
                    @foreach ($packages as $package)
                        <option value="{{ $package->id }}" {{ request('package_id') == $package->id ? 'selected' : '' }}>
                            {{ $package->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort" class="block text-sm font-medium text-dark-text">Sort by:</label>
                <select id="sort" name="sort" onchange="this.form.submit()" class="block w-full mt-1 rounded-md border-2 border-dark-blue bg-soft-grey text-dark-text focus:border-primary-blue focus:ring-primary-blue">
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                </select>
            </div>
            <div>
                <button type="button" onclick="window.location.href='{{ route('profile.edit') }}'" class="bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                    Clear
                </button>
            </div>
        </form>

        @if ($bookings->isEmpty())
            <p class="text-medium-text">{{ __('You have no past bookings matching the selected filters.') }}</p>
        @else
            <div class="space-y-6">
                @foreach ($bookings->take(3) as $booking)
                    <div class="p-4 bg-white shadow sm:rounded-lg">
                        <div class="flex flex-col sm:flex-row justify-between">
                            <div class="mb-2 sm:mb-0">
                                <p class="font-semibold text-dark-text">{{ $booking->package->name }}</p>
                                <p class="text-sm text-medium-text">{{ $booking->vehicle->make }} {{ $booking->vehicle->model }} ({{ $booking->vehicle->number_plate }})</p>
                                @if ($booking->description)
                                    <p class="text-sm text-medium-text mt-1">Notes: {{ $booking->description }}</p>
                                @endif

                                @if ($booking->savedAddress)
                                    <p class="text-sm text-medium-text mt-1"><strong>Address:</strong> {{ $booking->savedAddress->address_line_1 }}, {{ $booking->savedAddress->city }}</p>
                                @elseif ($booking->address)
                                    <p class="text-sm text-medium-text mt-1"><strong>Address:</strong> {{ $booking->address }}</p>
                                @endif
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="font-semibold text-accent-green">R{{ number_format($booking->package->price, 2) }}</p>
                                <p class="text-sm text-medium-text">{{ $booking->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" class="space-y-6">
                    @foreach ($bookings->skip(3) as $booking)
                        <div class="p-4 bg-white shadow sm:rounded-lg">
                            <div class="flex flex-col sm:flex-row justify-between">
                                <div class="mb-2 sm:mb-0">
                                    <p class="font-semibold text-dark-text">{{ $booking->package->name }}</p>
                                    <p class="text-sm text-medium-text">{{ $booking->vehicle->make }} {{ $booking->vehicle->model }} ({{ $booking->vehicle->number_plate }})</p>
                                    @if ($booking->description)
                                        <p class="text-sm text-medium-text mt-1">Notes: {{ $booking->description }}</p>
                                    @endif

                                    @if ($booking->savedAddress)
                                        <p class="text-sm text-medium-text mt-1"><strong>Address:</strong> {{ $booking->savedAddress->address_line_1 }}, {{ $booking->savedAddress->city }}</p>
                                    @elseif ($booking->address)
                                        <p class="text-sm text-medium-text mt-1"><strong>Address:</strong> {{ $booking->address }}</p>
                                    @endif
                                </div>
                                <div class="text-left sm:text-right">
                                    <p class="font-semibold text-accent-green">R{{ number_format($booking->package->price, 2) }}</p>
                                    <p class="text-sm text-medium-text">{{ $booking->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($bookings->count() > 3)
                <div class="mt-4 text-center">
                    <button @click.prevent="open = !open" class="bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300" type="button">
                        <span x-text="open ? 'Show Less' : 'Show More'"></span>
                    </button>
                </div>
            @endif
        @endif
    </div>
</section>
