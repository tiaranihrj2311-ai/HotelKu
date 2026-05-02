<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - HOTELKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 flex">

    <div class="w-64 bg-indigo-900 min-h-screen text-white p-6 shadow-xl">
        <h1 class="text-2xl font-bold mb-10 tracking-widest text-center">ADMIN<span class="text-indigo-400">KU</span></h1>
        
        <nav class="space-y-4">
            <a href="/admin/dashboard" class="flex items-center space-x-3 p-3 bg-indigo-800 rounded-lg transition border-l-4 border-indigo-400">
                <i class="fas fa-home w-6"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="/admin/kamar" class="flex items-center space-x-3 p-3 hover:bg-indigo-800 rounded-lg transition border-l-4 border-transparent hover:border-indigo-400">
                <i class="fas fa-bed w-6"></i>
                <span>Kelola Kamar</span>
            </a>

            <a href="/admin/reservasi" class="flex items-center space-x-3 p-3 hover:bg-indigo-800 rounded-lg transition border-l-4 border-transparent hover:border-indigo-400">
                <i class="fas fa-book w-6"></i>
                <span>Reservasi Masuk</span>
            </a>

            <a href="/admin/layanan" class="flex items-center space-x-3 p-3 hover:bg-indigo-800 rounded-lg transition border-l-4 border-transparent hover:border-indigo-400">
                <i class="fas fa-concierge-bell w-6"></i>
                <span>Layanan Hotel</span>
            </a>

            <div class="pt-10">
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 p-3 rounded-lg font-bold transition flex items-center justify-center space-x-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <div class="flex-1 p-10">
        <header class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-sm">
            <h2 class="text-xl font-bold text-slate-700">Ringkasan Panel</h2>
            <div class="text-slate-500 italic">Halo, {{ Auth::user()->name }} (Administrator)</div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-blue-500">
                <div class="text-slate-400 text-sm font-bold uppercase">Total Kamar</div>
                <div class="text-3xl font-black mt-2">12</div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-emerald-500">
                <div class="text-slate-400 text-sm font-bold uppercase">Reservasi Baru</div>
                <div class="text-3xl font-black mt-2">5</div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-amber-500">
                <div class="text-slate-400 text-sm font-bold uppercase">Check-in Hari Ini</div>
                <div class="text-3xl font-black mt-2">2</div>
            </div>
        </div>

        <div class="mt-10 bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-2xl font-bold text-slate-800">Selamat Datang di Dashboard!</h3>
            <p class="text-slate-500 mt-2 leading-relaxed">
                Gunakan menu di sebelah kiri untuk mengelola data hotel. Anda bisa menambah kamar baru, mengonfirmasi pesanan tamu, atau mencetak laporan reservasi secara otomatis.
            </p>
        </div>
    </div>

</body>
</html>