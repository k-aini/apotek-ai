<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logistik_keluar_detail extends Model
{
    use HasFactory;
    protected $table = 'logistik_keluar_detail';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id', 
        'id_keluar',
        'tanggal', 
        'brgKode',
        'nmBarang',
        'qty', 
        'unit_id', 
        'kondisi', 
        'status', 
        'approval', 
        'approval_at', 
        'approval_by',
        'tgl_kejadian', 
        'keterangan', 
        'created_at', 
        'created_by', 
        'updated_at', 
        'updated_by'
    ];

    protected $hidden = [];

    public function keluar()
    {
        if (is_null($this->id_keluar)) {
            return $this->hasMany('App\Models\Logistik_keluar', 'id', 'id_keluar')->whereIn('id', []);
        }
        return $this->hasMany('App\Models\Logistik_keluar', 'id', 'id_keluar')
                    ->whereIn('id', json_decode($this->id_keluar));
    }
    
    public function logistik()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgKode', 'brgKode');
    }
    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unit_id');
    }
}
