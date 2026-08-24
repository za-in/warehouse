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
        // KUNCI PERBAIKAN: Parameter wajib ditulis (Blueprint $table) menggunakan huruf besar di awal
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('nomor_part');
            $table->integer('qty');
            $table->string('zonasi_rak')->nullable(); // Diisi oleh Foreman nanti
            
            // Status alur: 'pending' (menunggu SPV), 'approved' (disetujui SPV), 'placed' (selesai ditaruh Operator)
            $table->enum('status', ['pending', 'approved', 'placed'])->default('pending');
            
            $table->string('nama_vendor')->nullable();
            $table->timestamps();
            // Di file migration Anda
            $table->string('kategori')->nullable(); // 'bahan_baku' atau 'barang_jadi'
            $table->string('satuan')->nullable();   // 'pcs', 'kg', dll
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};