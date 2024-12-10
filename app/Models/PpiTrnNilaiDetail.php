<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiTrnNilaiDetail extends Model
{
    use HasFactory;
    protected $table = 'ppiTrnNilaiDetail';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_id'
      ,'tanggal'
      ,'unit_id'
      ,'jenis_id'
      ,'jenis_sub_id'
      ,'tindakan_id'
      ,'nilai'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = []; 

    public function nilai()
    {
        return $this->hasOne('App\Models\PpiTrnNilai', 'kode', 'kode_id');
    }
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
    public function jenis()
    {
        return $this->hasOne('App\Models\PpiJenis', 'id', 'jenis_id');
    }
    public function jenisSub()
    {
        return $this->hasOne('App\Models\PpiJenisSub', 'id', 'jenis_sub_id');
    }
   
}
