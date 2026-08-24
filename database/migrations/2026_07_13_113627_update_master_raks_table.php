<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_raks', function (Blueprint $table) {
            // Mengubah nama kolom lama agar sesuai konsep baru (Opsional, hapus jika buat tabel dari 0)
            $table->renameColumn('kode_lokasi', 'kode_rak');
            $table->renameColumn('tipe_lokasi', 'area_gudang');
            $table->renameColumn('kapasitas_maksimal', 'maks_berat');
            $table->renameColumn('kapasitas_terpakai', 'berat_terpakai');
            
            // Menambahkan field baru sesuai permintaan Anda
            $table->string('nama_rak')->after('kode_rak')->nullable();
            $table->integer('maks_cu')->after('maks_berat')->default(0);
            $table->integer('cu_terpakai')->after('berat_terpakai')->default(0);
            $table->enum('status_rak', ['Aktif', 'Nonaktif'])->default('Aktif')->after('cu_terpakai');
            $table->text('keterangan')->nullable()->after('status_rak');
        });
    }

    public function down(): void
    {
        Schema::table('master_raks', function (Blueprint $table) {
            $table->renameColumn('kode_rak', 'kode_lokasi');
            $table->renameColumn('area_gudang', 'tipe_lokasi');
            $table->renameColumn('maks_berat', 'kapasitas_maksimal');
            $table->renameColumn('berat_terpakai', 'kapasitas_terpakai');

            $table->dropColumn(['nama_rak', 'maks_cu', 'cu_terpakai', 'status_rak', 'keterangan']);
        });
    }
};