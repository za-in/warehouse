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
        // kolom lain yang mungkin juga ditambahkan di migration ini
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
