<nav class="bg-indigo-800 shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center">
                <span class="text-white font-bold text-xl tracking-widest">
                    HOTEL<span class="text-indigo-400">KU</span>
                </span>
            </div>
            
            <div class="hidden md:flex space-x-4">
                <a href="/kamar" class="px-4 py-2 rounded-md text-sm font-semibold text-white hover:bg-indigo-600 transition 
                    {{ request()->is('kamar') ? 'bg-indigo-900 border-b-2 border-indigo-400' : '' }}">
                    🏠 Area Tamu (Pesan Kamar)
                </a>
                
                <a href="/admin/reservasi" class="px-4 py-2 rounded-md text-sm font-semibold text-white hover:bg-indigo-600 transition 
                    {{ request()->is('admin/reservasi*') ? 'bg-indigo-900 border-b-2 border-indigo-400' : '' }}">
                    💻 Area Admin (Kelola Pesanan)
                </a>
            </div>

            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-indigo-200 text-sm font-medium">Halo, {{ Auth::user()->name }}</span>
                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="/login" class="text-white text-sm font-bold border border-white px-3 py-1 rounded hover:bg-white hover:text-indigo-800 transition">
                        Login Admin
                    </a>
                @endauth
            </div>
            
        </div>
    </div>
</nav>