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
        Schema::create('transaksi_barang_keluar', function (Blueprint $table) {

            $table->id();

            // Barang yang keluar
            $table->foreignId('id_barang')
                ->constrained('master_barang')
                ->onDelete('cascade');

            // Lokasi asal barang diambil
            $table->string('id_lokasi');

            // Jumlah barang keluar
            $table->integer('jumlah_keluar');

            // Tujuan pengeluaran
            $table->string('tujuan');

            // User yang memproses
            $table->unsignedBigInteger('operator_id')->nullable();

            // Status proses
            $table->enum('status_proses', [
                'Pending',
                'Diproses Operator',
                'Selesai'
            ])->default('Pending');

            // Waktu proses
            $table->timestamp('waktu_pengajuan')
                ->useCurrent();

            $table->timestamp('waktu_dikeluarkan')
                ->nullable();

            $table->timestamps();

            // Relasi lokasi rak
            $table->foreign('id_lokasi')
                ->references('id_lokasi')
                ->on('master_lokasi_rak')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Relasi operator
            $table->foreign('operator_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_barang_keluar');
    }
};