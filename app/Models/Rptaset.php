<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rptaset extends Model
{
    use HasFactory;
    protected $table = 'vwBarangaset';
    protected $primaryKey = 'brgId';
    protected $fillable = [
        'brgKode',
        'brgNama',
        'brgSN',
        'brgTipe',
        'brgMerk',
        'brgHarga',
        'brgTanggalTerima',
        'brgQr',
        'brgKat',
        'brgGol',
        'brgJenis',
        'brgUnit',
        'brgMasaSusut',
        'brgGaransi',
        'brgSupp',
        'brgValidasi',
        'brgSudahMutasi', 
        'image',
        'brgJenis',
        'kat_id',
        'namajenis',
        'namakategori',
    ];

    protected $hidden = [];

   
}
