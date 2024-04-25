<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SarprasMaintenaceDetail extends Model
{
    use HasFactory;
    protected $table = 'sarprasMaintenanceDetail';
    protected $primaryKey = 'id';
    protected $fillable = [
      'barang_id'
      ,'maintenance_id'
      ,'detail_pengecekan'
      ,'detail_pengecekan_id'
      ,'created_at'
      ,'created_by'
      ,'status'
      ,'updated_at'
      ,'updated_by'
    ];

    protected $hidden = [];

    public function maintenance()
    {
        return $this->hasOne('App\Models\sarprasMaintenace', 'maintenance_id', 'id');
    }
    
}
