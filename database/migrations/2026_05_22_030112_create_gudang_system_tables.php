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
        /*
        |--------------------------------------------------------------------------
        | 1. MASTER BARANG
        |--------------------------------------------------------------------------
        */
        Schema::create('master_barang', function (Blueprint $table) {
            $table->id();

            $table->string('part_number')->nullable();
            $table->string('internal_number')->nullable();

            $table->string('description');

            $table->enum('jenis_barang', [
                'Bahan Baku',
                'Barang Jadi'
            ]);

            $table->string('kategori_bahan_baku')->nullable();

            $table->integer('stok_total')->default(0);

            $table->string('satuan')->default('PCS');

            $table->string('remarks')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 2. MASTER LOKASI RAK
        |--------------------------------------------------------------------------
        */
        Schema::create('master_lokasi_rak', function (Blueprint $table) {

            $table->string('id_lokasi')->primary();

            $table->string('nama_zona');

            $table->enum('tipe_lokasi', [
                'Rak Barang Jadi',
                'Area Bahan Baku'
            ]);

            $table->integer('kapasitas_maksimal')->default(12);

            $table->integer('kapasitas_terisi')->default(0);

            $table->enum('status_rak', [
                'Tersedia',
                'Penuh'
            ])->default('Tersedia');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 3. TRANSAKSI BARANG MASUK
        |--------------------------------------------------------------------------
        */
        Schema::create('transaksi_barang_masuk', function (Blueprint $table) {

            $table->id();

            $table->enum('asal_barang', [
                'Supplier',
                'QC'
            ]);

            $table->foreignId('id_barang')
                ->constrained('master_barang')
                ->onDelete('cascade');

            $table->integer('jumlah_masuk');

            $table->string('id_lokasi_penempatan')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Tracking User yang Memproses
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('spv_id')->nullable();
            $table->unsignedBigInteger('foreman_id')->nullable();
            $table->unsignedBigInteger('operator_id')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Workflow Status
            |--------------------------------------------------------------------------
            */

            $table->enum('status_proses', [

                'Pending SPV',

                'Disetujui SPV',

                'Diproses Foreman',

                'Diproses Operator',

                'Selesai'

            ])->default('Pending SPV');

            /*
            |--------------------------------------------------------------------------
            | Audit Trail Waktu
            |--------------------------------------------------------------------------
            */

            $table->timestamp('waktu_masuk_pengajuan')
                ->useCurrent();

            $table->timestamp('waktu_approve_spv')
                ->nullable();

            $table->timestamp('waktu_diatur_foreman')
                ->nullable();

            $table->timestamp('waktu_ditaruh_operator')
                ->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Foreign Key Lokasi
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_lokasi_penempatan')
                ->references('id_lokasi')
                ->on('master_lokasi_rak')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Foreign Key Users
            |--------------------------------------------------------------------------
            */

            $table->foreign('spv_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('foreman_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('operator_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_barang_masuk');
        Schema::dropIfExists('master_lokasi_rak');
        Schema::dropIfExists('master_barang');
    }
};