<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MasterRakLevel extends Model
{
    protected $guarded = [];

    protected $casts = [
        'panjang_level' => 'float',
        'lebar_level' => 'float',
        'tinggi_level' => 'float',
        'volume_maksimal' => 'float',
        'volume_terpakai' => 'float',
        'maks_berat' => 'float',
        'berat_terpakai' => 'float',
    ];

    public function rak()
    {
        return $this->belongsTo(MasterRak::class, 'master_rak_id');
    }
}