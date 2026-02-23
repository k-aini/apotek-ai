<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItDailyActivity extends Model
{
    use HasFactory;
    protected $table = 'itDailyActivity';
    protected $primaryKey = 'id';
    protected $fillable = [
        'jenis',
        'activity', 
        'barang_id', 
        'nama_barang', 
        'SN', 
        'unit_id', 
        'ruangan_id', 
        'estimasi', 
        'tanggal', 
        'tindakan_by', 
        'image', 
        'approval', 
        'approval_by', 
        'approval_at', 
        'status', 
        'created_at', 
        'created_by', 
        'updated_at',
        'updated_by'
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
