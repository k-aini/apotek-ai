<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rptlogistik_mutasi extends Model
{
    use HasFactory;
    protected $table = 'vwHistoriLogistik';
    protected $primaryKey = 'brgId';
    protected $fillable = [
        'unitAwal'
        ,'unitTujuan'
        ,'brgNama'
        ,'id'
        ,'status'
        ,'approval'
        ,'appKadmin'
        ,'qty'
        ,'brgStok'
        ,'brgKode'
        ,'statusid'
        ,'brgHarga'
        ,'tgl_mutasi'
        ,'idMutasi'
        ,'approvalid'
        ,'ApprovalKet'
        ,'unitTujuanId'
        ,'unitAwalId'
        ,'kondisi'
        ,'kondisiId'
        ,'nama_suplier'
        ,'brgId'
    ];

    protected $hidden = [];

    
}
