<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ERM_RADIOLOGY extends Model
{
    use HasFactory;
    protected $table = 'ERM_RADIOLOGY';
    protected $primaryKey = 'idRad';
    protected $fillable = [
        'idPerm',
        'idPas',
        'namaPas',
        'tglPerm',
        'kodeAsalPerm',
        'kodeProdukPerm',
        'nmProduk',
        'idBilling',
        'idKodeUnit',
        'noOrder',
        'tglMasuk',
        'kodeProdukBilling',
        'idStudy',
        'idSeries',
        'hasilRad',
        
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    protected $hidden = [];
}
