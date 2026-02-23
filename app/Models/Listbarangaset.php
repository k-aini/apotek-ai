<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listbarangaset extends Model
{
    use HasFactory;
    protected $table = 'listbarangaset';
    protected $primaryKey = 'lbId';
    protected $fillable = [
        'lbBrgKode',
        'lbBrgKodeMutasi',
        'lbBrgNama',

        'lbUnit',
        'lbUnitNama',
        'lbQr',
        'lbRuangan',
        'lbRuanganNama',
        'lbRuanganTemp',
        'lbRuanganTempNama', 

        'lbApproval',
        'lbApprovalKet',
        'lbApprovalTanggal',

        'lbStatusPinjam',
        'lbPinjamUnit',
        'lbPinjamUnitNama',

        'created_by',
        'updated_by',
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputaset', 'brgKode', 'lbBrgKode');
    }
}
