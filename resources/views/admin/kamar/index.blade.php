<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kamar - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Manajemen Kamar</h1>
            <div class="space-x-4">
                <a href="/admin/dashboard" class="text-indigo-600 font-bold hover:underline">Kembali ke Dashboard</a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow h-fit">
                <h2 class="text-xl font-bold mb-4 border-b pb-2">Tambah Kamar Baru</h2>
                <form action="/admin/kamar" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Tipe Kamar</label>
                        <input type="text" name="tipe_kamar" required placeholder="Cth: Deluxe Room" class="w-full border rounded p-2 focus:ring focus:ring-indigo-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Harga (Rp)</label>
                        <input type="number" name="harga" required placeholder="Cth: 500000" class="w-full border rounded p-2 focus:ring focus:ring-indigo-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Jumlah/Stok Kamar</label>
                        <input type="number" name="jumlah_kamar" required placeholder="Cth: 10" class="w-full border rounded p-2 focus:ring focus:ring-indigo-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Deskripsi/Fasilitas</label>
                        <textarea name="deskripsi" rows="3" class="w-full border rounded p-2 focus:ring focus:ring-indigo-200" placeholder="Cth: Kasur King Size, AC, TV..."></textarea>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 rounded hover:bg-indigo-700">Simpan Kamar</button>
                </form>
            </div>

            <div class="md:col-span-2 bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-4 border-b pb-2">Daftar Kamar</h2>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="p-3 border">Tipe Kamar</th>
                                <th class="p-3 border">Harga</th>
                                <th class="p-3 border">Stok</th>
                                <th class="p-3 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kamars as $k)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 border font-semibold">{{ $k->tipe_kamar }}</td>
                                <td class="p-3 border">Rp {{ number_format($k->harga, 0, ',', '.') }}</td>
                                <td class="p-3 border">{{ $k->jumlah_kamar }}</td>
                                <td class="p-3 border">
                                    <form action="/admin/kamar/{{ $k->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kamar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-3 border text-center text-gray-500">Belum ada data kamar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>