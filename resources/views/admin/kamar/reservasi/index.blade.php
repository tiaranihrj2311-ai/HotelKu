<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Staf - Daftar Reservasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans text-slate-800">

    <nav class="bg-indigo-700 shadow-md py-4 mb-8">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-white">
            <h1 class="text-xl font-bold tracking-widest">HOTEL<span class="text-indigo-300">KU</span> ADMIN</h1>
            <p class="text-sm">Halo, Staf #{{ auth()->id() }}</p>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 pb-16">
        <h2 class="text-2xl font-bold mb-6">Daftar Reservasi Masuk</h2>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold text-slate-600">ID</th>
                        <th class="py-3 px-4 font-semibold text-slate-600">Nama Tamu</th>
                        <th class="py-3 px-4 font-semibold text-slate-600">Kamar</th>
                        <th class="py-3 px-4 font-semibold text-slate-600">Check-in / Out</th>
                        <th class="py-3 px-4 font-semibold text-slate-600">Total Harga</th>
                        <th class="py-3 px-4 font-semibold text-slate-600">Status</th>
                        <th class="py-3 px-4 font-semibold text-slate-600 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($reservasis as $res)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">#{{ $res->id_reservasi }}</td>
                            <td class="py-3 px-4 font-medium text-indigo-600">{{ $res->tamu->nama ?? 'Tamu Terhapus' }}</td>
                            <td class="py-3 px-4">No. {{ $res->kamar->nomor_kamar ?? '-' }}</td>
                            <td class="py-3 px-4 text-sm">
                                {{ $res->tgl_checkin }}<br>
                                <span class="text-slate-400">s/d</span><br>
                                {{ $res->tgl_checkout }}
                            </td>
                            <td class="py-3 px-4 font-semibold">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                @if($res->status == 'Pending')
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-full uppercase">Pending</span>
                                @elseif($res->status == 'Dikonfirmasi')
                                    <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-full uppercase">Dikonfirmasi</span>
                                @else
                                    <span class="bg-slate-100 text-slate-800 text-xs font-bold px-2 py-1 rounded-full uppercase">{{ $res->status }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($res->status == 'Pending')
                                    <form action="/admin/reservasi/{{ $res->id_reservasi }}/konfirmasi" method="POST">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Konfirmasi pesanan ini?')" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold py-1.5 px-3 rounded shadow transition">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 text-sm">Oleh Staf #{{ $res->id_staf }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-500">Belum ada data reservasi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>