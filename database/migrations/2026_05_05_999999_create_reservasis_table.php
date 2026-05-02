<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
Schema::create('reservasis', function (Blueprint $table) {
    $table->id();
    // Pastikan ini merujuk ke 'users' dan 'kamars'
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('kamar_id')->constrained('kamars')->onDelete('cascade'); 
    
    $table->date('tgl_checkin');
    $table->date('tgl_checkout');
    $table->integer('jumlah_kamar_dipesan');
    $table->integer('total_harga');
    $table->enum('status', ['pending', 'dikonfirmasi', 'selesai', 'batal'])->default('pending');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
