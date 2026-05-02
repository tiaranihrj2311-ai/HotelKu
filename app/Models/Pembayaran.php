<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = [
        'id_reservasi', 'tgl_bayar', 'jumlah', 
        'metode', 'status', 'no_referensi', 'keterangan'
    ];
}