<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $vehicle = Vehicle::findOrFail($request->query('vehicle'));
        $package = Package::findOrFail($request->query('package'));

        // Ensure the user owns the vehicle
        Gate::authorize('update', $vehicle);

        $addresses = $request->user()->addresses; // Fetch user's addresses

        return view('bookings.create', compact('vehicle', 'package', 'addresses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'package_id' => 'required|exists:packages,id',
            'description' => 'nullable|string|max:500',
            'address_option' => 'required|in:saved,new', // New field to determine address source
            'saved_address_id' => 'required_if:address_option,saved|exists:addresses,id', // Required if using saved address
            'new_address_line_1' => 'required_if:address_option,new|string|max:255', // Required if entering new address
            'new_address_line_2' => 'nullable|string|max:255',
            'new_city' => 'required_if:address_option,new|string|max:255',
            'new_state' => 'nullable|string|max:255',
            'new_postal_code' => 'nullable|string|max:255',
            'new_country' => 'required_if:address_option,new|string|max:255',
            // Removed new_latitude and new_longitude validation
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $package = Package::findOrFail($validated['package_id']);

        // Ensure the user owns the vehicle
        Gate::authorize('update', $vehicle);

        $bookingData = [
            'user_id' => $request->user()->id,
            'vehicle_id' => $vehicle->id,
            'package_id' => $package->id,
            'price' => $package->price,
            'status' => 'pending',
            'description' => $validated['description'] ?? null,
        ];

        if ($validated['address_option'] === 'saved') {
            $bookingData['address_id'] = $validated['saved_address_id'];
            // For saved addresses, we don't store address string, lat/lng directly on booking
            // as it's linked via address_id.
            // However, if you want to snapshot the address details at booking time,
            // you would populate 'address', 'latitude', 'longitude' here from the Address model.
            // For simplicity, we'll rely on the address_id relationship for now.
        } else { // address_option === 'new'
            // Create a new address entry for the user if they choose to save it, or just use it for the booking
            // For now, we'll just store the new address details directly on the booking.
            // If you want to save it to the user's addresses, you'd create an Address model here.
            $bookingData['address'] = implode(', ', array_filter([
                $validated['new_address_line_1'],
                $validated['new_address_line_2'],
                $validated['new_city'],
                $validated['new_state'],
                $validated['new_postal_code'],
                $validated['new_country'],
            ]));
            // Removed latitude and longitude saving
        }

        $booking = Booking::create($bookingData);

        return redirect()->route('bookings.confirmed', $booking);
    }
}
