<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziStock extends Model
{
    use HasFactory;

    protected $table = 'gizi_stock';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id'
      ,'gizibahan_sub_id'
      ,'gizibahan_id'
      ,'nama'
      ,'stock'
      ,'stock_masuk'
      ,'stock_keluar'
      ,'stock_retur'
      ,'stock_blmValidasi'
      ,'stock_rusak'
      ,'satuan_id'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
        
    ];

    protected $hidden = [];

    public function GiziDetail()
    {
        return $this->hasMany('App\Models\GiziBahanInput', 'gizibahan_sub_id', 'gizibahan_sub_id');
    }
    public function jenis()
    {
        return $this->hasOne('App\Models\GiziBahan', 'id', 'gizibahan_id');
    }
    public function satuan()
    {
        return $this->hasOne('App\Models\BarangSatuan', 'id', 'satuan_id');
    }
  
}
