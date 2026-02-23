<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenBeritaMusnah extends Model
{
    use HasFactory;

    protected $table = 'linenBeritaMusnah'; 
    protected $primaryKey = 'id';
    protected $fillable = [
        'no_berita',
        'unit_id', 
        'status',
        'koor_linen', 
        'manager', 
        'pj_unit', 
        'tgl_berita', 
        'tgl_cetak', 
        'validasi', 
        'validasi_by', 
        'tgl_validasi', 
        'created_at', 
        'validasiLinen_by',
        'validasiLinen_at',
        'validasiSpi_by',
        'validasiSpi_at',
        'validasiKeu_by', 
        'validasiKeu_at',
        'updated_at', 
        'created_by', 
        'updated_by', 
        'keterangan'
    ];

    protected $hidden = [];

    public function musnahDetail()
    {
        return $this->hasOne('App\Models\GiziBahanMusnah', 'no_berita', 'no_berita');
    }
 
  
    

}
