<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RE_ERM_REQ_LABRAD_DETAIL extends Model
{
    use HasFactory;
    protected $table = 'RE_ERM_REQ_LABRAD_DETAIL';
    public $timestamps = false;
    protected $fillable = [
        'TRANS',
        'USER_ID',
        'ORDER_ID',
        'REQ_LABRAD_ID',
        'KODE_PRODUK',
        'PRODUK',
        'STATUS',
        'IS_CPPT',
        'IS_LABORAT',
        'CREATED',
        'IS_CANCEL',
        'PROCESS_BY',
        'PROCESS_ON',
        'IS_RJ',
        'TRANS_RJ',
        'CANCEL_TEXT',
        'IS_ADD_BY_LABRAD',
    ];
    protected $connection = 'sqlsrv_ri';
    // protected $connection = 'sqlsrv';
    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
