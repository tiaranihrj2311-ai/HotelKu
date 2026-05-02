<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class AdminKamarController extends Controller
{
    // Menampilkan daftar kamar & form tambah kamar
    public function index()
    {
        $kamars = Kamar::all(); // Ambil semua data kamar dari database
        return view('admin.kamar.index', compact('kamars'));
    }

    // Memproses data kamar baru yang ditambahkan
    public function store(Request $request)
    {
        // Validasi inputan admin
        $request->validate([
            'tipe_kamar' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'jumlah_kamar' => 'required|numeric',
            'deskripsi' => 'nullable|string',
        ]);

        // Simpan ke database
        Kamar::create([
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => $request->harga,
            'jumlah_kamar' => $request->jumlah_kamar,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/admin/kamar')->with('success', 'Data kamar berhasil ditambahkan!');
    }

    // Menghapus data kamar
    public function destroy($id)
    {
        Kamar::destroy($id);
        return redirect('/admin/kamar')->with('success', 'Data kamar berhasil dihapus!');
    }
}