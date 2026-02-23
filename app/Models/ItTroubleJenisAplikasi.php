<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItTroubleJenisAplikasi extends Model
{
    use HasFactory;
    protected $table = 'itTroubleJenisAplikasi';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
      ,'aktif'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    // public function aplikasi()
    // {
    //     return $this->hasOne('App\Models\BarangJenis', 'id', 'barang_jenis_id');
    // }
    
   
}
