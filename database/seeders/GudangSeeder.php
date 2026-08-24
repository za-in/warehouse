<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Memanggil library Hash Laravel
use Illuminate\Support\Facades\DB;   // Memanggil library DB Query Builder

class GudangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Membuat Akun Pengguna untuk Uji Coba Login SOP (Menggunakan Hash::make)
        \App\Models\User::create([
            'name' => 'Pak Supervisor',
            'email' => 'spv@metinca.com',
            'password' => Hash::make('password123'),
            'role' => 'supervisor',
        ]);

        \App\Models\User::create([
            'name' => 'Mas Foreman',
            'email' => 'foreman@metinca.com',
            'password' => Hash::make('password123'),
            'role' => 'foreman',
        ]);

        \App\Models\User::create([
            'name' => 'Bang Operator',
            'email' => 'operator@metinca.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        // 2. Membuat Data Master Rak Berdasarkan Kertas Laporan PT Metinca
        DB::table('master_lokasi_rak')->insert([
            [
                'id_lokasi' => 'V.14.B',
                'tipe_lokasi' => 'Rak Barang Jadi',
                'kapasitas_maksimal' => 12,
                'kapasitas_terisi' => 0,
                'status_rak' => 'Tersedia',
            ],
            [
                'id_lokasi' => 'V.16.D',
                'tipe_lokasi' => 'Rak Barang Jadi',
                'kapasitas_maksimal' => 12,
                'kapasitas_terisi' => 0,
                'status_rak' => 'Tersedia',
            ],
            [
                'id_lokasi' => 'AREA-DEPAN-01',
                'tipe_lokasi' => 'Area Bahan Baku',
                'kapasitas_maksimal' => 100,
                'kapasitas_terisi' => 0,
                'status_rak' => 'Tersedia',
            ],
        ]);
    }
}