<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ApiController;

// ==================== WEB ROUTES ====================
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('rooms',    RoomController::class);
Route::resource('bookings', BookingController::class);
Route::resource('guests',   GuestController::class);


// ==================== API ROUTES (for Postman) ====================
// Add these to routes/api.php — shown here for reference
/*
 * Prefix: /api/v1
 *
 * GET    /api/v1/stats
 *
 * GET    /api/v1/rooms
 * POST   /api/v1/rooms
 * GET    /api/v1/rooms/{id}
 * PUT    /api/v1/rooms/{id}
 * DELETE /api/v1/rooms/{id}
 *
 * GET    /api/v1/guests
 * POST   /api/v1/guests
 * GET    /api/v1/guests/{id}
 * PUT    /api/v1/guests/{id}
 * DELETE /api/v1/guests/{id}
 *
 * GET    /api/v1/bookings
 * POST   /api/v1/bookings
 * GET    /api/v1/bookings/{id}
 * PUT    /api/v1/bookings/{id}
 * DELETE /api/v1/bookings/{id}
 */
