<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// BARIS PENYELAMAT: Memberitahu Laravel letak model BarangMasuk yang sebenarnya
use App\Models\BarangMasuk;

class BarangMasukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BarangMasuk::create([
            'nama_barang' => 'GLRD Gehause 125-315',
            'nomor_part' => '125-315-GLRD',
            'qty' => 10,
            'status' => 'pending',
            'nama_vendor' => 'PT. Pumpindo Jaya'
        ]);

        BarangMasuk::create([
            'nama_barang' => 'Impeller 65-200',
            'nomor_part' => '65-200-IMP',
            'qty' => 5,
            'status' => 'pending',
            'nama_vendor' => 'PT. Castindo Foundry'
        ]);
    }
}