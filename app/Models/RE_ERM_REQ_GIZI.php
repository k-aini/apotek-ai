<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RE_ERM_REQ_GIZI extends Model
{
    use HasFactory;
    protected $table = 'RE_ERM_REQ_GIZI';
    public $timestamps = false;
    protected $fillable = [
        'TRANS'
        ,'USER_ID'
        ,'ORDER_ID'
        ,'PASIEN'
        ,'KD_PASIEN'
        ,'TANGGAL_PERMINTAAN'
        ,'RUANG_ID'
        ,'IS_RI'
        ,'BENTUK_DIET'
        ,'JENIS_DIET'
        ,'WAKTU_MAKAN'
        ,'DETAIL'
        ,'KODE_ASAL'
        ,'STATUS'
        ,'IS_CPPT'
        ,'IS_RJ'
        ,'TRANS_RJ'
        ,'KODE_DOKTER'
        ,'CREATED'
        ,'LASTMODIFIED'
    ];
    protected $connection = 'sqlsrv_ri';
    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
