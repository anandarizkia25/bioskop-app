<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bioskop App - Pemesanan Tiket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('movies.index') }}" class="text-xl font-bold text-amber-400">
            CINE<span class="text-white">TIX</span>
        </a>
        <div class="flex items-center gap-4 text-sm">
            @auth
                <span class="text-slate-300">Halo, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded-lg">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-slate-300 hover:text-white">Log in</a>
                <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold px-3 py-1.5 rounded-lg">Register</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-10 space-y-12">

        <!-- Now Playing -->
        <section>
            <h2 class="text-2xl font-bold mb-6 border-l-4 border-amber-400 pl-3">Sedang Tayang</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @forelse ($nowPlaying as $movie)
                    <a href="{{ route('movies.show', $movie) }}" class="bg-slate-900 rounded-xl overflow-hidden border border-slate-800 hover:border-amber-400 transition group">
                        <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="w-full h-72 object-cover">
                        <div class="p-4">
                            <div class="flex justify-between items-start gap-2">
                                <h3 class="font-bold text-lg group-hover:text-amber-400">{{ $movie->title }}</h3>
                                <span class="text-xs bg-slate-800 text-amber-400 px-2 py-0.5 rounded">{{ $movie->age_rating }}</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">{{ $movie->genre }} • {{ $movie->duration }} menit</p>
                        </div>
                    </a>
                @empty
                    <p class="text-slate-400 col-span-full">Belum ada film yang sedang tayang.</p>
                @endforelse
            </div>
        </section>

        <!-- Coming Soon -->
        <section>
            <h2 class="text-2xl font-bold mb-6 border-l-4 border-slate-500 pl-3">Segera Tayang</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @forelse ($comingSoon as $movie)
                    <div class="bg-slate-900 rounded-xl overflow-hidden border border-slate-800 opacity-85">
                        <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="w-full h-72 object-cover">
                        <div class="p-4">
                            <div class="flex justify-between items-start gap-2">
                                <h3 class="font-bold text-lg">{{ $movie->title }}</h3>
                                <span class="text-xs bg-slate-800 text-slate-300 px-2 py-0.5 rounded">{{ $movie->age_rating }}</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">{{ $movie->genre }} • {{ $movie->duration }} menit</p>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 col-span-full">Belum ada film segera tayang.</p>
                @endforelse
            </div>
        </section>

    </main>

</body>
</html>