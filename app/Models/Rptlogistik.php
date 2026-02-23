<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rptlogistik extends Model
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
        'nama_suplier', 
        'image',
    ];

    protected $hidden = [];

    public function jenis()
    {
        return $this->hasOne('App\Models\JenisAset', 'id', 'brgJenis');
    }
    
    public function golongan()
    {
        return $this->hasOne('App\Models\GolonganAset', 'id', 'brgGol');
    }
    
    public function kategori()
    {
        return $this->hasOne('App\Models\KategoriAset', 'id', 'brgKat');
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
