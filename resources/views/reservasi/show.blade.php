<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Reservasi #{{ $reservasi->id_reservasi }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans text-slate-800">

    <nav class="bg-indigo-700 shadow-md py-4 mb-8">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-white">
            <h1 class="text-xl font-bold tracking-widest">HOTEL<span class="text-indigo-300">KU</span> ADMIN</h1>
            <a href="/admin/reservasi" class="text-sm bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded">Kembali ke Daftar</a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 pb-16 grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="md:col-span-2 space-y-6">
            
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex justify-between items-start border-b pb-4 mb-4">
                    <div>
                        <h2 class="text-xl font-bold">Detail Reservasi #{{ $reservasi->id_reservasi }}</h2>
                        <p class="text-slate-500 text-sm">Status: 
                            <span class="font-bold text-indigo-600 uppercase">{{ $reservasi->status }}</span>
                        </p>
                    </div>
                    @if($reservasi->status == 'Lunas' || $reservasi->status == 'Selesai')
                        <a href="/admin/reservasi/{{ $reservasi->id_reservasi }}/cetak" target="_blank" class="bg-slate-800 text-white px-4 py-2 rounded text-sm font-bold shadow hover:bg-slate-700">🖨️ Cetak Invoice</a>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-slate-500">Nama Tamu:</p>
                        <p class="font-bold text-lg">{{ $reservasi->tamu->nama ?? '-' }}</p>
                        <p>{{ $reservasi->tamu->no_hp ?? '-' }} | {{ $reservasi->tamu->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Kamar:</p>
                        <p class="font-bold text-lg">No. {{ $reservasi->kamar->nomor_kamar ?? '-' }}</p>
                        <p>{{ $reservasi->kamar->tipe->nama_tipe ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Check-In:</p>
                        <p class="font-semibold">{{ $reservasi->tgl_checkin }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Check-Out:</p>
                        <p class="font-semibold">{{ $reservasi->tgl_checkout }} ({{ $reservasi->jumlah_malam }} Malam)</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold border-b pb-2 mb-4">Layanan Tambahan (Extra Service)</h3>
                
                <table class="w-full text-left border-collapse mb-4">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 text-sm border-y">
                            <th class="py-2 px-2">Layanan</th>
                            <th class="py-2 px-2">Harga @</th>
                            <th class="py-2 px-2 text-center">Qty</th>
                            <th class="py-2 px-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm">
                        @forelse ($reservasi->transaksiLayanan as $trx)
                            <tr>
                                <td class="py-2 px-2">{{ $trx->layanan->nama_layanan ?? 'Layanan' }}</td>
                                <td class="py-2 px-2">Rp {{ number_format($trx->harga_satuan, 0, ',', '.') }}</td>
                                <td class="py-2 px-2 text-center">{{ $trx->qty }}</td>
                                <td class="py-2 px-2 text-right font-semibold">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-slate-400">Belum ada layanan tambahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($reservasi->status != 'Selesai')
                <form action="/admin/reservasi/{{ $reservasi->id_reservasi }}/layanan" method="POST" class="bg-slate-50 p-4 rounded border flex gap-4 items-end">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Pilih Layanan</label>
                        <select name="id_layanan" required class="w-full border-slate-300 rounded p-2 text-sm shadow-sm">
                            <option value="">-- Pilih --</option>
                            @foreach($layanans as $lyn)
                                <option value="{{ $lyn->id_layanan }}">{{ $lyn->nama_layanan }} (Rp {{ number_format($lyn->harga, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-24">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Qty</label>
                        <input type="number" name="qty" min="1" value="1" required class="w-full border-slate-300 rounded p-2 text-sm shadow-sm">
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm shadow">
                        + Tambah
                    </button>
                </form>
                @endif
            </div>

        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-indigo-600">
                <h3 class="text-lg font-bold border-b pb-2 mb-4">Ringkasan Tagihan</h3>
                
                <div class="flex justify-between mb-2 text-sm">
                    <span class="text-slate-600">Biaya Kamar:</span>
                    <span class="font-semibold">Rp {{ number_format($reservasi->kamar->tipe->harga_per_malam * $reservasi->jumlah_malam, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mb-4 text-sm border-b pb-4">
                    <span class="text-slate-600">Total Ekstra:</span>
                    <span class="font-semibold">Rp {{ number_format($reservasi->transaksiLayanan->sum('subtotal'), 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-slate-800 font-bold">TOTAL:</span>
                    <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                </div>

                @if($reservasi->status == 'Dikonfirmasi')
                    <form action="/admin/reservasi/{{ $reservasi->id_reservasi }}/bayar" method="POST">
                        @csrf
                        <button type="submit" onclick="return confirm('Proses pelunasan tagihan ini?')" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded shadow mb-2 text-center">
                            Proses Pembayaran (Lunas)
                        </button>
                    </form>
                @elseif($reservasi->status == 'Lunas')
                    <form action="/admin/reservasi/{{ $reservasi->id_reservasi }}/checkout" method="POST">
                        @csrf
                        <button type="submit" onclick="return confirm('Selesaikan reservasi dan Check-out tamu?')" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded shadow mb-2 text-center">
                            Proses Check-Out
                        </button>
                    </form>
                @elseif($reservasi->status == 'Selesai')
                    <div class="w-full bg-slate-200 text-slate-500 font-bold py-3 px-4 rounded text-center cursor-not-allowed">
                        Reservasi Selesai
                    </div>
                @elseif($reservasi->status == 'Pending')
                    <form action="/admin/reservasi/{{ $reservasi->id_reservasi }}/konfirmasi" method="POST">
                        @csrf
                        <button type="submit" onclick="return confirm('Konfirmasi pesanan ini?')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow mb-2 text-center">
                            Konfirmasi Pesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>

    </div>

</body>
</html>