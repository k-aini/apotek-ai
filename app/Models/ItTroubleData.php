<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItTroubleData extends Model
{
    use HasFactory;
    protected $table = 'itTroubleData';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kd_trans'
      , 'aplikasi_id'
      ,'unit_id'
      ,'ket_trouble'
      ,'tindakan'
      ,'estimasi'
      ,'tanggal'
      ,'tindakan_by'
      ,'image'
      ,'jenis_trouble'
      ,'faktor_id'
      ,'status'
      ,'approval'
      ,'approval_by'
      ,'approval_at'
      ,'created_at'
      ,'created_by'
      ,'updated_at'
      ,'updated_by'
    ];
    protected $hidden = [];

    public function aplikasi()
    {
        return $this->hasOne('App\Models\ItTroubleJenisAplikasi', 'id', 'aplikasi_id');
    }
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
    public function faktor()
    {
        return $this->hasOne('App\Models\ItTroubleFaktor', 'id', 'faktor_id');
    }
}
