<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AddressController; // Import AddressController
use Illuminate\Support\Facades\Route;
use App\Models\Booking; // Import the Booking model

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::post('/contact', [PageController::class, 'sendContactMessage'])->name('contact.send');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('vehicles', VehicleController::class);
    Route::get('/vehicles/{vehicle}/packages', [PackageController::class, 'show'])->name('packages.show');

    Route::resource('addresses', AddressController::class); // Address routes

    Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking-confirmed/{booking}', function (Booking $booking) {
        $booking->load(['vehicle', 'package', 'savedAddress']); // Eager load relationships
        return view('bookings.confirmed', compact('booking'));
    })->name('bookings.confirmed');
    Route::get('/runner-on-the-way', function () {
        return view('bookings.runner_on_the_way');
    })->name('bookings.runner_on_the_way');
    Route::get('/final-screen', function () {
        return view('bookings.final_screen');
    })->name('bookings.final_screen');
});

require __DIR__.'/auth.php';
