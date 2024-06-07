<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinenMusgan extends Model
{
    use HasFactory;

    protected $table = 'linenMusgan'; 
    protected $primaryKey = 'id';
    protected $fillable = [
        
        'status',
        'unit_id',
        'no_berita',
        'no_trans',
        'jenis_sub_id',
        'jenis_id',
        'golongan_id',
        'nama', 
        'ukuran',
        'qty',
        'satuan',
        'total_harga',
        'tgl_musnah',
        'keterangan',
        'tgl_cetak',
        'validasi',
        'tgl_validasi',
        'validasi_by',
        'cetak_by',
        'image',
        'created_at', 
        'updated_at',
        'created_by', 
        'updated_by'

        
    ];

    protected $hidden = [];

    public function stok()
    {
        return $this->hasOne('App\Models\LinenStock', 'jenis_sub_id', 'jenis_sub_id');
    }
    public function jenis()
    {
        return $this->hasOne('App\Models\LinenJenis', 'id', 'jenis_id');
    }
    public function jenissub()
    {
        return $this->hasOne('App\Models\LinenJenisSub', 'id', 'jenis_sub_id');
    }
    public function berita()
    {
        return $this->hasOne('App\Models\LinenBeritaMusnah', 'id', 'no_trans');
    }

  
    

}
