<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film - CINETIX Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-amber-400">
            CINE<span class="text-white">TIX</span> <span class="text-xs text-slate-400 font-normal ml-1">Admin</span>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-300 hover:text-white">&larr; Kembali ke Daftar Film</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-8">
        <section class="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-6">
            <h1 class="text-xl font-bold">Tambah Film Baru</h1>

            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-300 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Judul Film</label>
                    <input type="text" name="title" placeholder="Judul Film" required value="{{ old('title') }}" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Genre</label>
                    <input type="text" name="genre" placeholder="mis: Action, Drama" required value="{{ old('genre') }}" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Durasi</label>
                    <input type="text" name="duration" placeholder="mis: 2 jam 15 menit" required value="{{ old('duration') }}" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Rating Usia</label>
                    <input type="text" name="age_rating" placeholder="mis: 13+" value="{{ old('age_rating', '13+') }}" required class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Poster Film</label>
                    <input type="file" name="poster" accept="image/*" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-1.5 text-slate-300 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-amber-500 file:text-slate-950 file:font-semibold">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Status</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2">
                        <option value="now_playing" {{ old('status') === 'now_playing' ? 'selected' : '' }}>Sedang Tayang</option>
                        <option value="coming_soon" {{ old('status') === 'coming_soon' ? 'selected' : '' }}>Segera Tayang</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1">Sinopsis</label>
                    <textarea name="synopsis" placeholder="Sinopsis singkat..." required rows="3" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2">{{ old('synopsis') }}</textarea>
                </div>
                <div class="md:col-span-2 pt-2">
                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-5 py-2 rounded-lg">
                        Simpan Film
                    </button>
                </div>
            </form>
        </section>
    </main>

</body>
</html>