<x-app-layout>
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

            <!-- FAQ Section -->
            <div class="px-4 sm:px-6 lg:px-8 py-12">
                <div class="max-w-3xl mx-auto" x-data="{ open: null }">
                    <h2 class="text-2xl font-bold text-center text-dark-text mb-8">Frequently Asked Questions</h2>
                    <div class="space-y-4">
                        <!-- FAQ Item 1 -->
                        <div class="bg-white rounded-lg shadow-md">
                            <button @click="open = open === 1 ? null : 1" class="w-full flex justify-between items-center p-4 text-left">
                                <span class="text-lg font-semibold text-dark-text">What is RinseRunners?</span>
                                <svg class="w-6 h-6 text-primary-blue transform transition-transform" :class="{'rotate-180': open === 1}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open === 1" x-transition class="p-4 pt-0 text-medium-text">
                                <p>RinseRunners is a mobile car wash service that brings the wash to your doorstep. We offer a convenient, high-quality, and eco-friendly car cleaning solution that fits your busy schedule.</p>
                            </div>
                        </div>
                        <!-- FAQ Item 2 -->
                        <div class="bg-white rounded-lg shadow-md">
                            <button @click="open = open === 2 ? null : 2" class="w-full flex justify-between items-center p-4 text-left">
                                <span class="text-lg font-semibold text-dark-text">How do I book a car wash?</span>
                                <svg class="w-6 h-6 text-primary-blue transform transition-transform" :class="{'rotate-180': open === 2}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open === 2" x-transition class="p-4 pt-0 text-medium-text">
                                <p>Booking is simple! Just sign up, add your vehicle details, choose from our range of cleaning packages, select a convenient time and location, and confirm your booking. Our runner will handle the rest.</p>
                            </div>
                        </div>
                        <!-- FAQ Item 3 -->
                        <div class="bg-white rounded-lg shadow-md">
                            <button @click="open = open === 3 ? null : 3" class="w-full flex justify-between items-center p-4 text-left">
                                <span class="text-lg font-semibold text-dark-text">What services do you offer?</span>
                                <svg class="w-6 h-6 text-primary-blue transform transition-transform" :class="{'rotate-180': open === 3}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open === 3" x-transition class="p-4 pt-0 text-medium-text">
                                <p>We offer several packages, including exterior washes, interior cleaning, and full-detail services. You can view all our packages and their details on the booking page.</p>
                            </div>
                        </div>
                        <!-- FAQ Item 4 -->
                        <div class="bg-white rounded-lg shadow-md">
                            <button @click="open = open === 4 ? null : 4" class="w-full flex justify-between items-center p-4 text-left">
                                <span class="text-lg font-semibold text-dark-text">How long does a car wash take?</span>
                                <svg class="w-6 h-6 text-primary-blue transform transition-transform" :class="{'rotate-180': open === 4}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open === 4" x-transition class="p-4 pt-0 text-medium-text">
                                <p>The duration depends on the service package you select. A standard wash typically takes around 30-45 minutes, while a full detail can take longer. Estimated times are provided when you select a package.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
    </div>
</x-app-layout>
