<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenStockBahan extends Model
{
    use HasFactory;
    protected $table = 'linenStockBahan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'bahan_sub_id'
      ,'bahan_id'
      ,'nama'
      ,'stock'
      ,'stock_masuk'
      ,'stock_rusak'
      ,'stock_blmValidasi'
      ,'satuan'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function bahanSub()
    {
        return $this->hasOne('App\Models\LinenBahanSub', 'id', 'bahan_sub_id');
    }
    
    public function bahan()
    {
        return $this->hasOne('App\Models\LinenBahan', 'id', 'bahan_id');
    }
}
