<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziBahanInput extends Model
{
    use HasFactory;

    protected $table = 'GiziBahanInput'; 
    protected $primaryKey = 'id';
    protected $fillable = [
        
        'id'
        ,'no_trans'
        ,'gizibahan_sub_id'
        ,'gizibahan_id'
        ,'nama'
        ,'qty'
        ,'qty_sisa'
        ,'satuan'
        ,'harga'
        ,'total_harga'
        ,'tgl_beli'
        ,'pembayaran'
        ,'keterangan'
        ,'validasi'
        ,'supplier_id'
        ,'created_at'
        ,'updated_at'
        ,'created_by'
        ,'updated_by'
        
    ];

    protected $hidden = [];

    public function stok()
    {
        return $this->hasOne('App\Models\GiziStock', 'gizibahan_sub_id', 'gizibahan_sub_id');
    }
    public function jenis()
    {
        return $this->hasOne('App\Models\GiziBahan', 'id', 'gizibahan_id');
    }
    public function satuan()
    {
        return $this->hasOne('App\Models\BarangSatuan', 'satuan', 'satuan');
    }
    public function supplier()
    {
        return $this->hasOne('App\Models\BarangSupplier', 'id', 'supplier_id');
    }
  
    

}
