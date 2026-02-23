<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inputaset extends Model
{
    use HasFactory;
    protected $table = 'barangaset';
    protected $primaryKey = 'brgId';
    protected $fillable = [
        'brgKode',
        'brgNama',
        'brgSN',
        'brgTipe',
        'brgMerk',
        'brgHarga',
        'brgTanggalTerima',
        'brgGambar',
        'brgKat',
        'brgGol',
        'brgJenis',
        'brgUnit',
        'brgMasaSusut',
        'brgGaransi',
        'brgSupp',
        'brgValidasi',
        'brgSudahMutasi', 
        'brgKet',
        'ip',
        'updateip_by',
        'updateip_at',
        'maintenance',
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

    public function scopeSameSerialAndName($query, $SN, $nama)
    {
        return $query->where('brgSN', $SN)
                     ->where('brgNama', $nama);
    }

    public function lokasi()
    {
        return $this->hasOne('App\Models\Listbarangaset', 'lbBrgKode', 'brgKode');
    }
}
