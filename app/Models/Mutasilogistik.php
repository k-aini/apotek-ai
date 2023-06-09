<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasilogistik extends Model
{
    use HasFactory;
    protected $table = 'mutasibaranglogistik';
    protected $primaryKey = 'mbId';
    protected $fillable = [
        'mbBrgId',
        'mbNoMutasi',
        'mbBrgKode',
        'mbBrgKodeMutasi',
        'mbBrgNama',

        'mbTanggalMutasi',
        'mbQr',

        'mbAsalUnit',
        'mbAsalUnitNama',
        'mbUnit',
        'mbUnitNama',
        'mbStatusMutasi',
        'mbApproval',
        'mbApprovalKet',
        'mbApprovalTangagl',

        'created_by',
        'updated_by',
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgId', 'mbBrgId');
    }
}
