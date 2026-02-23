<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenJenisSub extends Model
{
    use HasFactory;
    protected $table = 'linenJenisSub';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_sub'
      ,'linenJenis_kode'
      ,'jenis_nama_sub'
      ,'keterangan'
      ,'ukuran'
      ,'aktif'
      ,'golongan_id'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function jenis()
    {
        return $this->hasOne('App\Models\LinenJenis', 'id', 'linenJenis_kode');
    }
}
