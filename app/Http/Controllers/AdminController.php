<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin.');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $movies = Movie::latest()->get();
        $bookings = Booking::with(['user', 'schedule.movie', 'seats'])->latest()->get();
        $totalRevenue = Booking::where('status', 'paid')->sum('total_price');
        $totalTickets = $bookings->sum(fn ($b) => $b->seats->count());

        return view('admin.dashboard', compact('movies', 'bookings', 'totalRevenue', 'totalTickets'));
    }

    public function createMovie()
    {
        $this->checkAdmin();

        return view('admin.create-movie');
    }

    public function storeMovie(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'duration' => 'required|string|max:50',
            'age_rating' => 'required|string|max:10',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'synopsis' => 'required|string',
            'status' => 'required|in:now_playing,coming_soon',
        ]);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = '/storage/' . $path;
        } else {
            $validated['poster'] = 'https://placehold.co/400x600/1e293b/f8fafc?text=' . urlencode($validated['title']);
        }

        Movie::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Film berhasil ditambahkan!');
    }

    public function editMovie(Movie $movie)
    {
        $this->checkAdmin();

        return view('admin.edit-movie', compact('movie'));
    }

    public function updateMovie(Request $request, Movie $movie)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'duration' => 'required|string|max:50',
            'age_rating' => 'required|string|max:10',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'synopsis' => 'required|string',
            'status' => 'required|in:now_playing,coming_soon',
        ]);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = '/storage/' . $path;
        } else {
            unset($validated['poster']); // tetap pakai poster lama kalau tidak upload baru
        }

        $movie->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Film berhasil diperbarui!');
    }

    public function destroyMovie(Movie $movie)
    {
        $this->checkAdmin();

        $movie->delete();

        return back()->with('success', 'Film berhasil dihapus!');
    }

    public function bookings()
    {
        $this->checkAdmin();

        $bookings = Booking::with(['user', 'schedule.movie', 'seats'])->latest()->get();
        $totalRevenue = Booking::where('status', 'paid')->sum('total_price');
        $totalTickets = $bookings->sum(fn ($b) => $b->seats->count());

        return view('admin.bookings', compact('bookings', 'totalRevenue', 'totalTickets'));
    }
}