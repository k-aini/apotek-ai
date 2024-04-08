<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziBahanOut extends Model
{
    use HasFactory;

    protected $table = 'GiziBahanOut'; 
    protected $primaryKey = 'id';
    protected $fillable = [
        
        'id'
        ,'no_trans'
        ,'no_trans_in'
        ,'gizibahan_sub_id'
        ,'gizibahan_id'
        ,'nama'
        ,'qty'
        ,'satuan'
        ,'harga'
        ,'total_harga'
        ,'tgl_keluar'
        ,'tgl_validasi'
        ,'validasi_by'
        ,'pembayaran'
        ,'tujuan'
        ,'unit_id'
        ,'keterangan'
        ,'diterima'
        ,'tgl_diterima'
        ,'diterima_by'
        ,'validasi'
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
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
  
    

}
