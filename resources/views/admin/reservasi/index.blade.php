<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 p-10">

    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-slate-200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800"><i class="fas fa-book text-indigo-500 mr-2"></i> Daftar Reservasi Masuk</h2>
            <a href="/admin/dashboard" class="bg-slate-500 hover:bg-slate-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-100 text-emerald-800 p-4 rounded-lg mb-6 border border-emerald-200 font-semibold">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-indigo-50 text-indigo-900 border-b-2 border-indigo-200">
                        <th class="p-4 font-bold">No</th>
                        <th class="p-4 font-bold">Nama Tamu</th>
                        <th class="p-4 font-bold">Kamar</th>
                        <th class="p-4 font-bold">Check-In / Out</th>
                        <th class="p-4 font-bold">Total Harga</th>
                        <th class="p-4 font-bold">Status</th>
                        <th class="p-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasis as $item)
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                        <td class="p-4">{{ $loop->iteration }}</td>
                        <td class="p-4 font-semibold text-slate-700">{{ $item->user->name ?? 'Tamu Dihapus' }}</td>
                        <td class="p-4">Kamar #{{ $item->kamar_id }}</td>
                        <td class="p-4 text-sm">
                            <div class="text-emerald-600 font-semibold">IN: {{ $item->tgl_checkin }}</div>
                            <div class="text-rose-600 font-semibold">OUT: {{ $item->tgl_checkout }}</div>
                        </td>
                        <td class="p-4 font-bold text-slate-700">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td class="p-4">
                            @if($item->status == 'pending')
                                <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-sm font-bold">Pending</span>
                            @elseif($item->status == 'dikonfirmasi')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-bold">Dikonfirmasi</span>
                            @else
                                <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-sm font-bold">{{ ucfirst($item->status) }}</span>
                            @endif
                        </td>
                        <td class="p-4 flex space-x-2">
                            @if($item->status == 'pending')
                                <form action="/admin/reservasi/{{ $item->id }}/konfirmasi" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-2 rounded shadow-sm text-sm" title="Konfirmasi Pesanan">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                            <a href="/admin/reservasi/{{ $item->id }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-2 rounded shadow-sm text-sm" title="Detail Reservasi">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 italic">Belum ada data reservasi masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>