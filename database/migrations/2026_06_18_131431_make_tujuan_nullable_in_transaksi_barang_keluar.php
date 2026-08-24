<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_barang_keluar', function (Blueprint $table) {
            $table->string('tujuan')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_barang_keluar', function (Blueprint $table) {
            $table->string('tujuan')->nullable(false)->change();
        });
    }
};