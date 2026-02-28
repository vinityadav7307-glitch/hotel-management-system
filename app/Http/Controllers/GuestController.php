<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::withCount('bookings');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('first_name', 'like', "%$s%")
                  ->orWhere('last_name',  'like', "%$s%")
                  ->orWhere('email',      'like', "%$s%")
                  ->orWhere('phone',      'like', "%$s%");
            });
        }

        $guests = $query->latest()->paginate(15);
        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'email'        => 'required|email|unique:guests',
            'phone'        => 'nullable|string|max:20',
            'id_number'    => 'nullable|string|max:50',
            'nationality'  => 'nullable|string|max:100',
            'address'      => 'nullable|string',
            'date_of_birth'=> 'nullable|date',
        ]);

        Guest::create($validated);
        return redirect()->route('guests.index')->with('success', 'Guest added successfully!');
    }

    public function show(Guest $guest)
    {
        $guest->load('bookings.room');
        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.form', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'email'        => 'required|email|unique:guests,email,'.$guest->id,
            'phone'        => 'nullable|string|max:20',
            'id_number'    => 'nullable|string|max:50',
            'nationality'  => 'nullable|string|max:100',
            'address'      => 'nullable|string',
            'date_of_birth'=> 'nullable|date',
        ]);

        $guest->update($validated);
        return redirect()->route('guests.index')->with('success', 'Guest updated successfully!');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('guests.index')->with('success', 'Guest deleted.');
    }
}
