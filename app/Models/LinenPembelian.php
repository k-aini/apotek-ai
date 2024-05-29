<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenPembelian extends Model
{
    use HasFactory;
    protected $table = 'linenPembelian';
    protected $primaryKey = 'id';
    protected $fillable = [
        'no_trans'
      ,'jenis_sub_id'
      ,'jenis_id'
      ,'nama'
      ,'ukuran'
      ,'qty'
      ,'satuan'
      ,'harga'
      ,'total_harga'
      ,'tgl_beli'
      ,'supplier_id'
      ,'keterangan'
      ,'validasi'
      ,'golongan_id'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function jenisSub()
    {
        return $this->hasOne('App\Models\LinenJenisSub', 'id', 'jenis_sub_id');
    }
    
    public function jenis()
    {
        return $this->hasOne('App\Models\LinenJenis', 'id', 'jenis_id');
    }

    public function stock()
    {
        return $this->hasOne('App\Models\LinenStock', 'jenis_sub_id', 'jenis_sub_id');
    }
    public function supplier()
    {
        return $this->hasOne('App\Models\BarangSupplier', 'id', 'supplier_id');
    }
}
