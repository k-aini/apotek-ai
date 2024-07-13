<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiIdo extends Model
{
    use HasFactory;
    protected $table = 'ppiIdo';
    protected $primaryKey = 'id';
    protected $fillable = [
        'asal_data',
        'id_trans', 
        'nama_pasien', 
        'kd_pasien', 
        'nama_dokter', 
        'kd_dokter', 
        'tanggal', 
        'jam_mulai', 
        'diagnosa', 
        'tindakan', 
        'durasi', 
        'jam_akhir', 
        'antibiotik', 
        'KLASIFIKASILUKA', 
        'ido', 
        'created_at', 
        'created_by', 
        'updated_at', 
        'updated_by'
    ];

    protected $hidden = [];

    // public function jenis()
    // {
    //     return $this->hasOne('App\Models\BarangJenis', 'id', 'barang_jenis_id');
    // }
    
    // public function kategori()
    // {
    //     return $this->hasOne('App\Models\BarangKategori', 'id', 'barang_kategori_id');
    // }
}
