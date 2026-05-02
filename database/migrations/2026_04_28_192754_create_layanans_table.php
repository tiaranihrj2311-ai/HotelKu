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
    Schema::create('layanans', function (Blueprint $table) {
        $table->id('id_layanan');
        $table->string('nama_layanan');
        $table->integer('harga');
        $table->string('status');
        $table->timestamps(); // <-- INI YANG MEMBUAT KOLOM created_at & updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
