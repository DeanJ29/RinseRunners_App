<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add a New Vehicle') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('vehicles.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Make -->
                    <div class="mb-4">
                        <x-input-label for="make" :value="__('Make')" class="text-dark-text font-bold" />
                        <select id="make" name="make" class="block mt-1 w-full bg-soft-grey text-dark-text border-dark-blue focus:border-dark-blue focus:ring-dark-blue" required autofocus>
                            @foreach ($carBrands as $brand)
                                <option value="{{ $brand }}" {{ old('make') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('make')" class="mt-2" />
                    </div>

                    <!-- Model -->
                    <div class="mb-4">
                        <x-input-label for="model" :value="__('Model')" class="text-dark-text font-bold" />
                        <x-text-input id="model" class="block mt-1 w-full bg-soft-grey text-dark-text border-dark-blue focus:border-dark-blue focus:ring-dark-blue" type="text" name="model" :value="old('model')" required />
                        <x-input-error :messages="$errors->get('model')" class="mt-2" />
                    </div>

                    <!-- Color -->
                    <div class="mb-4">
                        <x-input-label for="color" :value="__('Color')" class="text-dark-text font-bold" />
                        <x-text-input id="color" class="block mt-1 w-full bg-soft-grey text-dark-text border-dark-blue focus:border-dark-blue focus:ring-dark-blue" type="text" name="color" :value="old('color')" required />
                        <x-input-error :messages="$errors->get('color')" class="mt-2" />
                    </div>

                    <!-- Number Plate -->
                    <div class="mb-4">
                        <x-input-label for="number_plate" :value="__('Number Plate')" class="text-dark-text font-bold" />
                        <x-text-input id="number_plate" class="block mt-1 w-full bg-soft-grey text-dark-text border-dark-blue focus:border-dark-blue focus:ring-dark-blue" type="text" name="number_plate" :value="old('number_plate')" required />
                        <x-input-error :messages="$errors->get('number_plate')" class="mt-2" />
                    </div>

                    <!-- Vehicle Image -->
                    <div class="mb-6">
                        <x-input-label for="image" :value="__('Vehicle Image')" class="text-dark-text font-bold mb-2" />
                        <label for="image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dark-blue rounded-lg cursor-pointer bg-soft-grey hover:bg-soft-grey transition-colors duration-200">
                            <svg class="w-10 h-10 text-medium-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <p class="mt-2 text-sm text-medium-text">Drag and drop or click to upload</p>
                            <input id="image" name="image" type="file" class="hidden" onchange="document.getElementById('fileName').innerText = this.files[0].name">
                        </label>
                        <span id="fileName" class="mt-2 text-sm text-medium-text block">No file chosen</span>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button class="bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                            {{ __('Add Vehicle') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
