<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziStockView extends Model
{
    use HasFactory;

    protected $table = 'VwGiziStock';
    protected $primaryKey = 'gizibahan_sub_id';
    protected $fillable = [
      'gizibahan_sub_id'
      ,'nama'
      ,'stock_masuk'
      ,'stock'
      ,'jenis'
      ,'stock_keluar'
      ,'stock_retur'
      ,'stock_blmValidasi'
      ,'satuan'     
    ];

    protected $hidden = [];

  
}
