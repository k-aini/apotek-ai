<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logistik_masuk extends Model
{
    use HasFactory;
    protected $table = 'logistik_masuk';
    protected $primaryKey = 'id';
    protected $fillable = [
        'brgKode',
        'brgTanggalTerima',
        'qty',
        'qty_sisa',
        'brgSupp',
        'brgGaransi',
        'brgHarga',
        'total_harga',
        'created_by',
        'updated_by',
        'id_masuk',
        'rak_id'
    ];

    public function jenis()
    {
        return $this->hasOne('App\Models\JenisAset', 'id', 'brgJenis');
    }
    
    public function unit()
    {
        return $this->hasOne('App\Models\Unit', 'id', 'brgUnit');
    }

    public function supplier()
    {
        return $this->hasOne('App\Models\Supplier', 'id', 'brgSupp');
    }

    public function inputlogistik()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgkode', 'brgkode');
    }
    public function rak()
    {
        return $this->hasOne('App\Models\BarangRak', 'id', 'rak_id');
    }
}
