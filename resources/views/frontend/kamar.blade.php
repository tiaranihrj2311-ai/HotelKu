<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar - HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans">

    <nav class="bg-indigo-600 text-white p-4 shadow-md">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-black tracking-widest">HOTEL<span class="text-indigo-200">KU</span></h1>
            
            <div class="space-x-4">
                @auth
                    <span class="font-semibold text-indigo-200">Halo, {{ Auth::user()->name }}</span>
                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded font-bold text-sm transition">Logout</button>
                    </form>
                @else
                    <a href="/login" class="hover:text-indigo-200 font-semibold">Login</a>
                    <a href="/register" class="bg-white text-indigo-600 hover:bg-indigo-100 px-4 py-2 rounded font-bold text-sm transition">Daftar Tamu</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto mt-10 p-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-slate-800">Pilihan Kamar Terbaik Untuk Anda</h2>
            <p class="text-slate-500 mt-2">Temukan kenyamanan menginap dengan harga terbaik.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-center font-semibold max-w-2xl mx-auto">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 text-center font-semibold max-w-2xl mx-auto">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($kamars as $k)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition border border-slate-100">
                    <div class="h-48 bg-slate-300 flex items-center justify-center text-slate-500 font-semibold">
                        [Foto Kamar]
                    </div>
                    
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-slate-800">{{ $k->tipe_kamar }}</h3>
                            <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-2 py-1 rounded">Sisa: {{ $k->jumlah_kamar }}</span>
                        </div>
                        
                        <p class="text-slate-500 text-sm h-16 overflow-hidden mb-4">
                            {{ $k->deskripsi ?? 'Kamar nyaman dengan fasilitas lengkap untuk Anda.' }}
                        </p>
                        
                        <div class="text-2xl font-black text-indigo-600 mb-4">
                            Rp {{ number_format($k->harga, 0, ',', '.') }}<span class="text-sm text-slate-500 font-normal">/malam</span>
                        </div>

                        <a href="/reservasi/{{ $k->id }}" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg transition">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-xl shadow border border-slate-100">
                    <p class="text-xl text-slate-500 font-semibold">Belum ada kamar yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>
