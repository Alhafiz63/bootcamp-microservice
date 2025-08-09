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

        // Validasi booking bentrok
        $roomId = $validated['room_id'];
        $newStart = $validated['start_time'];
        $newEnd = $validated['end_time'];

        $conflict = \App\Models\Booking::where('room_id', $roomId)
            ->where(function($query) use ($newStart, $newEnd) {
                $query->where(function($q) use ($newStart, $newEnd) {
                    // Waktu mulai baru di antara jadwal lama
                    $q->where('start_time', '<=', $newStart)
                      ->where('end_time', '>=', $newStart);
                })
                ->orWhere(function($q) use ($newStart, $newEnd) {
                    // Waktu selesai baru di antara jadwal lama
                    $q->where('start_time', '<=', $newEnd)
                      ->where('end_time', '>=', $newEnd);
                })
                ->orWhere(function($q) use ($newStart, $newEnd) {
                    // Jadwal lama berada di dalam jadwal baru
                    $q->where('start_time', '>=', $newStart)
                      ->where('end_time', '<=', $newEnd);
                });
            })
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['room_id' => 'Ruangan tidak tersedia pada jadwal yang dipilih karena sudah dibooking.']);
        }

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
