<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiTrnNilai extends Model
{
    use HasFactory;
    protected $table = 'ppiTrnNilai';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode'
      ,'tindakan_id'
      ,'unit_id'
      ,'tindakan_nama'
      ,'jenis_id'
      ,'penanggung_jawab'
      ,'jenis_pegawai_id'
      ,'tanggal'
      ,'waktu'
      ,'nilai'
      ,'rata_rata'
      ,'validasi'
      ,'validasi_nama'
      ,'validasi_tgl'
      ,'keterangan'
      ,'image'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by' 
    ];

    protected $hidden = [];

    public function detail()
    {
        return $this->hasone('App\Models\PpiTrnNilaiDetail', 'tindakan_id', 'tindakan_id')
        ->where('nilai', 0)
        ->whereRaw("CONVERT(DATE,tanggal) =tanggal");
        // ->whereColumn('unit_id', 'unit_id')
        // ->whereColumn('jenis_id', 'jenis_id')
        ;
    }
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
    public function jenis()
    {
        return $this->hasOne('App\Models\PpiJenis', 'id', 'jenis_id');
    }
    public function pegawai()
    {
        return $this->hasOne('App\Models\Pegawai', 'id', 'penanggung_jawab');
    }

}
