<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SarprasTrouble extends Model
{
    use HasFactory;
    protected $table = 'sarprasTrouble';
    protected $primaryKey = 'id';
    protected $fillable = [
        'barang_id'
      ,'nama_barang'
      ,'SN'
      ,'unit_id'
      ,'ruangan_id'
      ,'ket_trouble'
      ,'tindakan'
      ,'estimasi'
      ,'tanggal'
      ,'tindakan_by'
      ,'image'
      ,'jenis_trouble'
      ,'approval'
      ,'approval_by'
      ,'approval_at'
      ,'status'
      ,'faktor_id'
      ,'faktor_nama'
      ,'is_medis'
      ,'created_at'
      ,'created_by'
      ,'updated_at'
      ,'updated_by'
      ,'alasan_tolak'
      ,'approvalUnit_by'
      ,'approvalUnit_at'
    ];

    protected $hidden = [];

    public function DetailBarang()
    {
        return $this->hasOne('App\Models\Inputaset', 'brgId', 'barang_id');
    }
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
    public function ruangan()
    {
        return $this->hasOne('App\Models\Ruangan', 'id', 'ruangan_id');
    }
}
