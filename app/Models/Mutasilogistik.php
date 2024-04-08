<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasilogistik extends Model
{
    use HasFactory;
    protected $table = 'vwHistoriLogistik';
    protected $primaryKey = 'id'; 
    protected $fillable = [
        'idMutasi',
        'unitAwal',
        'unitTujuan',
        'brgNama',
        'id',
        'status',
        'statusid',      
        'approval',
        'appAdmin',
        'appKadmin',
        'qty',
        'brgKode',
        'approvalid',
        'approvalKet',
        'unitTujuanId',
        'unitAwalId',
        'kondisi',
        'kondisiId'
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgId', 'brgId');
    }

    public function awal()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unitAwalId');
    }

    public function tujuan()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unitTujuanId');
    }
}
