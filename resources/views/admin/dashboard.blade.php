<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Film - CINETIX Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-6">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-amber-400">
                CINE<span class="text-white">TIX</span> <span class="text-xs text-slate-400 font-normal ml-1">Admin</span>
            </a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="text-amber-400 font-semibold">Daftar Film</a>
                <a href="{{ route('admin.bookings') }}" class="text-slate-300 hover:text-white">Rekap Transaksi</a>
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

        @if (session('success'))
            <div class="bg-emerald-500/20 border border-emerald-500 text-emerald-300 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">Total Film</p>
                <p class="text-3xl font-bold text-amber-400 mt-1">{{ $movies->count() }}</p>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">Tiket Terjual</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $totalTickets }}</p>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
                <p class="text-sm text-slate-400">Total Pendapatan</p>
                <p class="text-3xl font-bold text-emerald-400 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabel Daftar Film -->
        <section class="bg-slate-900 border border-slate-800 rounded-xl p-6 overflow-x-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">Daftar Film</h2>
                <a href="{{ route('admin.movies.create') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm px-4 py-2 rounded-lg">
                    + Tambah Film
                </a>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="py-2">Poster</th>
                        <th class="py-2">Judul</th>
                        <th class="py-2">Genre</th>
                        <th class="py-2">Durasi</th>
                        <th class="py-2">Status</th>
                        <th class="py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($movies as $movie)
                        <tr>
                            <td class="py-3">
                                <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="w-12 h-16 object-cover rounded-lg border border-slate-700">
                            </td>
                            <td class="py-3 font-semibold">{{ $movie->title }}</td>
                            <td class="py-3 text-slate-400">{{ $movie->genre }}</td>
                            <td class="py-3">{{ $movie->duration }}</td>
                            <td class="py-3">
                                <span class="text-xs px-2 py-0.5 rounded {{ $movie->status === 'now_playing' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-700 text-slate-300' }}">
                                    {{ $movie->status === 'now_playing' ? 'Tayang' : 'Segera' }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('admin.movies.edit', $movie) }}" class="text-amber-400 hover:text-amber-300 text-xs font-semibold">Edit</a>
                                    <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Hapus film ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada film. Klik "+ Tambah Film" untuk menambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>