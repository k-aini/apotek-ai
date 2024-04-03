<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenPembelianBahan extends Model
{
    use HasFactory;
    protected $table = 'linenPembelianBahan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'no_trans'
      ,'bahan_sub_id'
      ,'bahan_id'
      ,'nama'
      ,'qty'
      ,'qty_sisa'
      ,'satuan'
      ,'harga'
      ,'total_harga'
      ,'tgl_beli'
      ,'supplier_id'
      ,'keterangan'
      ,'validasi'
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

    public function stock()
    {
        return $this->hasOne('App\Models\LinenStockBahan', 'bahan_sub_id', 'bahan_sub_id');
    }
}
