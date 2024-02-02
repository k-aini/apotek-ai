<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItMaintenace extends Model
{
    use HasFactory;
    protected $table = 'itMaintenance';
    protected $primaryKey = 'id';
    protected $fillable = [
        'unit_id'
      ,'ruangan_id'
      ,'barang_id'
      ,'nama'
      ,'pengecekan'
      ,'keterangan'
      ,'tgl_pengecekan'
      ,'pengecekan_by'
      ,'status'
      ,'aproval_by'
      ,'aproval_at'
      ,'menegtahui'
      ,'created_at'
      ,'created_by'
      ,'updated_at'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function detail()
    {
        return $this->hasOne('App\Models\ItMaintenaceDetail', 'id', 'maintenance_id');
    }
    
    // public function kategori()
    // {
    //     return $this->hasOne('App\Models\BarangKategori', 'id', 'barang_kategori_id');
    // }
}
