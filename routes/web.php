<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlightController;

// Main page - welcome
Route::get('/', function () {
    return view('welcome');
});

// Flight search page
Route::get('/flight-search', [FlightController::class, 'search'])->name('flight.search');

// Flight results page
Route::get('/flights/results', [FlightController::class, 'results'])->name('flights.results');

// Book a flight
Route::get('/book-flight', [FlightController::class, 'book'])->name('flight.book');

// My bookings page
Route::get('/my-bookings', [FlightController::class, 'myBookings'])->name('my.bookings');

// Remove booking
Route::get('/remove-booking/{index}', [FlightController::class, 'removeBooking'])->name('remove.booking');
