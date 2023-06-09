<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historymutasilogistik extends Model
{
    use HasFactory;
    protected $table = 'historymutasilogistik';
    protected $primaryKey = 'hbId';
    protected $fillable = [
        'hbBrgId',
        'hbNoMutasi',
        'hbBrgKode',
        'hbBrgKodeMutasi',
        'hbBrgNama',

        'hbTanggalMutasi',
        'hbQr',

        'hbAsalUnit',
        'hbAsalUnitNama',
        'hbUnit',
        'hbUnitNama',
        'hbStatusMutasi',
        'hbApproval',

        'created_by',
        'updated_by',
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgId', 'hbBrgId');
    }
}
