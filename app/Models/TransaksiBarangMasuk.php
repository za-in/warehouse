<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiBarangMasuk extends Model
{
    use HasFactory;

    // Menghubungkan model dengan tabel yang kita buat di migration
    protected $table = 'transaksi_barang_masuks';

    // Mendaftarkan kolom-kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'no_dokumen',
        'tanggal',
        'supplier',
        'id_barang',
        'qty',
        'id_rak',
        'total_berat',
        'total_cu',
        'keterangan',
        'status',
    ];

    // Opsional: Relasi ke Master Barang (BarangMasuk)
    public function barang()
    {
        return $this->belongsTo(BarangMasuk::class, 'id_barang', 'id');
    }

    // Opsional: Relasi ke Master Rak
    public function rak()
    {
        return $this->belongsTo(MasterRak::class, 'id_rak', 'id');
    }
}