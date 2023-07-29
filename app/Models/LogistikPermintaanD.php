<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class logistikPermintaanD extends Model
{
    use HasFactory;
    protected $table = 'logistik_permintaanD';
    protected $primaryKey = 'permintaan_id';
    protected $fillable = [
        'id',
        'permintaan_id',
        'pic',
        'tgl',
        'kUnit',
        'tgl_approvalKL',
        'approvalKL',
        'approval',
        'tgl_approval',
        'perkiraan_harga',
        'nama',
        'qty',
        'qty_approval',
        'alasan_tolak',
        'spesifikasi',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
        
    ];

    protected $hidden = [];

    
    public function permintaan()
    {
        return $this->hasOne('App\Models\logistikPermintaan', 'permintaan_id', 'permintaan_id');
    }
}
