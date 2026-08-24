<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('master_rak_levels', function (Blueprint $table) {
            $table->id();
            // Ini adalah kolom yang error (tidak terbaca sebelumnya)
            $table->foreignId('master_rak_id')->constrained('master_raks')->onDelete('cascade');
            $table->string('nama_level'); 
            $table->float('maks_berat');
            $table->float('berat_terpakai')->default(0);
            $table->integer('maks_slot'); 
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('master_rak_levels');
    }
};