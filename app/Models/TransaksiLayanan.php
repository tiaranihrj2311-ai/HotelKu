<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiLayanan extends Model
{
    protected $table = 'transaksi_layanan';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'id_reservasi', 'id_layanan', 'qty', 'harga_satuan', 'subtotal', 'tgl_pakai', 'keterangan'
    ];

    // Relasi untuk mengambil nama layanan (Nasi Goreng, dll)
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }
}