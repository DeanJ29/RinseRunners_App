<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirm Your Booking') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <form method="POST" action="{{ route('bookings.store') }}" x-data="{ addressOption: '{{ old('address_option', ($addresses->isNotEmpty() ? 'saved' : 'new')) }}' }">
                    @csrf
                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                    <input type="hidden" name="package_id" value="{{ $package->id }}">

                    <!-- Vehicle Details -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-dark-text mb-4">Your Vehicle</h3>
                        <div class="bg-soft-grey rounded-lg p-4 flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                            @if ($vehicle->image_path)
                                <img src="{{ Illuminate\Support\Facades\Storage::url($vehicle->image_path) }}" alt="{{ $vehicle->make }} {{ $vehicle->model }}" class="w-full sm:w-32 h-48 sm:h-20 object-cover rounded-lg">
                            @else
                                <div class="w-full sm:w-32 h-48 sm:h-20 bg-light-grey rounded-lg flex items-center justify-center">
                                    <svg class="w-12 h-12 text-medium-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            @endif
                            <div class="text-center sm:text-left">
                                <h4 class="text-lg font-bold text-dark-text">{{ $vehicle->make }} {{ $vehicle->model }}</h4>
                                <p class="text-medium-text font-mono">{{ $vehicle->number_plate }}</p>
                                <p class="text-medium-text">{{ $vehicle->color }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Package Details -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-dark-text mb-4">Selected Package</h3>
                        <div class="bg-soft-grey rounded-lg p-4">
                            <div class="flex flex-col sm:flex-row justify-between items-center sm:items-start space-y-2 sm:space-y-0">
                                <div class="text-center sm:text-left">
                                    <h4 class="text-lg font-bold text-dark-text">{{ $package->name }} - <span class="text-accent-green">R{{ number_format($package->price, 2) }}</span></h4>
                                    <p class="text-medium-text mt-1">{{ $package->description }}</p>
                                </div>
                                <div class="text-center sm:text-right">
                                    <p class="text-dark-text font-semibold">{{ $package->estimated_time }}</p>
                                    <p class="text-sm text-medium-text">minutes</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Details (Location & Description) -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-dark-text mb-4">Additional Details</h3>
                        <div class="bg-soft-grey rounded-lg p-4">
                            <div class="mb-4">
                                <label for="description" class="block text-sm font-medium text-dark-text mb-2">Optional Notes for Runner:</label>
                                <textarea id="description" name="description" rows="3" class="block w-full rounded-md border-2 border-dark-blue bg-soft-grey text-dark-text focus:border-primary-blue focus:ring-primary-blue" placeholder="e.g., Meet me at the second gate, car is parked in visitor spot.">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-2 text-sm text-secondary-red">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-dark-text mb-2">Choose Service Address:</label>
                                <div class="flex items-center space-x-4 mb-4">
                                    @if ($addresses->isNotEmpty())
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="address_option" x-model="addressOption" value="saved" class="form-radio text-primary-blue">
                                            <span class="ml-2 text-dark-text">Use Saved Address</span>
                                        </label>
                                    @endif
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="address_option" x-model="addressOption" value="new" class="form-radio text-primary-blue">
                                        <span class="ml-2 text-dark-text">Enter New Address</span>
                                    </label>
                                </div>

                                @if ($addresses->isNotEmpty())
                                    <div x-show="addressOption === 'saved'" class="mb-4">
                                        <label for="saved_address_id" class="block text-sm font-medium text-dark-text mb-2">Select Saved Address:</label>
                                        <select id="saved_address_id" name="saved_address_id" class="block w-full rounded-md border-2 border-dark-blue bg-soft-grey text-dark-text focus:border-primary-blue focus:ring-primary-blue" x-bind:disabled="addressOption !== 'saved'">
                                            <option value="">-- Select an Address --</option>
                                            @foreach ($addresses as $addr)
                                                <option value="{{ $addr->id }}" {{ old('saved_address_id') == $addr->id ? 'selected' : '' }}>
                                                    {{ $addr->name ? $addr->name . ' - ' : '' }}{{ $addr->address_line_1 }}, {{ $addr->city }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('saved_address_id')
                                            <p class="mt-2 text-sm text-secondary-red">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif

                                <div x-show="addressOption === 'new'" class="space-y-4">
                                    <div class="mb-4">
                                        <x-input-label for="new_address_line_1" :value="__('Address Line 1')" class="text-dark-text font-bold" />
                                        <input id="new_address_line_1" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm" type="text" name="new_address_line_1" value="{{ old('new_address_line_1') }}" x-bind:disabled="addressOption !== 'new'" />
                                        <x-input-error :messages="$errors->get('new_address_line_1')" class="mt-2" />
                                    </div>
                                    <div class="mb-4">
                                        <x-input-label for="new_address_line_2" :value="__('Address Line 2 (Optional)')" class="text-dark-text font-bold" />
                                        <input id="new_address_line_2" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm" type="text" name="new_address_line_2" value="{{ old('new_address_line_2') }}" x-bind:disabled="addressOption !== 'new'" />
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <x-input-label for="new_city" :value="__('City')" class="text-dark-text font-bold" />
                                            <input id="new_city" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm" type="text" name="new_city" value="{{ old('new_city') }}" x-bind:disabled="addressOption !== 'new'" />
                                            <x-input-error :messages="$errors->get('new_city')" class="mt-2" />
                                        </div>
                                        <div>
                                            <x-input-label for="new_state" :value="__('State/Province (Optional)')" class="text-dark-text font-bold" />
                                            <input id="new_state" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm" type="text" name="new_state" value="{{ old('new_state') }}" x-bind:disabled="addressOption !== 'new'" />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <x-input-label for="new_postal_code" :value="__('Postal Code (Optional)')" class="text-dark-text font-bold" />
                                            <input id="new_postal_code" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm" type="text" name="new_postal_code" value="{{ old('new_postal_code') }}" x-bind:disabled="addressOption !== 'new'" />
                                        </div>
                                        <div>
                                            <x-input-label for="new_country" :value="__('Country')" class="text-dark-text font-bold" />
                                            <input id="new_country" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm" type="text" name="new_country" value="{{ old('new_country', 'South Africa') }}" x-bind:disabled="addressOption !== 'new'" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmation Button -->
                    <div class="mt-8">
                        <button type="submit" class="w-full bg-primary-blue text-white text-button-text font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                            CONFIRM
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
