<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">

            <!-- Update Profile Information -->
            <div x-data="{ showProfileForm: false }" class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-dark-text">
                        {{ __('Profile Information') }}
                    </h2>
                    <p class="mt-1 text-sm text-medium-text">
                        {{ __("Update your account's profile information and email address.") }}
                    </p>

                    <button @click="showProfileForm = !showProfileForm" class="mt-4 bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                        <span x-text="showProfileForm ? 'Cancel' : 'Edit Profile'"></span>
                    </button>

                    <div x-show="showProfileForm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-90" class="mt-6">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Update Password -->
            <div x-data="{ showPasswordForm: false }" class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-dark-text">
                        {{ __('Update Password') }}
                    </h2>
                    <p class="mt-1 text-sm text-medium-text">
                        {{ __("Ensure your account is using a long, random password to stay secure.") }}
                    </p>

                    <button @click="showPasswordForm = !showPasswordForm" class="mt-4 bg-primary-blue text-white text-button-text font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                        <span x-text="showPasswordForm ? 'Cancel' : 'Change Password'"></span>
                    </button>

                    <div x-show="showPasswordForm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-90" class="mt-6">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Saved Addresses -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('addresses.index', ['addresses' => $addresses])
                </div>
            </div>

            <!-- Past Bookings -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.past-bookings')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
