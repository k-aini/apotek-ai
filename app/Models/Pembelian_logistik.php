<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian_logistik extends Model
{
    use HasFactory;
    protected $table = 'pembelian_logistik';
    protected $primaryKey = 'id';
    protected $fillable = [
        'brgKode',
        'brgTanggalTerima',
        'qty',
        'brgSupp',
        'brgGaransi',
        'brgHarga',
        'created_by',
        'updated_by'
        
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
    public function inputlogistik()
    {
        return $this->hasOne('App\Models\inputlogistik', 'brgkode', 'brgkode');
    }
}
