<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RAD_HASIL extends Model
{
    use HasFactory;
    protected $table = 'RAD_HASIL';
    public $timestamps = false;
    protected $fillable = [
        'MRHNO_TRANSAKSI',
        'MRHNOMER',
        'MRHKD_PASIEN',
        'MRHKD_UNIT',
        'MRHTGL_MASUK',
        'MRHKD_PRODUK',
        'MRHHASIL',
        'MRHKLINIS',
    ];
    protected $connection = 'sqlsrv_bill';
    // protected $connection = 'sqlsrv';
    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
