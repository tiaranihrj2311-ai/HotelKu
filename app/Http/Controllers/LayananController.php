<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        // Kolom 'id' diubah menjadi 'id_layanan' menyesuaikan dengan database
        $layanans = Layanan::orderBy('id_layanan', 'desc')->get();
        return view('admin.layanan.index', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required'
        ]);

        // Pastikan nama kolom di sini (kiri) sama dengan di Model & Database
        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'harga' => $request->harga,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function toggle($id)
    {
        $layanan = Layanan::findOrFail($id);
        
        // Ubah status kebalikannya
        $layanan->update([
            'status' => $layanan->status == 'Aktif' ? 'Tidak Aktif' : 'Aktif'
        ]);

        return redirect()->back()->with('success', 'Status layanan berhasil diubah!');
    }

    public function destroy($id)
    {
        Layanan::destroy($id);
        return redirect()->back()->with('success', 'Layanan berhasil dihapus!');
    }
}