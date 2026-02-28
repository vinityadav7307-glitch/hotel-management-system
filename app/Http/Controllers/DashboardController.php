<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms'       => Room::count(),
            'available_rooms'   => Room::where('status', 'available')->count(),
            'occupied_rooms'    => Room::where('status', 'occupied')->count(),
            'maintenance_rooms' => Room::where('status', 'maintenance')->count(),
            'total_guests'      => Guest::count(),
            'active_bookings'   => Booking::whereIn('status', ['confirmed', 'checked_in'])->count(),
            'monthly_revenue'   => Booking::whereYear('created_at', now()->year)
                                         ->whereMonth('created_at', now()->month)
                                         ->whereNotIn('status', ['cancelled'])
                                         ->sum('total_amount'),
        ];

        $recentBookings = Booking::with(['guest', 'room'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard.index', compact('stats', 'recentBookings'));
    }
}
