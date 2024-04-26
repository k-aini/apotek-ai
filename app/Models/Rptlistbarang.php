<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rptlistbarang extends Model
{
    use HasFactory;
    protected $table = 'vwTrackData';
    protected $primaryKey = 'lbId';
    protected $fillable = [
        'lbBrgKode',
        'lbBrgKodeMutasi',
        'lbBrgNama',
        'lbBrgUnitNama',
        'lbBrgRuanganNama',
        'lbStatusPinjam',
        'lbPinjamUnit',
        'lbPinjamUnitNama',
        'lbQr',
        'lbTempApprove',
        'lbApproval',
        'lbApprovalKet',
        'lbApprovalTanggal',
        'brgId',
        'brgJenis',
        'brgTanggalTerima',
        'brgSN',
        'brgTipe',
        'brgMerk',
        'brgHarga', 
        'mbTanggalMutasi', 
        'mbBrgId', 
        'brgKet', 
        'id',
        'nama',
    ];

    protected $hidden = [];
}
