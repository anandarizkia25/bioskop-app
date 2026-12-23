<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Schedule $schedule)
    {
        $schedule->load('movie');

        // Ambil daftar kursi yang sudah dipesan untuk jadwal ini
        $bookedSeats = BookingSeat::whereHas('booking', function ($query) use ($schedule) {
            $query->where('schedule_id', $schedule->id)
                  ->where('status', '!=', 'cancelled');
        })->pluck('seat_number')->toArray();

        return view('bookings.create', compact('schedule', 'bookedSeats'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        $request->validate([
            'seats' => 'required|array|min:1',
            'seats.*' => 'string',
            'payment_method' => 'required|string',
        ]);

        // Cek ulang biar tidak ada kursi yang bentrok
        $alreadyBooked = BookingSeat::whereHas('booking', function ($query) use ($schedule) {
            $query->where('schedule_id', $schedule->id)
                  ->where('status', '!=', 'cancelled');
        })->whereIn('seat_number', $request->seats)->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'Salah satu kursi yang dipilih sudah terisi. Silakan pilih kursi lain.');
        }

        $totalPrice = count($request->seats) * $schedule->price;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'booking_code' => 'TIX-' . strtoupper(uniqid()),
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'status' => 'paid', // simulasi pembayaran langsung lunas
        ]);

        foreach ($request->seats as $seat) {
            BookingSeat::create([
                'booking_id' => $booking->id,
                'seat_number' => $seat,
            ]);
        }

        return redirect()->route('bookings.show', $booking)->with('success', 'Tiket berhasil dipesan!');
    }

    public function show(Booking $booking)
    {
        // Pastikan user hanya bisa melihat tiket miliknya sendiri (kecuali admin)
        if ($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $booking->load(['schedule.movie', 'seats', 'user']);

        return view('bookings.show', compact('booking'));
    }
}