<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - CINETIX</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('movies.index') }}" class="text-xl font-bold text-amber-400">
            CINE<span class="text-white">TIX</span>
        </a>
        <a href="{{ route('movies.index') }}" class="text-sm text-slate-300 hover:text-white">&larr; Kembali</a>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-10">
        <div class="grid md:grid-cols-3 gap-8">
            <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="w-full rounded-xl border border-slate-800">

            <div class="md:col-span-2 space-y-5">
                <div>
                    <span class="text-xs bg-amber-500/20 text-amber-400 px-2.5 py-1 rounded font-semibold">{{ $movie->age_rating }}</span>
                    <h1 class="text-3xl font-bold mt-2">{{ $movie->title }}</h1>
                    <p class="text-slate-400 text-sm mt-1">{{ $movie->genre }} • {{ $movie->duration }} menit</p>
                </div>

                <div>
                    <h3 class="font-semibold text-amber-400 mb-1">Sinopsis</h3>
                    <p class="text-slate-300 leading-relaxed">{{ $movie->synopsis }}</p>
                </div>

                <div class="pt-4 border-t border-slate-800">
                    <h3 class="font-semibold text-lg mb-4">Pilih Jadwal Tayang</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @forelse ($movie->schedules as $schedule)
                            <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-amber-400">{{ \Carbon\Carbon::parse($schedule->show_time)->format('H:i') }} WIB</p>
                                    <p class="text-sm text-slate-300">{{ $schedule->studio_name }}</p>
                                    <p class="text-xs text-slate-400">Rp {{ number_format($schedule->price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('bookings.create', $schedule) }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold text-sm px-4 py-2 rounded-lg">
                                    Pilih Kursi
                                </a>
                            </div>
                        @empty
                            <p class="text-slate-400 text-sm">Belum ada jadwal tayang untuk film ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>