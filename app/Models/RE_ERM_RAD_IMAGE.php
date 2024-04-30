<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RE_ERM_RAD_IMAGE extends Model
{
    use HasFactory;
    protected $table = 'RE_ERM_RAD_IMAGE';
    public $timestamps = false;
    protected $fillable = [
        'KD_TRANSAKSI',
        'ORDER_BY',
        'KD_PERMINTAAN',
        'IMAGE',
        'DETAIL',
        'CREATED_BY',
        'CREATED',
        'UPDATED',
        'UPDATED_BY',
        'MRHNO',
    ];
    // protected $connection = 'sqlsrv_ri';
    protected $connection = 'sqlsrv';
    protected $hidden = [];

    
    // function ruangrapat()
    // {
    //     return $this->hasOne('App\Models\Ruangan', 'id', 'id_ruangan');
    // }
}
