<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasiaset extends Model
{
    use HasFactory;
    protected $table = 'mutasibarangaset';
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
        'mbStatusAwal',
        'mbApproval',
        'mbApprovalKet',
        'mbApprovalTanggal',

        'mbAlasanMutasi',

        'created_by',
        'updated_by',
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputaset', 'brgKode ', 'mbBrgKode');
    }
}
