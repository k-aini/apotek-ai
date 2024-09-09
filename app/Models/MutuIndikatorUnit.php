<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutuIndikatorUnit extends Model
{
    use HasFactory;
    protected $table = 'mutuIndikatorUnit';
    protected $primaryKey = 'id';
    protected $fillable = [ 
        'urut',
        'unit_id', 
        'indikator_id', 
        'nama_pj', 
        'created_at', 
        'created_by', 
        'updated_at', 
        'updated_by' 
    ];

    protected $hidden = [];

    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
    public function indikator()
    {
        return $this->hasOne('App\Models\MutuIndikator', 'id', 'indikator_id');
    }
    public function laporan()
    {
        return $this->hasOne('App\Models\MutuKirimIndikator', 'indikator_unit_id', 'id');
    }
}
