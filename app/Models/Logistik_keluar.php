<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logistik_keluar extends Model
{
    use HasFactory;
    protected $table = 'logistik_keluar';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'idMutasi',
        'brgKode',
        'qty',
        'qty_sisa',
        'status',
        'unitAwal',
        'unitTujuan',
        'tgl_mutasi',
        'approval',
        'brgHarga',
        'approval_at',
        'approval2_at',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'ApprovalKet',
        'kondisi',
        'ruangan',
        'id_asal',
        'id_masuk',
    
    ];

    protected $hidden = [];

    public function barang()
    {
        return $this->hasOne('App\Models\Inputlogistik', 'brgKode', 'brgKode');
    }

    public function unit()
    {
        return $this->hasOne('App\Models\BarangUnit', 'id', 'unitTujuan');
    }
}
