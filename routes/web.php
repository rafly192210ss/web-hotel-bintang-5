<?php

use App\Http\Controllers\HotelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HotelController::class, 'showLogin'])->name('login');

Route::post('/login', [HotelController::class, 'processLogin'])->name('login.post');

Route::middleware('auth')->group(function () {

    Route::get('/hotel', [HotelController::class, 'index'])->name('hotel.home');
    Route::get('/fasilitas', [HotelController::class, 'facilities'])->name('hotel.facilities');
    Route::get('/reservasi', [HotelController::class, 'reservation'])->name('hotel.reservation');

    Route::get('/bookings', [HotelController::class, 'bookingHistory'])->name('hotel.bookings');

    Route::get('/bookings/{booking}', [HotelController::class, 'showBooking'])->name('hotel.booking.show');

    Route::get('/bookings/{booking}/cancel', [HotelController::class, 'showCancellationConfirmation'])->name('hotel.booking.cancel.confirm');

    Route::post('/bookings/{booking}/cancel', [HotelController::class, 'cancelBooking'])->name('hotel.booking.cancel');

    Route::post('/book', [HotelController::class, 'bookRoom'])->name('hotel.book');

    Route::post('/logout', [HotelController::class, 'logout'])->name('logout');
});
