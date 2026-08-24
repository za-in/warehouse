<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            // Tambahkan kolom level_rak (gunakan tipe string atau integer sesuai kebutuhanmu, di sini saya contohkan integer)
            $table->integer('level_rak')->nullable()->after('zonasi_rak');
        });
    }

    public function down()
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->dropColumn('level_rak');
        });
    }
};