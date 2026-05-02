<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar - Admin HotelKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen font-sans text-slate-800 flex justify-center items-center py-10">

    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-lg">
        <div class="mb-6">
            <h1 class="text-2xl font-black text-slate-800">Tambah Kamar Baru</h1>
            <p class="text-slate-500 text-sm mt-1">Masukkan detail kamar yang akan ditambahkan ke sistem.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/admin/kamar" method="POST">
            @csrf
            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Kamar</label>
                <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 uppercase" required placeholder="Contoh: 101A">
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Per Malam (Rp)</label>
                <input type="number" name="harga_per_malam" value="{{ old('harga_per_malam') }}" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" required placeholder="Contoh: 500000">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Status Kamar</label>
                <select name="status" class="w-full border border-slate-300 px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                    <option value="Perbaikan">Perbaikan</option>
                </select>
            </div>

            <div class="flex gap-3">
                <a href="/admin/kamar" class="w-1/3 text-center bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-3 px-4 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="w-2/3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg transition shadow-md">
                    Simpan Kamar
                </button>
            </div>
        </form>
    </div>

</body>
</html>     