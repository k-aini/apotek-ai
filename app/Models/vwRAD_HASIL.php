<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vwRAD_HASIL extends Model
{
    use HasFactory;
    protected $table = 'VW_RAD_HASIL';
    public $timestamps = false;
    protected $fillable = [
        'FTNO_TRANSAKSI',
        'FTKD_PASIEN',
        'FTKD_UNIT',
        'FTTGL_TRANSAKSI',
        'USERRS',
        'UPDATERS',
        'FDTKDPRODUKN',
        'FDTKD_PRODUK',
        'FDTJENISTRANSAKSI',
        'NAMAPASIEN',
        'FMDDOKTER_ID',
        'FMDDOKTERN',
        'KPKD_DOKTERPENGIRIM',
        'KPKD_DOKTERPENGIRIMN',
        'MRHHASIL',
    ];
    protected $connection = 'sqlsrv_bill';
    // protected $connection = 'sqlsrv';
    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
