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
            if (!Schema::hasColumn('barang_masuks', 'kategori')) {
                $table->string('kategori')->nullable();
            }
            if (!Schema::hasColumn('barang_masuks', 'satuan')) {
                $table->string('satuan')->nullable();
            }
            if (!Schema::hasColumn('barang_masuks', 'zonasi_rak')) {
                $table->string('zonasi_rak')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            //
        });
    }
};