<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    // Matikan fitur pencatatan waktu otomatis
    public $timestamps = false;

    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'nama_layanan',
        'harga',
        'status'
    ];
}