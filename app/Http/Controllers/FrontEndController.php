<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FrontEndController extends Controller
{
    // ==========================================
    // 1. TAMPILKAN DAFTAR KAMAR (Ini yang tadi terhapus)
    // ==========================================
    public function index()
    {
        $kamars = Kamar::all(); 
        
        // Sesuaikan dengan nama file view Anda, biasanya 'kamar' atau 'kamar.index'
        return view('kamar.index', compact('kamars')); 
    }

    // ==========================================
    // 2. TAMPILKAN RIWAYAT PESANAN (Ini juga terhapus)
    // ==========================================
    public function riwayat()
    {
        // Ambil data reservasi khusus untuk tamu yang sedang login
        $reservasis = Reservasi::where('user_id', Auth::id())->latest()->get();
        
        return view('riwayat', compact('reservasis'));
    }

    // ==========================================
    // 3. TAMPILKAN FORM PEMESANAN KAMAR
    // ==========================================
    public function showPesanForm($id_kamar)
    {
        $kamar = Kamar::findOrFail($id_kamar);
        return view('reservasi.create', compact('kamar'));
    }

    // ==========================================
    // 4. PROSES SIMPAN RESERVASI KE DATABASE
    // ==========================================
    public function prosesPesan(Request $request, $id_kamar)
    {
        $request->validate([
            'tgl_checkin' => 'required|date|after_or_equal:today',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_kamar' => 'required|integer|min:1'
        ]);

        $kamar = Kamar::findOrFail($id_kamar);

        // Hitung berapa malam tamu menginap
        $checkin = Carbon::parse($request->tgl_checkin);
        $checkout = Carbon::parse($request->tgl_checkout);
        $jumlah_malam = $checkin->diffInDays($checkout);

        // Hitung total harga: Harga Kamar x Jumlah Malam x Jumlah Kamar Dipesan
        $total_harga = $kamar->harga * $jumlah_malam * $request->jumlah_kamar;

        // Simpan ke database
        Reservasi::create([
            'user_id' => Auth::id(), // ID tamu yang sedang login
            'kamar_id' => $kamar->id, // Jika primary key tabel kamar pakai id_kamar, ganti jadi $kamar->id_kamar
            'tgl_checkin' => $request->tgl_checkin,
            'tgl_checkout' => $request->tgl_checkout,
            'jumlah_kamar_dipesan' => $request->jumlah_kamar,
            'total_harga' => $total_harga,
            'status' => 'pending', // Status awal selalu pending
        ]);

        // Arahkan ke halaman riwayat pesanan
        return redirect('/riwayat')->with('success', 'Reservasi berhasil dibuat! Silakan tunggu konfirmasi Admin.');
    }
}