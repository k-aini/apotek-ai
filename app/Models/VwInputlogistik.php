<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VwInputlogistik extends Model
{
    use HasFactory;

    protected $table = 'vwBaranglogistik';
    protected $primaryKey = 'brgId';
    protected $fillable = [
        'brgId',
        'brgJenis',
        'brgUnit',
        'qty',
        'brgKode',
        'brgNama',
        'brgSN',
        'brgTipe',
        'brgStok',
        'brgSatuan',
        'brgMerk',
        'brgValidasi',
        'brgTanggalTerima',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'id',
        'image',
        'nama',
        'qty_sisa',
        'id_masuk',
        'rak_id',
        'rak_nama',
        
    ];

    protected $hidden = [];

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

    public function logistik_masuk()
    {
        return $this->hasOne('App\Models\logistik_masuk', 'brgkode', 'brgkode');
    }

}
