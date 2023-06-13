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
        
        'unitAwal',
        'unitTujuan',
        'brgNama',
        'id',
        'status',
        'statusid',
        'statusid',
        'approval',
        'appAdmin',
        'appKadmin',
        'qty',
        'brgKode',
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgId', 'brgId');
    }
}
