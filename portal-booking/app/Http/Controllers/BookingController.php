<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = \App\Models\Booking::orderBy('created_at', 'asc')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        // Ambil daftar ruangan dari room-service dengan token otentikasi
        $token = config('services.room_service.token');
        $response = \Illuminate\Support\Facades\Http::withToken($token)
            ->get('http://room-service-nginx/api/rooms');
        $rooms = $response->ok() ? $response->json() : [];
        return view('bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'room_id' => 'required|integer',
            'title' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
        ]);

        \App\Models\Booking::create($validated);
        return redirect()->route('bookings.index')->with('success', 'Booking berhasil ditambahkan!');
    }

    public function edit(\App\Models\Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, \App\Models\Booking $booking)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'room_id' => 'required|integer',
            'title' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil diperbarui!');
    }

    public function destroy(\App\Models\Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dihapus!');
    }
}
