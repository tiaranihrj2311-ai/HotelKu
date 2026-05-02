<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $reservasi->id_reservasi }} - HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Pengaturan Khusus Saat Dicetak (Print) */
        @media print {
            body { background-color: white; -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8 font-sans text-gray-800" onload="window.print()">

    <div class="max-w-3xl mx-auto bg-white p-10 border border-gray-200 shadow-sm print:shadow-none print:border-none">
        
        <div class="flex justify-between items-start border-b-2 border-gray-800 pb-6 mb-6">
            <div>
                <h1 class="text-3xl font-black tracking-widest text-gray-900">HOTEL<span class="text-indigo-600">KU</span></h1>
                <p class="text-sm text-gray-500 mt-1">Jl. Pariwisata No. 123, Kota Indah, Indonesia</p>
                <p class="text-sm text-gray-500">Telp: (021) 1234-5678 | Email: hello@hotelku.com</p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-bold text-gray-800 uppercase tracking-wider">INVOICE</h2>
                <p class="font-semibold text-gray-600 mt-1">#INV-{{ date('Y') }}-{{ str_pad($reservasi->id_reservasi, 4, '0', STR_PAD_LEFT) }}</p>
                <p class="text-sm text-gray-500 mt-1">Tanggal: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}</p>
                
                @if($reservasi->status == 'Lunas' || $reservasi->status == 'Selesai')
                    <span class="inline-block mt-2 px-3 py-1 bg-green-100 text-green-700 border border-green-300 font-bold text-xs uppercase rounded">Lunas</span>
                @else
                    <span class="inline-block mt-2 px-3 py-1 bg-red-100 text-red-700 border border-red-300 font-bold text-xs uppercase rounded">Belum Lunas</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase mb-1">Ditagihkan Kepada:</p>
                <h3 class="text-lg font-bold text-gray-800">{{ $reservasi->tamu->nama }}</h3>
                <p class="text-sm text-gray-600">HP: {{ $reservasi->tamu->no_hp ?? '-' }}</p>
                <p class="text-sm text-gray-600">Email: {{ $reservasi->tamu->email ?? '-' }}</p>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm bg-gray-50 p-4 rounded border">
                <div>
                    <p class="text-gray-500">Kamar:</p>
                    <p class="font-bold text-gray-800">No. {{ $reservasi->kamar->nomor_kamar }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tipe:</p>
                    <p class="font-bold text-gray-800">{{ $reservasi->kamar->tipe->nama_tipe ?? 'Standar' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Check-In:</p>
                    <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Check-Out:</p>
                    <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <table class="w-full text-left mb-8 border-collapse">
            <thead>
                <tr class="bg-gray-800 text-white text-sm uppercase tracking-wide">
                    <th class="py-3 px-4 rounded-tl">Deskripsi</th>
                    <th class="py-3 px-4 text-center">Qty / Malam</th>
                    <th class="py-3 px-4 text-right">Harga Satuan</th>
                    <th class="py-3 px-4 text-right rounded-tr">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y border-b text-gray-700">
                
                <tr>
                    <td class="py-4 px-4">
                        <p class="font-bold">Biaya Kamar</p>
                        <p class="text-xs text-gray-500">Kamar No. {{ $reservasi->kamar->nomor_kamar }} ({{ $reservasi->kamar->tipe->nama_tipe ?? '' }})</p>
                    </td>
                    <td class="py-4 px-4 text-center">{{ $reservasi->jumlah_malam }} Malam</td>
                    <td class="py-4 px-4 text-right">Rp {{ number_format($reservasi->kamar->tipe->harga_per_malam ?? 0, 0, ',', '.') }}</td>
                    <td class="py-4 px-4 text-right font-semibold">Rp {{ number_format(($reservasi->kamar->tipe->harga_per_malam ?? 0) * $reservasi->jumlah_malam, 0, ',', '.') }}</td>
                </tr>

                @if($reservasi->transaksiLayanan && $reservasi->transaksiLayanan->count() > 0)
                    <tr>
                        <td colspan="4" class="bg-gray-50 py-2 px-4 text-xs font-bold text-gray-500 uppercase">Layanan Tambahan (Extra Service)</td>
                    </tr>
                    @foreach ($reservasi->transaksiLayanan as $trx)
                    <tr>
                        <td class="py-3 px-4 text-sm">{{ $trx->layanan->nama_layanan ?? 'Layanan Hotel' }}</td>
                        <td class="py-3 px-4 text-center text-sm">{{ $trx->qty }}</td>
                        <td class="py-3 px-4 text-right text-sm">Rp {{ number_format($trx->harga_satuan, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-sm">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                @endif

            </tbody>
        </table>

        <div class="flex justify-end mb-8">
            <div class="w-1/2">
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Subtotal Kamar</span>
                    <span class="font-semibold text-gray-800">Rp {{ number_format(($reservasi->kamar->tipe->harga_per_malam ?? 0) * $reservasi->jumlah_malam, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Subtotal Ekstra</span>
                    <span class="font-semibold text-gray-800">Rp {{ number_format($reservasi->transaksiLayanan->sum('subtotal') ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-3 bg-gray-50 px-4 mt-2 rounded">
                    <span class="font-bold text-gray-800 uppercase">Grand Total</span>
                    <span class="font-black text-xl text-indigo-700">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="flex justify-between mt-12 text-center text-sm text-gray-600">
            <div>
                <p class="mb-16">Tamu,</p>
                <p class="font-bold underline decoration-gray-400 underline-offset-4">{{ $reservasi->tamu->nama }}</p>
            </div>
            <div>
                <p class="mb-16">Resepsionis / Kasir,</p>
                <p class="font-bold underline decoration-gray-400 underline-offset-4">Staf #{{ $reservasi->id_staf ?? auth()->id() }}</p>
            </div>
        </div>

        <div class="text-center mt-12 pt-6 border-t text-xs text-gray-400">
            <p>Terima kasih atas kunjungan Anda. Sampai jumpa kembali!</p>
            <p>Dicetak pada sistem manajemen hotel v1.0</p>
        </div>

        <div class="no-print text-center mt-8">
            <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow-lg transition">
                🖨️ Cetak Ulang Document
            </button>
            <a href="/admin/reservasi/{{ $reservasi->id_reservasi }}" class="ml-4 text-indigo-600 hover:underline">Tutup tab ini</a>
        </div>

    </div>
</body>
</html>