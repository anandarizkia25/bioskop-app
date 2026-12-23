<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursi - {{ $schedule->movie->title }} | CINETIX</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('movies.index') }}" class="text-xl font-bold text-amber-400">
            CINE<span class="text-white">TIX</span>
        </a>
        <a href="{{ route('movies.show', $schedule->movie) }}" class="text-sm text-slate-300 hover:text-white">&larr; Ganti Jadwal</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-bold">{{ $schedule->movie->title }}</h1>
            <p class="text-sm text-slate-400 mt-1">
                {{ $schedule->studio_name }} • {{ \Carbon\Carbon::parse($schedule->show_date)->format('d M Y') }} • {{ \Carbon\Carbon::parse($schedule->show_time)->format('H:i') }} WIB • Rp {{ number_format($schedule->price, 0, ',', '.') }}/kursi
            </p>
        </div>

        @if (session('error'))
            <div class="bg-red-500/20 border border-red-500 text-red-300 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-300 px-4 py-3 rounded-lg mb-6 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('bookings.store', $schedule) }}" method="POST" class="space-y-8">
            @csrf

            <!-- Layar Bioskop -->
            <div class="text-center">
                <div class="w-3/4 mx-auto h-2 bg-amber-400 rounded-full shadow-[0_0_20px_rgba(251,191,36,0.5)]"></div>
                <p class="text-xs text-slate-400 mt-2 tracking-widest uppercase">Layar Bioskop</p>
            </div>

            <!-- Grid Kursi (Baris A-E, Kolom 1-8) -->
            <div class="space-y-3 max-w-md mx-auto">
                @foreach (['A', 'B', 'C', 'D', 'E'] as $row)
                    <div class="flex justify-center gap-2">
                        @for ($col = 1; $col <= 8; $col++)
                            @php
                                $seat = $row . $col;
                                $isBooked = in_array($seat, $bookedSeats ?? []);
                            @endphp
                            <label class="relative">
                                <input
                                    type="checkbox"
                                    name="seats[]"
                                    value="{{ $seat }}"
                                    class="peer sr-only seat-checkbox"
                                    {{ $isBooked ? 'disabled' : '' }}
                                >
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-xs font-semibold border transition
                                    {{ $isBooked
                                        ? 'bg-red-900/50 border-red-700 text-red-400 cursor-not-allowed'
                                        : 'bg-slate-800 border-slate-700 text-slate-200 cursor-pointer hover:border-amber-400 peer-checked:bg-amber-500 peer-checked:text-slate-950 peer-checked:border-amber-400' }}">
                                    {{ $seat }}
                                </div>
                            </label>
                        @endfor
                    </div>
                @endforeach
            </div>

            <!-- Keterangan Warna -->
            <div class="flex justify-center gap-6 text-xs text-slate-400">
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-slate-800 border border-slate-700 inline-block"></span> Tersedia</div>
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-amber-500 inline-block"></span> Dipilih</div>
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-red-900/50 border border-red-700 inline-block"></span> Terisi</div>
            </div>

            <!-- Ringkasan & Pembayaran -->
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 space-y-4">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Kursi Dipilih:</span>
                    <span id="selected-seats" class="font-semibold text-amber-400">-</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Total Harga:</span>
                    <span id="total-price" class="font-bold text-lg">Rp 0</span>
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Metode Pembayaran (Simulasi)</label>
                    <select name="payment_method" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm">
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-3 rounded-xl">
                    Konfirmasi & Bayar Tiket
                </button>
            </div>
        </form>
    </main>

    <script>
        const pricePerSeat = {{ $schedule->price }};
        const checkboxes = document.querySelectorAll('.seat-checkbox');
        const selectedSeatsEl = document.getElementById('selected-seats');
        const totalPriceEl = document.getElementById('total-price');

        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                const selected = Array.from(checkboxes)
                    .filter(c => c.checked)
                    .map(c => c.value);

                selectedSeatsEl.textContent = selected.length ? selected.join(', ') : '-';
                const total = selected.length * pricePerSeat;
                totalPriceEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
            });
        });
    </script>

</body>
</html>