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
        Schema::table('master_rak_levels', function (Blueprint $table) {
            $table->decimal('panjang_level', 10, 2)->default(0)->nullable();
            $table->decimal('lebar_level', 10, 2)->default(0)->nullable();
            $table->decimal('tinggi_level', 10, 2)->default(0)->nullable();
            $table->decimal('volume_maksimal', 10, 2)->default(0)->nullable();
            $table->decimal('volume_terpakai', 10, 2)->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_rak_levels', function (Blueprint $table) {
            $table->dropColumn(['panjang_level', 'lebar_level', 'tinggi_level', 'volume_maksimal', 'volume_terpakai']);
        });
    }
};
