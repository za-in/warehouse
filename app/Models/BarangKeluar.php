<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'transaksi_barang_keluar';

    protected $fillable = [
        'id_barang',
        'id_lokasi',
        'pemohon',
        'jumlah_keluar',
        'tujuan',
        'operator_id',
        'status_proses',
        'waktu_pengajuan',
        'waktu_dikeluarkan',
    ];
    public function barang()
{
    // Kita ganti 'id_barang' menjadi 'id_barang_masuk'
    return $this->belongsTo(BarangMasuk::class, 'id_barang_masuk', 'id');
}
}
