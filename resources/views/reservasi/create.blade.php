<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kamar - HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
        
        <div class="bg-indigo-600 text-white p-8 md:w-2/5 flex flex-col justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">Detail Kamar</h2>
                <p class="text-indigo-200 mb-6">Anda akan memesan tipe kamar berikut:</p>
                
                <div class="bg-indigo-700 p-4 rounded-lg border border-indigo-500 mb-4">
                    <div class="text-indigo-300 text-sm font-semibold uppercase">Tipe Kamar</div>
                    <div class="text-xl font-bold">{{ $kamar->tipe_kamar }}</div>
                </div>

                <div class="bg-indigo-700 p-4 rounded-lg border border-indigo-500">
                    <div class="text-indigo-300 text-sm font-semibold uppercase">Harga per Malam</div>
                    <div class="text-xl font-bold">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</div>
                </div>
            </div>
            
            <div class="mt-8">
                <a href="/kamar" class="text-indigo-300 hover:text-white transition flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Batal & Kembali</span>
                </a>
            </div>
        </div>

        <div class="p-8 md:w-3/5">
            <h2 class="text-2xl font-bold text-slate-800 mb-6">Formulir Reservasi</h2>
            
            @if ($errors->any())
                <div class="bg-rose-100 text-rose-700 p-4 rounded-lg mb-6 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/reservasi/{{ $kamar->id }}" method="POST" class="space-y-5">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Check-In</label>
                        <input type="date" name="tgl_checkin" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Check-Out</label>
                        <input type="date" name="tgl_checkout" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Kamar Dipesan</label>
                    <input type="number" name="jumlah_kamar" min="1" value="1" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                </div>

                <div class="pt-4 border-t border-slate-200 mt-6">
                    <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-4 rounded-lg shadow-md transition flex items-center justify-center space-x-2">
                        <i class="fas fa-calendar-check"></i>
                        <span>Konfirmasi Pesanan Saya</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>