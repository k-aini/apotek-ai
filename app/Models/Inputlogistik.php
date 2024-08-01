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
        'brgId',
        'brgJenis',
        'brgUnit',
        'brgKode',
        'brgNama',
        'brgSN',
        'brgTipe',
        'brgStok',
        'qty',
        'qtyKeluar',
        'brgSatuan',
        'brgMerk',
        'brgValidasi',
        'created_at',
        'created_by'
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

    public function logistik_masuk()
    {
        return $this->hasOne('App\Models\logistik_masuk', 'brgkode', 'brgkode');
    }

    public function harga()
    {
        return $this->hasMany('App\Models\Logistik_masuk', 'brgkode', 'brgkode');
    }
}
