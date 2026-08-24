<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterRak extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_rak', 
        'nama_rak', 
        'area_gudang', 
        'kategori_peruntukan', 
        'level_rak', 
        'maks_berat', 
        'berat_terpakai', 
        'maks_cu', 
        'cu_terpakai', 
        'status_rak', 
        'keterangan'
    ];

    public function levels() 
    {
        return $this->hasMany(MasterRakLevel::class, 'master_rak_id');
    }
}