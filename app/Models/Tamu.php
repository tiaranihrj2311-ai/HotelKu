<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    use HasFactory;

    protected $table = 'tamu'; 
    protected $primaryKey = 'id_tamu'; 

    // Tambahkan 'no_hp' ke dalam daftar ini
    protected $fillable = [
        'nama', 
        'jenis_identitas',
        'no_identitas', 
        'email', 
        'no_telp',
        'no_hp' // <-- Tambahan baru
    ];
}