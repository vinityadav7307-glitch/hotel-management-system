<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ApiController extends Controller
{
    // ==================== ROOMS ====================
    public function getRooms(Request $request)
    {
        $query = Room::query();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type'))   $query->where('type', $request->type);

        $rooms = $query->paginate(20);
        return response()->json(['success' => true, 'data' => $rooms]);
    }

    public function getRoom($id)
    {
        $room = Room::with('bookings.guest')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $room]);
    }

    public function createRoom(Request $request)
    {
        $validated = $request->validate([
            'room_number'    => 'required|unique:rooms|max:10',
            'floor'          => 'required|integer',
            'type'           => 'required|in:standard,deluxe,suite,penthouse',
            'capacity'       => 'required|integer|min:1',
            'price_per_night'=> 'required|numeric|min:0',
            'status'         => 'sometimes|in:available,occupied,maintenance',
            'amenities'      => 'nullable|string',
            'description'    => 'nullable|string',
        ]);

        $room = Room::create($validated + ['status' => 'available']);
        return response()->json(['success' => true, 'data' => $room, 'message' => 'Room created'], 201);
    }

    public function updateRoom(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $room->update($request->all());
        return response()->json(['success' => true, 'data' => $room, 'message' => 'Room updated']);
    }

    public function deleteRoom($id)
    {
        Room::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Room deleted']);
    }

    // ==================== GUESTS ====================
    public function getGuests(Request $request)
    {
        $query = Guest::withCount('bookings');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('first_name','like',"%$s%")->orWhere('last_name','like',"%$s%")->orWhere('email','like',"%$s%"));
        }
        return response()->json(['success' => true, 'data' => $query->paginate(20)]);
    }

    public function getGuest($id)
    {
        $guest = Guest::with('bookings.room')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $guest]);
    }

    public function createGuest(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:guests',
            'phone'      => 'nullable|string',
            'id_number'  => 'nullable|string',
            'nationality'=> 'nullable|string',
        ]);
        $guest = Guest::create($validated);
        return response()->json(['success' => true, 'data' => $guest, 'message' => 'Guest created'], 201);
    }

    public function updateGuest(Request $request, $id)
    {
        $guest = Guest::findOrFail($id);
        $guest->update($request->all());
        return response()->json(['success' => true, 'data' => $guest]);
    }

    public function deleteGuest($id)
    {
        Guest::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Guest deleted']);
    }

    // ==================== BOOKINGS ====================
    public function getBookings(Request $request)
    {
        $query = Booking::with(['guest','room'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        return response()->json(['success' => true, 'data' => $query->paginate(20)]);
    }

    public function getBooking($id)
    {
        $booking = Booking::with(['guest','room'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $booking]);
    }

    public function createBooking(Request $request)
    {
        $validated = $request->validate([
            'guest_id'  => 'required|exists:guests,id',
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'adults'    => 'required|integer|min:1',
            'children'  => 'nullable|integer|min:0',
            'special_requests' => 'nullable|string',
        ]);

        $room    = Room::findOrFail($validated['room_id']);
        $nights  = Carbon::parse($validated['check_in'])->diffInDays($validated['check_out']);
        $booking = Booking::create(array_merge($validated, [
            'total_amount'   => $room->price_per_night * $nights,
            'status'         => 'confirmed',
            'payment_status' => 'pending',
        ]));
        $room->update(['status' => 'occupied']);

        return response()->json(['success' => true, 'data' => $booking->load(['guest','room']), 'message' => 'Booking created'], 201);
    }

    public function updateBooking(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update($request->all());
        return response()->json(['success' => true, 'data' => $booking]);
    }

    public function deleteBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->room?->update(['status' => 'available']);
        $booking->delete();
        return response()->json(['success' => true, 'message' => 'Booking deleted']);
    }

    // ==================== STATS ====================
    public function getStats()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'rooms' => [
                    'total'       => Room::count(),
                    'available'   => Room::where('status','available')->count(),
                    'occupied'    => Room::where('status','occupied')->count(),
                    'maintenance' => Room::where('status','maintenance')->count(),
                ],
                'guests'   => Guest::count(),
                'bookings' => [
                    'total'    => Booking::count(),
                    'active'   => Booking::whereIn('status',['confirmed','checked_in'])->count(),
                    'this_month' => Booking::whereMonth('created_at', now()->month)->count(),
                ],
                'revenue' => [
                    'this_month' => Booking::whereMonth('created_at', now()->month)->whereNotIn('status',['cancelled'])->sum('total_amount'),
                    'total'      => Booking::whereNotIn('status',['cancelled'])->sum('total_amount'),
                ],
            ]
        ]);
    }
}
