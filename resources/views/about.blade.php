<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About & Contact') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-title mb-4">What we are about</h1>
                    <p class="text-body mb-6">
                        RinseRunners is a mobile car wash service that comes to you. We are dedicated to providing a high-quality, convenient, and eco-friendly car cleaning service. Our team of professional Runners are equipped with the best tools and products to make your car shine like new.
                    </p>

                    <div x-data="{ showContactForm: {{ $errors->any() ? 'true' : 'false' }} }">
                        <button @click="showContactForm = !showContactForm" class="bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                            <span x-text="showContactForm ? 'Hide Form' : 'Contact Us'"></span>
                        </button>

                        <div x-show="showContactForm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95" class="mt-6">
                            <h2 class="text-section-header mb-4">How can we help?</h2>

                            @if (session('status') === 'message-sent')
                                <div class="mb-4 font-medium text-sm text-green-600">
                                    {{ __('Your message has been sent successfully!') }}
                                </div>
                            @endif

                            <form action="{{ route('contact.send') }}" method="POST">
                                @csrf
                                <div class="grid grid-cols-1 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-dark-text">Name</label>
                                        <input type="text" name="name" id="name" autocomplete="name" class="mt-1 block w-full rounded-md border-light-grey shadow-sm focus:border-primary-blue focus:ring-primary-blue sm:text-sm" value="{{ old('name') }}">
                                        @error('name')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-dark-text">Email</label>
                                        <input type="email" name="email" id="email" autocomplete="email" class="mt-1 block w-full rounded-md border-light-grey shadow-sm focus:border-primary-blue focus:ring-primary-blue sm:text-sm" value="{{ old('email') }}">
                                        @error('email')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="message" class="block text-sm font-medium text-dark-text">Message</label>
                                        <textarea id="message" name="message" rows="4" class="mt-1 block w-full rounded-md border-light-grey shadow-sm focus:border-primary-blue focus:ring-primary-blue sm:text-sm">{{ old('message') }}</textarea>
                                        @error('message')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <button type="submit" class="bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                                            Send Message
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
