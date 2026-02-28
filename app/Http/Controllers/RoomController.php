<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $rooms = $query->orderBy('room_number')->paginate(12);
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number'    => 'required|unique:rooms|max:10',
            'floor'          => 'required|integer|min:1',
            'type'           => 'required|in:standard,deluxe,suite,penthouse',
            'capacity'       => 'required|integer|min:1',
            'price_per_night'=> 'required|numeric|min:0',
            'status'         => 'required|in:available,occupied,maintenance',
            'amenities'      => 'nullable|string',
            'description'    => 'nullable|string',
        ]);

        Room::create($validated);
        return redirect()->route('rooms.index')->with('success', 'Room added successfully!');
    }

    public function show(Room $room)
    {
        $room->load('bookings.guest');
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number'    => 'required|max:10|unique:rooms,room_number,'.$room->id,
            'floor'          => 'required|integer|min:1',
            'type'           => 'required|in:standard,deluxe,suite,penthouse',
            'capacity'       => 'required|integer|min:1',
            'price_per_night'=> 'required|numeric|min:0',
            'status'         => 'required|in:available,occupied,maintenance',
            'amenities'      => 'nullable|string',
            'description'    => 'nullable|string',
        ]);

        $room->update($validated);
        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted.');
    }
}
