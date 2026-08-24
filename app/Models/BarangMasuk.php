<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MasterRak;
use App\Models\MasterRakLevel;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuks'; 

    protected $fillable = [
        'nama_barang',
        'nomor_part',
        'batch_no',
        'qty',
        'qty_awal',
        'berat_barang',
        'kategori',
        'satuan',
        'zonasi_rak',
        'level_rak', 
        'status',
        'catatan_penolakan',
        'nama_vendor',
        'panjang',
        'lebar',
        'tinggi',
        'volume',
    ];

    // Fitur Status Tracking yang sudah kamu miliki
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending'           => 'Menunggu Approval SPV',
            'approved'          => 'Menunggu Plotting Rak (Foreman)',
            'diproses_operator' => 'Menunggu Penempatan (Operator)',
            'placed'            => 'Proses Selesai',
            'terkonfirmasi'     => 'Selesai Ditempatkan',
            'selesai'           => 'Selesai',
            'ditolak'           => 'Ditolak SPV',
            default             => ucfirst($this->status),
        };
    }

    protected $casts = [
        'qty' => 'integer',
        'panjang' => 'float',
        'lebar' => 'float',
        'tinggi' => 'float',
        'volume' => 'float',
    ];

    // Removed auto-decrement to prevent negative capacity issues. Capacity calculation is now handled directly in Controller.
}