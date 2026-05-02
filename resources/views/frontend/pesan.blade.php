<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kamar - HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

    <div class="max-w-3xl mx-auto mt-10 p-4">
        
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-slate-800">Selesaikan Reservasi Anda</h2>
            <a href="/kamar" class="text-indigo-600 font-semibold hover:underline">Batal & Kembali</a>
        </div>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white p-8 rounded-xl shadow-md border-t-4 border-indigo-600">
            <div class="bg-indigo-50 p-4 rounded-lg mb-6 flex justify-between items-center border border-indigo-100">
                <div>
                    <h3 class="text-lg font-bold text-indigo-900">{{ $kamar->tipe_kamar }}</h3>
                    <p class="text-sm text-indigo-700">Harga: Rp {{ number_format($kamar->harga, 0, ',', '.') }} / malam</p>
                </div>
                <div class="text-right">
                    <span class="bg-white text-indigo-800 text-xs font-bold px-3 py-1 rounded-full shadow-sm">Sisa Kamar: {{ $kamar->jumlah_kamar }}</span>
                </div>
            </div>

            <form action="/reservasi/{{ $kamar->id }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Check-in</label>
                        <input type="date" name="tgl_checkin" required class="w-full border border-slate-300 rounded-lg p-3 focus:ring focus:ring-indigo-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Check-out</label>
                        <input type="date" name="tgl_checkout" required class="w-full border border-slate-300 rounded-lg p-3 focus:ring focus:ring-indigo-200">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Berapa Kamar yang Dipesan?</label>
                    <input type="number" name="jumlah_kamar_dipesan" min="1" max="{{ $kamar->jumlah_kamar }}" value="1" required class="w-full border border-slate-300 rounded-lg p-3 focus:ring focus:ring-indigo-200">
                </div>

                <div class="bg-slate-100 p-4 rounded-lg border border-slate-200 text-sm text-slate-600 mb-6">
                    * Total harga akan dikalkulasikan secara otomatis oleh sistem saat Anda menekan tombol di bawah.
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-lg transition text-lg shadow-lg">
                    Konfirmasi Pesanan
                </button>
            </form>
        </div>
    </div>

</body>
</html>