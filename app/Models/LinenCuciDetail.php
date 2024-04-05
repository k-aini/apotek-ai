<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenCuciDetail extends Model
{
    use HasFactory;
    protected $table = 'linenCuciDetail';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_detail'
      ,'kode_cuci'
      ,'formula_id'
      ,'kode_sub'
      ,'ket'
      ,'jumlah'
      ,'satuan'
      ,'harga'
      ,'harga_total'

      ,'kode_sub_beli'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];


    protected $hidden = []; 


    public function cuci()
    {
        return $this->hasOne('App\Models\LinenCuci', 'id', 'kode_cuci');
    }
    
    public function formula()
    {
        return $this->hasOne('App\Models\LinenFormula', 'id', 'formula_id');
    }

    public function formulaSub()
    {
        return $this->hasOne('App\Models\LinenFormulaSub', 'id', 'kode_sub');
    }

    public function beli()
    {
        return $this->hasOne('App\Models\LinenPembelianBahan', 'id', 'kode_sub_beli');
    }

}
