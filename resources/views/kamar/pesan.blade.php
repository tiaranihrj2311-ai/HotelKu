<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kamar - HotelKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <nav class="bg-white shadow-sm py-4 mb-8">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <h1 class="text-2xl font-black tracking-widest text-slate-800">HOTEL<span class="text-indigo-600">KU</span></h1>
            <a href="/kamar" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">&larr; Batal & Kembali</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-6 pb-16">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
            
            <div class="bg-indigo-600 text-white p-8 md:w-2/5 flex flex-col justify-center">
                <p class="text-indigo-200 text-sm font-bold uppercase tracking-wider mb-2">Ringkasan Pesanan</p>
                <h2 class="text-3xl font-black mb-2">Kamar {{ $kamar->nomor_kamar }}</h2>
                <p class="text-lg font-semibold text-indigo-200 mb-6">{{ $kamar->tipe->nama_tipe ?? 'Tipe Standard' }}</p>
                
                <div class="border-t border-indigo-500 pt-6 mt-auto">
                    <p class="text-sm text-indigo-200 mb-1">Harga Per Malam</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="p-8 md:w-3/5">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Lengkapi Data Diri</h3>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/reservasi/{{ $kamar->id_kamar }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required placeholder="Sesuai Identitas">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Identitas</label>
                            <select name="jenis_identitas" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required>
                                <option value="KTP">KTP</option>
                                <option value="Paspor">Paspor</option>
                                <option value="SIM">SIM</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Identitas</label>
                            <input type="text" name="no_identitas" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required placeholder="Contoh: 16 digit NIK">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                            <input type="email" name="email" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required placeholder="email@anda.com">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Telepon/WA</label>
                            <input type="text" name="no_telp" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required placeholder="08123456789">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Check-in</label>
                            <input type="date" name="tgl_checkin" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Check-out</label>
                            <input type="date" name="tgl_checkout" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg transition shadow-md">
                        Konfirmasi Pesanan
                    </button>
                </form>
            </div>

        </div>
    </div>

</body>
</html>