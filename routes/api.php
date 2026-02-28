<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// All routes prefixed with /api/v1 automatically by Laravel
Route::prefix('v1')->group(function () {

    // Stats
    Route::get('/stats', [ApiController::class, 'getStats']);

    // Rooms
    Route::get('/rooms',          [ApiController::class, 'getRooms']);
    Route::post('/rooms',         [ApiController::class, 'createRoom']);
    Route::get('/rooms/{id}',     [ApiController::class, 'getRoom']);
    Route::put('/rooms/{id}',     [ApiController::class, 'updateRoom']);
    Route::delete('/rooms/{id}',  [ApiController::class, 'deleteRoom']);

    // Guests
    Route::get('/guests',         [ApiController::class, 'getGuests']);
    Route::post('/guests',        [ApiController::class, 'createGuest']);
    Route::get('/guests/{id}',    [ApiController::class, 'getGuest']);
    Route::put('/guests/{id}',    [ApiController::class, 'updateGuest']);
    Route::delete('/guests/{id}', [ApiController::class, 'deleteGuest']);

    // Bookings
    Route::get('/bookings',         [ApiController::class, 'getBookings']);
    Route::post('/bookings',        [ApiController::class, 'createBooking']);
    Route::get('/bookings/{id}',    [ApiController::class, 'getBooking']);
    Route::put('/bookings/{id}',    [ApiController::class, 'updateBooking']);
    Route::delete('/bookings/{id}', [ApiController::class, 'deleteBooking']);
});
