<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class RAD_BACA extends Model
{
    use HasFactory;
    protected $table = 'RAD_BACA';
    public $timestamps = false;
    protected $primaryKey = 'idBaca';
    protected $fillable = [
        'idStuBaca',
        'idStuLongBaca',
        'idSerBaca',
        'stuNmBaca',
        'stuDateBaca',
        'stuInstanBaca',
        'stuBirthDateBaca',
        'patIdBaca',
        'patNmBaca',
        'bilNoTrans',
        'bilTglTrans',
        'bilUnit',
        'bilKdProduk',
        'bilKdProdukN',
        'bilNomor',
        'tempIdBaca',
        'tempBaca',
        'sc_barcode',
         
        'readed_by',
        'created_by',
        'last_updated',
    ];

    protected $hidden = [];
}
