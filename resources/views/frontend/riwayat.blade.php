<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans">

    <nav class="bg-indigo-600 text-white p-4 shadow-md">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/kamar" class="text-2xl font-black tracking-widest">HOTEL<span class="text-indigo-200">KU</span></a>
            
            <div class="space-x-4 items-center flex">
                <a href="/kamar" class="hover:text-indigo-200 font-semibold mr-4">Lihat Kamar</a>
                <span class="font-semibold text-indigo-200 border-l border-indigo-400 pl-4">Halo, {{ Auth::user()->name }}</span>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded font-bold text-sm transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto mt-10 p-4">
        <h2 class="text-3xl font-bold text-slate-800 mb-2">Riwayat Pesanan Saya</h2>
        <p class="text-slate-500 mb-8">Pantau status reservasi kamar Anda di sini.</p>

        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-slate-100">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-sm uppercase tracking-wider">
                        <th class="p-4 border-b font-bold">Kode Booking</th>
                        <th class="p-4 border-b font-bold">Kamar</th>
                        <th class="p-4 border-b font-bold">Jadwal Inap</th>
                        <th class="p-4 border-b font-bold">Total Tagihan</th>
                        <th class="p-4 border-b font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="text-slate-700">
                    @forelse($pesananku as $p)
                    <tr class="hover:bg-slate-50 transition border-b">
                        <td class="p-4">
                            <span class="font-bold text-indigo-600">#RES-{{ $p->id }}</span>
                        </td>
                        <td class="p-4">
                            <span class="font-bold">{{ $p->kamar->tipe_kamar }}</span><br>
                            <span class="text-sm text-slate-500">{{ $p->jumlah_kamar_dipesan }} Kamar</span>
                        </td>
                        <td class="p-4 text-sm">
                            <span class="font-semibold text-emerald-600">In:</span> {{ $p->tgl_checkin }}<br>
                            <span class="font-semibold text-rose-500">Out:</span> {{ $p->tgl_checkout }}
                        </td>
                        <td class="p-4 font-bold text-slate-800">
                            Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="p-4">
                            @if($p->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold border border-yellow-200">Menunggu Verifikasi</span>
                            @elseif($p->status == 'dikonfirmasi')
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold border border-blue-200">Dikonfirmasi</span>
                            @elseif($p->status == 'selesai')
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold border border-green-200">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-500">
                            <p class="mb-2">Anda belum memiliki riwayat pesanan.</p>
                            <a href="/kamar" class="text-indigo-600 font-bold hover:underline">Yuk pesan kamar sekarang!</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
