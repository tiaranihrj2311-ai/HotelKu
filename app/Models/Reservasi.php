<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $fillable = [
        'user_id',
        'kamar_id',
        'tgl_checkin',
        'tgl_checkout',
        'jumlah_kamar_dipesan',
        'total_harga',
        'status'
    ];

    // Relasi: Satu reservasi dimiliki oleh satu User (Tamu)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu reservasi terhubung dengan satu tipe Kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}