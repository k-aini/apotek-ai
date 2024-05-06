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
      ,'tindakan_nama'
      ,'jenis_id'
      ,'penanggung_jawab'
      ,'jenis_pegawai_id'
      ,'tanggal'
      ,'waktu'
      ,'jumlah_nilai'
      ,'rata_rata'
      ,'validasi'
      ,'validasi_nama'
      ,'validasi_tgl'
      ,'created_at'
      ,'updated_at'
      ,'created_by'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function detail()
    {
        return $this->hasOne('App\Models\PpiTrnNilaiDetail', 'kode_id', 'kode');
    }

}
