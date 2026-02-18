<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralTipe extends Model
{
    use HasFactory;
    protected $table = 'REFERRAL_TIPE';
    protected $primaryKey = 'ID'; 
    public $incrementing = false; 
    protected $keyType = 'string';
    protected $fillable = [
        'ID'
      ,'NAMA' 
      ,'BONUS'
      ,'TIPE_BONUS'
      ,'PERCENT_VALUE'
      ,'MAX_NOMINAL'
      ,'CREATED_AT'
      ,'CREATED_BY'
      ,'UPDATED_AT'
      ,'UPDATED_BY'
    ];
    protected $connection = 'sqlsrv_bill';
    protected $hidden = [];
}
