<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RE_ERM_REQ_GIZI_STATUS extends Model
{
    use HasFactory;
    protected $table = 'RE_ERM_REQ_GIZI_STATUS';
    public $timestamps = false;
    protected $fillable = [
        'TRANS'
      ,'KODE_ASAL'
      ,'ORDER_ID'
      ,'STATUS'
      ,'DETAIL'
      ,'CREATED'
      ,'CREATED_BY'
      ,'IS_RJ'
      ,'TRANS_RJ'
    ];
    protected $connection = 'sqlsrv_ri';
    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
