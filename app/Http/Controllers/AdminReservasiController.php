<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;

class AdminReservasiController extends Controller
{
    // Menampilkan daftar semua reservasi
    public function index()
    {
        // Mengambil data reservasi beserta relasi tamu dan kamar, diurutkan dari yang terbaru
        $reservasis = Reservasi::with(['tamu', 'kamar'])->orderBy('created_at', 'desc')->get();
        return view('admin.reservasi.index', compact('reservasis'));
    }

    // Memproses konfirmasi pesanan
    public function konfirmasi($id_reservasi)
    {
        $reservasi = Reservasi::findOrFail($id_reservasi);

        // Update status menjadi Dikonfirmasi dan isi id_staf dengan staf yang mengeklik tombol
        $reservasi->update([
            'status' => 'Dikonfirmasi',
            'id_staf' => auth()->id() 
        ]);

        return redirect()->back()->with('success', 'Reservasi atas nama ' . $reservasi->tamu->nama . ' berhasil dikonfirmasi!');
    }
}