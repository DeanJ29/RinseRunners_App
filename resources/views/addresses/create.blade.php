<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Address') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <form method="POST" action="{{ route('addresses.store') }}">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="name" :value="__('Address Name (e.g., Home, Work)')" class="text-dark-text font-bold" />
                        <x-text-input id="name" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue" type="text" name="name" :value="old('name')" autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="address_line_1" :value="__('Address Line 1')" class="text-dark-text font-bold" />
                        <x-text-input id="address_line_1" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue" type="text" name="address_line_1" :value="old('address_line_1')" required />
                        <x-input-error :messages="$errors->get('address_line_1')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="address_line_2" :value="__('Address Line 2 (Optional)')" class="text-dark-text font-bold" />
                        <x-text-input id="address_line_2" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue" type="text" name="address_line_2" :value="old('address_line_2')" />
                        <x-input-error :messages="$errors->get('address_line_2')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="city" :value="__('City')" class="text-dark-text font-bold" />
                            <x-text-input id="city" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue" type="text" name="city" :value="old('city')" required />
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="state" :value="__('State/Province (Optional)')" class="text-dark-text font-bold" />
                            <x-text-input id="state" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue" type="text" name="state" :value="old('state')" />
                            <x-input-error :messages="$errors->get('state')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="postal_code" :value="__('Postal Code (Optional)')" class="text-dark-text font-bold" />
                            <x-text-input id="postal_code" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue" type="text" name="postal_code" :value="old('postal_code')" />
                            <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="country" :value="__('Country')" class="text-dark-text font-bold" />
                            <x-text-input id="country" class="block mt-1 w-full bg-soft-grey text-dark-text border-2 border-dark-blue focus:border-primary-blue focus:ring-primary-blue" type="text" name="country" :value="old('country', 'South Africa')" required />
                            <x-input-error :messages="$errors->get('country')" class="mt-2" />
                        </div>
                    </div>

                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                    <div class="flex items-center justify-end mt-6">
                        <x-primary-button class="bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                            {{ __('Save Address') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
