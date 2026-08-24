<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nama tabel diubah menjadi 'barang_masuks' sesuai database Anda
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->decimal('berat_per_pcs', 10, 2)->default(0)->after('nama_barang')
                  ->comment('Berat dalam Kg per 1 PCS');
            $table->integer('cu_per_pcs')->default(0)->after('berat_per_pcs')
                  ->comment('Indeks Capacity Unit per 1 PCS');
        });
    }

    public function down(): void
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->dropColumn(['berat_per_pcs', 'cu_per_pcs']);
        });
    }
};