<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Package; // Import the Package model
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $addresses = $user->addresses()->latest()->get(); // Fetch addresses

        $bookingsQuery = $user->bookings()->with(['vehicle', 'package', 'savedAddress']);

        // Filter by Package
        if ($request->filled('package_id')) {
            $bookingsQuery->where('package_id', $request->package_id);
        }

        // Sort by Date
        if ($request->has('sort') && $request->sort === 'oldest') {
            $bookingsQuery->oldest();
        } else {
            $bookingsQuery->latest();
        }

        $bookings = $bookingsQuery->get();
        $packages = Package::all(); // Get all packages for the filter dropdown

        return view('profile.edit', [
            'user' => $user,
            'bookings' => $bookings,
            'packages' => $packages, // Pass packages to the view
            'addresses' => $addresses, // Pass addresses to the view
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
