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
        Schema::table('barang_masuks', function (Blueprint $table) {
            // Menambahkan kolom berat_barang setelah kolom qty
            // Menggunakan decimal agar bisa input koma (misal: 2.5 kg). 8 total digit, 2 angka di belakang koma.
            $table->decimal('berat_barang', 8, 2)->default(0)->after('qty'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            // Menghapus kolom jika di-rollback
            $table->dropColumn('berat_barang');
        });
    }
};