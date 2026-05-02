<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kamar - HotelKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <nav class="bg-white shadow-sm py-4">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <h1 class="text-2xl font-black tracking-widest text-slate-800">HOTEL<span class="text-indigo-600">KU</span></h1>
            <div>
                <a href="/login" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">Login Admin</a>
            </div>
        </div>
    </nav>

    <div class="bg-indigo-600 text-white py-16 text-center px-4">
        <h2 class="text-4xl font-bold mb-4">Temukan Kenyamanan Terbaik</h2>
        <p class="text-indigo-100 max-w-2xl mx-auto text-lg">Pilih kamar favorit Anda dari berbagai pilihan tipe kamar yang kami sediakan. Pesan sekarang dan nikmati liburan tak terlupakan bersama HotelKu.</p>
    </div>

    <div class="max-w-6xl mx-auto p-6 mt-8 mb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @forelse($kamars as $kmr)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-100 hover:shadow-xl transition duration-300 group">
                <div class="h-56 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=800&auto=format&fit=crop" alt="Foto Kamar" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-emerald-600 shadow-sm">
                        {{ $kmr->status }}
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-1">{{ $kmr->tipe->nama_tipe ?? 'Standard' }}</p>
                            <h3 class="text-xl font-bold text-slate-800">Kamar {{ $kmr->nomor_kamar }}</h3>
                        </div>
                    </div>
                    
                    <p class="text-slate-500 text-sm mb-6 line-clamp-2">Fasilitas lengkap: AC, TV Kabel, WiFi Kencang, Kamar Mandi Dalam dengan Water Heater, dan Sarapan Pagi.</p>
                    
                    <div class="flex items-center justify-between mt-auto border-t border-slate-100 pt-4">
                        <div>
                            <span class="block text-xs text-slate-400">Harga per malam</span>
                            <span class="text-lg font-black text-slate-800">Rp {{ number_format($kmr->harga_per_malam, 0, ',', '.') }}</span>
                        </div>
                        
                        <a href="/reservasi/{{ $kmr->id_kamar }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-5 rounded-lg shadow-md transition transform hover:-translate-y-0.5">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-16">
                <p class="text-xl text-slate-500 font-semibold mb-2">Maaf, saat ini tidak ada kamar yang tersedia.</p>
                <p class="text-slate-400">Silakan cek kembali beberapa saat lagi.</p>
            </div>
            @endforelse

        </div>
    </div>

@if (session('success'))
            <div class="max-w-6xl mx-auto px-6 mt-6">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

</body>
</html>