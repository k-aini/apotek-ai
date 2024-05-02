<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RE_ERM_REQ_LABRAD extends Model
{
    use HasFactory;
    protected $table = 'RE_ERM_REQ_LABRAD';
    public $timestamps = false;
    protected $fillable = [
        'TRANS',
        'ORDER_LABRAD_ID',
        'PASIEN',
        'KD_PASIEN',
        'USER_ID',
        'TANGGAL_PERIKSA',
        'WAKTU_PERIKSA',
        'KODE_ASAL',
        'STATUS',
        'IS_CPPT',
        'IS_LABORAT',
        'KLINIS',
        'KET_KHUSUS',
        'IS_CITO',
        'IS_RI',
        'IS_RJ',
        'TRANS_RJ',
        'KODE_DOKTER',
        'RUANG_ID',
        'CREATED',
        'LASTMODIFIED',
        'TANGGAL_PERMINTAAN',
        'TANGGAL_SELESAI',
        'USER_SELESAI',
        'TRANS_LABRAD',
        'IS_CANCEL',
        'TANGGAL_BATAL',
        'USER_BATAL',
        'TEXT_BATAL',
    ];
    // protected $connection = 'sqlsrv_ri';
    protected $connection = 'sqlsrv';
    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
