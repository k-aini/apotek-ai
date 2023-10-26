<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziBahanMusnah extends Model
{
    use HasFactory;

    protected $table = 'GiziBahanMusnah'; 
    protected $primaryKey = 'id';
    protected $fillable = [
        
        'id'
        ,'no_berita'
        ,'no_trans'
        ,'no_trans_in'
        ,'gizibahan_sub_id'
        ,'gizibahan_id'
        ,'nama'
        ,'qty'
        ,'satuan' 
        ,'harga'
        ,'total_harga'
        ,'tgl_musnah'
        ,'pembayaran'
        ,'keterangan'
        ,'tgl_cetak'
        ,'cetak_by'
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
    public function berita()
    {
        return $this->hasOne('App\Models\GiziBeritaMusnah', 'id', 'no_trans');
    }
  
    

}
