<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RptGizi extends Model
{
    use HasFactory;
    protected $table = 'vwBaranglogistik';
    protected $primaryKey = 'brgId';
    protected $fillable = [
        'brgKat',
        'brgNama',
        'brgSN',
        'brgTipe',
        'brgMerk',
        'brgHarga',
        'brgTanggalTerima',
        'brgQr',
        'brgKat',
        'brgGol',
        'brgJenis',
        'brgUnit',
        'brgMasaSusut',
        'brgGaransi',
        'brgSupp',
        'brgValidasi',
        'brgSudahMutasi', 
        'image',
    ];

    protected $hidden = [];

    public function jenis()
    {
        return $this->hasOne('App\Models\JenisAset', 'id', 'brgJenis');
    }
    
    
}
