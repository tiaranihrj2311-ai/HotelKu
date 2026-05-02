<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - HotelKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <nav class="bg-indigo-600 shadow-sm py-4">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <h1 class="text-2xl font-black tracking-widest text-white">HOTEL<span class="text-indigo-300">KU</span></h1>
            <div class="flex items-center space-x-4 text-white font-semibold">
                <span>Halo, {{ Auth::user()->name }}</span>
                <a href="/kamar" class="bg-indigo-700 hover:bg-indigo-800 px-4 py-2 rounded-lg transition text-sm">Kembali ke Katalog</a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto p-6 mt-8">
        <div class="flex items-center justify-between mb-8 border-b border-slate-200 pb-4">
            <h2 class="text-3xl font-bold text-slate-800">Riwayat Reservasi Saya</h2>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-lg shadow-sm mb-6 flex items-center">
                <i class="fas fa-check-circle text-xl mr-3"></i>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        <div class="space-y-6">
            @forelse($reservasis as $item)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col md:flex-row transition hover:shadow-md">
                <div class="bg-slate-100 p-6 md:w-1/3 border-b md:border-b-0 md:border-r border-slate-200 flex flex-col justify-center items-center text-center">
                    <p class="text-sm font-bold text-slate-500 mb-2">Kode Booking: #INV-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</p>
                    
                    @if($item->status == 'pending')
                        <span class="bg-amber-100 text-amber-700 px-4 py-1.5 rounded-full text-sm font-black tracking-wide"><i class="fas fa-clock mr-1"></i> PENDING</span>
                        <p class="text-xs text-slate-500 mt-2 mt-2">Menunggu konfirmasi admin</p>
                    @elseif($item->status == 'dikonfirmasi')
                        <span class="bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-sm font-black tracking-wide"><i class="fas fa-check mr-1"></i> DIKONFIRMASI</span>
                        <p class="text-xs text-emerald-600 mt-2 font-semibold">Pesanan Anda telah disetujui!</p>
                    @endif
                </div>

                <div class="p-6 md:w-2/3">
                    <h3 class="text-xl font-bold text-indigo-700 mb-4">
                        Kamar Nomor: {{ $item->kamar->nomor_kamar ?? 'N/A' }} 
                        <span class="text-slate-400 text-sm font-normal">({{ $item->jumlah_kamar_dipesan }} Kamar)</span>
                    </h3>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <span class="block text-xs font-bold text-slate-400 uppercase">Check-In</span>
                            <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($item->tgl_checkin)->format('d M Y') }}</span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <span class="block text-xs font-bold text-slate-400 uppercase">Check-Out</span>
                            <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($item->tgl_checkout)->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center border-t border-slate-100 pt-4 mt-2">
                        <span class="font-semibold text-slate-500">Total Pembayaran</span>
                        <span class="text-2xl font-black text-slate-800">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-16 bg-white rounded-xl shadow-sm border border-slate-200">
                <i class="fas fa-box-open text-6xl text-slate-300 mb-4"></i>
                <h3 class="text-xl font-bold text-slate-700 mb-2">Belum Ada Pesanan</h3>
                <p class="text-slate-500 mb-6">Anda belum pernah melakukan reservasi kamar.</p>
                <a href="/kamar" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition">Cari Kamar Sekarang</a>
            </div>
            @endforelse
        </div>
    </div>

</body>
</html>