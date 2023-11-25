<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class logistikPermintaan extends Model
{
    use HasFactory;
    protected $table = 'logistik_permintaan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'permintaan_id',
        'pic',
        'tgl',
        'kUnit',
        'tgl_approvalKU',
        'approvalKU_by',
        'tgl_approvalKL',
        'approvalKL',
        'approvalKL_by',
        'approval',
        'tgl_approval',
        'approval_by',
        'perkiraan_harga',
        'harga_satuan',
        'status_barang',
        'nama',
        'qty',
        'unit',
        'qty_approval',
        'alasan_tolak',
        'spesifikasi',
        'barang_id',
        'barang_kode',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'image',
        'id_masuk'
        
    ];

    protected $hidden = [];

    
    public function permintaan()
    {
        return $this->hasOne('App\Models\logistikPermintaan', 'permintaan_id', 'permintaan_id');
    }
}
