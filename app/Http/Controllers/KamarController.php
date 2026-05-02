<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
// use App\Models\TipeKamar; // Buka komentar ini jika Anda punya model TipeKamar

class KamarController extends Controller
{
    // Menampilkan daftar kamar
    public function index()
    {
        $kamars = Kamar::with('tipe')->orderBy('nomor_kamar', 'asc')->get();
        return view('admin.kamar.index', compact('kamars'));
    }

    // Menampilkan halaman form tambah kamar
    public function create()
    {
        // Jika Anda memiliki tabel tipe_kamars, ambil datanya:
        // $tipes = TipeKamar::all();
        // return view('admin.kamar.create', compact('tipes'));

        return view('admin.kamar.create');
    }

    // Memproses penyimpanan data kamar baru ke database
    public function store(Request $request)
    {
        // Validasi data yang diinput admin
        $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamars', // pastikan nomor kamar belum dipakai
            'harga_per_malam' => 'required|numeric|min:0',
            'status' => 'required|string',
            // 'id_tipe' => 'required' // Buka jika pakai tabel TipeKamar
        ], [
            'nomor_kamar.unique' => 'Nomor kamar ini sudah terdaftar di sistem.',
        ]);

        // Simpan ke database
        Kamar::create([
            'nomor_kamar' => $request->nomor_kamar,
            'harga_per_malam' => $request->harga_per_malam,
            'status' => $request->status,
            // 'id_tipe' => $request->id_tipe, // Buka jika pakai tabel TipeKamar
        ]);

        // Kembalikan ke halaman daftar kamar dengan pesan sukses
        return redirect('/admin/kamar')->with('success', 'Kamar nomor ' . $request->nomor_kamar . ' berhasil ditambahkan!');
    }
}