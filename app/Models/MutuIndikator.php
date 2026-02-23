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
        'unit',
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
      'ukuran',
      'standar', 
      'nama_pj', 
      'stat', 
      'dasar',
      'pengukuran',
      'formula',
      'periode_pdca',
      'metode_pengumpulan',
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
    public function mutuunit()
    {
        return $this->hasOne('App\Models\MutuIndikatorUnit', 'indikator_id', 'id');
    }
    public function tipe()
    {
        return $this->hasOne('App\Models\MutuTipe', 'id', 'tipe_id');
    }
}
