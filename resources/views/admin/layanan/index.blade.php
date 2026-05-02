<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Layanan - HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans text-slate-800">

    <nav class="bg-indigo-700 shadow-md py-4 mb-8">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-white">
            <h1 class="text-xl font-bold tracking-widest">HOTEL<span class="text-indigo-300">KU</span> ADMIN</h1>
            <div class="space-x-4 text-sm font-semibold">
                <a href="/admin/dashboard" class="hover:text-indigo-200">Dashboard</a>
                <a href="/admin/reservasi" class="hover:text-indigo-200">Reservasi</a>
                <a href="/admin/layanan" class="text-indigo-200 underline underline-offset-4">Layanan</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 pb-16 grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="md:col-span-1">
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm border-t-4 border-indigo-600">
                <h2 class="text-lg font-bold text-slate-800 mb-4">Tambah Layanan Baru</h2>
                
                <form action="/admin/layanan" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-600 mb-1">Nama Layanan</label>
                        <input type="text" name="nama_layanan" required placeholder="Cth: Sewa Motor" class="w-full border border-slate-300 rounded p-2 text-sm focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-600 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" required min="0" placeholder="Cth: 50000" class="w-full border border-slate-300 rounded p-2 text-sm focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-600 mb-1">Status Awal</label>
                        <select name="status" class="w-full border border-slate-300 rounded p-2 text-sm focus:outline-none focus:border-indigo-500">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                        + Simpan Layanan
                    </button>
                </form>
            </div>
        </div>

        <div class="md:col-span-2 bg-white rounded-lg shadow-sm overflow-hidden border">
            <div class="p-6 border-b border-slate-100 bg-slate-50">
                <h3 class="text-lg font-bold text-slate-800">Daftar Layanan Ekstra</h3>
            </div>
            
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600">
                            <th class="px-4 py-3 rounded-l">Nama Layanan</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center rounded-r">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($layanans as $lyn)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-slate-800">{{ $lyn->nama_layanan }}</td>
                            <td class="px-4 py-3 text-right text-indigo-600 font-bold">Rp {{ number_format($lyn->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 text-xs font-bold rounded {{ $lyn->status == 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $lyn->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center space-x-2">
                                <form action="/admin/layanan/{{ $lyn->id_layanan }}/toggle" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold px-2 py-1 rounded border {{ $lyn->status == 'Aktif' ? 'text-orange-600 border-orange-300 hover:bg-orange-50' : 'text-green-600 border-green-300 hover:bg-green-50' }}" title="Ubah Status">
                                        {{ $lyn->status == 'Aktif' ? 'Matikan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="/admin/layanan/{{ $lyn->id_layanan }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus layanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 border border-red-300 px-2 py-1 rounded hover:bg-red-50" title="Hapus">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada layanan yang ditambahkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>