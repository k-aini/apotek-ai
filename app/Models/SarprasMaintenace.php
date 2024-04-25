<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SarprasMaintenace extends Model
{
    use HasFactory;
    protected $table = 'sarprasMaintenance';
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
        return $this->hasOne('App\Models\SarprasMaintenaceDetail', 'id', 'maintenance_id');
    }
    
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
}
