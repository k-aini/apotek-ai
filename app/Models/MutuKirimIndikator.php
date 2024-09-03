<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutuKirimIndikator extends Model
{
    use HasFactory;
    protected $table = 'mutuKirimIndikator';
    protected $primaryKey = 'id';
    protected $fillable = [  
        'tanggal', 
        'plann', 
        'cek', 
        'action', 
        'do', 
        'masalah', 
        'upaya', 
        'penanggungjawab', 
        'kepala', 
        'telat', 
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
