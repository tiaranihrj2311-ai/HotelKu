<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;

class ReservasiController extends Controller
{
    public function index()
    {
        // Ambil semua reservasi dari yang terbaru, bawa juga data relasi user dan kamar
        $reservasis = Reservasi::with(['user', 'kamar'])->latest()->get();
        
        return view('admin.reservasi.index', compact('reservasis'));
    }

    // Fungsi konfirmasi akan kita buat setelah tampilannya selesai
    public function konfirmasi($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update(['status' => 'dikonfirmasi']);

        return back()->with('success', 'Reservasi berhasil dikonfirmasi!');
    }
}