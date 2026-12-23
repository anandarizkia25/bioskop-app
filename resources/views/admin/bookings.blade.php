<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Transaksi - CINETIX Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-6">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-amber-400">
                CINE<span class="text-white">TIX</span> <span class="text-xs text-slate-400 font-normal ml-1">Admin</span>
            </a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-300 hover:text-white">Kelola Film</a>
                <a href="{{ route('admin.bookings') }}" class="text-amber-400 font-semibold">Rekap Transaksi</a>
            </div>
        </div>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('movies.index') }}" class="text-slate-300 hover:text-white">Lihat Web</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded-lg">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-8 space-y-8">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Rekap Transaksi Penjualan Tiket</h1>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">Total Transaksi</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $bookings->count() }}</p>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">Tiket Terjual</p>
                <p class="text-3xl font-bold text-amber-400 mt-1">{{ $totalTickets }}</p>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">Total Pendapatan</p>
                <p class="text-3xl font-bold text-emerald-400 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabel Rekap Transaksi -->
        <section class="bg-slate-900 border border-slate-800 rounded-xl p-6 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="py-2">Kode</th>
                        <th class="py-2">Poster</th>
                        <th class="py-2">Film</th>
                        <th class="py-2">Penonton</th>
                        <th class="py-2">Kursi</th>
                        <th class="py-2">Total</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="py-3 font-mono text-amber-400">{{ $booking->booking_code }}</td>
                            <td class="py-3">
                                <img src="{{ $booking->schedule->movie->poster }}" alt="{{ $booking->schedule->movie->title }}" class="w-10 h-14 object-cover rounded border border-slate-700">
                            </td>
                            <td class="py-3 font-semibold">{{ $booking->schedule->movie->title }}</td>
                            <td class="py-3">{{ $booking->user->name }}</td>
                            <td class="py-3">{{ $booking->seats->pluck('seat_number')->join(', ') }}</td>
                            <td class="py-3 font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="py-3">
                                <span class="text-xs px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 uppercase">{{ $booking->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Belum ada transaksi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

</body>
</html>