<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <nav class="bg-indigo-700 shadow-md py-4">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-white">
            <h1 class="text-xl font-bold tracking-widest">HOTEL<span class="text-indigo-300">KU</span></h1>
            <div class="space-x-4 text-sm font-semibold flex items-center">
                <a href="/" class="text-indigo-200 underline underline-offset-4">Beranda</a>
                
                @auth
                    <a href="/kamar" class="hover:text-indigo-200">Daftar Kamar</a>
                    <a href="/riwayat" class="hover:text-indigo-200">Riwayat Pesanan</a>
                    
                    @if(auth()->user()->role == 'admin')
                        <a href="/admin/dashboard" class="bg-indigo-800 px-3 py-1 rounded hover:bg-indigo-900">Admin Panel</a>
                    @endif

                    <form action="/logout" method="POST" class="inline ml-2">
                        @csrf
                        <button type="submit" class="hover:text-red-300">Logout</button>
                    </form>
                @else
                    <a href="/login" class="hover:text-indigo-200">Login</a>
                    <a href="/register" class="bg-white text-indigo-700 px-4 py-2 rounded shadow hover:bg-indigo-50 ml-2">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="bg-indigo-600 text-white py-20 text-center">
        <h2 class="text-4xl font-bold mb-4">Pengalaman Menginap Terbaik Untuk Anda</h2>
        <p class="text-lg text-indigo-200 mb-8 max-w-2xl mx-auto">Pesan kamar impianmu sekarang dengan harga terbaik dan layanan ekstra yang memuaskan. Rasakan kenyamanan seperti di rumah sendiri.</p>
        <a href="#daftar-kamar" class="bg-white text-indigo-700 px-6 py-3 rounded-full font-bold shadow-lg hover:bg-slate-100 transition">Lihat Kamar Kami</a>
    </div>

    <div id="daftar-kamar" class="max-w-7xl mx-auto px-6 py-16">
        <h3 class="text-2xl font-bold text-center mb-10 text-slate-800">Pilihan Kamar</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            @forelse($kamars as $kamar)
                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-slate-100 flex flex-col">
                    <div class="bg-slate-200 h-48 flex items-center justify-center text-slate-400">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="text-xl font-bold text-slate-800">Kamar {{ $kamar->nomor_kamar }}</h4>
                            <span class="px-2 py-1 text-xs font-bold rounded {{ $kamar->status == 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $kamar->status }}
                            </span>
                        </div>
                        
                        <p class="text-2xl font-bold text-indigo-600 mb-6 flex-1">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}<span class="text-sm font-normal text-slate-500">/malam</span></p>
                        
                        @if($kamar->status == 'Tersedia')
                            <a href="/reservasi/{{ $kamar->id }}" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded transition">Pesan Sekarang</a>
                        @else
                            <button disabled class="block w-full text-center bg-slate-200 text-slate-400 font-bold py-2 rounded cursor-not-allowed">Sedang Dipakai</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-lg border border-dashed border-slate-300">
                    <p class="text-slate-500">Belum ada data kamar yang tersedia saat ini.</p>
                </div>
            @endforelse

        </div>
    </div>

    <div class="bg-white py-16 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-2xl font-bold text-center mb-10 text-slate-800">Layanan Ekstra Kami</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                
                @forelse($layanans as $layanan)
                    @if($layanan->status == 'Aktif')
                        <div class="bg-slate-50 p-6 rounded-lg border border-slate-100 text-center hover:shadow-md transition">
                            <h4 class="font-bold text-slate-800 mb-2">{{ $layanan->nama_layanan }}</h4>
                            <p class="text-indigo-600 font-semibold">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</p>
                        </div>
                    @endif
                @empty
                    <div class="col-span-4 text-center py-4 text-slate-500">
                        Belum ada layanan ekstra yang tersedia.
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    <footer class="bg-slate-800 text-slate-400 text-center py-6 text-sm">
        <p>&copy; {{ date('Y') }} HOTELKU. Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>