<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenBahanSub extends Model
{
    use HasFactory;
    protected $table = 'linenBahanSub';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_sub'
      ,'linenBahan_kode'
      ,'bahan_nama_sub'
      ,'takaran'
      ,'satuan'
      ,'keterangan'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function jenis()
    {
        return $this->hasOne('App\Models\LinenBahan', 'id', 'linenBahan_kode');
    }
}
