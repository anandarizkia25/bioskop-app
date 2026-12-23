<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Utama & Detail Film
Route::get('/', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

// Redirect otomatis habis login
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('movies.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/movies/{movie}/edit', [AdminController::class, 'editMovie'])->name('admin.movies.edit');
    Route::put('/admin/movies/{movie}', [AdminController::class, 'updateMovie'])->name('admin.movies.update');

// Route User Login (Booking & Admin)
Route::middleware('auth')->group(function () {
    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Booking Tiket
    Route::get('/schedules/{schedule}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/schedules/{schedule}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');

    // Admin Panel
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    Route::post('/admin/movies', [AdminController::class, 'storeMovie'])->name('admin.movies.store');
    Route::delete('/admin/movies/{movie}', [AdminController::class, 'destroyMovie'])->name('admin.movies.destroy');
    Route::get('/admin/movies/create', [AdminController::class, 'createMovie'])->name('admin.movies.create');
});

require __DIR__.'/auth.php';