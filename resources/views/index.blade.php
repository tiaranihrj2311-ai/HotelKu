<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Reservasi - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen font-sans text-slate-800">

    @include('components.navbar')

    <div class="max-w-6xl mx-auto mt-8 bg-white rounded-xl shadow-lg overflow-hidden mb-10">
        <div class="bg-slate-800 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">Kelola Reservasi</h2>
            <p class="text-slate-300 text-sm mt-1">Halaman khusus Admin & Resepsionis</p>
        </div>

        <div class="p-6 overflow-x-auto">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-sm uppercase">
                        <th class="py-3 px-4 border-b">ID</th>
                        <th class="py-3 px-4 border-b">Nama Tamu</th>
                        <th class="py-3 px-4 border-b">Kamar</th>
                        <th class="py-3 px-4 border-b">Check In/Out</th>
                        <th class="py-3 px-4 border-b">Total Tagihan</th>
                        <th class="py-3 px-4 border-b text-center">Status</th>
                        <th class="py-3 px-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($reservasis as $reservasi)
                    <tr class="hover:bg-slate-50 border-b border-slate-100">
                        <td class="py-3 px-4 font-bold text-slate-500">#{{ $reservasi->id_reservasi }}</td>
                        <td class="py-3 px-4 font-semibold">{{ $reservasi->tamu->nama }}</td>
                        <td class="py-3 px-4">
                            <span class="bg-indigo-100 text-indigo-700 py-1 px-2 rounded font-bold text-xs">
                                {{ $reservasi->kamar->nomor_kamar }}
                            </span>
                            <div class="text-xs text-slate-500 mt-1">{{ $reservasi->kamar->tipe->nama_tipe }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="text-green-600 font-semibold">In: {{ $reservasi->tgl_checkin }}</div>
                            <div class="text-red-500 font-semibold">Out: {{ $reservasi->tgl_checkout }}</div>
                        </td>
                        <td class="py-3 px-4 font-bold">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($reservasi->status == 'Pending')
                                <span class="bg-yellow-100 text-yellow-700 py-1 px-3 rounded-full font-bold text-xs">Belum Lunas</span>
                            @elseif($reservasi->status == 'Confirmed')
                                <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full font-bold text-xs">Lunas / Confirmed</span>
                            @else
                                <span class="bg-slate-200 text-slate-700 py-1 px-3 rounded-full font-bold text-xs">Selesai</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center space-y-2">
                            <a href="/admin/reservasi/{{ $reservasi->id_reservasi }}" class="block bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold py-2 px-3 rounded transition">
                                Detail / Layanan
                            </a>

                            @if($reservasi->status == 'Pending')
                                <form action="/admin/reservasi/bayar/{{ $reservasi->id_reservasi }}" method="POST" onsubmit="return confirm('Proses pelunasan untuk pesanan ini?');">
                                    @csrf
                                    <button type="submit" class="block w-full bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2 px-3 rounded transition">
                                        Proses Bayar
                                    </button>
                                </form>
                            @elseif($reservasi->status == 'Confirmed')
                                <form action="/admin/reservasi/checkout/{{ $reservasi->id_reservasi }}" method="POST" onsubmit="return confirm('Proses check-out tamu ini? Kamar akan dikosongkan.');">
                                    @csrf
                                    <button type="submit" class="block w-full bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-2 px-3 rounded transition">
                                        Check-Out Tamu
                                    </button>
                                </form>
                            @else
                                <span class="block w-full bg-slate-100 text-slate-500 text-xs font-bold py-2 px-3 rounded text-center">
                                    Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if(count($reservasis) == 0)
                <div class="text-center py-10 text-slate-500">Belum ada data reservasi.</div>
            @endif
        </div>
    </div>
</body>
</html>s