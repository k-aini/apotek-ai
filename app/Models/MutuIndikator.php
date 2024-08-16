<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutuIndikator extends Model
{
    use HasFactory;
    protected $table = 'mutuIndikator';
    protected $primaryKey = 'id';
    protected $fillable = [ 
      'unit_id', 
      'jenis_id', 
      'urut', 
      'nama', 
      'dimensi', 
      'tujuan', 
      'definisi',  
      'inklusi', 
      'eksklusi', 
      'frekuensi', 
      'tipe_id', 
      'periode_analisa', 
      'num', 
      'denum', 
      'sumber_data', 
      'standar', 
      'nama_pj', 
      'stat', 
      'created_at', 
      'updated_at', 
      'created_by', 
      'updated_by'
        
    ];

    protected $hidden = [];

    public function jenis()
    {
        return $this->hasOne('App\Models\MutuJenis', 'id', 'jenis_id');
    }
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
    public function tipe()
    {
        return $this->hasOne('App\Models\MutuTipe', 'id', 'tipe_id');
    }
}
