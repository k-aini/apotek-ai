<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historymutasiaset extends Model
{
    use HasFactory;
    protected $table = 'historymutasiaset';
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
        'hbStatusAwal',
        'hbApproval',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputaset', 'brgId', 'hbBrgId');
    }
}
