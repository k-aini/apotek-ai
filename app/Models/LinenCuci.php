<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenCuci extends Model
{
    use HasFactory;
    protected $table = 'linenCuci';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_cuci'
      ,'jumlah'
      ,'satuan'
      ,'mesin_id'
      ,'formula_id'
      ,'tgl_cuci'
      ,'pic'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function mesin()
    {
        return $this->hasOne('App\Models\LinenMesin', 'id', 'mesin_id');
    }
    
    public function formula()
    {
        return $this->hasOne('App\Models\LinenFormula', 'id', 'formula_id');
    }
}
