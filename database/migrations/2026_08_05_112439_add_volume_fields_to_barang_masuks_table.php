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
            $table->decimal('panjang', 10, 2)->default(0)->nullable();
            $table->decimal('lebar', 10, 2)->default(0)->nullable();
            $table->decimal('tinggi', 10, 2)->default(0)->nullable();
            $table->decimal('volume', 10, 2)->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->dropColumn(['panjang', 'lebar', 'tinggi', 'volume']);
        });
    }
};
