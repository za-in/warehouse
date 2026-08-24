<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_barang_keluar', function (Blueprint $table) {
            // Lepas foreign key yang mengarah ke master_barang & master_lokasi_rak
            $table->dropForeign(['id_barang']);
            $table->dropForeign(['id_lokasi']);
        });

        Schema::table('transaksi_barang_keluar', function (Blueprint $table) {
            // id_lokasi jadi opsional (tidak wajib diisi lagi)
            $table->string('id_lokasi')->nullable()->change();

            // Tambah kolom pemohon
            if (!Schema::hasColumn('transaksi_barang_keluar', 'pemohon')) {
                $table->string('pemohon')->nullable();
            }

            // Ganti status_proses dari ENUM ketat jadi string bebas
            $table->string('status_proses')->default('pending')->change();
        });
    }

    public function down(): void
    {
        //
    }
};