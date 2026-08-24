<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('master_raks', function (Blueprint $table) {
        $table->id();
        $table->string('kode_lokasi'); // misal: H1, S3.50, Luar Depan
        $table->string('tipe_lokasi'); // indoor atau outdoor
        $table->string('kategori_peruntukan'); // BAHAN_BAKU atau BARANG_JADI
        $table->string('level_rak')->default('0'); // 1, 2, 3 atau Ground
        $table->integer('kapasitas_maksimal'); // Maksimal muat berapa lot/pallet
        $table->integer('kapasitas_terpakai')->default(0); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_raks');
    }
};
