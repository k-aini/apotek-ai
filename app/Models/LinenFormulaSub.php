<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenFormulaSub extends Model
{
    use HasFactory;
    protected $table = 'linenFormulaSub';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_sub'
      ,'linenFormula_kode'
      ,'formula_nama_sub'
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
        return $this->hasOne('App\Models\LinenFormula', 'id', 'linenFormula_kode');
    }
}
