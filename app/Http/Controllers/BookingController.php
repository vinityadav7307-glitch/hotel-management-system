<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['guest', 'room'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15);
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $rooms  = Room::where('status', 'available')->orderBy('room_number')->get();
        $guests = Guest::orderBy('first_name')->get();
        return view('bookings.form', compact('rooms', 'guests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id'         => 'required|exists:guests,id',
            'room_id'          => 'required|exists:rooms,id',
            'check_in'         => 'required|date|after_or_equal:today',
            'check_out'        => 'required|date|after:check_in',
            'adults'           => 'required|integer|min:1',
            'children'         => 'nullable|integer|min:0',
            'special_requests' => 'nullable|string',
        ]);

        // Calculate total
        $room   = Room::findOrFail($validated['room_id']);
        $nights = Carbon::parse($validated['check_in'])->diffInDays($validated['check_out']);
        $validated['total_amount'] = $room->price_per_night * $nights;
        $validated['status']       = 'confirmed';
        $validated['payment_status'] = 'pending';

        Booking::create($validated);

        // Update room status
        $room->update(['status' => 'occupied']);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully!');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'room']);
        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $rooms  = Room::orderBy('room_number')->get();
        $guests = Guest::orderBy('first_name')->get();
        return view('bookings.form', compact('booking', 'rooms', 'guests'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'guest_id'         => 'required|exists:guests,id',
            'room_id'          => 'required|exists:rooms,id',
            'check_in'         => 'required|date',
            'check_out'        => 'required|date|after:check_in',
            'status'           => 'required|in:confirmed,checked_in,checked_out,cancelled',
            'adults'           => 'required|integer|min:1',
            'children'         => 'nullable|integer|min:0',
            'special_requests' => 'nullable|string',
        ]);

        // Recalculate total
        $room   = Room::findOrFail($validated['room_id']);
        $nights = Carbon::parse($validated['check_in'])->diffInDays($validated['check_out']);
        $validated['total_amount'] = $room->price_per_night * $nights;

        $booking->update($validated);

        // Update room status on checkout or cancel
        if (in_array($validated['status'], ['checked_out', 'cancelled'])) {
            $room->update(['status' => 'available']);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully!');
    }

    public function destroy(Booking $booking)
    {
        // Free up room
        $booking->room?->update(['status' => 'available']);
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted.');
    }
}
