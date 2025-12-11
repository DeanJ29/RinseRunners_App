<div class="fixed bottom-0 left-0 right-0 h-20 bg-white border-t border-light-grey shadow-lg">
    <div class="flex justify-around items-center h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard') }}" class="text-center {{ request()->routeIs('dashboard') ? 'text-primary-blue' : 'text-medium-text' }}">
            <svg class="w-7 h-7 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-xs">Home</span>
        </a>
        <a href="{{ route('vehicles.index') }}" class="text-center {{ request()->routeIs('vehicles.index') ? 'text-primary-blue' : 'text-medium-text' }}">
            <svg class="w-7 h-7 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 18h2M6 18h.01M18 18h.01"></path></svg>
            <span class="text-xs">Vehicles</span>
        </a>
        <a href="{{ route('about') }}" class="text-center {{ request()->routeIs('about') ? 'text-primary-blue' : 'text-medium-text' }}">
            <svg class="w-7 h-7 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-xs">About</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="text-center {{ request()->routeIs('profile.edit') ? 'text-primary-blue' : 'text-medium-text' }}">
            <svg class="w-7 h-7 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="text-xs">Profile</span>
        </a>
    </div>
</div>
