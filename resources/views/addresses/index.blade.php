<section>
    <header>
        <h2 class="text-lg font-medium text-dark-text">
            {{ __('Saved Addresses') }}
        </h2>

        <p class="mt-1 text-sm text-medium-text">
            {{ __("Manage your saved addresses for quicker bookings.") }}
        </p>
    </header>

    <div class="mt-6 space-y-4">
        <a href="{{ route('addresses.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-blue border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            {{ __('Add New Address') }}
        </a>

        @if ($addresses->isEmpty())
            <p class="text-medium-text">{{ __('You have no saved addresses.') }}</p>
        @else
            @foreach ($addresses as $address)
                <div class="p-4 bg-white shadow sm:rounded-lg flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-dark-text">{{ $address->name ?? 'Unnamed Address' }}</p>
                        <p class="text-sm text-medium-text">{{ $address->address_line_1 }}</p>
                        @if ($address->address_line_2)
                            <p class="text-sm text-medium-text">{{ $address->address_line_2 }}</p>
                        @endif
                        <p class="text-sm text-medium-text">{{ $address->city }}, {{ $address->postal_code }}</p>
                        <p class="text-sm text-medium-text">{{ $address->country }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('addresses.edit', $address) }}" class="text-primary-blue hover:text-blue-700 text-sm">
                            {{ __('Edit') }}
                        </a>
                        <form method="POST" action="{{ route('addresses.destroy', $address) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-secondary-red hover:text-red-700 text-sm" onclick="return confirm('Are you sure you want to delete this address?')">
                                {{ __('Delete') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>
