<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    use HasFactory;
    protected $table = 'REFERRAL';
    protected $primaryKey = 'ID'; 
    public $incrementing = false; 
    protected $keyType = 'string';
    protected $fillable = [
        'ID'
      ,'NAMA_DOKTER' 
      ,'TIPE'
      ,'KLINIK'
      ,'TELP'
      ,'ALAMAT'
      ,'ALAMAT2'
      ,'ALAMAT3'
      ,'BANK'
      ,'NOREK'
      ,'PIC'
      ,'CREATED_AT'
      ,'CREATED_BY'
      ,'UPDATED_AT'
      ,'UPDATED_BY'
    ];
    protected $connection = 'sqlsrv_bill';
    protected $hidden = [];
}
