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
        'unit_id', 
        'plann', 
        'cek', 
        'action', 
        'do', 
        'masalah', 
        'langkah',
        'upaya', 
        'penanggungjawab', 
        'kepala', 
        'bulan',
        'tahun',
        'indikator_unit_id',
        'indikator_id',
        'jenis_id',
        'total_num',
        'total_denum',
        'capaian',
        'telat', 
        'validasi_pj',
        'validasi_by',
        'validasi_tgl',
        'dok_pendukung',
        'dok_pendukung_by',
        'dok_pendukung_at',
        'sum_da',
        'jum_denum',
        'jus_val',
        'met_val',
        'has_val',
        'has_ana',
        'kesimpulan',
        'ren_tin',
        'val_by',
        'vat_at',
        'val_status',
        'val_pj_by',
        'val_pj_at',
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
    public function indikator()
    {
        return $this->hasOne('App\Models\MutuIndikator', 'id', 'indikator_id');
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'kepala');
    }
    public function unit()
    {
        return $this->hasOne('App\Models\MutuUnit', 'id', 'unit_id');
    }
}
