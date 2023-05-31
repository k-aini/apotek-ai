<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inputlogistik extends Model
{
    use HasFactory;
    protected $table = 'baranglogistik';
    protected $primaryKey = 'brgId';
    protected $fillable = [
        'brgKode',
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
}
