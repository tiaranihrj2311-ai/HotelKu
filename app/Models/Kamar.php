<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_kamar',
        'harga_per_malam',
        'status',
    ];
    
    // Fungsi tipe() sudah dihapus sepenuhnya dari sini agar tidak memicu error
}