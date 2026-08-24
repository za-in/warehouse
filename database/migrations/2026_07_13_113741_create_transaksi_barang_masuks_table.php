<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_barang_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('no_dokumen')->unique();
            $table->date('tanggal');
            $table->string('supplier');
            
            // Relasi ke tabel barang_masuks (sebagai master barang)
            $table->unsignedBigInteger('id_barang');
            $table->integer('qty');
            
            // Relasi ke Master Rak
            $table->unsignedBigInteger('id_rak');
            
            // Hasil Kalkulasi Otomatis Sistem
            $table->decimal('total_berat', 10, 2);
            $table->integer('total_cu');
            
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'tersimpan', 'ditolak'])->default('tersimpan');
            
            $table->timestamps();

            // Foreign Keys yang sudah diperbaiki
            $table->foreign('id_barang')->references('id')->on('barang_masuks')->onDelete('cascade');
            $table->foreign('id_rak')->references('id')->on('master_raks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_barang_masuks');
    }
};