<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - {{ $booking->booking_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-6">
        <div class="text-center border-b border-dashed border-slate-700 pb-4">
            <p class="text-xs text-amber-400 font-semibold tracking-widest uppercase">E-Ticket Berhasil</p>
            <h1 class="text-2xl font-bold mt-1">{{ $booking->schedule->movie->title }}</h1>
            <p class="text-sm text-slate-400 mt-1">Kode Booking: <span class="text-white font-mono">{{ $booking->booking_code }}</span></p>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-slate-400">Penonton</span>
                <span class="font-semibold">{{ $booking->user->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Studio</span>
                <span class="font-semibold">{{ $booking->schedule->studio_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Jam Tayang</span>
                <span class="font-semibold">{{ \Carbon\Carbon::parse($booking->schedule->show_time)->format('H:i') }} WIB</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Kursi</span>
                <span class="font-semibold text-amber-400">{{ $booking->seats->pluck('seat_number')->join(', ') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Metode Bayar</span>
                <span class="font-semibold">{{ $booking->payment_method }} ({{ strtoupper($booking->status) }})</span>
            </div>
            <div class="flex justify-between pt-3 border-t border-slate-800 text-base">
                <span class="text-slate-400">Total Bayar</span>
                <span class="font-bold text-amber-400">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <a href="{{ route('movies.index') }}" class="block text-center bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 rounded-xl">
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>