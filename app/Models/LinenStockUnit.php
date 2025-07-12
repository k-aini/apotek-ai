<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class linenStockUnit extends Model
{
    use HasFactory;
    protected $table = 'linenStockUnit';
    protected $primaryKey = 'id';
    protected $fillable = [
        'no_trans'
      ,'jenis_id'
      ,'jenis_sub_id'
      ,'unit_id'
      ,'ukuran'
      ,'qty'
      ,'status'
      ,'pinjam'
      ,'ket'
      ,'unit_pinjam'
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

    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }

    public function unitPinjam()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_pinjam');
    }
    

}
